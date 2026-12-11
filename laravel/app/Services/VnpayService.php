<?php
namespace App\Services;

use App\Models\DonHang;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VnpayService
{
    public function __construct(private DatHangService $orders) {}

    public function ready(): bool
    {
        return trim((string) config('vnpay.tmn_code')) !== '' && trim((string) config('vnpay.hash_secret')) !== '';
    }

    public static function sign(array $params, string $secret): string
    {
        unset($params['vnp_SecureHash'], $params['vnp_SecureHashType']);
        ksort($params, SORT_STRING);
        return hash_hmac('sha512', http_build_query($params, '', '&', PHP_QUERY_RFC1738), $secret);
    }

    public function verify(array $query): ?array
    {
        $data = [];
        foreach ($query as $key => $value) {
            if (!str_starts_with((string) $key, 'vnp_')) continue;
            if (!is_string($value) || strlen($value) > 1000) return null;
            $data[$key] = $value;
        }
        $hash = $data['vnp_SecureHash'] ?? '';
        if (!$this->ready() || !preg_match('/\A[a-fA-F0-9]{128}\z/', $hash)) return null;
        if (!hash_equals(self::sign($data, (string) config('vnpay.hash_secret')), strtolower($hash))) return null;
        if (($data['vnp_TmnCode'] ?? '') !== (string) config('vnpay.tmn_code')) return null;
        unset($data['vnp_SecureHash'], $data['vnp_SecureHashType']);
        return $data;
    }

    public function paymentUrl(DonHang $order, object $payment, string $ip): string
    {
        if (!$this->ready()) throw new \RuntimeException('Thiếu cấu hình VNPay.');
        $params = [
            'vnp_Version' => '2.1.0', 'vnp_Command' => 'pay',
            'vnp_TmnCode' => (string) config('vnpay.tmn_code'),
            'vnp_Amount' => (string) ((int) $payment->so_tien * 100),
            'vnp_CurrCode' => 'VND', 'vnp_TxnRef' => $payment->ma_tham_chieu,
            'vnp_OrderInfo' => 'Thanh toan don hang '.$order->ma_don,
            'vnp_OrderType' => 'other', 'vnp_Locale' => 'vn',
            'vnp_ReturnUrl' => (string) config('vnpay.return_url'),
            'vnp_IpAddr' => filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '127.0.0.1',
            'vnp_CreateDate' => Carbon::parse($order->ngay_dat, 'Asia/Ho_Chi_Minh')->format('YmdHis'),
            'vnp_ExpireDate' => Carbon::parse($order->thoi_diem_giu_den, 'Asia/Ho_Chi_Minh')->format('YmdHis'),
        ];
        $params['vnp_SecureHash'] = self::sign($params, (string) config('vnpay.hash_secret'));
        ksort($params, SORT_STRING);
        return (string) config('vnpay.pay_url').'?'.http_build_query($params, '', '&', PHP_QUERY_RFC1738);
    }

    public function expireDue(?int $userId = null): int
    {
        $query = DonHang::where('phuong_thuc_tt', 'vnpay_sandbox')->where('trang_thai', 'cho_thanh_toan')
            ->where('thoi_diem_giu_den', '<=', now('Asia/Ho_Chi_Minh'));
        if ($userId !== null) $query->where('nguoi_dung_id', $userId);
        $count = 0;
        $query->chunkById(100, function ($orders) use (&$count) {
            foreach ($orders as $order) if ($this->expireOne((int) $order->id)) $count++;
        });
        return $count;
    }

    private function expired(DonHang $order): bool
    {
        return $order->thoi_diem_giu_den !== null && Carbon::parse($order->thoi_diem_giu_den, 'Asia/Ho_Chi_Minh')->lte(now('Asia/Ho_Chi_Minh'));
    }

    private function markExpiredLocked(DonHang $order, object $payment): bool
    {
        if (!$this->orders->releaseOnlineLocked($order, 'het_han_giu')) return false;
        DB::table('giao_dich_thanh_toan')->where('id', $payment->id)->update([
            'trang_thai' => 'het_han', 'nguon_cap_nhat' => 'het_han', 'ngay_xu_ly' => now('Asia/Ho_Chi_Minh'),
        ]);
        return true;
    }

    public function expireOne(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $order = DonHang::whereKey($id)->lockForUpdate()->first();
            if (!$order || $order->phuong_thuc_tt !== 'vnpay_sandbox' || $order->trang_thai !== 'cho_thanh_toan' || !$this->expired($order)) return false;
            $payment = DB::table('giao_dich_thanh_toan')->where('don_hang_id', $id)->lockForUpdate()->first();
            if (!$payment) throw new \RuntimeException('Missing payment for pending online order');
            return $this->markExpiredLocked($order, $payment);
        }, 3);
    }

    public function ipn(array $data): array
    {
        $reply = static fn (string $code, string $message) => ['RspCode' => $code, 'Message' => $message];
        $ref = $data['vnp_TxnRef'] ?? '';
        if ($ref === '' || strlen($ref) > 100) return $reply('01', 'Order not found');
        $initial = DB::table('giao_dich_thanh_toan')->where('ma_tham_chieu', $ref)->first();
        if (!$initial) return $reply('01', 'Order not found');
        return DB::transaction(function () use ($data, $initial, $reply) {
            // All payment and expiry operations lock order first, then payment.
            $order = DonHang::whereKey($initial->don_hang_id)->lockForUpdate()->first();
            $payment = DB::table('giao_dich_thanh_toan')->where('id', $initial->id)->lockForUpdate()->first();
            if (!$order || !$payment || $order->phuong_thuc_tt !== 'vnpay_sandbox' || $payment->cong_thanh_toan !== 'vnpay_sandbox') return $reply('01', 'Order not found');
            if ((int) $order->tong_tien !== (int) $payment->so_tien || ($data['vnp_Amount'] ?? '') !== (string) ((int) $payment->so_tien * 100)) return $reply('04', 'Invalid amount');
            $response = $data['vnp_ResponseCode'] ?? '';
            $status = $data['vnp_TransactionStatus'] ?? '';
            if (!preg_match('/\A[0-9]{2}\z/', $response) || !preg_match('/\A[0-9]{2}\z/', $status)) return $reply('99', 'Invalid transaction status');
            $success = $response === '00' && $status === '00';
            $gatewayId = $data['vnp_TransactionNo'] ?? '';
            if (strlen($gatewayId) > 100 || ($success && !preg_match('/\A[0-9]{1,15}\z/', $gatewayId))) return $reply('99', 'Invalid transaction number');
            $record = [
                'ma_giao_dich_cong' => $gatewayId === '' ? null : $gatewayId,
                'ma_phan_hoi' => $response, 'chu_ky_hop_le' => 1,
                'nguon_cap_nhat' => 'vnpay_ipn', 'du_lieu_raw' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'ngay_xu_ly' => now('Asia/Ho_Chi_Minh'),
            ];
            if ($order->trang_thai === 'cho_thanh_toan' && $this->expired($order)) {
                $this->markExpiredLocked($order, $payment);
                $order->trang_thai = 'het_han_giu';
            }
            if ($order->trang_thai !== 'cho_thanh_toan' || $payment->trang_thai !== 'cho_thanh_toan') {
                // Late success after cancellation must be reconciled, not resurrected or reserved again.
                if ($success && in_array($order->trang_thai, ['het_han_giu', 'da_huy_tt_that_bai', 'da_huy'], true)
                    && !in_array($payment->trang_thai, ['thanh_cong', 'can_doi_soat'], true)) {
                    DB::table('giao_dich_thanh_toan')->where('id', $payment->id)->update($record + ['trang_thai' => 'can_doi_soat']);
                }
                return $reply('02', 'Order already confirmed');
            }
            // A pending gateway state is not a final failure; preserve the reservation.
            if ($status === '01') return $reply('99', 'Transaction pending');
            if ($success) {
                $changed = DonHang::whereKey($order->id)->where('trang_thai', 'cho_thanh_toan')->update([
                    'trang_thai' => 'da_thanh_toan', 'thoi_diem_giu_den' => null, 'ngay_cap_nhat' => now('Asia/Ho_Chi_Minh'),
                ]);
                if ($changed !== 1) return $reply('02', 'Order already confirmed');
                DB::table('giao_dich_thanh_toan')->where('id', $payment->id)->update($record + ['trang_thai' => 'thanh_cong']);
            } else {
                if (!$this->orders->releaseOnlineLocked($order, 'da_huy_tt_that_bai')) return $reply('02', 'Order already confirmed');
                DB::table('giao_dich_thanh_toan')->where('id', $payment->id)->update($record + ['trang_thai' => 'that_bai']);
            }
            return $reply('00', 'Confirm Success');
        }, 3);
    }
}
