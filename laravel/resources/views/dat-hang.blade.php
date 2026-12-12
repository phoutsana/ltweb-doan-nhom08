@extends('layouts.store')
@section('title', 'Xác nhận thanh toán - Fashion Store')
@section('content')
<main class="noi-dung-chinh ltw-order-page">
    <section class="ltw-order-card">
        <p class="ltw-eyebrow">FASHION STORE · BƯỚC XÁC NHẬN ĐƠN HÀNG</p>
        <h2>Xác nhận thanh toán đơn hàng</h2>
        <p class="ltw-muted">Đơn VNPay giữ tồn kho biến thể trong 15 phút. Khi hết hạn hoặc thanh toán thất bại, hệ thống hủy đơn và hoàn tồn kho.</p>
        <div class="ltw-table-wrap"><table class="ltw-order-table">
            <thead><tr><th scope="col">Sản phẩm</th><th scope="col">Màu / Cỡ</th><th scope="col">Đơn giá</th><th scope="col">Số lượng</th><th scope="col">Tồn kho</th><th scope="col">Thành tiền</th></tr></thead>
            <tbody>@foreach($rows as $row)<tr><td>{{ $row['sp']->ten }}</td><td>{{ $row['bt']->mau_sac }} / {{ $row['bt']->kich_thuoc }}</td><td>{{ number_format($row['bt']->gia,0,',','.') }} đ</td><td>{{ $row['qty'] }}</td><td>{{ $row['bt']->ton_kho }}</td><td>{{ number_format($row['total'],0,',','.') }} đ</td></tr>@endforeach</tbody>
            <tfoot>
                <tr><th scope="row" colspan="5">Tạm tính</th><td>{{ number_format($subtotal,0,',','.') }} đ</td></tr>
                @if($couponCode !== '')<tr><th scope="row" colspan="5">Giảm giá ({{ $couponCode }})</th><td>-{{ number_format($discount,0,',','.') }} đ</td></tr>@endif
                <tr><th scope="row" colspan="5">Tổng thanh toán</th><td class="ltw-total">{{ number_format($total,0,',','.') }} đ</td></tr>
            </tfoot>
        </table></div>
        <form method="post" action="{{ route('dat-hang.gui') }}" class="ltw-form">
            @csrf
            <input type="hidden" name="ma_xac_nhan" value="{{ $code }}">
            <h3>Mã giảm giá</h3>
            @if($couponError)<p role="alert">{{ $couponError }} Vui lòng kiểm tra lại tổng tiền.</p>@endif
            @if($couponCode !== '')<p role="status">Đã áp dụng {{ $couponCode }}: giảm {{ number_format($discount,0,',','.') }} đ.</p>@endif
            <label for="ma_giam_gia">Nhập mã giảm giá (nếu có)</label>
            <input id="ma_giam_gia" name="ma_giam_gia" type="text" maxlength="32" pattern="[A-Za-z0-9_\-]+" value="{{ old('ma_giam_gia',$couponCode) }}" placeholder="FASHION10">
            <div class="ltw-actions">
                <button class="ltw-button ltw-button--secondary" type="submit" formaction="{{ route('dat-hang.ma-giam-gia') }}" formnovalidate>Áp dụng</button>
                <button class="ltw-button ltw-button--secondary" type="submit" formaction="{{ route('dat-hang.ma-giam-gia') }}" name="bo_ma" value="1" formnovalidate>Bỏ mã</button>
            </div>
            <h3>Thông tin người nhận &amp; Giao hàng</h3>
            <div class="ltw-form-grid">
                <div><label for="ho_ten">Họ tên người nhận *</label><input id="ho_ten" name="ho_ten" type="text" value="{{ old('ho_ten',auth()->user()->ho_ten) }}" required minlength="2" maxlength="120" autocomplete="name"></div>
                <div><label for="sdt">Số điện thoại *</label><input id="sdt" name="sdt" type="tel" value="{{ old('sdt') }}" required pattern="(0[0-9]{9,10}|\+84[0-9]{9,10})" maxlength="13" autocomplete="tel"></div>
            </div>
            <label for="dia_chi">Địa chỉ nhận hàng *</label><input id="dia_chi" name="dia_chi" value="{{ old('dia_chi') }}" type="text" required minlength="10" maxlength="255" placeholder="Số nhà, tên đường, phường/xã, tỉnh/thành phố" autocomplete="street-address">
            <label for="ghi_chu">Ghi chú đơn hàng</label><textarea id="ghi_chu" name="ghi_chu" maxlength="500" rows="2">{{ old('ghi_chu') }}</textarea>
            <label for="phuong_thuc_tt">Phương thức thanh toán</label><select id="phuong_thuc_tt" name="phuong_thuc_tt" required><option value="cod" @selected(old('phuong_thuc_tt','cod') === 'cod')>Thanh toán khi nhận hàng (COD)</option><option value="vnpay_sandbox" @selected(old('phuong_thuc_tt') === 'vnpay_sandbox')>Thanh toán trực tuyến (VNPay Sandbox - Giữ hàng 15 phút)</option></select>
            <div class="ltw-actions"><button type="submit" class="ltw-button">Xác nhận đặt hàng ngay</button><a class="ltw-button ltw-button--secondary" href="{{ route('gio-hang') }}">Quay lại giỏ hàng</a></div>
        </form>
    </section>
</main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
