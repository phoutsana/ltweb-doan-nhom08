@extends('layouts.admin')
@section('title','Quản lý mã giảm giá')
@section('content')
<section class="adm-card">
    <h2>Tạo mã giảm giá</h2>
    <p class="adm-note">Mỗi đơn áp dụng một mã. Mã có thể dùng nhiều lần đến ngày hết hạn hoặc khi quản trị tắt. Không xóa mã để giữ lịch sử đơn.</p>
    <form method="post" action="{{ route('quan-tri.ma-giam-gia.them') }}" class="adm-form-grid">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <label class="adm-field">Mã (ví dụ FASHION10)<input class="adm-input" name="ma" value="{{ old('ma') }}" maxlength="32" pattern="[A-Za-z0-9_\-]+" required></label>
        <label class="adm-field">Giảm (%)<input class="adm-input" type="number" name="phan_tram" value="{{ old('phan_tram',10) }}" min="1" max="90" required></label>
        <label class="adm-field">Đơn tối thiểu (đ)<input class="adm-input" type="number" name="don_toi_thieu" value="{{ old('don_toi_thieu',0) }}" min="0" max="4294967295" required></label>
        <label class="adm-field">Hạn sử dụng (bỏ trống nếu không giới hạn)<input class="adm-input" type="date" name="het_han" value="{{ old('het_han') }}" min="{{ $today }}"></label>
        <button class="adm-btn adm-btn--primary" type="submit">Tạo mã</button>
    </form>
</section>
<section class="adm-card">
    <h2>Danh sách mã giảm giá</h2>
    <div class="adm-table-wrap table-responsive"><table class="adm-table">
        <thead><tr><th scope="col">Mã</th><th scope="col">Giảm</th><th scope="col">Đơn tối thiểu</th><th scope="col">Hết hạn</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr></thead>
        <tbody>@forelse($coupons as $coupon)
            <tr><td><strong>{{ $coupon->ma }}</strong></td><td>{{ $coupon->phan_tram }}%</td><td>{{ number_format($coupon->don_toi_thieu,0,',','.') }} đ</td><td>{{ $coupon->het_han ?? 'Không giới hạn' }}</td>
                <td>{{ !$coupon->hoat_dong ? 'Đã tắt' : (($coupon->het_han && $coupon->het_han < $today) ? 'Hết hạn' : 'Đang hoạt động') }}</td>
                <td><form method="post" action="{{ route('quan-tri.ma-giam-gia.trang-thai',$coupon->ma) }}">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="hoat_dong" value="{{ $coupon->hoat_dong ? 0 : 1 }}">
                    <button class="adm-btn" type="submit">{{ $coupon->hoat_dong ? 'Tắt mã' : 'Bật mã' }}</button>
                </form></td></tr>
        @empty<tr><td colspan="6">Chưa có mã giảm giá.</td></tr>@endforelse</tbody>
    </table></div>
    {{ $coupons->links() }}
</section>
@endsection
