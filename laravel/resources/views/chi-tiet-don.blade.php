@extends('layouts.store')
@section('title', 'Chi tiết đơn hàng - Fashion Store')
@section('content')
<main class="noi-dung-chinh ltw-order-page"><section class="ltw-order-card">
    <p class="ltw-eyebrow">FASHION STORE · THEO DÕI ĐƠN HÀNG</p><h2>Chi tiết đơn hàng #{{ $order->id }}</h2>
    <dl class="ltw-info"><dt>Mã đơn</dt><dd>{{ $order->ma_don }}</dd><dt>Trạng thái</dt><dd>{{ $order->nhan_trang_thai }}</dd><dt>Ngày đặt</dt><dd>{{ $order->ngay_dat }}</dd><dt>Phương thức</dt><dd>{{ $order->phuong_thuc_tt === 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'VNPay Sandbox' }}</dd>@if($order->ma_giam_gia)<dt>Tạm tính</dt><dd>{{ number_format((int)$order->tong_tien+(int)$order->so_tien_giam,0,',','.') }} đ</dd><dt>Giảm giá ({{ $order->ma_giam_gia }})</dt><dd>-{{ number_format($order->so_tien_giam,0,',','.') }} đ</dd>@endif<dt>Tổng tiền</dt><dd class="ltw-total">{{ number_format($order->tong_tien,0,',','.') }} đ</dd></dl>
    <h3>Danh sách sản phẩm trong đơn</h3>
    <div class="ltw-table-wrap"><table class="ltw-order-table"><thead><tr><th scope="col">Sản phẩm</th><th scope="col">Màu / Cỡ</th><th scope="col">Đơn giá lúc đặt</th><th scope="col">Số lượng</th><th scope="col">Thành tiền</th></tr></thead><tbody>
        @foreach($details as $line)<tr><td>{{ $line->ten }}</td><td>{{ $line->mau_sac }} / {{ $line->kich_thuoc }}</td><td>{{ number_format($line->don_gia,0,',','.') }} đ</td><td>{{ $line->so_luong }}</td><td>{{ number_format($line->don_gia*$line->so_luong,0,',','.') }} đ</td></tr>@endforeach
    </tbody></table></div>
    @if($shipping)<h3>Thông tin giao hàng</h3><dl class="ltw-info"><dt>Người nhận</dt><dd>{{ $shipping->ho_ten_nhan }}</dd><dt>Điện thoại</dt><dd>{{ $shipping->sdt_nhan }}</dd><dt>Địa chỉ</dt><dd>{{ $shipping->dia_chi_nhan }}</dd>@if($shipping->ghi_chu)<dt>Ghi chú</dt><dd>{{ $shipping->ghi_chu }}</dd>@endif</dl>@endif
    <div class="ltw-actions"><a class="ltw-button ltw-button--secondary" href="{{ route('don-hang') }}">Quay lại danh sách đơn</a><a class="ltw-button ltw-button--secondary" href="{{ route('san-pham') }}">Tiếp tục mua sắm</a></div>
    @if($order->phuong_thuc_tt === 'vnpay_sandbox' && $order->trang_thai === 'cho_thanh_toan')
        <p>Hạn giữ hàng: {{ $order->thoi_diem_giu_den }}</p><p><a class="ltw-button" href="{{ route('vnpay.thanh-toan',$order->id) }}">Tiếp tục thanh toán VNPay</a></p>
    @endif
    @if($order->phuong_thuc_tt === 'cod' && $order->trang_thai === 'moi')
        <form method="post" action="{{ route('don-hang.huy',$order->id) }}" class="ltw-actions">@csrf<label class="ltw-confirm"><input type="checkbox" required name="xac_nhan_huy" value="1"> Tôi xác nhận muốn hủy đơn này.</label><button class="ltw-button ltw-button--danger" type="submit">Hủy đơn</button></form>
    @endif
    @if($canReturn)
        <h3>Yêu cầu đổi trả trong 7 ngày</h3>
        <form method="post" action="{{ route('don-hang.doi-tra',$order->id) }}" class="ltw-form">@csrf
            <label for="return-variant">Sản phẩm / Biến thể</label><select id="return-variant" name="bien_the_id" required>@foreach($details as $line)<option value="{{ $line->bien_the_id }}">{{ $line->ten }} · {{ $line->mau_sac }} / {{ $line->kich_thuoc }} (đã mua {{ $line->so_luong }})</option>@endforeach</select>
            <label for="return-type">Loại yêu cầu</label><select id="return-type" name="loai_yeu_cau" required><option value="doi_hang">Đổi hàng</option><option value="tra_hang">Trả hàng</option></select>
            <label for="return-qty">Số lượng</label><input id="return-qty" name="so_luong" type="number" min="1" max="99" value="1" required>
            <label for="return-reason">Lý do</label><textarea id="return-reason" name="ly_do" required minlength="5" maxlength="1000" rows="3"></textarea>
            <button class="ltw-button" type="submit">Gửi yêu cầu</button>
        </form>
    @elseif($order->trang_thai === 'hoan_tat')<p>Đơn hàng đã hết thời hạn yêu cầu đổi trả 7 ngày.</p>@endif
    @if($returns->isNotEmpty())<h3>Lịch sử yêu cầu đổi trả</h3><div class="ltw-table-wrap"><table class="ltw-order-table"><thead><tr><th scope="col">Mã / Ngày</th><th scope="col">Biến thể</th><th scope="col">Số lượng</th><th scope="col">Trạng thái</th><th scope="col">Ghi chú</th></tr></thead><tbody>@foreach($returns as $yc)<tr><td>#{{ $yc->id }} · {{ $yc->ngay_tao }}</td><td>#{{ $yc->bien_the_id }}</td><td>{{ $yc->so_luong }}</td><td>{{ ['cho_duyet'=>'Chờ duyệt','da_duyet'=>'Đã duyệt','tu_choi'=>'Từ chối'][$yc->trang_thai] ?? $yc->trang_thai }}</td><td>{{ $yc->ghi_chu_admin ?? '—' }}</td></tr>@endforeach</tbody></table></div>@endif
</section></main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
