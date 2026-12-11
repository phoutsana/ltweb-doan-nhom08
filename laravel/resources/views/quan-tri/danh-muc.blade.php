@extends('layouts.admin')
@section('title','Quản lý danh mục')
@section('content')
<section class="adm-card"><h2>Thêm danh mục</h2>
<form action="{{ route('quan-tri.danh-muc.them') }}" method="post" enctype="multipart/form-data" class="adm-form-grid">@csrf
<label class="adm-field">Tên danh mục<input class="adm-input" name="ten" maxlength="100" required></label>
<label class="adm-field">Slug (tự tạo nếu trống)<input class="adm-input" name="slug" maxlength="100" pattern="[a-z0-9]+(-[a-z0-9]+)*"></label>
<label class="adm-field">Trạng thái<select class="adm-select" name="trang_thai"><option value="1">Hiển thị</option><option value="0">Ẩn</option></select></label>
<label class="adm-field">Ảnh JPG/PNG/WebP<input class="adm-input" type="file" name="anh" accept="image/jpeg,image/png,image/webp"></label><button class="adm-btn adm-btn--primary">Thêm danh mục</button></form></section>
<section class="adm-card"><h2>Danh sách danh mục</h2><div class="adm-table-wrap table-responsive"><table class="adm-table"><thead><tr><th scope="col">ID / ảnh</th><th scope="col">Thông tin</th><th scope="col">Số SP</th><th scope="col">Xóa</th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>#{{ $row->id }}<br>@if($row->anh)<img class="adm-preview" src="{{ asset($row->anh) }}" alt="{{ $row->ten }}">@endif</td><td><form method="post" action="{{ route('quan-tri.danh-muc.sua',$row->id) }}" enctype="multipart/form-data" class="adm-form-grid">@csrf
<label class="adm-field">Tên<input class="adm-input" name="ten" value="{{ $row->ten }}" maxlength="100" required></label><label class="adm-field">Slug<input class="adm-input" name="slug" value="{{ $row->slug }}" maxlength="100" pattern="[a-z0-9]+(-[a-z0-9]+)*" required></label><label class="adm-field">Trạng thái<select class="adm-select" name="trang_thai"><option value="1" @selected($row->trang_thai==1)>Hiển thị</option><option value="0" @selected($row->trang_thai==0)>Ẩn</option></select></label><label class="adm-field">Đổi ảnh<input class="adm-input" type="file" name="anh" accept="image/jpeg,image/png,image/webp"></label><button class="adm-btn adm-btn--primary">Lưu</button></form></td><td>{{ $row->so_sp }}</td><td>@include('quan-tri.delete',['action'=>route('quan-tri.danh-muc.xoa',$row->id)])</td></tr>@empty<tr><td colspan="4">Chưa có danh mục.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
