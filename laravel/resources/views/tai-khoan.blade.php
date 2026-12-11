@extends('layouts.store')
@section('title', 'Tài khoản - Fashion Store')
@section('content')
<main class="noi-dung-chinh ltw-order-page">
    <section class="ltw-order-card ltw-account-card">
        <h2>Tài khoản của tôi</h2>
        <dl class="ltw-info"><dt>Họ tên</dt><dd>{{ $nguoiDung->ho_ten }}</dd><dt>Email</dt><dd>{{ $nguoiDung->email }}</dd><dt>Vai trò</dt><dd>{{ ['quan_tri' => 'Quản trị viên', 'nhan_vien' => 'Nhân viên xử lý đơn', 'khach_hang' => 'Khách hàng'][$nguoiDung->vai_tro] ?? 'Không xác định' }}</dd></dl>
        @if($nguoiDung->vai_tro === 'khach_hang')<p><a class="ltw-button" href="{{ route('don-hang') }}">Đơn hàng của tôi</a></p>@else<p><a class="ltw-button" href="{{ route($nguoiDung->vai_tro === 'quan_tri' ? 'quan-tri.tong-quan' : 'quan-tri.don-hang') }}">Vào khu vực quản trị</a></p>@endif
        <h3>Đổi mật khẩu</h3>
        <form method="post" action="{{ route('doi-mat-khau') }}" class="ltw-form">
            @csrf
            <label for="current_password">Mật khẩu hiện tại</label><input type="password" id="current_password" name="current_password" required maxlength="72" autocomplete="current-password">
            <label for="password">Mật khẩu mới (ít nhất 7 ký tự)</label><input type="password" id="password" name="password" required minlength="7" maxlength="72" autocomplete="new-password">
            <label for="password_confirmation">Xác nhận mật khẩu mới</label><input type="password" id="password_confirmation" name="password_confirmation" required minlength="7" maxlength="72" autocomplete="new-password">
            <button type="submit" class="ltw-button">Đổi mật khẩu</button>
        </form>
        <form method="post" action="{{ route('dang-xuat') }}" class="ltw-actions">@csrf<button class="ltw-button ltw-button--secondary" type="submit">Đăng xuất</button></form>
    </section>
</main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
