@extends('layouts.admin')
@section('title', 'Quản lý đơn hàng - Fashion Store')
@section('content')
<section class="adm-card ltw-order-card">
<p class="ltw-eyebrow">FASHION STORE · QUẢN TRỊ</p><h2>Quản lý đơn hàng</h2>

<form action="{{ route('quan-tri.don-hang') }}" method="get" class="ltw-actions">
<label for="trang_thai">Trạng thái</label><select id="trang_thai" name="trang_thai"><option value="">Tất cả</option>@foreach($states as $state)<option value="{{ $state }}" @selected(request('trang_thai')===$state)>{{ $labels[$state] }}</option>@endforeach</select><button class="ltw-button" type="submit">Lọc</button>
</form>
<div class="ltw-table-wrap table-responsive"><table class="ltw-order-table"><thead><tr><th scope="col">Mã đơn</th><th scope="col">Khách hàng</th><th scope="col">Ngày đặt</th><th scope="col">Thanh toán</th><th scope="col">Tổng tiền</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr></thead><tbody>
@forelse($orders as $order)<tr><td>#{{ $order->id }}<br>{{ $order->ma_don }}</td><td>{{ $order->ten_khach }}</td><td>{{ $order->ngay_dat }}</td><td>{{ $order->phuong_thuc_tt === 'cod' ? 'COD' : 'VNPay Sandbox' }}</td><td class="ltw-total">{{ number_format($order->tong_tien,0,',','.') }} đ</td><td>{{ $order->nhan_trang_thai }}</td><td><a class="ltw-button ltw-button--secondary" href="{{ route('quan-tri.don-hang.chi-tiet',$order->id) }}">Xem chi tiết</a></td></tr>@empty<tr><td colspan="7">Không có đơn hàng.</td></tr>@endforelse
</tbody></table></div>
<div class="ltw-actions">@if($orders->previousPageUrl())<a class="ltw-button ltw-button--secondary" href="{{ $orders->previousPageUrl() }}">Trang trước</a>@endif<span>Trang {{ $orders->currentPage() }} / {{ $orders->lastPage() }}</span>@if($orders->nextPageUrl())<a class="ltw-button ltw-button--secondary" href="{{ $orders->nextPageUrl() }}">Trang sau</a>@endif</div>
</section>
@endsection
