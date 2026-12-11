<?php
namespace App\Http\Controllers;

use App\Services\QuanTriSanPhamService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SanPhamApiController extends Controller
{
    private function catalog()
    {
        return DB::table('san_pham as sp')->join('danh_muc as dm','dm.id','=','sp.danh_muc_id')->where('dm.trang_thai',1)->select('sp.id','sp.ten','sp.gia','sp.ton_kho','sp.anh','sp.mo_ta','sp.danh_muc_id','dm.ten as danh_muc');
    }
    public function index(Request $request)
    {
        $data=$request->validate(['q'=>'nullable|string|max:150','danh_muc_id'=>'nullable|integer|min:1','per_page'=>'nullable|integer|between:1,50','page'=>'nullable|integer|between:1,100000']);
        $rows=$this->catalog()->when($data['q']??null,fn($q,$s)=>$q->where('sp.ten','like','%'.$s.'%'))->when($data['danh_muc_id']??null,fn($q,$id)=>$q->where('sp.danh_muc_id',$id))->orderBy('sp.id')->paginate((int)($data['per_page']??15))->withQueryString();
        return response()->json($rows);
    }
    public function detail(int $id)
    {
        $product=$this->catalog()->where('sp.id',$id)->first();
        if (!$product) return response()->json(['message'=>'Không tìm thấy sản phẩm.'],404);
        $variants=DB::table('san_pham_bien_the')->where('san_pham_id',$id)->where('trang_thai',1)->orderBy('id')->get(['id','ma_sku','mau_sac','kich_thuoc','gia','ton_kho','anh_bien_the']);
        return response()->json(['data'=>$product,'bien_the'=>$variants]);
    }
    public function stock(Request $request,int $id,QuanTriSanPhamService $catalog)
    {
        // Session-authenticated REST write: no CSRF exemption, no public stock updates.
        if (!$request->user()) return response()->json(['message'=>'Cần đăng nhập.'],401);
        if ($request->user()->vai_tro!=='quan_tri'||$request->user()->trang_thai!=='hoat_dong') return response()->json(['message'=>'Không có quyền điều chỉnh tồn kho.'],403);
        $data=$request->validate(['delta'=>'required|integer|between:-1000000,1000000|not_in:0','ghi_chu'=>'required|string|max:255']);
        $row=$catalog->updateStock($id,(int)$data['delta'],$data['ghi_chu']);
        return response()->json(['message'=>'Đã điều chỉnh tồn kho.','data'=>['id'=>$row->id,'ton_kho'=>(int)$row->ton_kho,'san_pham_id'=>$row->san_pham_id]]);
    }
}
