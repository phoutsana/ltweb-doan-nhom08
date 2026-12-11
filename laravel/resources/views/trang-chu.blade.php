@extends('layouts.store')

@section('title', 'Trang chủ - Fashion Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/index-bt7-csp.css') }}">
@endpush

@section('content')
<main class="noi-dung-chinh fs-container">
    <section class="fs-hero" aria-label="Banner thời trang Fashion Store">
        <div>
            <span class="fs-hero__eyebrow">Fashion Store · Đề tài LTW04</span>
            <h1 class="fs-hero__title">Chào mừng đến với Fashion Store</h1>
            <p class="fs-hero__desc">Fashion Store là website bán quần áo trực tuyến, cung cấp các sản phẩm thời trang với biến thể màu sắc và kích thước (S, M, L, XL, FreeSize) phù hợp nhiều phong cách.</p>
            <div class="fs-hero__actions">
                <a class="fs-btn fs-btn--primary" href="{{ route('san-pham') }}">Xem toàn bộ danh sách sản phẩm</a>
                <a class="fs-btn fs-btn--outline" href="#san-pham-noi-bat">Xem sản phẩm tiêu biểu</a>
            </div>
        </div>
        <figure class="fs-hero__media">
            <img src="{{ asset('images/banner.jpg') }}" alt="Không gian thời trang của Fashion Store" class="fs-hero__img" width="800" height="450">
            <figcaption class="fs-hero__caption">Fashion Store - Thời trang cho phong cách của bạn</figcaption>
        </figure>
    </section>

    <section class="fs-weather-strip" aria-label="Thời tiết Đà Nẵng hiện tại">
        <h2 class="fs-weather-strip__title">Thời tiết Đà Nẵng hiện tại</h2>
        <div class="fs-weather-strip__info">
            <p id="trang-thai-thoi-tiet" aria-live="polite" data-bt7-css="s001">Đang tải dữ liệu thời tiết...</p>
            <p id="nhiet-do" data-bt7-css="s002"></p>
        </div>
    </section>

    <section class="fs-section" aria-label="Danh mục sản phẩm">
        <div class="fs-section__head">
            <h2 class="fs-section__title">Danh mục sản phẩm</h2>
            <a class="fs-section__link" href="{{ route('san-pham') }}">Tất cả sản phẩm</a>
        </div>
        @if ($danhMucs->isEmpty())
            <div class="fs-empty">Hiện chưa có danh mục sản phẩm nào.</div>
        @else
            <div class="fs-cat-grid">
                @foreach ($danhMucs as $dm)
                    <a class="fs-cat-card{{ $dm['an_anh'] ? ' fs-cat-card--no-img' : '' }}" href="{{ route('san-pham', ['danh_muc' => $dm['id']]) }}">
                        @unless ($dm['an_anh'])
                            <img src="{{ asset($dm['anh']) }}" alt="{{ $dm['ten'] }}" class="fs-cat-card__img" loading="lazy">
                        @endunless
                        <span class="fs-cat-card__name">{{ $dm['ten'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    @foreach ([
        ['title' => 'Sản phẩm nổi bật', 'items' => $sanPhamNoiBat, 'class' => '', 'link' => 'Xem tất cả', 'empty' => 'Chưa có sản phẩm nổi bật để hiển thị.'],
        ['title' => 'Sản phẩm mới', 'items' => $sanPhamMoi, 'class' => ' fs-section--cream', 'link' => 'Xem toàn bộ', 'empty' => 'Chưa có sản phẩm mới.'],
        ['title' => 'Sản phẩm bán chạy', 'items' => $sanPhamBanChay, 'class' => '', 'link' => 'Khám phá thêm', 'empty' => 'Chưa có dữ liệu sản phẩm bán chạy.'],
    ] as $nhom)
        <section class="fs-section{{ $nhom['class'] }}" @if($loop->first) id="san-pham-noi-bat" @endif aria-label="{{ $nhom['title'] }}">
            <div class="fs-section__head">
                <h2 class="fs-section__title">{{ $nhom['title'] }}</h2>
                <a class="fs-section__link" href="{{ route('san-pham') }}">{{ $nhom['link'] }}</a>
            </div>
            @if ($nhom['items']->isEmpty())
                <div class="fs-empty">{{ $nhom['empty'] }}</div>
            @else
                <div class="fs-product-grid">
                    @foreach ($nhom['items'] as $sp)
                        <article class="fs-product-card">
                            <a class="fs-product-card__img-wrap" href="{{ route('san-pham.chi-tiet', ['id' => $sp['id']]) }}">
                                <img src="{{ asset($sp['anh']) }}" alt="{{ $sp['ten'] }}" class="fs-product-card__img" loading="lazy">
                            </a>
                            <div class="fs-product-card__body">
                                <span class="fs-product-card__meta">{{ $nhom['title'] === 'Sản phẩm bán chạy' ? 'Đã bán '.$sp['da_ban'] : ($nhom['title'] === 'Sản phẩm mới' ? 'Mới nhất · ' : '').$sp['ten_danh_muc'] }}</span>
                                <h3 class="fs-product-card__title"><a href="{{ route('san-pham.chi-tiet', ['id' => $sp['id']]) }}">{{ $sp['ten'] }}</a></h3>
                                <p class="fs-product-card__price">{{ number_format($sp['gia'], 0, ',', '.') }} đ</p>
                            </div>
                            <div class="fs-product-card__foot">
                                <a class="fs-btn fs-btn--outline" href="{{ route('san-pham.chi-tiet', ['id' => $sp['id']]) }}">Xem chi tiết</a>
                                <button type="button" class="fs-btn fs-btn--primary" disabled>Mua ngay</button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endforeach
</main>
<footer class="fs-footer" aria-label="Thông tin cửa hàng">
    <div class="fs-footer__grid">
        <div>
            <h3 class="fs-footer__heading">Fashion Store</h3>
            <ul class="fs-footer__list">
                <li>Cửa hàng thời trang trực tuyến · Đề tài LTW04</li>
                <li>Địa chỉ: 459 Tôn Đức Thắng, Liên Chiểu, Đà Nẵng</li>
                <li>Email hỗ trợ: support@fashionstore.local</li>
            </ul>
        </div>
        <div>
            <h3 class="fs-footer__heading">Chính sách mua sắm</h3>
            <ul class="fs-footer__list">
                <li><a role="link" aria-disabled="true">Giới thiệu cửa hàng</a></li>
                <li><a role="link" aria-disabled="true">Liên hệ &amp; Hỗ trợ</a></li>
                <li><a role="link" aria-disabled="true">Quản lý đơn hàng &amp; Đổi trả 7 ngày</a></li>
            </ul>
        </div>
        <div>
            <h3 class="fs-footer__heading">Khám phá</h3>
            <ul class="fs-footer__list">
                <li><a href="{{ route('san-pham') }}">Danh sách sản phẩm</a></li>
                <li><a href="{{ route('san-pham', ['danh_muc' => 1]) }}">Thời trang Nam</a></li>
                <li><a href="{{ route('gio-hang') }}">Giỏ hàng của bạn</a></li>
            </ul>
        </div>
    </div>
    <div class="fs-footer__bottom">
        <span>© {{ date('Y') }} Fashion Store - LTW04.</span>
        <span>Thanh toán COD &amp; VNPay Sandbox.</span>
    </div>
</footer>
@endsection

@push('scripts')
    <script src="{{ asset('js/index-bt7-csp.js') }}" defer></script>
@endpush
