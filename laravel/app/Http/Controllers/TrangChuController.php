<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\SanPham;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TrangChuController extends Controller
{
    public function index(): View
    {
        $danhMucs = DanhMuc::query()->where('trang_thai', 1)
            ->orderBy('id')->limit(5)->get();

        $sanPhamNoiBat = SanPham::with('danhMuc')->whereIn('id', [1, 2, 16, 24])
            ->orderBy('id')->limit(4)->get();

        if ($sanPhamNoiBat->isEmpty()) {
            $sanPhamNoiBat = SanPham::with('danhMuc')->orderByDesc('ton_kho')
                ->orderBy('id')->limit(4)->get();
        }

        $sanPhamMoi = SanPham::with('danhMuc')->orderByDesc('id')->limit(4)->get();

        // Count completed orders only; do not count cancelled or unpaid orders.
        $doanhSo = DB::table('chi_tiet_don as ct')
            ->join('don_hang as dh', 'dh.id', '=', 'ct.don_hang_id')
            ->whereIn('dh.trang_thai', ['hoan_tat', 'hoan_thanh'])
            ->groupBy('ct.san_pham_id')
            ->selectRaw('ct.san_pham_id, SUM(ct.so_luong) as da_ban');

        $sanPhamBanChay = SanPham::with('danhMuc')
            ->joinSub($doanhSo, 'ds', 'ds.san_pham_id', '=', 'san_pham.id')
            ->select('san_pham.*', 'ds.da_ban')
            ->orderByDesc('ds.da_ban')->orderBy('san_pham.id')->limit(4)->get();

        $danhMucs = $danhMucs->map(function (DanhMuc $dm): array {
            return [
                'id' => $dm->id,
                'ten' => $dm->ten,
                'anh' => $this->chuanHoaAnh($dm->anh),
                'an_anh' => mb_strtolower(trim($dm->ten), 'UTF-8') === 'bộ sưu tập cũ',
            ];
        });

        return view('trang-chu', [
            'danhMucs' => $danhMucs,
            'sanPhamNoiBat' => $this->duLieuSanPham($sanPhamNoiBat),
            'sanPhamMoi' => $this->duLieuSanPham($sanPhamMoi),
            'sanPhamBanChay' => $this->duLieuSanPham($sanPhamBanChay),
        ]);
    }

    private function duLieuSanPham($danhSach)
    {
        return $danhSach->map(fn (SanPham $sp): array => [
            'id' => $sp->id,
            'ten' => $sp->ten,
            'gia' => (int) $sp->gia,
            'anh' => $this->chuanHoaAnh($sp->anh),
            'ten_danh_muc' => $sp->danhMuc?->ten ?? 'Thời trang',
            'da_ban' => (int) ($sp->da_ban ?? 0),
        ]);
    }

    private function chuanHoaAnh(?string $duongDan): string
    {
        $anh = ltrim(str_replace('\\', '/', trim($duongDan ?? '')), '/');
        if (!str_starts_with($anh, 'images/') || str_contains($anh, '..')
            || str_contains($anh, ':') || str_contains($anh, "\0")) {
            return 'images/ao-thun-nam.jpg';
        }

        return $anh;
    }
}
