<?php
namespace Tests\Unit;

use App\Services\MaGiamGiaService;
use DomainException;
use PHPUnit\Framework\TestCase;

class Ltw04CouponTest extends TestCase
{
    private function coupon(array $changes = []): object
    {
        return (object)array_replace(['hoat_dong'=>1,'het_han'=>'2026-12-31','don_toi_thieu'=>300000,'phan_tram'=>10],$changes);
    }
    public function test_valid_coupon_and_rounding(): void
    {
        $this->assertSame('FASHION10', MaGiamGiaService::normalize(' fashion10 '));
        $this->assertSame(40000, MaGiamGiaService::calculate($this->coupon(),400000,'2026-12-12'));
        $this->assertSame(40000, MaGiamGiaService::calculate($this->coupon(),400009,'2026-12-31'));
    }
    public function test_minimum_order(): void
    {
        $this->expectException(DomainException::class);
        MaGiamGiaService::calculate($this->coupon(),299999,'2026-12-12');
    }
    public function test_expired_coupon(): void
    {
        $this->expectException(DomainException::class);
        MaGiamGiaService::calculate($this->coupon(),400000,'2027-01-01');
    }
    public function test_disabled_coupon(): void
    {
        $this->expectException(DomainException::class);
        MaGiamGiaService::calculate($this->coupon(['hoat_dong'=>0]),400000,'2026-12-12');
    }
    public function test_invalid_discount_rate(): void
    {
        $this->expectException(DomainException::class);
        MaGiamGiaService::calculate($this->coupon(['phan_tram'=>100]),400000,'2026-12-12');
    }
    public function test_no_expiry_date_and_exact_minimum(): void
    {
        $this->assertSame(30000, MaGiamGiaService::calculate($this->coupon(['het_han'=>null]),300000,'2027-01-01'));
    }
}
