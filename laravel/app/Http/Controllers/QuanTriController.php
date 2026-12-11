<?php
namespace App\Http\Controllers;

use App\Services\QuanTriSanPhamService as Catalog;
use App\Services\VnpayService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class QuanTriController extends Controller
{
    private function save(callable $action, string $route, string $message, array $params = [])
    {
        try { $action(); }
        catch (QueryException $e) {
            $code = (int)($e->errorInfo[1] ?? 0);
            if ($code === 1062) return back()->withErrors(['quan_tri'=>'Dữ liệu trùng khóa (1062). Kiểm tra slug, email hoặc cặp màu × cỡ.'])->withInput(request()->except(['password','mat_khau']));
            if ($code === 1451) return back()->withErrors(['quan_tri'=>'Không thể xóa: dữ liệu đang được tham chiếu (1451).']);
            throw $e;
        }
        return redirect()->route($route,$params,303)->with('thanh_cong',$message);
    }

    public function dashboard(Request $request, VnpayService $vnpay)
    {
        $vnpay->expireDue();
        $data = $request->validate(['tu_ngay'=>'nullable|date_format:Y-m-d','den_ngay'=>'nullable|date_format:Y-m-d']);
        $today = now('Asia/Ho_Chi_Minh')->startOfDay();
        $from = Carbon::parse($data['tu_ngay'] ?? $today->copy()->subDays(6)->toDateString(),'Asia/Ho_Chi_Minh')->startOfDay();
        $to = Carbon::parse($data['den_ngay'] ?? $today->toDateString(),'Asia/Ho_Chi_Minh')->startOfDay();
        if ($from->gt($to) || $from->diffInDays($to)>365) throw \Illuminate\Validation\ValidationException::withMessages(['tu_ngay'=>'Khoảng ngày không hợp lệ (tối đa 366 ngày).']);
        // Revenue means completed orders, recorded on completion date (not pending orders).
        $base = DB::table('don_hang')->where('ngay_dat','>=',$from)->where('ngay_dat','<',$to->copy()->addDay());
        $paid = DB::table('don_hang')->where('trang_thai','hoan_tat')->where('ngay_cap_nhat','>=',$from)->where('ngay_cap_nhat','<',$to->copy()->addDay());
        $stats = ['Doanh thu đơn hoàn tất'=>number_format((float)(clone $paid)->sum('tong_tien'),0,',','.').' đ','Số đơn đặt trong kỳ'=>(clone $base)->count(),'Đơn mới / chờ thanh toán'=>(clone $base)->whereIn('trang_thai',['moi','cho_thanh_toan'])->count(),'Tổng sản phẩm'=>DB::table('san_pham')->count(),'Tổng khách hàng'=>DB::table('nguoi_dung')->where('vai_tro','khach_hang')->count()];
        $group = (clone $paid)->selectRaw('DATE(ngay_cap_nhat) AS ngay, SUM(tong_tien) AS doanh_thu, COUNT(*) AS so_don')->groupByRaw('DATE(ngay_cap_nhat)')->orderBy('ngay')->get()->keyBy('ngay');
        $chart = [];
        for ($day=$from->copy();$day->lte($to);$day->addDay()) {
            $key=$day->toDateString(); $row=$group->get($key);
            $chart[]=['ngay'=>$key,'doanh_thu'=>(int)($row->doanh_thu ?? 0),'so_don'=>(int)($row->so_don ?? 0)];
        }
        $from=$from->toDateString();$to=$to->toDateString();
        return view('quan-tri.tong-quan',compact('stats','chart','from','to'));
    }

    public function categories()
    {
        $rows=DB::table('danh_muc as dm')->select('dm.*')->selectSub(DB::table('san_pham')->selectRaw('COUNT(*)')->whereColumn('danh_muc_id','dm.id'),'so_sp')->orderBy('dm.id')->get();
        return view('quan-tri.danh-muc',compact('rows'));
    }
    public function saveCategory(Request $request,Catalog $catalog, ?int $id=null)
    {
        if ($id!==null) abort_unless(DB::table('danh_muc')->where('id',$id)->exists(),404);
        $data=$request->validate(['ten'=>'required|string|max:100','slug'=>'nullable|string|max:100|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/','trang_thai'=>'required|in:0,1','anh'=>$catalog->imageRules()]);
        $slug=$data['slug'] ?? Str::slug($data['ten']);
        if ($slug==='') $catalog->fail('Tên không tạo được slug. Vui lòng nhập slug.');
        $row=['ten'=>$data['ten'],'slug'=>$slug,'trang_thai'=>(int)$data['trang_thai']];
        if ($path=$catalog->upload($request,'anh')) $row['anh']=$path;
        return $this->save(function () use ($id,$row) { if ($id===null) DB::table('danh_muc')->insert($row); else DB::table('danh_muc')->where('id',$id)->update($row); },'quan-tri.danh-muc','Đã lưu danh mục.');
    }
    public function deleteCategory(Request $request,int $id)
    {
        $request->validate(['xac_nhan'=>'accepted']);
        return $this->save(function () use ($id) {abort_unless(DB::table('danh_muc')->where('id',$id)->delete(),404);},'quan-tri.danh-muc','Đã xóa danh mục.');
    }

    public function products(Request $request)
    {
        $data=$request->validate(['q'=>'nullable|string|max:150','danh_muc_id'=>'nullable|integer|min:1']);
        $rows=DB::table('san_pham as sp')->join('danh_muc as dm','dm.id','=','sp.danh_muc_id')->select('sp.*','dm.ten as ten_dm')
            ->when($data['q']??null,fn($q,$s)=>$q->where('sp.ten','like','%'.$s.'%'))
            ->when($data['danh_muc_id']??null,fn($q,$id)=>$q->where('sp.danh_muc_id',$id))->orderByDesc('sp.id')->paginate(15)->withQueryString();
        $categories=DB::table('danh_muc')->orderBy('ten')->get();
        return view('quan-tri.san-pham',compact('rows','categories'));
    }
    public function productForm(?int $id=null)
    {
        $product=$id===null?null:DB::table('san_pham')->where('id',$id)->first();
        if ($id!==null) abort_unless($product,404);
        $categories=DB::table('danh_muc')->orderBy('ten')->get();
        $variants=$id===null?collect():DB::table('san_pham_bien_the')->where('san_pham_id',$id)->orderBy('id')->get();
        return view('quan-tri.san-pham-form',compact('product','categories','variants'));
    }
    public function saveProduct(Request $request,Catalog $catalog,?int $id=null)
    {
        $rules=['ten'=>'required|string|max:200','danh_muc_id'=>'required|integer|exists:danh_muc,id','mo_ta'=>'nullable|string|max:10000','anh'=>$catalog->imageRules()];
        if ($id===null) $rules += ['mau_sac'=>'required|string|max:60','kich_thuoc'=>'required|string|max:40','ma_sku'=>'nullable|string|max:60','gia'=>'required|integer|min:1000|max:1000000000','ton_kho'=>'required|integer|min:0|max:1000000'];
        $data=$request->validate($rules);
        $path=$catalog->upload($request,'anh');
        $newId=$id;
        try {
            DB::transaction(function () use ($id,$data,$path,$catalog,&$newId) {
                $row=['ten'=>$data['ten'],'danh_muc_id'=>$data['danh_muc_id'],'mo_ta'=>$data['mo_ta']??null];
                if ($path) $row['anh']=$path;
                if ($id===null) {
                    $row+=['gia'=>$data['gia'],'ton_kho'=>0,'mau_sac'=>$data['mau_sac'],'kich_thuoc'=>$data['kich_thuoc']];
                    $newId=DB::table('san_pham')->insertGetId($row);
                    $bt=DB::table('san_pham_bien_the')->insertGetId(['san_pham_id'=>$newId,'mau_sac'=>$data['mau_sac'],'kich_thuoc'=>$data['kich_thuoc'],'ma_sku'=>$data['ma_sku']??null,'gia'=>$data['gia'],'ton_kho'=>$data['ton_kho'],'trang_thai'=>1,'anh_bien_the'=>$path]);
                    if ($path) $catalog->colorImage($newId,$data['mau_sac'],$path);
                    $catalog->logStock($newId,$bt,0,(int)$data['ton_kho'],'Tạo biến thể ban đầu');
                    $catalog->sync($newId);
                } else {
                    $catalog->lockProduct($id);
                    DB::table('san_pham')->where('id',$id)->update($row);
                }
            },3);
        } catch (QueryException $e) {
            if ((int)($e->errorInfo[1]??0)===1062) return back()->withErrors(['quan_tri'=>'Dữ liệu bị trùng (1062).'])->withInput();
            throw $e;
        }
        return redirect()->route('quan-tri.san-pham.sua',$newId,303)->with('thanh_cong','Đã lưu sản phẩm.');
    }
    public function deleteProduct(Request $request,int $id,Catalog $catalog)
    {
        $request->validate(['xac_nhan'=>'accepted']);
        return $this->save(fn()=>DB::transaction(function () use ($id,$catalog) {
            $catalog->lockProduct($id);
            if (DB::table('chi_tiet_don')->where('san_pham_id',$id)->exists() || DB::table('yeu_cau_doi_tra')->where('san_pham_id',$id)->exists()) $catalog->fail('Không thể xóa sản phẩm đã có đơn hàng (ràng buộc dữ liệu). Hãy ẩn các biến thể.');
            DB::table('san_pham')->where('id',$id)->delete();
        },3),'quan-tri.san-pham','Đã xóa sản phẩm.');
    }
    public function variants(Request $request)
    {
        $data=$request->validate(['q'=>'nullable|string|max:150','loc'=>'nullable|in:sap_het,het_hang']);
        $rows=DB::table('san_pham_bien_the as bt')->join('san_pham as sp','sp.id','=','bt.san_pham_id')->select('bt.*','sp.ten as ten_sp')
            ->when($data['q']??null,fn($q,$s)=>$q->where(fn($x)=>$x->where('sp.ten','like','%'.$s.'%')->orWhere('bt.ma_sku','like','%'.$s.'%')))
            ->when(($data['loc']??'')==='sap_het',fn($q)=>$q->whereBetween('bt.ton_kho',[1,5]))
            ->when(($data['loc']??'')==='het_hang',fn($q)=>$q->where('bt.ton_kho',0))->orderBy('bt.san_pham_id')->orderBy('bt.id')->paginate(20)->withQueryString();
        $logs=DB::table('lich_su_kho as l')->join('san_pham as sp','sp.id','=','l.san_pham_id')->select('l.*','sp.ten as ten_sp')->orderByDesc('l.id')->limit(30)->get();
        return view('quan-tri.ton-kho',compact('rows','logs'));
    }
    public function saveVariant(Request $request,int $product,Catalog $catalog,?int $id=null)
    {
        $data=$request->validate(['mau_sac'=>'required|string|max:60','kich_thuoc'=>'required|string|max:40','ma_sku'=>'nullable|string|max:60','gia'=>'required|integer|min:1000|max:1000000000','trang_thai'=>'required|in:0,1','anh'=>$catalog->imageRules()] + ($id===null?['ton_kho'=>'required|integer|min:0|max:1000000']:[]));
        $path=$catalog->upload($request,'anh');
        return $this->save(fn()=>DB::transaction(function () use ($product,$id,$data,$path,$catalog) {
            $p=$catalog->lockProduct($product);
            $row=collect($data)->only(['mau_sac','kich_thuoc','ma_sku','gia','trang_thai'])->all();
            $row['ma_sku']=$data['ma_sku']??null;
            if ($id===null) {
                $existingImage=DB::table('anh_san_pham')->where('san_pham_id',$product)->where('mau_sac',$data['mau_sac'])->orderByDesc('la_anh_chinh')->orderBy('thu_tu')->value('duong_dan_anh');
                $vid=DB::table('san_pham_bien_the')->insertGetId($row+['san_pham_id'=>$product,'ton_kho'=>$data['ton_kho'],'anh_bien_the'=>$path??$existingImage??$p->anh]);
                $catalog->logStock($product,$vid,0,(int)$data['ton_kho'],'Thêm biến thể');
            } else {
                $old=DB::table('san_pham_bien_the')->where('san_pham_id',$product)->where('id',$id)->lockForUpdate()->first();
                abort_unless($old,404);
                if (($old->mau_sac!==$row['mau_sac']||$old->kich_thuoc!==$row['kich_thuoc'])&&$catalog->variantUsed($id)) $catalog->fail('Biến thể đã có đơn hàng: không đổi màu/cỡ. Có thể ẩn và tạo biến thể mới.');
                if ($old->mau_sac!==$row['mau_sac']) {
                    $row['anh_bien_the']=DB::table('anh_san_pham')->where('san_pham_id',$product)->where('mau_sac',$row['mau_sac'])->orderByDesc('la_anh_chinh')->orderBy('thu_tu')->value('duong_dan_anh')??$p->anh;
                }
                DB::table('san_pham_bien_the')->where('id',$id)->update($row);
            }
            if ($path) $catalog->colorImage($product,$data['mau_sac'],$path);
            $catalog->sync($product);
        },3),'quan-tri.san-pham.sua','Đã lưu biến thể.',[$product]);
    }
    public function deleteVariant(Request $request,int $product,int $id,Catalog $catalog)
    {
        $request->validate(['xac_nhan'=>'accepted']);
        return $this->save(fn()=>DB::transaction(function () use ($product,$id,$catalog) {
            $catalog->lockProduct($product);
            $row=DB::table('san_pham_bien_the')->where('san_pham_id',$product)->where('id',$id)->lockForUpdate()->first();
            abort_unless($row,404);
            if ($catalog->variantUsed($id)) $catalog->fail('Biến thể đã có đơn hàng hoặc đổi trả: không thể xóa, hãy ẩn.');
            DB::table('san_pham_bien_the')->where('id',$id)->delete();
            $catalog->sync($product);
        },3),'quan-tri.san-pham.sua','Đã xóa biến thể.',[$product]);
    }
    public function stock(Request $request,int $id,Catalog $catalog)
    {
        $data=$request->validate(['delta'=>'required|integer|between:-1000000,1000000|not_in:0','ghi_chu'=>'required|string|max:255']);
        $catalog->updateStock($id,(int)$data['delta'],$data['ghi_chu']);
        return redirect()->route('quan-tri.ton-kho',[],303)->with('thanh_cong','Đã điều chỉnh tồn kho.');
    }
    public function accounts(Request $request)
    {
        $data=$request->validate(['vai_tro'=>'nullable|in:khach_hang,nhan_vien,quan_tri']);
        $rows=DB::table('nguoi_dung')->select('id','ho_ten','email','vai_tro','trang_thai','ngay_tao')->when($data['vai_tro']??null,fn($q,$v)=>$q->where('vai_tro',$v))->orderBy('id')->paginate(20)->withQueryString();
        return view('quan-tri.tai-khoan',compact('rows'));
    }
    public function saveAccount(Request $request, Catalog $catalog, ?int $id=null)
    {
        $data=$request->validate(['ho_ten'=>'required|string|max:100','email'=>'required|email|max:100','vai_tro'=>'required|in:khach_hang,nhan_vien,quan_tri','trang_thai'=>'required|in:hoat_dong,bi_khoa','password'=>($id===null?'required':'nullable').'|string|min:8|max:72']);
        if (!empty($data['password'])&&strlen($data['password'])>72) $catalog->fail('Mật khẩu quá 72 byte.');
        $row=collect($data)->only(['ho_ten','email','vai_tro','trang_thai'])->all();$row['email']=mb_strtolower($row['email']);
        if (!empty($data['password'])) $row['mat_khau']=Hash::make($data['password']);
        return $this->save(fn()=>DB::transaction(function () use ($id,$row,$request,$catalog) {
            // Lock all administrator rows before changing an administrator account.
            $admins=DB::table('nguoi_dung')->where('vai_tro','quan_tri')->orderBy('id')->lockForUpdate()->get();
            if ($id===null) { DB::table('nguoi_dung')->insert($row); return; }
            $old=DB::table('nguoi_dung')->where('id',$id)->lockForUpdate()->first();abort_unless($old,404);
            if ($id===(int)$request->user()->id && ($row['vai_tro']!=='quan_tri'||$row['trang_thai']!=='hoat_dong')) $catalog->fail('Không tự hạ quyền hoặc khóa tài khoản đang dùng.');
            if ($old->vai_tro==='quan_tri'&&$old->trang_thai==='hoat_dong'&&($row['vai_tro']!=='quan_tri'||$row['trang_thai']!=='hoat_dong')&&$admins->where('trang_thai','hoat_dong')->count()<=1) $catalog->fail('Phải giữ ít nhất một quản trị viên hoạt động.');
            DB::table('nguoi_dung')->where('id',$id)->update($row);
        },3),'quan-tri.tai-khoan','Đã lưu tài khoản.');
    }
    public function deleteAccount(Request $request,int $id,Catalog $catalog)
    {
        $request->validate(['xac_nhan'=>'accepted']);
        return $this->save(fn()=>DB::transaction(function () use ($id,$request,$catalog) {
            $admins=DB::table('nguoi_dung')->where('vai_tro','quan_tri')->orderBy('id')->lockForUpdate()->get();
            $old=DB::table('nguoi_dung')->where('id',$id)->lockForUpdate()->first();abort_unless($old,404);
            if ($id===(int)$request->user()->id) $catalog->fail('Không thể xóa tài khoản đang dùng.');
            if ($old->vai_tro==='quan_tri'&&$old->trang_thai==='hoat_dong'&&$admins->where('trang_thai','hoat_dong')->count()<=1) $catalog->fail('Không thể xóa quản trị viên cuối cùng.');
            DB::table('nguoi_dung')->where('id',$id)->delete();
        },3),'quan-tri.tai-khoan','Đã xóa tài khoản.');
    }
    public function reviews()
    {
        $rows=DB::table('danh_gia_san_pham as dg')->join('san_pham as sp','sp.id','=','dg.san_pham_id')->join('nguoi_dung as nd','nd.id','=','dg.nguoi_dung_id')->select('dg.*','sp.ten as ten_sp','nd.ho_ten')->orderByDesc('dg.id')->paginate(20);
        return view('quan-tri.danh-gia',compact('rows'));
    }
    public function review(Request $request,int $id)
    {
        $data=$request->validate(['trang_thai'=>'required|in:hien_thi,an_vi_pham']);
        DB::table('danh_gia_san_pham')->where('id',$id)->update($data);
        return redirect()->route('quan-tri.danh-gia',[],303)->with('thanh_cong','Đã cập nhật đánh giá.');
    }
    public function deleteReview(Request $request,int $id)
    {
        $request->validate(['xac_nhan'=>'accepted']); DB::table('danh_gia_san_pham')->where('id',$id)->delete();
        return redirect()->route('quan-tri.danh-gia',[],303)->with('thanh_cong','Đã xóa đánh giá.');
    }
    public function contacts()
    {
        $rows=DB::table('lien_he')->orderByDesc('id')->paginate(20);
        return view('quan-tri.lien-he',compact('rows'));
    }
    public function readContact(int $id)
    {
        DB::table('lien_he')->where('id',$id)->update(['da_doc'=>1]);
        return redirect()->route('quan-tri.lien-he',[],303)->with('thanh_cong','Đã đánh dấu đã đọc.');
    }
    public function deleteContact(Request $request,int $id)
    {
        $request->validate(['xac_nhan'=>'accepted']);DB::table('lien_he')->where('id',$id)->delete();
        return redirect()->route('quan-tri.lien-he',[],303)->with('thanh_cong','Đã xóa liên hệ.');
    }
}
