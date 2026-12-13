<?php

namespace Tests\Feature;

use App\Services\VnpayService;
use Tests\TestCase;

class VnpayCallbackSecurityTest extends TestCase
{
    private const SECRET = 'vnpay-test-secret';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'vnpay.tmn_code' => 'TESTCODE',
            'vnpay.hash_secret' => self::SECRET,
        ]);
    }

    private function signedData(array $changes = []): array
    {
        $data = array_replace([
            'vnp_TmnCode' => 'TESTCODE',
            'vnp_TxnRef' => 'TEST001',
            'vnp_Amount' => '85000000',
            'vnp_ResponseCode' => '00',
            'vnp_TransactionStatus' => '00',
            'vnp_TransactionNo' => '123456789',
        ], $changes);

        ksort($data, SORT_STRING);

        $data['vnp_SecureHash'] = hash_hmac(
            'sha512',
            http_build_query($data, '', '&', PHP_QUERY_RFC1738),
            self::SECRET
        );

        return $data;
    }

    public function test_valid_signature_is_accepted(): void
    {
        $data = $this->signedData();

        $result = app(VnpayService::class)->verify($data);

        $this->assertNotNull($result);
        $this->assertSame('TEST001', $result['vnp_TxnRef']);
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $data = $this->signedData();
        $data['vnp_SecureHash'] = str_repeat('0', 128);

        $this->assertNull(
            app(VnpayService::class)->verify($data)
        );
    }

    public function test_tampered_amount_is_rejected(): void
    {
        $data = $this->signedData();
        $data['vnp_Amount'] = '10000';

        $this->assertNull(
            app(VnpayService::class)->verify($data)
        );
    }

    public function test_wrong_merchant_is_rejected(): void
    {
        $data = $this->signedData([
            'vnp_TmnCode' => 'WRONGCODE',
        ]);

        $this->assertNull(
            app(VnpayService::class)->verify($data)
        );
    }

    public function test_missing_signature_is_rejected(): void
    {
        $data = $this->signedData();
        unset($data['vnp_SecureHash']);

        $this->assertNull(
            app(VnpayService::class)->verify($data)
        );
    }
}
