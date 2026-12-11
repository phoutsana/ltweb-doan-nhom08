@extends('layouts.admin')
@section('title','Tổng quan quản trị')
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.js" defer></script>
<script src="{{ asset('js/laravel-admin-chart.js') }}" defer></script>
@endpush
@section('content')
<section class="adm-card"><h2>Thống kê và báo cáo</h2>
<form method="get" action="{{ route('quan-tri.tong-quan') }}" class="adm-form-grid"><label class="adm-field">Từ ngày<input class="adm-input" type="date" name="tu_ngay" value="{{ $from }}" required></label><label class="adm-field">Đến ngày<input class="adm-input" type="date" name="den_ngay" value="{{ $to }}" required></label><button class="adm-btn adm-btn--primary">Lọc theo khoảng ngày</button></form>
<p class="adm-note">Doanh thu ghi nhận theo ngày hoàn tất đơn; số đơn theo ngày đặt. Tổng sản phẩm và khách hàng là số liệu hiện tại. Doanh thu gộp, chưa trừ các khoản hoàn tiền ngoài hệ thống.</p></section>
<section class="adm-kpi-grid" aria-label="Chỉ số tổng quan">@foreach($stats as $label=>$value)<div class="adm-kpi-card"><span class="adm-kpi-card__label">{{ $label }}</span><p class="adm-kpi-card__value">{{ $value }}</p></div>@endforeach</section>
<section class="adm-card"><h2>Doanh thu đơn hoàn tất theo ngày</h2><div class="adm-chart"><canvas id="adm-revenue-chart" role="img" aria-label="Biểu đồ doanh thu theo ngày" data-series="{{ json_encode($chart, JSON_UNESCAPED_UNICODE) }}"></canvas></div><p id="adm-chart-status" class="adm-note">Số liệu chi tiết nằm trong bảng bên dưới.</p><div class="adm-table-wrap table-responsive"><table class="adm-table"><thead><tr><th scope="col">Ngày</th><th scope="col">Doanh thu (đ)</th><th scope="col">Đơn hoàn tất</th></tr></thead><tbody>@foreach($chart as $r)<tr><td>{{ $r['ngay'] }}</td><td>{{ number_format($r['doanh_thu'],0,',','.') }}</td><td>{{ $r['so_don'] }}</td></tr>@endforeach</tbody></table></div></section>
@endsection
