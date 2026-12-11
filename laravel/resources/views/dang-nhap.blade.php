@extends('layouts.store')
@section('title', 'Đăng nhập - Fashion Store')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/dang-nhap-bt7-csp.css') }}">
@endpush
@section('content')
<main class="noi-dung-chinh" data-bt7-dn="dn001">
    <h2 data-bt7-dn="dn002">Đăng Nhập</h2>
    @isset($loiDangNhap)<p data-bt7-dn="dn003" role="alert">{{ $loiDangNhap }}</p>@endisset
    <form method="post" action="{{ route('dang-nhap.gui') }}" data-bt7-dn="dn004">
        @csrf
        <div><label for="email" data-bt7-dn="dn005">Tài khoản (Email) *</label><input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="100" autocomplete="username" data-bt7-dn="dn006"></div>
        <div><label for="password" data-bt7-dn="dn007">Mật khẩu *</label><input type="password" id="password" name="password" required maxlength="72" autocomplete="current-password" data-bt7-dn="dn008"></div>
        <button type="submit" class="nut-bam nut-bam--chinh" data-bt7-dn="dn009">Đăng nhập</button>
        <p data-bt7-dn="dn010" class="bt7-auth-switch">Chưa có tài khoản? <a href="{{ route('dang-ky') }}" data-bt7-dn="dn011">Đăng ký ngay</a></p>
    </form>
</main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
