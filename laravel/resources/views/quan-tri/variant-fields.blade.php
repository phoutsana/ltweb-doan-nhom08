<label class="adm-field">Màu sắc<input class="adm-input" name="mau_sac" value="{{ $variant->mau_sac ?? '' }}" maxlength="60" required></label>
<label class="adm-field">Kích cỡ<input class="adm-input" name="kich_thuoc" value="{{ $variant->kich_thuoc ?? '' }}" maxlength="40" required></label>
<label class="adm-field">SKU<input class="adm-input" name="ma_sku" value="{{ $variant->ma_sku ?? '' }}" maxlength="60"></label>
<label class="adm-field">Giá (đ)<input class="adm-input" type="number" name="gia" value="{{ $variant->gia ?? '' }}" min="1000" max="1000000000" required></label>
@if(!$variant)<label class="adm-field">Tồn kho<input class="adm-input" type="number" name="ton_kho" value="0" min="0" max="1000000" required></label>@endif
