@extends('layouts.store')
@section('title', 'Thanh toán VNPay Sandbox - Fashion Store')
@section('content')
<main class="noi-dung-chinh ltw-order-page"><section class="ltw-order-card">
    <p class="ltw-eyebrow">FASHION STORE · CỔNG THANH TOÁN THỬ NGHIỆM</p>
    <h2>Thanh toán trực tuyến VNPay Sandbox (LTW04)</h2>
    <dl class="ltw-info">
        <dt>Mã đơn hàng</dt><dd>{{ $order->ma_don }}</dd>
        <dt>Mã tham chiếu</dt><dd>{{ $payment->ma_tham_chieu }}</dd>
        <dt>Trạng thái</dt><dd>{{ $order->nhan_trang_thai }}</dd>
        <dt>Tổng thanh toán</dt><dd class="ltw-total">{{ number_format($order->tong_tien,0,',','.') }} đ</dd>
        @if($order->thoi_diem_giu_den)<dt>Hạn giữ hàng (15 phút)</dt><dd>{{ $order->thoi_diem_giu_den }}</dd>@endif
    </dl>
    <div class="ltw-table-wrap"><table class="ltw-order-table">
        <thead><tr><th scope="col">Sản phẩm</th><th scope="col">Màu / Cỡ</th><th scope="col">Số lượng</th><th scope="col">Đơn giá</th><th scope="col">Thành tiền</th></tr></thead>
        <tbody>@foreach($details as $line)<tr><td>{{ $line->ten }}</td><td>{{ $line->mau_sac }} / {{ $line->kich_thuoc }}</td><td>{{ $line->so_luong }}</td><td>{{ number_format($line->don_gia,0,',','.') }} đ</td><td>{{ number_format($line->don_gia*$line->so_luong,0,',','.') }} đ</td></tr>@endforeach</tbody>
    </table></div>
    @if($order->trang_thai === 'cho_thanh_toan')
        <form method="post" action="{{ route('vnpay.start',$order->id) }}" class="ltw-actions">@csrf<button class="ltw-button" type="submit">Thanh toán qua cổng VNPay Sandbox</button></form>
        <p class="ltw-muted">Môi trường thử nghiệm. Không sử dụng tài khoản ngân hàng hoặc tiền thật.</p>
    @endif
    <div class="ltw-actions"><a class="ltw-button ltw-button--secondary" href="{{ route('don-hang.chi-tiet',$order->id) }}">Xem chi tiết đơn hàng</a><a class="ltw-button ltw-button--secondary" href="{{ route('san-pham') }}">Tiếp tục mua sắm</a></div>
</section></main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
