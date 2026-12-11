<?php
namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Services\VnpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VnpayController extends Controller
{
    public function show(Request $request, int $id, VnpayService $vnpay)
    {
        $order = DonHang::where('nguoi_dung_id', $request->user()->id)->where('phuong_thuc_tt', 'vnpay_sandbox')->findOrFail($id);
        $vnpay->expireOne($id);
        $order->refresh();
        $payment = DB::table('giao_dich_thanh_toan')->where('don_hang_id', $id)->first();
        abort_unless($payment, 404);
        $details = DB::table('chi_tiet_don as ct')->join('san_pham as sp','sp.id','=','ct.san_pham_id')->where('ct.don_hang_id',$id)->select('ct.*','sp.ten')->get();
        return view('vnpay-thanh-toan', compact('order','payment','details'));
    }

    public function start(Request $request, int $id, VnpayService $vnpay)
    {
        $order = DonHang::where('nguoi_dung_id', $request->user()->id)->where('phuong_thuc_tt','vnpay_sandbox')->findOrFail($id);
        $vnpay->expireOne($id);
        $order->refresh();
        if ($order->trang_thai !== 'cho_thanh_toan') return redirect()->route('don-hang.chi-tiet',$id);
        if (!$vnpay->ready()) return back()->withErrors(['vnpay' => 'Chưa cấu hình VNPay trong laravel/.env.']);
        $payment = DB::table('giao_dich_thanh_toan')->where('don_hang_id',$id)->where('trang_thai','cho_thanh_toan')->first();
        abort_unless($payment, 404);
        return redirect()->away($vnpay->paymentUrl($order, $payment, (string) $request->ip()));
    }

    private function signedData(Request $request, VnpayService $vnpay): ?array
    {
        // Use original decoded query values (not TrimStrings-mutated values).
        parse_str((string) $request->server('QUERY_STRING',''), $query);
        return $vnpay->verify($query);
    }

    public function ipn(Request $request, VnpayService $vnpay)
    {
        try {
            $data = $this->signedData($request, $vnpay);
            if ($data === null) return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
            return response()->json($vnpay->ipn($data));
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['RspCode' => '99', 'Message' => 'Unknown error']);
        }
    }

    // Return URL only renders the verified gateway result and existing database state.
    public function result(Request $request, VnpayService $vnpay)
    {
        $data = $this->signedData($request, $vnpay);
        $order = null;
        $message = 'Chữ ký giao dịch không hợp lệ hoặc thiếu thông tin.';
        $confirmed = false;
        if ($data !== null) {
            $payment = DB::table('giao_dich_thanh_toan')->where('ma_tham_chieu', $data['vnp_TxnRef'] ?? '')->first();
            if (!$payment) {
                $message = 'Không tìm thấy giao dịch.';
            } elseif (($data['vnp_Amount'] ?? '') !== (string) ((int) $payment->so_tien * 100)) {
                $message = 'Số tiền phản hồi không khớp với giao dịch.';
            } else {
                $candidate = DonHang::find($payment->don_hang_id);
                if ($request->user() && $candidate && (int) $candidate->nguoi_dung_id === (int) $request->user()->id) {
                    $order = $candidate;
                    $confirmed = $payment->trang_thai === 'thanh_cong';
                    $gatewaySuccess = ($data['vnp_ResponseCode'] ?? '') === '00' && ($data['vnp_TransactionStatus'] ?? '') === '00';
                    if ($confirmed) $message = 'Thanh toán thành công. IPN đã xác nhận giao dịch.';
                    elseif ($payment->trang_thai === 'can_doi_soat') $message = 'Giao dịch cần đối soát. Vui lòng không thanh toán lại.';
                    elseif ($order->trang_thai === 'cho_thanh_toan') $message = $gatewaySuccess ? 'VNPay báo thành công. Đang chờ IPN xác nhận.' : 'VNPay chưa báo thành công. Đang chờ IPN xác nhận kết quả.';
                    elseif ($gatewaySuccess) $message = 'VNPay báo thành công nhưng đơn không còn giữ hàng. Cần đối soát.';
                    else $message = 'Giao dịch chưa thành công. Trạng thái đơn: '.$order->nhan_trang_thai.'.';
                } else {
                    $message = 'Đã nhận kết quả từ VNPay. Đăng nhập đúng tài khoản để xem trạng thái đơn hàng.';
                }
            }
        }
        return view('vnpay-return', compact('order','message','confirmed'));
    }
}
