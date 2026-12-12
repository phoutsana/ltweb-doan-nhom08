<?php
namespace App\Services;

use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaGiamGiaService
{
    public static function normalize(string $code): string
    {
        return strtoupper(trim($code));
    }

    // A coupon is valid through the end of its expiry date in Vietnam.
    // All calculations use integer VND, never floating point or client prices.
    public static function calculate(object $coupon, int $subtotal, string $today): int
    {
        if (!(bool) $coupon->hoat_dong) throw new DomainException('Mã giảm giá đã bị tắt.');
        if ($coupon->het_han !== null && (string) $coupon->het_han < $today) {
            throw new DomainException('Mã giảm giá đã hết hạn.');
        }
        if ($subtotal < 1 || $subtotal > 4294967295) throw new DomainException('Tổng tiền không hợp lệ.');
        if ($subtotal < (int) $coupon->don_toi_thieu) {
            throw new DomainException('Đơn hàng chưa đạt giá trị tối thiểu '.number_format((int)$coupon->don_toi_thieu,0,',','.').' đ.');
        }
        $percent = (int) $coupon->phan_tram;
        if ($percent < 1 || $percent > 90) throw new DomainException('Mức giảm không hợp lệ.');
        return intdiv($subtotal * $percent, 100);
    }

    // Call with $lock=true only inside the order creation transaction.
    public function quote(string $code, int $subtotal, bool $lock = false): int
    {
        $code = self::normalize($code);
        if ($code === '') return 0;
        if (!preg_match('/\A[A-Z0-9_-]{1,32}\z/', $code)) {
            throw ValidationException::withMessages(['ma_giam_gia'=>'Mã giảm giá không hợp lệ.']);
        }
        $query = DB::table('ma_giam_gia')->where('ma', $code);
        if ($lock) $query->lockForUpdate();
        $coupon = $query->first();
        if (!$coupon) throw ValidationException::withMessages(['ma_giam_gia'=>'Mã giảm giá không tồn tại.']);
        try {
            return self::calculate($coupon, $subtotal, now('Asia/Ho_Chi_Minh')->toDateString());
        } catch (DomainException $e) {
            throw ValidationException::withMessages(['ma_giam_gia'=>$e->getMessage()]);
        }
    }
}
