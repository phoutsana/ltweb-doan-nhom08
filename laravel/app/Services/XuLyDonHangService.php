<?php
namespace App\Services;

use App\Models\DonHang;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class XuLyDonHangService
{
    public static function nextStates(DonHang $order): array
    {
        if ($order->phuong_thuc_tt === 'cod') {
            return match ($order->trang_thai) {
                'moi' => ['dang_xu_ly' => 'Xác nhận đơn', 'da_huy' => 'Hủy đơn và hoàn kho'],
                'dang_xu_ly' => ['dang_giao' => 'Bàn giao vận chuyển'],
                'dang_giao' => ['hoan_tat' => 'Đã giao hàng và thu tiền COD'],
                default => [],
            };
        }
        if ($order->phuong_thuc_tt === 'vnpay_sandbox') {
            return match ($order->trang_thai) {
                'da_thanh_toan' => ['dang_giao' => 'Bàn giao vận chuyển'],
                'dang_giao' => ['hoan_tat' => 'Đã giao hàng'],
                default => [],
            };
        }
        return [];
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['nghiep_vu' => $message]);
    }

    public function updateOrder(int $id, string $next, DatHangService $orders): void
    {
        DB::transaction(function () use ($id, $next, $orders) {
            $order = DonHang::whereKey($id)->lockForUpdate()->firstOrFail();
            if (!array_key_exists($next, self::nextStates($order))) $this->fail('Không được chuyển sang trạng thái này. Vui lòng tải lại đơn.');
            if ($next === 'da_huy') {
                $orders->cancelCod((int) $order->nguoi_dung_id, $id);
                return;
            }
            if ($order->phuong_thuc_tt === 'vnpay_sandbox') {
                $verified = DB::table('giao_dich_thanh_toan')->where('don_hang_id', $id)->where('trang_thai', 'thanh_cong')->where('chu_ky_hop_le', 1)->where('nguon_cap_nhat', 'vnpay_ipn')->where('so_tien', $order->tong_tien)->exists();
                if (!$verified) $this->fail('Đơn VNPay chưa có giao dịch được xác nhận hợp lệ.');
            }
            $changed = DonHang::whereKey($id)->where('trang_thai', $order->trang_thai)->update(['trang_thai' => $next, 'ngay_cap_nhat' => now('Asia/Ho_Chi_Minh')]);
            if ($changed !== 1) $this->fail('Trạng thái đơn đã thay đổi.');
        }, 3);
    }

    public static function canReturn(DonHang $order): bool
    {
        if ($order->trang_thai !== 'hoan_tat' || !$order->ngay_cap_nhat) return false;
        $completed = Carbon::parse($order->ngay_cap_nhat, 'Asia/Ho_Chi_Minh');
        $now = now('Asia/Ho_Chi_Minh');
        return $now->gte($completed) && $now->lte($completed->copy()->addDays(7));
    }

    public function createReturn(int $uid, int $orderId, array $data): void
    {
        DB::transaction(function () use ($uid, $orderId, $data) {
            $order = DonHang::where('nguoi_dung_id', $uid)->whereKey($orderId)->lockForUpdate()->firstOrFail();
            if (!self::canReturn($order)) $this->fail('Chỉ yêu cầu đổi trả đơn đã hoàn tất trong vòng 7 ngày kể từ khi giao thành công.');
            $line = DB::table('chi_tiet_don')->where('don_hang_id', $orderId)->where('bien_the_id', $data['bien_the_id'])->first();
            if (!$line) $this->fail('Biến thể không thuộc đơn hàng.');
            $used = DB::table('yeu_cau_doi_tra')->where('don_hang_id', $orderId)->where('san_pham_id', $line->san_pham_id)->where('bien_the_id', $line->bien_the_id)->whereIn('trang_thai', ['cho_duyet','da_duyet'])->sum('so_luong');
            if ($data['so_luong'] > $line->so_luong - $used) $this->fail('Số lượng đổi trả vượt quá số lượng còn được yêu cầu của dòng đơn hàng.');
            DB::table('yeu_cau_doi_tra')->insert(['don_hang_id' => $orderId, 'nguoi_dung_id' => $uid, 'san_pham_id' => $line->san_pham_id, 'bien_the_id' => $line->bien_the_id, 'loai_yeu_cau' => $data['loai_yeu_cau'], 'so_luong' => $data['so_luong'], 'ly_do' => $data['ly_do'], 'trang_thai' => 'cho_duyet', 'ngay_tao' => now('Asia/Ho_Chi_Minh')]);
        }, 3);
    }

    public function resolveReturn(int $id, array $data): void
    {
        DB::transaction(function () use ($id, $data) {
            $initial = DB::table('yeu_cau_doi_tra')->where('id', $id)->first();
            abort_unless($initial, 404);
            $order = DonHang::whereKey($initial->don_hang_id)->lockForUpdate()->firstOrFail();
            $row = DB::table('yeu_cau_doi_tra')->where('id', $id)->lockForUpdate()->first();
            if (!$row || $row->trang_thai !== 'cho_duyet') $this->fail('Yêu cầu đã được xử lý.');
            if ($order->trang_thai !== 'hoan_tat' || $order->nguoi_dung_id != $row->nguoi_dung_id) $this->fail('Đơn hàng không hợp lệ.');
            if ($data['quyet_dinh'] === 'da_duyet') {
                if (empty($data['da_nhan_hang'])) $this->fail('Chỉ duyệt hoàn kho sau khi đã nhận và kiểm tra hàng trả lại.');
                $line = DB::table('chi_tiet_don')->where('don_hang_id', $order->id)->where('san_pham_id', $row->san_pham_id)->where('bien_the_id', $row->bien_the_id)->first();
                $approved = DB::table('yeu_cau_doi_tra')->where('don_hang_id', $order->id)->where('san_pham_id', $row->san_pham_id)->where('bien_the_id', $row->bien_the_id)->where('trang_thai', 'da_duyet')->lockForUpdate()->get(['so_luong'])->sum('so_luong');
                if (!$line || $row->so_luong < 1 || $approved + $row->so_luong > $line->so_luong) $this->fail('Số lượng đổi trả không hợp lệ.');
                $product = DB::table('san_pham')->where('id', $row->san_pham_id)->lockForUpdate()->first();
                $variant = DB::table('san_pham_bien_the')->where('id', $row->bien_the_id)->where('san_pham_id', $row->san_pham_id)->lockForUpdate()->first();
                if (!$product || !$variant) $this->fail('Không tìm thấy biến thể để hoàn kho.');
                $after = (int) $variant->ton_kho + (int) $row->so_luong;
                DB::table('san_pham_bien_the')->where('id', $variant->id)->update(['ton_kho' => $after]);
                $total = DB::table('san_pham_bien_the')->where('san_pham_id', $product->id)->where('trang_thai', 1)->orderBy('id')->lockForUpdate()->get(['ton_kho'])->sum('ton_kho');
                DB::table('san_pham')->where('id', $product->id)->update(['ton_kho' => $total]);
                DB::table('lich_su_kho')->insert(['san_pham_id' => $product->id, 'bien_the_id' => $variant->id, 'loai_giao_dich' => 'hoan_kho_doi_tra', 'so_luong_thay_doi' => $row->so_luong, 'ton_kho_sau' => $after, 'ghi_chu' => 'Duyệt đổi trả #'.$id, 'ngay_tao' => now('Asia/Ho_Chi_Minh')]);
            }
            $changed = DB::table('yeu_cau_doi_tra')->where('id', $id)->where('trang_thai', 'cho_duyet')->update(['trang_thai' => $data['quyet_dinh'], 'ghi_chu_admin' => $data['ghi_chu_admin'] ?? null, 'ngay_xu_ly' => now('Asia/Ho_Chi_Minh')]);
            if ($changed !== 1) $this->fail('Yêu cầu đã thay đổi.');
        }, 3);
    }
}
