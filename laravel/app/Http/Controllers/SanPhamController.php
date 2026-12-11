<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\SanPham;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SanPhamController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $q = $request->query('q', '');
        $tuKhoa = is_string($q) ? mb_substr(trim($q), 0, 200) : '';
        $danhMucId = $this->soNguyen($request->query('danh_muc', $request->query('dm', '')));
        $giaToiDa = $this->soNguyen($request->query('gia_toi_da', ''));
        $sx = $request->query('sx', '');
        $sapXep = is_string($sx) && in_array($sx, ['gia-tang', 'gia-giam', 'ten-az'], true) ? $sx : '';
        $trang = max(1, $this->soNguyen($request->query('trang', 1)));

        $danhMucList = DanhMuc::query()->where('trang_thai', 1)->orderBy('id')->get();
        $query = SanPham::query()->whereIn('danh_muc_id', $danhMucList->pluck('id'));

        if ($tuKhoa !== '') {
            // unicode_ci ignores accents/case; explicitly normalize Vietnamese d with stroke.
            $keyword = str_replace('đ', 'd', mb_strtolower($tuKhoa, 'UTF-8'));
            $keyword = strtr($keyword, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $query->whereRaw("REPLACE(LOWER(ten), 'đ', 'd') COLLATE utf8mb4_unicode_ci LIKE ? ESCAPE '!'", ['%'.$keyword.'%']);
        }
        if ($danhMucId > 0) {
            $query->where('danh_muc_id', $danhMucId);
        }
        if ($giaToiDa > 0) {
            $query->where('gia', '<=', $giaToiDa);
        }
        match ($sapXep) {
            'gia-tang' => $query->orderBy('gia'),
            'gia-giam' => $query->orderByDesc('gia'),
            'ten-az' => $query->orderBy('ten'),
            default => $query->orderByDesc('id'),
        };
        $query->orderByDesc('id');

        // Preserve the original page size and filter parameter names.
        $filters = array_filter([
            'q' => $tuKhoa, 'danh_muc' => $danhMucId,
            'gia_toi_da' => $giaToiDa, 'sx' => $sapXep,
        ], static fn ($value) => $value !== '' && $value !== 0);
        // Count first so an extremely large page number cannot generate an invalid offset.
        $lastPage = max(1, (int) ceil((clone $query)->count() / 7));
        if ($trang > $lastPage) {
            return redirect()->route('san-pham', array_merge($filters, ['trang' => $lastPage]));
        }
        $danhSach = $query->paginate(7, ['*'], 'trang', $trang)->appends($filters);
        foreach ($danhSach as $sp) {
            $anh = ltrim(str_replace('\\', '/', trim((string) $sp->anh)), '/');
            $sp->anh_hien_thi = str_starts_with($anh, 'images/') && !str_contains($anh, '..')
                && !str_contains($anh, ':') && !str_contains($anh, "\0") && is_file(public_path($anh))
                ? $anh : 'images/ao-thun-nam.jpg';
        }
        return view('danh-sach', compact('danhMucList', 'danhSach', 'tuKhoa', 'danhMucId', 'giaToiDa', 'sapXep'));
    }

    private function soNguyen(mixed $value): int
    {
        if (!is_string($value) && !is_int($value)) {
            return 0;
        }
        $number = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $number === false ? 0 : $number;
    }
}
