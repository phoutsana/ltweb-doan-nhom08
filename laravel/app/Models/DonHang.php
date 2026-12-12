<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DonHang extends Model
{
    protected $table = 'don_hang';
    public $timestamps = false;
    protected $fillable = ['ma_don', 'nguoi_dung_id', 'tong_tien', 'ma_giam_gia', 'so_tien_giam', 'phuong_thuc_tt', 'trang_thai', 'thoi_diem_giu_den', 'ngay_dat', 'ngay_cap_nhat'];
    public function getNhanTrangThaiAttribute(): string
    {
        return match ($this->trang_thai) {
            'moi' => 'Chờ xác nhận', 'dang_xu_ly' => 'Đang xử lý', 'cho_thanh_toan' => 'Chờ thanh toán',
            'da_thanh_toan' => 'Đã thanh toán', 'dang_giao' => 'Đang giao', 'hoan_tat', 'hoan_thanh' => 'Hoàn tất',
            'da_huy' => 'Đã hủy', 'het_han_giu' => 'Hết hạn giữ hàng', 'da_huy_tt_that_bai' => 'Thanh toán thất bại', default => $this->trang_thai,
        };
    }
}
