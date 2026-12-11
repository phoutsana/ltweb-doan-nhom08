<?php
namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Services\DatHangService;
use App\Services\VnpayService;
use App\Services\XuLyDonHangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuanTriDonHangController extends Controller
{
    public function index(Request $request, VnpayService $vnpay)
    {
        $vnpay->expireDue();
        $states = ['moi','dang_xu_ly','cho_thanh_toan','da_thanh_toan','dang_giao','hoan_tat','da_huy','het_han_giu','da_huy_tt_that_bai'];
        $data = $request->validate(['trang_thai' => 'nullable|in:'.implode(',', $states)]);
        $orders = DonHang::query()->join('nguoi_dung as nd','nd.id','=','don_hang.nguoi_dung_id')->select('don_hang.*','nd.ho_ten as ten_khach')->when($data['trang_thai'] ?? null, fn($q,$s)=>$q->where('don_hang.trang_thai',$s))->orderByDesc('don_hang.id')->paginate(15)->withQueryString();
         $labels = [];
        foreach ($states as $state) $labels[$state] = (new DonHang(['trang_thai'=>$state]))->nhan_trang_thai;
        return view('quan-tri.don-hang',compact('orders','states','labels'));
    }
    public function detail(int $id, VnpayService $vnpay)
    {
        $vnpay->expireOne($id);
        $order = DonHang::findOrFail($id);
        $details = DB::table('chi_tiet_don as ct')->join('san_pham as sp','sp.id','=','ct.san_pham_id')->where('ct.don_hang_id',$id)->select('ct.*','sp.ten')->get();
        $shipping = DB::table('thong_tin_giao_hang')->where('don_hang_id',$id)->first();
        $next = XuLyDonHangService::nextStates($order);
        return view('quan-tri.chi-tiet-don',compact('order','details','shipping','next'));
    }
    public function update(Request $request, int $id, XuLyDonHangService $service, DatHangService $orders)
    {
        $data = $request->validate(['trang_thai' => 'required|in:dang_xu_ly,dang_giao,hoan_tat,da_huy', 'xac_nhan' => 'accepted']);
        $service->updateOrder($id,$data['trang_thai'],$orders);
        return redirect()->route('quan-tri.don-hang.chi-tiet',$id)->with('thanh_cong','Đã cập nhật trạng thái đơn hàng.');
    }
    public function reconcile(VnpayService $vnpay)
    {
        $vnpay->expireDue();
        $payments = DB::table('giao_dich_thanh_toan as gd')->join('don_hang as dh','dh.id','=','gd.don_hang_id')->select('gd.*','dh.ma_don','dh.trang_thai as tt_don','dh.tong_tien as tong_don')->orderByDesc('gd.id')->paginate(15);
        return view('quan-tri.doi-soat',compact('payments'));
    }
    public function returns()
    {
        $returns = DB::table('yeu_cau_doi_tra as yc')->join('nguoi_dung as nd','nd.id','=','yc.nguoi_dung_id')->join('san_pham as sp','sp.id','=','yc.san_pham_id')->leftJoin('san_pham_bien_the as bt','bt.id','=','yc.bien_the_id')->select('yc.*','nd.ho_ten as ten_khach','sp.ten as ten_sp','bt.mau_sac','bt.kich_thuoc')->orderByDesc('yc.id')->paginate(15);
        return view('quan-tri.doi-tra',compact('returns'));
    }
    public function resolveReturn(Request $request, int $id, XuLyDonHangService $service)
    {
        $data = $request->validate(['quyet_dinh' => 'required|in:da_duyet,tu_choi','ghi_chu_admin' => 'required|string|max:1000','da_nhan_hang' => 'sometimes|accepted']);
        $service->resolveReturn($id,$data);
        return redirect()->route('quan-tri.doi-tra')->with('thanh_cong','Đã xử lý yêu cầu đổi trả.');
    }
    public function requestReturn(Request $request, int $id, XuLyDonHangService $service)
    {
        $data = $request->validate(['bien_the_id' => 'required|integer|min:1','so_luong'=>'required|integer|min:1|max:99','loai_yeu_cau'=>'required|in:doi_hang,tra_hang','ly_do'=>'required|string|min:5|max:1000']);
        $service->createReturn((int) $request->user()->id,$id,$data);
        return redirect()->route('don-hang.chi-tiet',$id)->with('thanh_cong','Đã gửi yêu cầu đổi trả.');
    }
}
