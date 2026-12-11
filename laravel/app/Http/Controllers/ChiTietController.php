<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Models\SanPhamBienThe;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChiTietController extends Controller
{
    private function timSanPham(string $id): SanPham
    {
        return SanPham::with('danhMuc')
            ->whereHas('danhMuc', fn ($query) => $query->where('trang_thai', 1))
            ->findOrFail($id);
    }

    private function anhHopLe(?string $path): ?string
    {
        $path = ltrim(str_replace('\\', '/', trim($path ?? '')), '/');
        if (!str_starts_with($path, 'images/') || str_contains($path, '..')
            || str_contains($path, ':') || str_contains($path, "\0") || !is_file(public_path($path))) {
            return null;
        }
        return $path;
    }

    private function duLieuBienThe(SanPham $sp)
    {
        $anhTheoMau = DB::table('anh_san_pham')->where('san_pham_id', $sp->id)
            ->whereNotNull('mau_sac')->orderByDesc('la_anh_chinh')->orderBy('thu_tu')->orderBy('id')->get()
            ->groupBy('mau_sac');
        $anhMacDinh = $this->anhHopLe($sp->anh) ?? 'images/ao-thun-nam.jpg';

        return SanPhamBienThe::query()->where('san_pham_id', $sp->id)
            ->where('trang_thai', 1)->orderBy('id')->get()->map(function (SanPhamBienThe $bt) use ($anhTheoMau, $anhMacDinh) {
                $anhMau = $anhTheoMau->get($bt->mau_sac, collect())
                    ->map(fn ($anh) => $this->anhHopLe($anh->duong_dan_anh))->filter()->first();
                $anh = $anhMau ?? $this->anhHopLe($bt->anh_bien_the) ?? $anhMacDinh;
                return [
                    'id' => (int) $bt->id,
                    'san_pham_id' => (int) $bt->san_pham_id,
                    'ma_sku' => $bt->ma_sku ?: 'BT-'.$bt->id,
                    'mau_sac' => $bt->mau_sac,
                    'kich_thuoc' => $bt->kich_thuoc,
                    'gia' => (int) $bt->gia,
                    'ton_kho' => (int) $bt->ton_kho,
                    'anh' => asset($anh),
                ];
            })->values();
    }

    public function show(Request $request, string $id): View
    {
        $sp = $this->timSanPham($id);
        $bienTheDs = $this->duLieuBienThe($sp);
        $selectedId = $request->query('bien_the_id', '');
        $selected = is_string($selectedId) && ctype_digit($selectedId)
            ? $bienTheDs->first(fn ($bt) => (string) $bt['id'] === $selectedId) : null;
        $selected ??= $bienTheDs->first(fn ($bt) => $bt['ton_kho'] > 0) ?? $bienTheDs->first();
        $anhChinh = asset($this->anhHopLe($sp->anh) ?? 'images/ao-thun-nam.jpg');
        $albumAnh = DB::table('anh_san_pham')->where('san_pham_id', $sp->id)
            ->orderBy('thu_tu')->orderBy('id')->pluck('duong_dan_anh')
            ->map(fn ($path) => $this->anhHopLe($path))->filter()->map(fn ($path) => asset($path));
        $albumAnh = collect([$anhChinh])->merge($albumAnh)->merge($bienTheDs->pluck('anh'))->unique()->values();
        $danhGiaDs = DB::table('danh_gia_san_pham as dg')->join('nguoi_dung as nd', 'nd.id', '=', 'dg.nguoi_dung_id')
            ->where('dg.san_pham_id', $sp->id)->where('dg.trang_thai', 'hien_thi')
            ->orderByDesc('dg.id')->limit(20)->get(['dg.so_sao', 'dg.nhan_xet', 'nd.ho_ten']);
        $diemTrungBinh = round((float) $danhGiaDs->avg('so_sao'), 1);
        $sanPhamLienQuan = SanPham::query()->where('id', '<>', $sp->id)
            ->whereHas('danhMuc', fn ($query) => $query->where('trang_thai', 1))
            ->orderBy('id')->limit(4)->get();
        foreach ($sanPhamLienQuan as $lq) {
            $lq->anh_hien_thi = asset($this->anhHopLe($lq->anh) ?? 'images/ao-thun-nam.jpg');
        }
        // Allow only existing YouTube embed URLs, never arbitrary iframe URLs.
        $video = preg_match('~^https://www\.youtube\.com/embed/[A-Za-z0-9_-]{11}(?:\?[A-Za-z0-9_=&%.-]*)?$~D', (string) $sp->video)
            ? $sp->video : null;
        $mauSac = $bienTheDs->pluck('mau_sac')->unique()->implode(', ');
        $kichThuoc = $bienTheDs->pluck('kich_thuoc')->unique()->implode(', ');
        return view('chi-tiet', compact('sp', 'bienTheDs', 'selected', 'anhChinh', 'albumAnh', 'danhGiaDs', 'diemTrungBinh', 'sanPhamLienQuan', 'video', 'mauSac', 'kichThuoc'));
    }

    public function bienThe(string $id): JsonResponse
    {
        $sp = $this->timSanPham($id);
        return response()->json(['thanh_cong' => true, 'du_lieu' => ['bien_the' => $this->duLieuBienThe($sp)]])
            ->header('Cache-Control', 'no-store');
    }
}
