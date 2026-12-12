<?php
namespace App\Services;

use App\Models\DonHang;
use App\Models\SanPham;
use App\Models\SanPhamBienThe;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DatHangService
{
    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['dat_hang' => $message]);
    }

    public function selectedRows(array $cart, array $selected): array
    {
        $ids = array_values(array_unique(array_map('intval', $selected)));
        sort($ids, SORT_NUMERIC);
        if (!$ids || count($ids) > 200) $this->fail('Vui lòng chọn sản phẩm muốn mua.');
        $variants = SanPhamBienThe::with('sanPham.danhMuc')->whereIn('id', $ids)->where('trang_thai', 1)->get()->keyBy('id');
        $rows = [];
        foreach ($ids as $id) {
            $bt = $variants->get($id);
            $qty = (int) ($cart[$id] ?? 0);
            if (!$bt || !$bt->sanPham || !$bt->sanPham->danhMuc || !$bt->sanPham->danhMuc->trang_thai || $qty < 1 || $qty > 99 || $qty > $bt->ton_kho) $this->fail('Giỏ hàng có biến thể không hợp lệ hoặc không đủ tồn kho. Vui lòng cập nhật lại.');
            $rows[] = ['bt' => $bt, 'sp' => $bt->sanPham, 'qty' => $qty, 'total' => (int) $bt->gia * $qty];
        }
        return $rows;
    }

    // Lock parent products in stable order before modifying their variants.
    private function lockProducts(array $ids): void
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        sort($ids, SORT_NUMERIC);
        $products = SanPham::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get();
        if ($products->count() !== count($ids)) $this->fail('Sản phẩm không còn tồn tại.');
    }

    private function syncStock(int $productId): void
    {
        $total = SanPhamBienThe::where('san_pham_id', $productId)->where('trang_thai', 1)->orderBy('id')->lockForUpdate()->get(['ton_kho'])->sum('ton_kho');
        SanPham::whereKey($productId)->update(['ton_kho' => $total]);
    }

    private function stockLog(int $product, int $variant, string $kind, int $delta, int $after, string $orderCode): void
    {
        DB::table('lich_su_kho')->insert(['san_pham_id' => $product, 'bien_the_id' => $variant, 'loai_giao_dich' => $kind,
            'so_luong_thay_doi' => $delta, 'ton_kho_sau' => $after, 'ghi_chu' => 'Đơn '.$orderCode, 'ngay_tao' => now('Asia/Ho_Chi_Minh')]);
    }

    public function createCod(int $userId, string $code, array $cart, array $selected, array $shipping, array $expected, string $method = 'cod'): DonHang
    {
        if (!in_array($method, ['cod', 'vnpay_sandbox'], true)) $this->fail('Phương thức thanh toán không hợp lệ.');
        return DB::transaction(function () use ($userId, $code, $cart, $selected, $shipping, $expected, $method) {
            $prior = DonHang::where('ma_don', $code)->where('nguoi_dung_id', $userId)->first();
            if ($prior) return $prior;
            $rows = $this->selectedRows($cart, $selected);
            $productIds = array_map(fn ($row) => (int) $row['sp']->id, $rows);
            $this->lockProducts($productIds);
            foreach (array_unique($productIds) as $productId) {
                $product = SanPham::whereKey($productId)->lockForUpdate()->first();
                $category = DB::table('danh_muc')->where('id', $product->danh_muc_id)->sharedLock()->first();
                if (!$category || (int) $category->trang_thai !== 1) $this->fail('Sản phẩm đã ngừng bán.');
            }
            $items = [];
            $total = 0;
            foreach ($rows as $row) {
                $id = (int) $row['bt']->id;
                $qty = $row['qty'];
                $bt = SanPhamBienThe::whereKey($id)->lockForUpdate()->first();
                if (!$bt || $bt->trang_thai != 1 || $bt->san_pham_id != $row['sp']->id || $bt->ton_kho < $qty) $this->fail('Không đủ tồn kho. Vui lòng kiểm tra lại giỏ hàng.');
                if (!isset($expected[$id]) || $expected[$id]['qty'] !== $qty || $expected[$id]['price'] !== (int) $bt->gia) $this->fail('Giá hoặc số lượng đã thay đổi. Vui lòng kiểm tra và xác nhận lại.');
                $items[] = [$bt, $qty]; $total += (int) $bt->gia * $qty;
            }
            if ($total < 1 || $total > 4294967295) $this->fail('Tổng tiền đơn hàng không hợp lệ.');
            // Compute once more from the locked variant prices and coupon row.
            $couponCode = MaGiamGiaService::normalize($shipping['ma_giam_gia'] ?? '');
            $discount = app(MaGiamGiaService::class)->quote($couponCode, $total, true);
            if ($discount !== (int)($shipping['giam_gia_du_kien'] ?? 0)) {
                $this->fail('Mức giảm giá đã thay đổi. Vui lòng kiểm tra lại tổng tiền.');
            }
            $total -= $discount;
            $now = now('Asia/Ho_Chi_Minh');
            $online = $method === 'vnpay_sandbox';
            $order = DonHang::create(['ma_don' => $code, 'nguoi_dung_id' => $userId, 'tong_tien' => $total, 'ma_giam_gia' => $couponCode !== '' ? $couponCode : null, 'so_tien_giam' => $discount, 'phuong_thuc_tt' => $method, 'trang_thai' => $online ? 'cho_thanh_toan' : 'moi', 'thoi_diem_giu_den' => $online ? $now->copy()->addMinutes(15) : null, 'ngay_dat' => $now]);
            if ($online) {
                DB::table('giao_dich_thanh_toan')->insert([
                    'don_hang_id' => $order->id, 'cong_thanh_toan' => 'vnpay_sandbox',
                    'ma_tham_chieu' => 'TXN'.strtoupper(bin2hex(random_bytes(16))),
                    'so_tien' => $total, 'trang_thai' => 'cho_thanh_toan', 'ngay_tao' => $now,
                ]);
            }
            DB::table('thong_tin_giao_hang')->insert(['don_hang_id' => $order->id, 'ho_ten_nhan' => $shipping['ho_ten'], 'sdt_nhan' => $shipping['sdt'], 'dia_chi_nhan' => $shipping['dia_chi'], 'ghi_chu' => $shipping['ghi_chu'] ?? null, 'ngay_tao' => $now]);
            foreach ($items as [$bt, $qty]) {
                $changed = SanPhamBienThe::whereKey($bt->id)->where('trang_thai', 1)->where('ton_kho', '>=', $qty)->decrement('ton_kho', $qty);
                if ($changed !== 1) $this->fail('Tồn kho đã thay đổi. Đơn hàng chưa được tạo.');
                DB::table('chi_tiet_don')->insert(['don_hang_id' => $order->id, 'san_pham_id' => $bt->san_pham_id, 'bien_the_id' => $bt->id, 'mau_sac' => $bt->mau_sac, 'kich_thuoc' => $bt->kich_thuoc, 'so_luong' => $qty, 'don_gia' => $bt->gia]);
                $this->stockLog($bt->san_pham_id, $bt->id, $online ? 'giu_hang' : 'xuat_ban', -$qty, $bt->ton_kho - $qty, $order->ma_don);
            }
            foreach (array_unique($productIds) as $productId) $this->syncStock($productId);
            return $order;
        }, 3);
    }

    public function cancelCod(int $userId, int $orderId): void
    {
        DB::transaction(function () use ($userId, $orderId) {
            $order = DonHang::where('nguoi_dung_id', $userId)->whereKey($orderId)->lockForUpdate()->firstOrFail();
            if ($order->trang_thai === 'da_huy') return;
            if ($order->phuong_thuc_tt !== 'cod' || $order->trang_thai !== 'moi') $this->fail('Đơn hàng không còn được phép hủy.');
            $details = DB::table('chi_tiet_don')->where('don_hang_id', $orderId)->orderBy('bien_the_id')->get();
            $products = $details->pluck('san_pham_id')->unique()->all();
            $this->lockProducts($products);
            $updated = DonHang::whereKey($orderId)->where('trang_thai', 'moi')->update(['trang_thai' => 'da_huy', 'ngay_cap_nhat' => now('Asia/Ho_Chi_Minh')]);
            if ($updated !== 1) $this->fail('Trạng thái đơn đã thay đổi.');
            foreach ($details as $line) {
                $bt = SanPhamBienThe::whereKey($line->bien_the_id)->where('san_pham_id', $line->san_pham_id)->lockForUpdate()->first();
                if (!$bt) $this->fail('Không tìm thấy biến thể để hoàn tồn kho.');
                SanPhamBienThe::whereKey($bt->id)->increment('ton_kho', $line->so_luong);
                $this->stockLog($line->san_pham_id, $line->bien_the_id, 'hoan_kho', $line->so_luong, $bt->ton_kho + $line->so_luong, $order->ma_don);
            }
            foreach ($products as $productId) $this->syncStock($productId);
        }, 3);
    }

    // Called only inside a transaction holding the order row lock.
    // The conditional state change prevents a second stock restoration.
    public function releaseOnlineLocked(DonHang $order, string $status): bool
    {
        if ($order->phuong_thuc_tt !== 'vnpay_sandbox' || $order->trang_thai !== 'cho_thanh_toan') return false;
        if (!in_array($status, ['het_han_giu', 'da_huy_tt_that_bai'], true)) throw new \LogicException('Invalid online cancellation status');
        $details = DB::table('chi_tiet_don')->where('don_hang_id', $order->id)->orderBy('bien_the_id')->get();
        $products = $details->pluck('san_pham_id')->unique()->all();
        $this->lockProducts($products);
        $changed = DonHang::whereKey($order->id)->where('trang_thai', 'cho_thanh_toan')->update([
            'trang_thai' => $status, 'thoi_diem_giu_den' => null, 'ngay_cap_nhat' => now('Asia/Ho_Chi_Minh'),
        ]);
        if ($changed !== 1) return false;
        foreach ($details as $line) {
            $bt = SanPhamBienThe::whereKey($line->bien_the_id)->where('san_pham_id', $line->san_pham_id)->lockForUpdate()->first();
            if (!$bt) $this->fail('Không tìm thấy biến thể để hoàn tồn kho.');
            SanPhamBienThe::whereKey($bt->id)->increment('ton_kho', $line->so_luong);
            $this->stockLog($line->san_pham_id, $line->bien_the_id, 'hoan_kho', (int) $line->so_luong, $bt->ton_kho + $line->so_luong, $order->ma_don);
        }
        foreach ($products as $productId) $this->syncStock($productId);
        return true;
    }

}
