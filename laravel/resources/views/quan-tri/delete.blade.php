<form method="post" action="{{ $action }}" class="adm-delete">
    @csrf @method('DELETE')
    <label><input type="checkbox" name="xac_nhan" value="1" required> Xác nhận xóa</label>
    <button class="adm-btn adm-btn--danger" type="submit">Xóa</button>
</form>
