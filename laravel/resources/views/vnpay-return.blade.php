@extends('layouts.store')
@section('title', 'Kết quả giao dịch VNPay - Fashion Store')
@section('content')
<main class="noi-dung-chinh ltw-order-page"><section class="ltw-order-card">
    <p class="ltw-eyebrow">FASHION STORE · KẾT QUẢ GIAO DỊCH VNPAY SANDBOX</p>
    <h2>Kết quả giao dịch</h2>
    <p role="status" class="ltw-info">{{ $message }}</p>
    <div class="ltw-actions">
        @if($order)<a class="ltw-button" href="{{ route('don-hang.chi-tiet',$order->id) }}">Xem chi tiết đơn hàng</a>@else<a class="ltw-button" href="{{ route('login') }}">Đăng nhập</a>@endif
        <a class="ltw-button ltw-button--secondary" href="{{ route('san-pham') }}">Tiếp tục mua sắm</a>
    </div>
</section></main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
