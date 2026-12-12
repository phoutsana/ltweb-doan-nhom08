<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Fashion Store - Website bán quần áo trực tuyến với nhiều sản phẩm thời trang dành cho nam và nữ.">
    <title>@yield('title', 'Fashion Store')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-bt7.css') }}?v=menu2">
    <link rel="stylesheet" href="{{ asset('css/admin-menu-bt7.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel-gio-hang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel-dat-hang.css') }}">
    @stack('styles')
    <script src="{{ asset('js/customer-store.js') }}" defer></script>
    <script src="{{ asset('js/laravel-home-menu.js') }}?v=menu2" defer></script>
</head>
<body class="bo-cuc-trang">
    {{-- Catalog links are enabled. Unmigrated features remain disabled. --}}
    <header class="fs-topbar" aria-label="Thanh điều hướng cửa hàng">
        <div class="fs-topbar__inner">
            <a href="{{ route('trang-chu') }}" class="fs-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Fashion Store" class="fs-brand__img" width="34" height="34">
                <span class="fs-brand__text">FASHION STORE</span>
            </a>
            <button type="button" class="nut-menu fs-mobile-menu-btn" aria-expanded="false" aria-controls="menu-chinh">☰ Menu</button>
            <nav class="fs-nav" aria-label="Danh mục điều hướng">
                <ul class="fs-nav__list menu" id="menu-chinh">
                    <li class="fs-nav__item"><a class="fs-nav__link" href="{{ route('trang-chu') }}" @if(request()->routeIs('trang-chu')) aria-current="page" @endif>Trang chủ</a></li>
                    <li class="fs-nav__item"><a class="fs-nav__link" href="{{ route('san-pham') }}" @if(request()->routeIs('san-pham') && empty($danhMucId)) aria-current="page" @endif>Sản phẩm</a></li>
                    <li class="fs-nav__item"><a class="fs-nav__link" href="{{ route('san-pham', ['danh_muc' => 1]) }}" @if(($danhMucId ?? 0) === 1) aria-current="page" @endif>Nam</a></li>
                    <li class="fs-nav__item"><a class="fs-nav__link" href="{{ route('san-pham', ['danh_muc' => 3]) }}" @if(($danhMucId ?? 0) === 3) aria-current="page" @endif>Nữ</a></li>
                    <li class="fs-nav__item"><a class="fs-nav__link" href="{{ route('san-pham', ['danh_muc' => 4]) }}" @if(($danhMucId ?? 0) === 4) aria-current="page" @endif>Phụ kiện</a></li>
                    <li class="fs-nav__item"><a class="fs-nav__link" role="link" aria-disabled="true">Giới thiệu</a></li>
                    <li class="fs-nav__item"><a class="fs-nav__link fs-nav__link--accent" role="link" aria-disabled="true">Liên hệ</a></li>
                </ul>
            </nav>
            <div class="fs-topbar__right">
                <form method="get" action="{{ route('san-pham') }}" class="fs-search-box" role="search">
                    <input type="search" name="q" value="{{ $tuKhoa ?? '' }}" placeholder="Tìm kiếm sản phẩm..." class="fs-search-box__input" aria-label="Tìm kiếm sản phẩm" maxlength="200">
                    <button type="submit" class="fs-search-box__btn" aria-label="Tìm kiếm">🔍</button>
                </form>
                <div class="fs-icon-actions">
                    <div class="fs-user-dropdown" id="fs-user-dropdown">
                        <button type="button" class="fs-icon-btn fs-user-trigger" id="fs-user-trigger" aria-expanded="false" aria-controls="fs-user-menu" aria-label="Tài khoản">👤</button>
                        <div class="fs-user-menu" id="fs-user-menu">
                            @auth
                                <div class="fs-user-menu__header"><strong>{{ auth()->user()->ho_ten }}</strong><span>{{ ['quan_tri' => 'Quản trị viên', 'nhan_vien' => 'Nhân viên xử lý đơn', 'khach_hang' => 'Khách hàng'][auth()->user()->vai_tro] ?? '' }}</span></div>
                                <a class="fs-user-menu__item" href="{{ route('tai-khoan') }}">Tài khoản / Đổi mật khẩu</a>
                                @if(auth()->user()->vai_tro === 'khach_hang')<a class="fs-user-menu__item" href="{{ route('don-hang') }}">Đơn hàng của tôi</a>@endif
                                @if(in_array(auth()->user()->vai_tro, ['nhan_vien','quan_tri'], true))<a class="fs-user-menu__item" href="{{ route(auth()->user()->vai_tro === 'quan_tri' ? 'quan-tri.tong-quan' : 'quan-tri.don-hang') }}">Khu vực quản trị</a>@endif
                                <form method="post" action="{{ route('dang-xuat') }}" class="ltw-menu-logout"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" class="fs-user-menu__item">Đăng xuất</button></form>
                            @else
                                <div class="fs-user-menu__header"><strong>Tài khoản khách</strong><span>Chưa đăng nhập</span></div>
                                <a class="fs-user-menu__item" href="{{ route('login') }}">Đăng nhập</a>
                                <a class="fs-user-menu__item" href="{{ route('dang-ky') }}">Đăng ký tài khoản</a>
                            @endauth
                        </div>
                    </div>
                    <a class="fs-icon-btn fs-cart-btn" title="Giỏ hàng" aria-label="Giỏ hàng" href="{{ route('gio-hang') }}">🛒<span class="so-luong-gio-hang fs-cart-badge">{{ array_sum(session('gio_hang', [])) }}</span></a>
                </div>
            </div>
        </div>
    </header>
    @if (session('thanh_cong'))
        <div class="fs-flash" role="status"><p>{{ session('thanh_cong') }}</p></div>
    @endif
    @if ($errors->any())
        <div class="fs-flash fs-flash--error" role="alert">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    @yield('content')
    @stack('scripts')
</body>
</html>
