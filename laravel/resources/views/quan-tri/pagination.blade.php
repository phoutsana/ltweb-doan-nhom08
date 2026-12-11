<nav class="adm-actions" aria-label="Phân trang">
@if($rows->previousPageUrl())<a class="adm-btn" href="{{ $rows->previousPageUrl() }}">Trang trước</a>@endif
<span>Trang {{ $rows->currentPage() }} / {{ $rows->lastPage() }} · {{ $rows->total() }} bản ghi</span>
@if($rows->nextPageUrl())<a class="adm-btn" href="{{ $rows->nextPageUrl() }}">Trang sau</a>@endif
</nav>
