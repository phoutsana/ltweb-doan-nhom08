@extends('layouts.store')
@section('title', 'Đăng ký - Fashion Store')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/dang-ky-bt7-csp.css') }}">
@endpush
@section('content')
<main class="noi-dung-chinh" data-bt7-dk="dk001">
    <div data-bt7-dk="dk002"><div data-bt7-dk="dk003"></div><h2 data-bt7-dk="dk004">Đăng Ký Tài Khoản</h2></div>
    <form method="post" action="{{ route('dang-ky.gui') }}" data-bt7-dk="dk008">
        @csrf
        <div><label for="ho_ten" data-bt7-dk="dk009">Họ và tên *</label><input type="text" id="ho_ten" name="ho_ten" maxlength="100" value="{{ old('ho_ten') }}" required autocomplete="name" data-bt7-dk="dk010"></div>
        <div><label for="email" data-bt7-dk="dk011">Email *</label><input type="email" id="email" name="email" maxlength="100" value="{{ old('email') }}" required autocomplete="email" data-bt7-dk="dk012"></div>
        <div><label for="password" data-bt7-dk="dk013">Mật khẩu (tối thiểu 7 ký tự) *</label><input type="password" id="password" name="password" required minlength="7" maxlength="72" autocomplete="new-password" data-bt7-dk="dk014"></div>
        <div><label for="password_confirmation" data-bt7-dk="dk013">Xác nhận mật khẩu *</label><input type="password" id="password_confirmation" name="password_confirmation" required minlength="7" maxlength="72" autocomplete="new-password" data-bt7-dk="dk014"></div>
        <button type="submit" class="nut-bam nut-bam--chinh" data-bt7-dk="dk015">Đăng ký</button>
        <p data-bt7-dk="dk016">Đã có tài khoản? <a href="{{ route('login') }}" data-bt7-dk="dk017">Đăng nhập</a></p>
    </form>
</main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
