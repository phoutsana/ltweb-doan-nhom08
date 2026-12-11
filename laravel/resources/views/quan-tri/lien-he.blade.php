@extends('layouts.admin')
@section('title','Quản lý liên hệ')
@section('content')
<section class="adm-card"><h2>Liên hệ khách hàng</h2><div class="adm-table-wrap table-responsive"><table class="adm-table"><thead><tr><th scope="col">Người gửi</th><th scope="col">Nội dung</th><th scope="col">Thời gian</th><th scope="col">Thao tác</th></tr></thead><tbody>@forelse($rows as $row)<tr><td>{{ $row->ho_ten }}<br>{{ $row->email }}<br>{{ $row->sdt }}</td><td><strong>{{ $row->chu_de }}</strong><p>{{ $row->noi_dung }}</p></td><td>{{ $row->ngay_gui }}<br>{{ $row->da_doc?'Đã đọc':'Chưa đọc' }}</td><td>@if(!$row->da_doc)<form method="post" action="{{ route('quan-tri.lien-he.doc',$row->id) }}">@csrf<button class="adm-btn">Đánh dấu đã đọc</button></form>@endif @include('quan-tri.delete',['action'=>route('quan-tri.lien-he.xoa',$row->id)])</td></tr>@empty<tr><td colspan="4">Chưa có liên hệ.</td></tr>@endforelse</tbody></table></div>@include('quan-tri.pagination')</section>
@endsection
