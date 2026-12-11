<?php

namespace App\Http\Controllers;

use App\Models\SanPhamBienThe;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class GioHangController extends Controller
{
    private function bienTheQuery()
    {
        return SanPhamBienThe::query()->where('trang_thai', 1)
            ->whereHas('sanPham.danhMuc', fn ($q) => $q->where('trang_thai', 1));
    }

    private function gio(Request $request): array
    {
        return $request->session()->get('gio_hang', []);
    }

    private function chon(Request $request, array $gio): array
    {
        $ids = $request->session()->get('gio_hang_chon', array_keys($gio));
        return array_values(array_intersect(array_keys($gio), array_map('intval', $ids)));
    }

    private function luu(Request $request, array $gio, array $chon): void
    {
        $request->session()->put('gio_hang', $gio);
        $request->session()->put('gio_hang_chon', array_values(array_intersect(array_keys($gio), $chon)));
    }

    private function anhHopLe(?string $path): ?string
    {
        $path = ltrim(str_replace('\\', '/', trim($path ?? '')), '/');
        return str_starts_with($path, 'images/') && !str_contains($path, '..')
            && !str_contains($path, ':') && !str_contains($path, "\0") && is_file(public_path($path))
            ? $path : null;
    }

    public function index(Request $request): View
    {
        $gio = $this->gio($request);
        $chon = $this->chon($request, $gio);
        $bienThe = $this->bienTheQuery()->with('sanPham')->whereIn('id', array_keys($gio))->get()->keyBy('id');
        $spIds = $bienThe->pluck('san_pham_id')->unique();
        $options = $this->bienTheQuery()->whereIn('san_pham_id', $spIds)->orderBy('id')->get()->groupBy('san_pham_id');
        $images = DB::table('anh_san_pham')->whereIn('san_pham_id', $spIds)->whereNotNull('mau_sac')
            ->orderByDesc('la_anh_chinh')->orderBy('thu_tu')->orderBy('id')->get()->groupBy('san_pham_id');
        $rows = [];
        $tongTien = 0;
        $soDongDaChon = 0;
        $boMatHang = false;
        foreach ($gio as $id => $soLuong) {
            $bt = $bienThe->get($id);
            if (!$bt) {
                unset($gio[$id]);
                $boMatHang = true;
                continue;
            }
            $sp = $bt->sanPham;
            $anhMau = $images->get($sp->id, collect())->where('mau_sac', $bt->mau_sac)
                ->map(fn ($a) => $this->anhHopLe($a->duong_dan_anh))->filter()->first();
            $anh = $anhMau ?? $this->anhHopLe($bt->anh_bien_the) ?? $this->anhHopLe($sp->anh) ?? 'images/ao-thun-nam.jpg';
            $hopLe = (int) $soLuong <= min(99, (int) $bt->ton_kho);
            $daChon = in_array((int) $id, $chon, true) && $hopLe;
            if (!$hopLe) $chon = array_values(array_diff($chon, [(int) $id]));
            $thanhTien = (int) $bt->gia * (int) $soLuong;
            $rows[] = ['bt' => $bt, 'sp' => $sp, 'anh' => asset($anh), 'so_luong' => (int) $soLuong,
                'thanh_tien' => $thanhTien, 'da_chon' => $daChon, 'hop_le' => $hopLe,
                'options' => $options->get($sp->id, collect())];
            if ($daChon) {
                $tongTien += $thanhTien;
                $soDongDaChon++;
            }
        }
        $this->luu($request, $gio, $chon);
        return view('gio-hang', compact('rows', 'tongTien', 'soDongDaChon', 'boMatHang'));
    }

    public function them(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'san_pham_id' => 'required|integer|min:1',
            'bien_the_id' => 'required|integer|min:1',
            'so_luong' => 'required|integer|min:1|max:99',
        ]);
        $id = (int) $data['bien_the_id'];
        $bt = $this->bienTheQuery()->where('san_pham_id', $data['san_pham_id'])->find($id);
        if (!$bt) return back()->withErrors(['gio_hang' => 'Biến thể không tồn tại hoặc đã ngừng bán.']);
        $gio = $this->gio($request);
        $chon = $this->chon($request, $gio);
        $qty = ($gio[$id] ?? 0) + (int) $data['so_luong'];
        if ($qty > min(99, (int) $bt->ton_kho)) {
            return back()->withErrors(['gio_hang' => 'Số lượng vượt quá tồn kho của biến thể hoặc giới hạn 99 sản phẩm.']);
        }
        if (!isset($gio[$id]) && count($gio) >= 200) return back()->withErrors(['gio_hang' => 'Giỏ hàng đã đạt giới hạn 200 biến thể.']);
        $gio[$id] = $qty;
        $chon[] = $id;
        $this->luu($request, $gio, $chon);
        return redirect()->route('gio-hang')->with('thanh_cong', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function capNhat(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hanh_dong' => 'required|in:cap_nhat,doi_bien_the,xoa,luu_chon_mua',
            'bien_the_id' => 'required_unless:hanh_dong,luu_chon_mua|nullable|integer|min:1',
            'bien_the_moi' => 'required_if:hanh_dong,doi_bien_the|nullable|integer|min:1',
            'so_luong' => 'required_if:hanh_dong,cap_nhat|nullable|integer|min:1|max:99',
            'chon_khoa' => 'sometimes|array|max:200',
            'chon_khoa.*' => 'integer|min:1|distinct',
            'gui_lua_chon' => 'sometimes|in:1',
        ]);
        $gio = $this->gio($request);
        $chon = $this->chon($request, $gio);
        $action = $data['hanh_dong'];
        if ($action === 'luu_chon_mua' || isset($data['gui_lua_chon'])) {
            $requested = array_map('intval', $data['chon_khoa'] ?? []);
            $chon = array_values(array_intersect(array_keys($gio), $requested));
        }
        if ($action === 'luu_chon_mua') {
            $this->luu($request, $gio, $chon);
            return redirect()->route('gio-hang')->with('thanh_cong', 'Đã lưu lựa chọn mua hàng.');
        }
        $id = (int) $data['bien_the_id'];
        if (!isset($gio[$id])) return redirect()->route('gio-hang')->withErrors(['gio_hang' => 'Không tìm thấy mặt hàng trong giỏ.']);
        if ($action === 'xoa') {
            unset($gio[$id]);
        } else {
            $bt = $this->bienTheQuery()->find($id);
            if (!$bt) return redirect()->route('gio-hang')->withErrors(['gio_hang' => 'Biến thể không còn được bán.']);
            if ($action === 'cap_nhat') {
                $qty = (int) $data['so_luong'];
                if ($qty > min(99, (int) $bt->ton_kho)) return redirect()->route('gio-hang')->withErrors(['gio_hang' => 'Số lượng vượt quá tồn kho.']);
                $gio[$id] = $qty;
            } else {
                $newId = (int) $data['bien_the_moi'];
                $new = $this->bienTheQuery()->where('san_pham_id', $bt->san_pham_id)->find($newId);
                $qty = (int) $gio[$id] + ($newId !== $id ? (int) ($gio[$newId] ?? 0) : 0);
                if (!$new || $qty > min(99, (int) $new->ton_kho)) return redirect()->route('gio-hang')->withErrors(['gio_hang' => 'Biến thể mới không hợp lệ hoặc không đủ tồn kho.']);
                if ($newId !== $id) {
                    unset($gio[$id]);
                    $gio[$newId] = $qty;
                    if (in_array($id, $chon, true)) $chon[] = $newId;
                }
            }
        }
        $this->luu($request, $gio, $chon);
        return redirect()->route('gio-hang')->with('thanh_cong', 'Đã cập nhật giỏ hàng.');
    }
}
