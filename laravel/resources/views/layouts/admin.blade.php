<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Quản trị - Fashion Store')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-menu-bt7.css') }}">
    <link rel="stylesheet" href="{{ asset('css/quan-tri-bt7-csp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel-dat-hang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel-admin.css') }}">
    <script src="{{ asset('js/admin-shell.js') }}" defer></script>
    @stack('scripts')
</head>
<body class="adm-body">
@php
    $admin = auth()->user()->vai_tro === 'quan_tri';
    $menu = $admin ? [
        ['quan-tri.tong-quan','Tổng quan','quan-tri.tong-quan'],
        ['quan-tri.san-pham','Quản lý sản phẩm','quan-tri.san-pham*'],
        ['quan-tri.danh-muc','Quản lý danh mục','quan-tri.danh-muc*'],
        ['quan-tri.ton-kho','Biến thể và tồn kho','quan-tri.ton-kho*'],
        ['quan-tri.ma-giam-gia','Mã giảm giá','quan-tri.ma-giam-gia*'],
    ] : [];
    $menu = array_merge($menu,[
        ['quan-tri.don-hang','Quản lý đơn hàng','quan-tri.don-hang*'],
        ['quan-tri.doi-tra','Đổi trả (7 ngày)','quan-tri.doi-tra*'],
        ['quan-tri.doi-soat','Đối soát thanh toán','quan-tri.doi-soat'],
    ],$admin ? [
        ['quan-tri.tai-khoan','Tài khoản và phân quyền','quan-tri.tai-khoan*'],
        ['quan-tri.danh-gia','Quản lý đánh giá','quan-tri.danh-gia*'],
        ['quan-tri.lien-he','Quản lý liên hệ','quan-tri.lien-he*'],
    ] : []);
@endphp
<div class="adm-shell" id="adm-shell">
    <div class="adm-backdrop" id="adm-backdrop"></div>
    <aside class="adm-sidebar" id="adm-sidebar" aria-label="Điều hướng quản trị">
        <div class="adm-brand">
            <a class="adm-brand__link" href="{{ route($admin?'quan-tri.tong-quan':'quan-tri.don-hang') }}"><img class="adm-brand__logo" src="{{ asset('images/logo.png') }}" width="36" height="36" alt=""><span class="adm-brand__text"><strong>Fashion Admin</strong><small>Đề tài LTW04</small></span></a>
            <button type="button" class="adm-collapse-btn" id="adm-collapse-btn" aria-label="Thu gọn thanh bên" aria-expanded="true">⟷</button>
        </div>
        <nav class="adm-nav"><ul class="adm-nav__list" id="adm-nav-list">
            @foreach($menu as [$name,$label,$pattern])<li class="adm-nav__item" data-search-label="{{ mb_strtolower($label) }}"><a href="{{ route($name) }}" class="adm-nav__link {{ request()->routeIs($pattern)?'is-active':'' }}" @if(request()->routeIs($pattern)) aria-current="page" @endif title="{{ $label }}"><span class="adm-nav__dot" aria-hidden="true"></span><span class="adm-nav__label">{{ $label }}</span></a></li>@endforeach
        </ul></nav>
        <div class="adm-sidebar__footer"><a href="{{ route('trang-chu') }}" class="adm-btn adm-btn--ghost adm-btn--block">Xem cửa hàng</a><a href="{{ route('tai-khoan') }}" class="adm-btn adm-btn--ghost adm-btn--block">Tài khoản của tôi</a><form method="post" action="{{ route('dang-xuat') }}" class="adm-logout-form">@csrf<button class="adm-btn adm-btn--danger adm-btn--block">Đăng xuất</button></form></div>
    </aside>
    <div class="adm-main-wrap">
        <header class="adm-topbar"><div class="adm-topbar__left"><button type="button" class="adm-mobile-menu-btn" id="adm-mobile-menu-btn" aria-label="Mở menu" aria-expanded="false">☰</button><h1 class="adm-topbar__title">@yield('title','Quản trị Fashion Store')</h1></div><div class="adm-topbar__right"><span class="adm-current-user">{{ auth()->user()->ho_ten }} · {{ $admin?'Quản trị viên':'Nhân viên' }}</span></div></header>
        <noscript><nav class="adm-card" aria-label="Menu không JavaScript">@foreach($menu as [$name,$label,$pattern])<a class="adm-btn" href="{{ route($name) }}">{{ $label }}</a> @endforeach <a class="adm-btn" href="{{ route('trang-chu') }}">Cửa hàng</a></nav></noscript>
        <main class="adm-content">
            @if(session('thanh_cong'))<div class="adm-alert adm-alert--success" role="status">{{ session('thanh_cong') }}</div>@endif
            @if($errors->any())<div class="adm-alert adm-alert--error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
