@extends('layouts.store')

@section('title', 'Danh sách sản phẩm - Fashion Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/danh-sach-bt7-csp.css') }}">
@endpush

@section('content')
<main class="noi-dung-chinh" data-bt7-ds="ds001">
    <h1>Danh sách sản phẩm</h1>
    <form method="get" action="{{ route('san-pham') }}" class="khoi-noi-dung bo-loc-san-pham" data-bt7-ds="ds002">
        <div data-bt7-ds="ds003">
            <label for="tim-kiem" data-bt7-ds="ds004">Tìm kiếm</label>
            <input type="text" id="tim-kiem" name="q" value="{{ $tuKhoa }}" maxlength="200" placeholder="Tên sản phẩm..." data-bt7-ds="ds005">
        </div>
        <div data-bt7-ds="ds006">
            <label for="loc-danh-muc" data-bt7-ds="ds007">Danh mục</label>
            <select id="loc-danh-muc" name="danh_muc" data-bt7-ds="ds008">
                <option value="">Tất cả</option>
                @foreach ($danhMucList as $dm)
                    <option value="{{ $dm->id }}" @selected($danhMucId === (int) $dm->id)>{{ $dm->ten }}</option>
                @endforeach
            </select>
        </div>
        <div data-bt7-ds="ds009">
            <label for="gia-toi-da" data-bt7-ds="ds010">Giá tối đa (VNĐ)</label>
            <input type="number" id="gia-toi-da" name="gia_toi_da" min="1" step="1" value="{{ $giaToiDa > 0 ? $giaToiDa : '' }}" placeholder="VD: 500000" data-bt7-ds="ds011">
        </div>
        <div data-bt7-ds="ds012">
            <label for="sap-xep" data-bt7-ds="ds013">Sắp xếp</label>
            <select id="sap-xep" name="sx" data-bt7-ds="ds014">
                <option value="">Mặc định</option>
                <option value="gia-tang" @selected($sapXep === 'gia-tang')>Giá tăng dần</option>
                <option value="gia-giam" @selected($sapXep === 'gia-giam')>Giá giảm dần</option>
                <option value="ten-az" @selected($sapXep === 'ten-az')>Tên A-Z</option>
            </select>
        </div>
        <button type="submit" data-bt7-ds="ds015">Lọc</button>
    </form>
    <section id="than-bang-san-pham" aria-label="Danh sách sản phẩm">
        @if ($danhSach->isEmpty())
            <div data-bt7-ds="ds016">
                <p data-bt7-ds="ds017">Không có sản phẩm nào phù hợp với tìm kiếm của bạn.</p>
                <a href="{{ route('san-pham') }}" data-bt7-ds="ds018">Xem tất cả sản phẩm</a>
            </div>
        @else
            <div class="ds-grid-modern" data-bt7-ds="ds019">
                @foreach ($danhSach as $sp)
                    <article class="ds-card-modern" data-bt7-ds="ds020">
                        <button type="button" class="ds-fav-btn" aria-label="Yêu thích (chưa chuyển đổi)" data-bt7-ds="ds021" disabled>♡</button>
                        <div class="ds-thumb-modern" data-bt7-ds="ds022">
                            <img src="{{ asset($sp->anh_hien_thi) }}" alt="{{ $sp->ten }}" loading="lazy" data-bt7-ds="ds023">
                        </div>
                        <div class="ds-body-modern" data-bt7-ds="ds024">
                            <h2 class="ds-title-modern" data-bt7-ds="ds025">{{ $sp->ten }}</h2>
                            <p class="ds-price-modern" data-bt7-ds="ds026">{{ number_format((int) $sp->gia, 0, ',', '.') }} đ</p>
                            <div class="ds-card-actions">
                                <a href="{{ route('san-pham.chi-tiet', ['id' => $sp->id]) }}" class="ds-btn-detail" data-bt7-ds="ds027">Xem chi tiết</a>
                                <div class="ds-buy-form"><button type="button" class="ds-btn-buy-now" disabled>Mua ngay</button></div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            @if ($danhSach->hasPages())
                <nav class="ds-pagination-modern" data-bt7-ds="ds028" aria-label="Phân trang sản phẩm">
                    @for ($i = 1; $i <= $danhSach->lastPage(); $i++)
                        <a href="{{ $danhSach->url($i) }}" class="{{ $i === $danhSach->currentPage() ? 'bt7-page-active' : 'bt7-page-inactive' }}" data-bt7-ds="ds029" @if($i === $danhSach->currentPage()) aria-current="page" @endif>{{ $i }}</a>
                    @endfor
                </nav>
            @endif
        @endif
    </section>
</main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
