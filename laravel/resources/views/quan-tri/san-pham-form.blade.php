@extends('layouts.admin')
@section('title',$product?'Sửa sản phẩm và biến thể':'Thêm sản phẩm')
@section('content')
<section class="adm-card"><div class="adm-card__header"><h2 class="adm-card__title">{{ $product?'Sửa #'.$product->id.' – '.$product->ten:'Thêm sản phẩm' }}</h2><a class="adm-btn" href="{{ route('quan-tri.san-pham') }}">Quay lại</a></div>
<form method="post" action="{{ $product?route('quan-tri.san-pham.luu',$product->id):route('quan-tri.san-pham.luu-moi') }}" enctype="multipart/form-data" class="adm-form-grid">@csrf
<label class="adm-field">Tên sản phẩm<input class="adm-input" name="ten" value="{{ old('ten',$product->ten??'') }}" maxlength="200" required></label>
<label class="adm-field">Danh mục<select class="adm-select" name="danh_muc_id" required><option value="">Chọn danh mục</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('danh_muc_id',$product->danh_muc_id??null)==$c->id)>{{ $c->ten }}</option>@endforeach</select></label>
<label class="adm-field adm-field--wide">Mô tả<textarea class="adm-input" name="mo_ta" maxlength="10000">{{ old('mo_ta',$product->mo_ta??'') }}</textarea></label>
<label class="adm-field">Ảnh chính JPG/PNG/WebP (tối đa 4 MB)<input class="adm-input" type="file" name="anh" accept="image/jpeg,image/png,image/webp"></label>
@if($product&&$product->anh)<img class="adm-preview" src="{{ asset($product->anh) }}" alt="{{ $product->ten }}">@endif
@if(!$product)<div class="adm-field--wide"><h3>Biến thể đầu tiên</h3><p class="adm-note">Tạo cùng sản phẩm trong một giao dịch. Có thể thêm các màu/cỡ khác sau khi lưu.</p></div>@include('quan-tri.variant-fields',['variant'=>null])@endif
<button class="adm-btn adm-btn--primary">Lưu sản phẩm</button></form>
@if($product)<p class="adm-note">Giá từ và tồn kho của sản phẩm được tổng hợp từ các biến thể đang bán. Đổi tồn kho tại mục Biến thể và tồn kho.</p>@endif</section>
@if($product)
<section class="adm-card"><h2>Thêm biến thể màu × cỡ</h2><form method="post" action="{{ route('quan-tri.bien-the.them',$product->id) }}" enctype="multipart/form-data" class="adm-form-grid">@csrf
@include('quan-tri.variant-fields',['variant'=>null])<label class="adm-field">Trạng thái<select class="adm-select" name="trang_thai"><option value="1">Đang bán</option><option value="0">Ẩn</option></select></label><label class="adm-field">Ảnh theo màu<input class="adm-input" type="file" name="anh" accept="image/jpeg,image/png,image/webp"></label><button class="adm-btn adm-btn--primary">Thêm biến thể</button></form></section>
<section class="adm-card"><h2>Danh sách biến thể</h2><p class="adm-note">Ảnh tải lên áp dụng cho mọi kích cỡ cùng màu. Biến thể đã có đơn chỉ được ẩn, không xóa hoặc đổi màu/cỡ.</p>
@forelse($variants as $variant)<div class="adm-box"><h3>#BT{{ $variant->id }} · {{ $variant->mau_sac }} / {{ $variant->kich_thuoc }} · Kho {{ $variant->ton_kho }}</h3>
@if($variant->anh_bien_the)<img class="adm-preview" src="{{ asset($variant->anh_bien_the) }}" alt="{{ $variant->mau_sac }}">@endif
<form method="post" action="{{ route('quan-tri.bien-the.sua',[$product->id,$variant->id]) }}" enctype="multipart/form-data" class="adm-form-grid">@csrf
@include('quan-tri.variant-fields',['variant'=>$variant])<label class="adm-field">Trạng thái<select class="adm-select" name="trang_thai"><option value="1" @selected($variant->trang_thai==1)>Đang bán</option><option value="0" @selected($variant->trang_thai==0)>Ẩn</option></select></label><label class="adm-field">Đổi ảnh theo màu<input class="adm-input" type="file" name="anh" accept="image/jpeg,image/png,image/webp"></label><button class="adm-btn adm-btn--primary">Lưu biến thể</button></form>
@include('quan-tri.delete',['action'=>route('quan-tri.bien-the.xoa',[$product->id,$variant->id])])</div>@empty<p>Chưa có biến thể.</p>@endforelse</section>
@endif
@endsection
