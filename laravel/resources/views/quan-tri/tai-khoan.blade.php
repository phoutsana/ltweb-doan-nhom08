@extends('layouts.admin')
@section('title','Tài khoản và phân quyền')
@section('content')
<section class="adm-card"><h2>Thêm tài khoản</h2><form method="post" action="{{ route('quan-tri.tai-khoan.them') }}" class="adm-form-grid">@csrf @include('quan-tri.account-fields',['row'=>null])<button class="adm-btn adm-btn--primary">Thêm tài khoản</button></form></section>
<section class="adm-card"><h2>Danh sách tài khoản</h2><form method="get" class="adm-actions"><label>Vai trò <select class="adm-select" name="vai_tro"><option value="">Tất cả</option>@foreach(['khach_hang'=>'Khách hàng','nhan_vien'=>'Nhân viên','quan_tri'=>'Quản trị viên'] as $key=>$label)<option value="{{ $key }}" @selected(request('vai_tro')===$key)>{{ $label }}</option>@endforeach</select></label><button class="adm-btn">Lọc</button></form>
@forelse($rows as $row)<div class="adm-box"><h3>#{{ $row->id }} · {{ $row->ho_ten }}</h3><form method="post" action="{{ route('quan-tri.tai-khoan.sua',$row->id) }}" class="adm-form-grid">@csrf @include('quan-tri.account-fields',['row'=>$row])<button class="adm-btn adm-btn--primary">Lưu</button></form>@if($row->id!=auth()->id())@include('quan-tri.delete',['action'=>route('quan-tri.tai-khoan.xoa',$row->id)])@else<p class="adm-note">Tài khoản đang đăng nhập.</p>@endif</div>@empty<p>Không có tài khoản.</p>@endforelse
@include('quan-tri.pagination')</section>
@endsection
