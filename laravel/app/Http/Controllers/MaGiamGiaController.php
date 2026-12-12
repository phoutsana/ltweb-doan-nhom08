<?php
namespace App\Http\Controllers;

use App\Services\MaGiamGiaService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaGiamGiaController extends Controller
{
    public function index()
    {
        $coupons = DB::table('ma_giam_gia')->orderByDesc('ngay_tao')->orderBy('ma')->paginate(15);
        $today = now('Asia/Ho_Chi_Minh')->toDateString();
        return view('quan-tri.ma-giam-gia', compact('coupons','today'));
    }

    public function store(Request $request)
    {
        $raw = $request->input('ma');
        if (is_string($raw)) $request->merge(['ma'=>MaGiamGiaService::normalize($raw)]);
        $data = $request->validate([
            'ma' => ['required','string','max:32','regex:/\A[A-Z0-9_-]{1,32}\z/','unique:ma_giam_gia,ma'],
            'phan_tram' => 'required|integer|min:1|max:90',
            'don_toi_thieu' => 'required|integer|min:0|max:4294967295',
            'het_han' => 'nullable|date_format:Y-m-d|after_or_equal:'.now('Asia/Ho_Chi_Minh')->toDateString(),
        ], ['ma.unique'=>'Mã giảm giá này đã tồn tại.', 'ma.regex'=>'Chỉ dùng chữ cái, số, dấu gạch ngang hoặc gạch dưới.']);
        try {
            DB::table('ma_giam_gia')->insert($data + ['hoat_dong'=>1,'ngay_tao'=>now('Asia/Ho_Chi_Minh')]);
        } catch (QueryException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1062) return back()->withErrors(['ma'=>'Mã giảm giá đã tồn tại.'])->withInput();
            throw $e;
        }
        return redirect()->route('quan-tri.ma-giam-gia', [], 303)->with('thanh_cong','Đã tạo mã giảm giá.');
    }

    public function status(Request $request, string $ma)
    {
        $data = $request->validate(['hoat_dong'=>'required|in:0,1']);
        $query = DB::table('ma_giam_gia')->where('ma', MaGiamGiaService::normalize($ma));
        abort_unless($query->exists(),404);
        $query->update(['hoat_dong'=>(int)$data['hoat_dong']]);
        return redirect()->route('quan-tri.ma-giam-gia', [], 303)->with('thanh_cong','Đã cập nhật trạng thái mã.');
    }
}
