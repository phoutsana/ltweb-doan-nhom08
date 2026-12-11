@extends('layouts.store')
@section('title', 'Giỏ hàng của bạn - Fashion Store')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/gio-hang.css') }}">
@endpush
@section('content')
<main class="noi-dung-chinh gio-hang-page">
    <section class="gio-hang-section">
        <h2 class="gio-hang-heading">Giỏ hàng của bạn (LTW04)</h2>
        <p class="thong-tin-chinh-sach">Tích chọn các sản phẩm muốn đặt ngay — sản phẩm bỏ tích sẽ giữ lại trong giỏ để mua sau. Đơn thanh toán trực tuyến sẽ giữ hàng biến thể trong <strong>15 phút</strong> khi tạo đơn.</p>
        @if ($boMatHang)<div class="gio-hang-error" role="alert">Một số biến thể không còn được bán đã được xóa khỏi giỏ.</div>@endif
        @if (empty($rows))
            <div class="gio-hang-empty"><p>Bạn chưa chọn sản phẩm nào!</p><a href="{{ route('san-pham') }}" class="nut-bam nut-bam--chinh gio-hang-shop-link">Quay lại mua sắm</a></div>
        @else
            <div class="gio-hang-table-wrap">
                <table class="bang-san-pham gio-hang-table">
                    <thead><tr><th scope="col">Mua</th><th scope="col">Sản phẩm &amp; Biến thể</th><th scope="col">Đơn giá</th><th scope="col">Số lượng</th><th scope="col">Thành tiền</th><th scope="col">Thao tác</th></tr></thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php($bt = $row['bt'])
                            @php($sp = $row['sp'])
                            <tr>
                                <td class="gio-hang-center"><input type="checkbox" name="chon_khoa[]" value="{{ $bt->id }}" form="form-luu-chon" data-cart-selected data-total="{{ $row['thanh_tien'] }}" @checked($row['da_chon']) @disabled(!$row['hop_le']) aria-label="Chọn mua {{ $sp->ten }} {{ $bt->mau_sac }} {{ $bt->kich_thuoc }}"></td>
                                <td class="gio-hang-product-name">
                                    <img class="gio-hang-product-img" src="{{ $row['anh'] }}" alt="{{ $sp->ten }}" width="70" height="70">
                                    <div><a href="{{ route('san-pham.chi-tiet', ['id' => $sp->id, 'bien_the_id' => $bt->id]) }}">{{ $sp->ten }}</a></div>
                                    <div><small>Biến thể: {{ $bt->mau_sac }} / {{ $bt->kich_thuoc }} · SKU: {{ $bt->ma_sku }} · #BT{{ $bt->id }}</small></div>
                                    @if (!$row['hop_le'])<p class="gio-hang-stock-warning">Không đủ tồn kho (còn {{ $bt->ton_kho }}). Vui lòng giảm số lượng hoặc đổi biến thể.</p>@endif
                                    <form method="post" action="{{ route('gio-hang.cap-nhat') }}" class="gio-hang-form-variant" data-cart-row-form>
                                        @csrf
                                        <input type="hidden" name="hanh_dong" value="doi_bien_the">
                                        <input type="hidden" name="bien_the_id" value="{{ $bt->id }}">
                                        <select name="bien_the_moi" aria-label="Chọn màu và cỡ cho {{ $sp->ten }}">
                                            @foreach ($row['options'] as $option)
                                                <option value="{{ $option->id }}" @selected($option->id == $bt->id) @disabled($option->ton_kho <= 0 && $option->id != $bt->id)>{{ $option->mau_sac }} / {{ $option->kich_thuoc }} ({{ number_format($option->gia, 0, ',', '.') }} đ · Còn {{ $option->ton_kho }})</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="gio-hang-btn-update">Đổi màu/cỡ</button>
                                    </form>
                                </td>
                                <td class="gio-hang-unit-price">{{ number_format($bt->gia, 0, ',', '.') }} đ</td>
                                <td class="gio-hang-center">
                                    <form method="post" action="{{ route('gio-hang.cap-nhat') }}" class="gio-hang-form-qty" data-cart-row-form>
                                        @csrf
                                        <input type="hidden" name="hanh_dong" value="cap_nhat">
                                        <input type="hidden" name="bien_the_id" value="{{ $bt->id }}">
                                        <input type="number" name="so_luong" value="{{ $row['so_luong'] }}" min="1" max="{{ max(1, min(99, $bt->ton_kho)) }}" required @disabled($bt->ton_kho <= 0) aria-label="Số lượng {{ $sp->ten }} {{ $bt->kich_thuoc }}">
                                        <button type="submit" class="gio-hang-btn-update" @disabled($bt->ton_kho <= 0)>Cập nhật</button>
                                    </form>
                                </td>
                                <td class="gio-hang-total-price">{{ number_format($row['thanh_tien'], 0, ',', '.') }} đ</td>
                                <td class="gio-hang-center">
                                    <form method="post" action="{{ route('gio-hang.cap-nhat') }}" class="gio-hang-form-delete" data-cart-row-form>
                                        @csrf
                                        <input type="hidden" name="hanh_dong" value="xoa">
                                        <input type="hidden" name="bien_the_id" value="{{ $bt->id }}">
                                        <button type="submit" class="nut-bam nut-bam--phu gio-hang-btn-delete">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr><td colspan="4" class="gio-hang-summary-label">Tổng tiền thanh toán (<span id="cart-selected-count">{{ $soDongDaChon }}</span> sản phẩm đã tích):</td><td colspan="2" id="cart-selected-total" class="gio-hang-summary-value" aria-live="polite">{{ number_format($tongTien, 0, ',', '.') }} đ</td></tr></tfoot>
                </table>
            </div>
            <div class="gio-hang-actions"><div class="gio-hang-actions-right">
                <a href="{{ route('san-pham') }}" class="nut-bam nut-bam--phu gio-hang-btn-shop">Tiếp tục mua sắm</a>
                <form id="form-luu-chon" method="post" action="{{ route('gio-hang.cap-nhat') }}" class="gio-hang-form-checkout">
                    @csrf
                    <input type="hidden" name="hanh_dong" value="luu_chon_mua">
                    <button type="submit" class="nut-bam nut-bam--phu">Lưu lựa chọn mua sau</button>
                </form>
                <button type="submit" form="form-luu-chon" formaction="{{ route('dat-hang.chon') }}" class="nut-bam nut-bam--chinh gio-hang-btn-checkout">Tiến hành đặt hàng</button>
            </div></div>
        @endif
    </section>
</main>
<footer class="chan-trang"><p>© {{ date('Y') }} Fashion Store. All rights reserved.</p></footer>
@endsection
@push('scripts')
<script src="{{ asset('js/laravel-gio-hang.js') }}" defer></script>
@endpush
