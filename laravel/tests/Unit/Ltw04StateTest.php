<?php
namespace Tests\Unit;

use App\Models\DonHang;
use App\Services\XuLyDonHangService;
use App\Services\VnpayService;
use Tests\TestCase;

class Ltw04StateTest extends TestCase
{
    public function test_order_transitions_never_manually_confirm_vnpay(): void
    {
        $cases=[
            ['cod','moi',['dang_xu_ly','da_huy']],
            ['cod','dang_xu_ly',['dang_giao']],
            ['cod','dang_giao',['hoan_tat']],
            ['cod','hoan_tat',[]],
            ['cod','da_huy',[]],
            ['vnpay_sandbox','cho_thanh_toan',[]],
            ['vnpay_sandbox','da_thanh_toan',['dang_giao']],
            ['vnpay_sandbox','dang_giao',['hoan_tat']],
            ['vnpay_sandbox','hoan_tat',[]],
            ['vnpay_sandbox','het_han_giu',[]],
            ['vnpay_sandbox','da_huy_tt_that_bai',[]],
            ['vnpay_sandbox','da_huy',[]],
        ];
        foreach($cases as [$method,$state,$allowed]) {
            $order=new DonHang(['phuong_thuc_tt'=>$method,'trang_thai'=>$state]);
            $this->assertSame($allowed,array_keys(XuLyDonHangService::nextStates($order)));
        }
    }
    public function test_vnpay_signature_deterministic_and_sensitive_to_amount(): void
    {
        $data=['vnp_TxnRef'=>'TEST','vnp_Amount'=>'18000000','vnp_TmnCode'=>'TESTCODE'];
        $secret='unit-test-not-a-real-merchant-secret';
        $sig=VnpayService::sign($data,$secret);
        $this->assertSame(128,strlen($sig));
        $this->assertSame($sig,VnpayService::sign(array_reverse($data,true)+['vnp_SecureHash'=>'ignore'],$secret));
        $data['vnp_Amount']='19000000';
        $this->assertNotSame($sig,VnpayService::sign($data,$secret));
    }
}
