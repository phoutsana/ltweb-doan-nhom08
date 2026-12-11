@extends('layouts.store')
@section('title', 'Đơn hàng của tôi - Fashion Store')
@section('content')
<main class="noi-dung-chinh ltw-order-page"><section class="ltw-order-card">
    <p class="ltw-eyebrow">FASHION STORE · LỊCH SỬ &amp; TRẠNG THÁI</p><h2>Đơn Hàng Của Tôi</h2>
    <div class="ltw-table-wrap"><table class="ltw-order-table">
        <thead><tr><th scope="col">Mã đơn</th><th scope="col">Ngày đặt</th><th scope="col">Thanh toán</th><th scope="col">Tổng tiền</th><th scope="col">Trạng thái</th><th scope="col">Hành động</th></tr></thead>
        <tbody>@forelse($orders as $order)<tr><td>#{{ $order->id }}<br>{{ $order->ma_don }}</td><td>{{ $order->ngay_dat }}</td><td>{{ $order->phuong_thuc_tt === 'cod' ? 'COD' : 'VNPay Sandbox' }}</td><td>{{ number_format($order->tong_tien,0,',','.') }} đ</td><td>{{ $order->nhan_trang_thai }}</td><td><a class="ltw-button ltw-button--secondary" href="{{ route('don-hang.chi-tiet',$order->id) }}">Xem chi tiết</a></td></tr>@empty<tr><td colspan="6">Bạn chưa có đơn hàng nào.</td></tr>@endforelse</tbody>
    </table></div>
    @if($orders->hasPages())<nav class="ltw-actions" aria-label="Phân trang đơn hàng">@if($orders->previousPageUrl())<a href="{{ $orders->previousPageUrl() }}">Trang trước</a>@endif<span>Trang {{ $orders->currentPage() }} / {{ $orders->lastPage() }}</span>@if($orders->nextPageUrl())<a href="{{ $orders->nextPageUrl() }}">Trang sau</a>@endif</nav>@endif
    <p><a class="ltw-button ltw-button--secondary" href="{{ route('san-pham') }}">Tiếp tục mua sắm</a></p>
</section></main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
