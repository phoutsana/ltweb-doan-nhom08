@extends('layouts.admin')
@section('title', 'Xử lý đơn hàng - Fashion Store')
@section('content')
<section class="adm-card ltw-order-card">
<p class="ltw-eyebrow">FASHION STORE · QUẢN TRỊ</p><h2>Xử lý đơn hàng #{{ $order->id }}</h2>

<dl class="ltw-info"><dt>Mã đơn</dt><dd>{{ $order->ma_don }}</dd><dt>Trạng thái</dt><dd>{{ $order->nhan_trang_thai }}</dd><dt>Ngày đặt</dt><dd>{{ $order->ngay_dat }}</dd><dt>Thanh toán</dt><dd>{{ $order->phuong_thuc_tt === 'cod' ? 'COD' : 'VNPay Sandbox' }}</dd>@if($order->ma_giam_gia)<dt>Tạm tính</dt><dd>{{ number_format((int)$order->tong_tien+(int)$order->so_tien_giam,0,',','.') }} đ</dd><dt>Giảm giá ({{ $order->ma_giam_gia }})</dt><dd>-{{ number_format($order->so_tien_giam,0,',','.') }} đ</dd>@endif<dt>Tổng tiền</dt><dd class="ltw-total">{{ number_format($order->tong_tien,0,',','.') }} đ</dd></dl>
<h3>Sản phẩm trong đơn</h3><div class="ltw-table-wrap table-responsive"><table class="ltw-order-table"><thead><tr><th scope="col">Sản phẩm</th><th scope="col">Màu / Cỡ</th><th scope="col">Số lượng</th><th scope="col">Đơn giá lúc đặt</th></tr></thead><tbody>@foreach($details as $line)<tr><td>{{ $line->ten }}</td><td>{{ $line->mau_sac }} / {{ $line->kich_thuoc }}</td><td>{{ $line->so_luong }}</td><td>{{ number_format($line->don_gia,0,',','.') }} đ</td></tr>@endforeach</tbody></table></div>
@if($shipping)<h3>Giao hàng</h3><dl class="ltw-info"><dt>Người nhận</dt><dd>{{ $shipping->ho_ten_nhan }}</dd><dt>Điện thoại</dt><dd>{{ $shipping->sdt_nhan }}</dd><dt>Địa chỉ</dt><dd>{{ $shipping->dia_chi_nhan }}</dd><dt>Ghi chú</dt><dd>{{ $shipping->ghi_chu ?? 'Không có' }}</dd></dl>@endif
<p><a class="adm-btn" href="{{ route('quan-tri.don-hang') }}">Về danh sách đơn hàng</a></p>
<h3>Cập nhật trạng thái</h3>
@if($next)<form method="post" action="{{ route('quan-tri.don-hang.cap-nhat',$order->id) }}" class="ltw-form">@csrf<label for="trang_thai_moi">Thao tác tiếp theo</label><select id="trang_thai_moi" name="trang_thai" required><option value="">Chọn thao tác</option>@foreach($next as $value=>$label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select><label class="ltw-confirm"><input type="checkbox" name="xac_nhan" value="1" required> Xác nhận thực hiện thao tác trên đơn.</label><button class="ltw-button" type="submit">Cập nhật trạng thái</button></form>
@elseif($order->trang_thai === 'cho_thanh_toan')<p>Chờ IPN xác thực từ VNPay. Không xác nhận thanh toán thủ công.</p>@else<p>Không có thao tác chuyển trạng thái tiếp theo.</p>@endif
</section>
@endsection
