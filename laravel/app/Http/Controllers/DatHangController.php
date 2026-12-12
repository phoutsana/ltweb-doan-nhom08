<?php
namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Services\DatHangService;
use App\Services\MaGiamGiaService;
use App\Services\VnpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DatHangController extends Controller
{
    public function batDau(Request $request, DatHangService $service)
    {
        $data = $request->validate(['chon_khoa' => 'required|array|min:1|max:200', 'chon_khoa.*' => 'required|integer|min:1|distinct']);
        $cart = $request->session()->get('gio_hang', []);
        $selected = array_map('intval', $data['chon_khoa']);
        $service->selectedRows($cart, $selected);
        $request->session()->put('gio_hang_chon', $selected);
        $request->session()->forget(['checkout_code', 'checkout_expected', 'checkout_coupon', 'checkout_discount']);
        return redirect()->route('dat-hang');
    }
    public function applyCoupon(Request $request, DatHangService $service, MaGiamGiaService $coupons)
    {
        $data = $request->validate([
            'bo_ma'=>'sometimes|in:1',
            'ma_giam_gia'=>['exclude_if:bo_ma,1','nullable','string','max:32','regex:/\A[A-Za-z0-9_-]{1,32}\z/'],
            'ho_ten'=>'nullable|string|max:120','sdt'=>'nullable|string|max:13',
            'dia_chi'=>'nullable|string|max:255','ghi_chu'=>'nullable|string|max:500',
            'phuong_thuc_tt'=>'nullable|in:cod,vnpay_sandbox',
        ]);
        $draft = array_intersect_key($data, array_flip(['ho_ten','sdt','dia_chi','ghi_chu','phuong_thuc_tt']));
        $couponCode = $request->boolean('bo_ma') ? '' : MaGiamGiaService::normalize($data['ma_giam_gia'] ?? '');
        try {
            $rows = $service->selectedRows($request->session()->get('gio_hang', []), $request->session()->get('gio_hang_chon', []));
            $coupons->quote($couponCode, array_sum(array_column($rows, 'total')));
        } catch (ValidationException $e) {
            return redirect()->route('dat-hang')->withErrors($e->errors())->withInput($draft + ['ma_giam_gia'=>$couponCode]);
        }
        $request->session()->forget(['checkout_code','checkout_expected','checkout_discount']);
        $request->session()->put('checkout_coupon', $couponCode);
        return redirect()->route('dat-hang', [], 303)->withInput($draft);
    }

    public function show(Request $request, DatHangService $service, VnpayService $vnpay, MaGiamGiaService $coupons)
    {
        $vnpay->expireDue();
        $selected = $request->session()->get('gio_hang_chon', []);
        try { $rows = $service->selectedRows($request->session()->get('gio_hang', []), $selected); }
        catch (ValidationException $e) { return redirect()->route('gio-hang')->withErrors($e->errors()); }
        $subtotal = array_sum(array_column($rows, 'total'));
        $couponCode = (string)$request->session()->get('checkout_coupon', '');
        $discount = 0;
        $couponError = null;
        try { $discount = $coupons->quote($couponCode, $subtotal); }
        catch (ValidationException $e) {
            $couponError = $e->errors()['ma_giam_gia'][0] ?? 'Mã giảm giá không còn hợp lệ.';
            $couponCode = '';
        }
        $total = $subtotal - $discount;
        $code = 'DH-'.strtoupper(bin2hex(random_bytes(16)));
        $expected = [];
        foreach ($rows as $row) $expected[$row['bt']->id] = ['qty' => $row['qty'], 'price' => (int) $row['bt']->gia];
        $request->session()->put(['checkout_code' => $code, 'checkout_expected' => $expected, 'checkout_coupon' => $couponCode, 'checkout_discount' => $discount]);
        return view('dat-hang', compact('rows', 'total', 'code', 'subtotal', 'couponCode', 'discount', 'couponError'));
    }
    public function store(Request $request, DatHangService $service, VnpayService $vnpay)
    {
        $data = $request->validate([
            'ma_xac_nhan' => 'required|string|size:35', 'ho_ten' => 'required|string|min:2|max:120',
            'ma_giam_gia'=>['nullable','string','max:32','regex:/\A[A-Za-z0-9_-]{1,32}\z/'],
            'sdt' => ['required', 'string', 'regex:/^(?:0[0-9]{9,10}|\+84[0-9]{9,10})$/'],
            'dia_chi' => 'required|string|min:10|max:255', 'ghi_chu' => 'nullable|string|max:500', 'phuong_thuc_tt' => 'required|in:cod,vnpay_sandbox',
        ], ['sdt.regex' => 'Số điện thoại không hợp lệ. Nhập 10–11 chữ số bắt đầu bằng 0 hoặc dùng +84.', 'dia_chi.min' => 'Địa chỉ giao hàng cần ít nhất 10 ký tự.']);
        $uid = (int) $request->user()->id;
        $code = $data['ma_xac_nhan'];
        $prior = DonHang::where('nguoi_dung_id', $uid)->where('ma_don', $code)->first();
        if ($prior) return redirect()->route($prior->phuong_thuc_tt === 'vnpay_sandbox' && $prior->trang_thai === 'cho_thanh_toan' ? 'vnpay.thanh-toan' : 'don-hang.chi-tiet', $prior->id);
        if (!hash_equals((string) $request->session()->get('checkout_code', ''), $code)) return redirect()->route('gio-hang')->withErrors(['dat_hang' => 'Phiên xác nhận đã thay đổi. Vui lòng đặt hàng lại từ giỏ.']);
        if ($data['phuong_thuc_tt'] === 'vnpay_sandbox' && !$vnpay->ready()) return back()->withErrors(['vnpay' => 'Chưa cấu hình VNPay trong laravel/.env.'])->withInput();
        $vnpay->expireDue();
        $cart = $request->session()->get('gio_hang', []);
        $selected = $request->session()->get('gio_hang_chon', []);
        // Only the server-side confirmed coupon/discount may be used to create the order.
        $couponCode = (string)$request->session()->get('checkout_coupon', '');
        if (MaGiamGiaService::normalize($data['ma_giam_gia'] ?? '') !== $couponCode) {
            return redirect()->route('dat-hang')->withErrors(['ma_giam_gia'=>'Vui lòng bấm Áp dụng hoặc Bỏ mã trước khi xác nhận đơn.'])->withInput();
        }
        $data['ma_giam_gia'] = $couponCode;
        $data['giam_gia_du_kien'] = (int)$request->session()->get('checkout_discount', 0);
        try { $order = $service->createCod($uid, $code, $cart, $selected, $data, $request->session()->get('checkout_expected', []), $data['phuong_thuc_tt']); }
        catch (ValidationException $e) { return redirect()->route('dat-hang')->withErrors($e->errors())->withInput($request->only('ho_ten','sdt','dia_chi','ghi_chu','phuong_thuc_tt')); }
        foreach ($selected as $id) unset($cart[$id]);
        $request->session()->put(['gio_hang' => $cart, 'gio_hang_chon' => []]);
        $request->session()->forget(['checkout_code', 'checkout_expected', 'checkout_coupon', 'checkout_discount']);
        if ($order->phuong_thuc_tt === 'vnpay_sandbox') return redirect()->route('vnpay.thanh-toan', $order->id)->with('thanh_cong', 'Đã tạo đơn chờ thanh toán và giữ hàng 15 phút.');
        return redirect()->route('don-hang.chi-tiet', $order->id)->with('thanh_cong', 'Đặt hàng thành công! Cảm ơn bạn đã mua sắm tại Fashion Store.');
    }
    public function index(Request $request, VnpayService $vnpay)
    {
        $vnpay->expireDue((int) $request->user()->id);
        $orders = DonHang::where('nguoi_dung_id', $request->user()->id)->orderByDesc('id')->paginate(15);
        return view('don-hang', compact('orders'));
    }
    public function detail(Request $request, int $id, VnpayService $vnpay)
    {
        $order = DonHang::where('nguoi_dung_id', $request->user()->id)->findOrFail($id);
        $vnpay->expireOne($id);
        $order->refresh();
        $details = DB::table('chi_tiet_don as ct')->join('san_pham as sp', 'sp.id', '=', 'ct.san_pham_id')->where('ct.don_hang_id', $id)->select('ct.*','sp.ten')->get();
        $shipping = DB::table('thong_tin_giao_hang')->where('don_hang_id', $id)->first();
        $returns = DB::table('yeu_cau_doi_tra')->where('don_hang_id', $id)->where('nguoi_dung_id', $request->user()->id)->orderByDesc('id')->get();
        $canReturn = \App\Services\XuLyDonHangService::canReturn($order);
        return view('chi-tiet-don', compact('order', 'details', 'shipping', 'returns', 'canReturn'));
    }
    public function cancel(Request $request, int $id, DatHangService $service)
    {
        $request->validate(['xac_nhan_huy' => 'accepted']);
        $service->cancelCod((int) $request->user()->id, $id);
        return redirect()->route('don-hang.chi-tiet', $id)->with('thanh_cong', 'Đã hủy đơn và hoàn lại tồn kho.');
    }
}
