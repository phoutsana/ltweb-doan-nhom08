@extends('layouts.store')
@section('title', $sp->ten . ' - Fashion Store')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/chi-tiet-bt7-csp.css') }}">
<link rel="stylesheet" href="{{ asset('css/ltw04-size-guide.css') }}">
@endpush
@section('content')
<main class="noi-dung-chinh fs-container ct-page">
    <article class="the-thong-tin khoi-noi-dung ct-shell" data-bt7-ct="ct001">
        <div class="ct-main-grid">
            <figure class="ct-gallery" data-bt7-ct="ct003">
                <div class="ct-main-img-box">
                    <img id="anh-san-pham-chi-tiet" src="{{ $selected['anh'] ?? $anhChinh }}" alt="{{ $sp->ten }}" width="460" height="460" data-bt7-ct="ct004">
                </div>
                @if ($albumAnh->count() > 1)
                    <div class="ct-thumbs">
                        @foreach ($albumAnh as $anh)
                            <a href="{{ $anh }}" class="ct-thumb-link"><img src="{{ $anh }}" alt="{{ $sp->ten }}" width="64" height="64"></a>
                        @endforeach
                    </div>
                @endif
            </figure>
            <div class="ct-summary">
                <header class="ct-summary__head">
                    <span class="ct-badge-mall">Fashion Store</span>
                    <h1 id="ct-ten-san-pham" data-bt7-ct="ct002">{{ $sp->ten }}</h1>
                    <div class="ct-rating-row">
                        @if ($danhGiaDs->isNotEmpty())
                            <span class="ct-rating-score"><strong>{{ $diemTrungBinh }}</strong> ★</span>
                            <span class="ct-rating-sep">|</span>
                            <a href="#khu-vuc-danh-gia" class="ct-rating-count">{{ $danhGiaDs->count() }} đánh giá</a>
                        @else
                            <span class="ct-rating-muted">Chưa có đánh giá</span>
                        @endif
                        <span class="ct-rating-sep">|</span>
                        <span class="ct-stock-inline">Tồn kho: <strong id="ct-ton-kho-hien-tai">{{ ($selected['ton_kho'] ?? 0) > 0 ? $selected['ton_kho'].' sản phẩm' : 'Hết hàng' }}</strong></span>
                    </div>
                </header>
                <div class="ct-price-panel">
                    <span class="ct-price-label">Giá bán</span>
                    <span id="ct-gia-hien-tai" class="ct-price-value" data-bt7-ct="ct022">{{ number_format($selected['gia'] ?? $sp->gia, 0, ',', '.') }} đ</span>
                    <span class="ct-sku-tag">SKU: <strong id="ct-sku-hien-tai">{{ $selected['ma_sku'] ?? 'Chưa có' }}</strong></span>
                </div>
                <div class="ct-meta-brief">
                    <div><span>Màu hiện tại:</span> <strong id="ct-mau-hien-tai" data-bt7-ct="ct018">{{ $selected['mau_sac'] ?? '—' }}</strong></div>
                    <div><span>Kích cỡ:</span> <strong id="ct-co-hien-tai" data-bt7-ct="ct020">{{ $selected['kich_thuoc'] ?? '—' }}</strong></div>
                </div>
                @if ($selected)
                    <div id="khu-vuc-bien-the" class="ct-variant-box" data-api="{{ route('san-pham.bien-the', ['id' => $sp->id]) }}" data-selected="{{ $selected['id'] }}">
                        <form method="get" action="{{ route('san-pham.chi-tiet', ['id' => $sp->id]) }}" id="ct-chon-bien-the-fallback">
                            <label for="ct-chon-bien-the">Màu sắc / kích cỡ</label>
                            <select name="bien_the_id" id="ct-chon-bien-the">
                                @foreach ($bienTheDs as $bt)
                                    <option value="{{ $bt['id'] }}" @selected($bt['id'] === $selected['id'])>{{ $bt['mau_sac'] }} / {{ $bt['kich_thuoc'] }} — {{ number_format($bt['gia'], 0, ',', '.') }} đ ({{ $bt['ton_kho'] }} còn hàng)</option>
                                @endforeach
                            </select>
                            <button type="submit" class="nut-bam">Chọn</button>
                        </form>
                        <div id="ct-bien-the-dong" hidden>
                            <div class="nhom-chon-bien-the">
                                <div class="ct-variant-row"><span class="ct-variant-label">Màu sắc</span><div id="danh-sach-mau-bien-the" class="nut-chon-nhom"></div></div>
                                <div class="ct-variant-row"><span class="ct-variant-label">Kích cỡ</span><div id="danh-sach-co-bien-the" class="nut-chon-nhom"></div></div>
                            </div>
                        </div>
                        <p id="trang-thai-bien-the" class="trang-thai-bien-the" aria-live="polite">Đang chọn: {{ $selected['mau_sac'] }} / {{ $selected['kich_thuoc'] }} ({{ $selected['ton_kho'] }} sản phẩm có sẵn).</p>
                    </div>
                    @include('partials.ltw04-size-guide')
                @else
                    <p>Chưa có biến thể sản phẩm đang hoạt động.</p>
                @endif
                <div class="fs-ct-actions ct-actions-panel" data-bt7-ct="ct027">
                    <form class="ct-buy-form" data-bt7-ct="ct028" method="post" action="{{ route('gio-hang.them') }}">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="san_pham_id" value="{{ $sp->id }}">
                        <input type="hidden" id="input-bien-the-id" name="bien_the_id" value="{{ $selected['id'] ?? '' }}">
                        <div class="fs-ct-qty-wrap">
                            <label for="so-luong-ct">Số lượng</label>
                            <div class="ct-qty-stepper">
                                <button type="button" id="ct-qty-minus" class="ct-qty-btn" aria-label="Giảm số lượng" disabled>−</button>
                                <input id="so-luong-ct" class="fs-ct-qty-input" type="number" name="so_luong" value="{{ ($selected['ton_kho'] ?? 0) > 0 ? 1 : 0 }}" min="{{ ($selected['ton_kho'] ?? 0) > 0 ? 1 : 0 }}" max="{{ min(99, $selected['ton_kho'] ?? 0) }}" step="1" @disabled(($selected['ton_kho'] ?? 0) === 0)>
                                <button type="button" id="ct-qty-plus" class="ct-qty-btn" aria-label="Tăng số lượng" disabled>+</button>
                            </div>
                        </div>
                        <div class="ct-btn-pair">
                            <button id="nut-them-gio-hang-ct" type="submit" class="ct-btn ct-btn--cart" data-bt7-ct="ct029" @disabled(($selected['ton_kho'] ?? 0) <= 0)>🛒 Thêm vào giỏ hàng</button>
                            <button id="nut-mua-ngay-ct" type="submit" class="ct-btn ct-btn--buy" formaction="{{ route('dat-hang.chon') }}" name="mua_ngay" value="1" @disabled(($selected['ton_kho'] ?? 0) <= 0)>Mua ngay</button>
                        </div>
                    </form>
                    <button type="button" id="nut-yeu-thich-ct" class="ct-btn ct-btn--fav" data-bt7-ct="ct030" disabled>♡ Yêu thích</button>
                    <p>Chức năng yêu thích đang được chuyển sang Laravel.</p>
                </div>
                <div class="ct-perks"><span>✓ Đổi trả trong 7 ngày</span><span>✓ Kiểm tra biến thể &amp; tồn kho</span><span>✓ Hỗ trợ COD &amp; VNPay Sandbox</span></div>
            </div>
        </div>
        @if ($bienTheDs->isNotEmpty())
            <section class="khoi-noi-dung ct-section">
                <h2 class="ct-section__title">Bảng biến thể sản phẩm (Màu sắc × Kích cỡ)</h2>
                <div class="fs-table-wrap"><table class="fs-table">
                    <thead><tr><th scope="col">SKU</th><th scope="col">Màu sắc</th><th scope="col">Kích cỡ</th><th scope="col">Giá</th><th scope="col">Tồn kho</th></tr></thead>
                    <tbody id="ct-bang-bien-the">
                        @foreach ($bienTheDs as $bt)
                            <tr><td>{{ $bt['ma_sku'] }}</td><td>{{ $bt['mau_sac'] }}</td><td>{{ $bt['kich_thuoc'] }}</td><td>{{ number_format($bt['gia'], 0, ',', '.') }} đ</td><td>{{ $bt['ton_kho'] > 0 ? $bt['ton_kho'].' còn hàng' : 'Hết hàng' }}</td></tr>
                        @endforeach
                    </tbody>
                </table></div>
            </section>
        @endif
        <section class="khoi-noi-dung ct-section" data-bt7-ct="ct005"><h2 class="ct-section__title" data-bt7-ct="ct006">Mô tả sản phẩm</h2><p class="ct-desc" data-bt7-ct="ct007">{{ $sp->mo_ta ?: 'Thiết kế thời trang hiện đại từ Fashion Store.' }}</p></section>
        <section class="khoi-noi-dung ct-section" data-bt7-ct="ct008">
            <h2 class="ct-section__title" data-bt7-ct="ct009">Thông số sản phẩm</h2>
            <div class="hop-bang" data-bt7-ct="ct010"><table data-bt7-ct="ct011">
                <thead><tr><th scope="col">Thông tin</th><th scope="col">Chi tiết</th></tr></thead>
                <tbody><tr><td>Danh mục</td><td>{{ $sp->danhMuc?->ten }}</td></tr><tr><td>Màu sắc</td><td>{{ $mauSac ?: $sp->mau_sac }}</td></tr><tr><td>Kích thước</td><td>{{ $kichThuoc ?: $sp->kich_thuoc }}</td></tr><tr><td>Giá tham khảo</td><td class="ct-price-text">{{ number_format($sp->gia, 0, ',', '.') }} đ</td></tr></tbody>
            </table></div>
        </section>
        @if ($video)
            <section class="khoi-noi-dung ct-section" data-bt7-ct="ct023"><h2 class="ct-section__title">Video giới thiệu</h2><div class="khung-video" data-bt7-ct="ct025"><iframe src="{{ $video }}" title="Video giới thiệu sản phẩm" loading="lazy" data-bt7-ct="ct026" allowfullscreen></iframe></div></section>
        @endif
        <section id="khu-vuc-danh-gia" class="khoi-noi-dung ct-section fs-ct-review-box">
            <h2 class="ct-section__title">Đánh giá sản phẩm</h2>
            <p>Chức năng gửi đánh giá sẽ được kết nối khi chuyển tài khoản sang Laravel.</p>
            @if ($danhGiaDs->isEmpty())<p>Chưa có đánh giá nào cho sản phẩm này.</p>@else
                <ul class="fs-ct-review-list">
                    @foreach ($danhGiaDs as $dg)
                        <li class="fs-ct-review-item"><div class="fs-ct-review-item__head"><strong>{{ $dg->ho_ten }}</strong><span>{{ $dg->so_sao }}/5 ★</span></div><p class="fs-ct-review-item__text">{{ $dg->nhan_xet }}</p></li>
                    @endforeach
                </ul>
            @endif
        </section>
        @if ($sanPhamLienQuan->isNotEmpty())
            <section class="khoi-noi-dung ct-section"><h2 class="ct-section__title">Sản phẩm liên quan</h2><div class="fs-product-grid">
                @foreach ($sanPhamLienQuan as $lq)
                    <article class="fs-product-card"><a class="fs-product-card__img-wrap" href="{{ route('san-pham.chi-tiet', ['id' => $lq->id]) }}"><img src="{{ $lq->anh_hien_thi }}" alt="{{ $lq->ten }}" class="fs-product-card__img" loading="lazy"></a><div class="fs-product-card__body"><h3 class="fs-product-card__title"><a href="{{ route('san-pham.chi-tiet', ['id' => $lq->id]) }}">{{ $lq->ten }}</a></h3><p class="fs-product-card__price">{{ number_format($lq->gia, 0, ',', '.') }} đ</p></div><div class="fs-product-card__foot"><a class="fs-btn fs-btn--primary" href="{{ route('san-pham.chi-tiet', ['id' => $lq->id]) }}">Xem chi tiết</a></div></article>
                @endforeach
            </div></section>
        @endif
    </article>
</main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
@push('scripts')
<script src="{{ asset('js/laravel-chi-tiet.js') }}" defer></script>
<script src="{{ asset('js/ltw04-size-guide.js') }}" defer></script>
@endpush
