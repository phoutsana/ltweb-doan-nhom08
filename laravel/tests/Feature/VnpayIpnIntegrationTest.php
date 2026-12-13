<?php

namespace Tests\Feature;

use App\Http\Controllers\VnpayController;
use App\Models\DonHang;
use App\Services\DatHangService;
use App\Services\VnpayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

/**
 * Local integration tests: real application services, disposable SQLite memory DB.
 * No gateway network calls, no production keys, no production order mutations.
 * The fixture mirrors the subset of the MySQL schema used by checkout and IPN.
 * It does not prove MySQL row-lock behavior or delivery of an actual gateway IPN.
 */
class VnpayIpnIntegrationTest extends TestCase
{
    private const MERCHANT = 'TESTLT04';
    private const SECRET = 'ltw04-local-test-only-not-a-real-gateway-secret';
    private const TOTAL = 500000;
    private DonHang $order;
    private string $reference;

    protected function setUp(): void
    {
        parent::setUp();
        if (! $this->app->environment('testing')) {
            throw new \RuntimeException('This test must run with APP_ENV=testing.');
        }
        if (! extension_loaded('pdo_sqlite')) {
            throw new \RuntimeException('Enable the PHP pdo_sqlite extension to run this test.');
        }

        // Drop only cached connection handles, not tables or database files.
        foreach (array_keys(DB::getConnections()) as $name) {
            DB::purge($name);
        }
        // Allow only this disposable connection; never use MySQL/MariaDB here.
        config([
            'database.default' => 'sqlite',
            'database.connections' => [
                'sqlite' => [
                    'driver' => 'sqlite',
                    'url' => null,
                    'database' => ':memory:',
                    'prefix' => '',
                    'foreign_key_constraints' => true,
                ],
            ],
            'session.driver' => 'array',
            'cache.default' => 'array',
            'queue.default' => 'sync',
            'mail.default' => 'array',
            'vnpay.tmn_code' => self::MERCHANT,
            'vnpay.hash_secret' => self::SECRET,
        ]);
        DB::setDefaultConnection('sqlite');
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->createFixtureSchema();
        $this->createPendingOrder();
    }

    protected function tearDown(): void
    {
        if (isset($this->app) && $this->app->bound('db')) {
            DB::purge('sqlite');
        }
        parent::tearDown();
    }

    private function createFixtureSchema(): void
    {
        // MySQL migrations use raw SQL (ENGINE=InnoDB etc.). Use only the
        // necessary SQLite tables in this test, not migrate:fresh or RefreshDatabase.
        Schema::create('nguoi_dung', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->string('mat_khau');
            $t->string('ho_ten');
            $t->string('vai_tro')->default('khach_hang');
            $t->string('trang_thai')->default('hoat_dong');
            $t->dateTime('ngay_tao')->nullable();
        });
        Schema::create('danh_muc', function (Blueprint $t) {
            $t->id();
            $t->string('ten');
            $t->string('slug')->unique();
            $t->boolean('trang_thai')->default(true);
        });
        Schema::create('san_pham', function (Blueprint $t) {
            $t->id();
            $t->foreignId('danh_muc_id')->constrained('danh_muc');
            $t->string('ten');
            $t->unsignedInteger('gia');
            $t->unsignedInteger('ton_kho');
            $t->dateTime('ngay_tao')->nullable();
        });
        Schema::create('san_pham_bien_the', function (Blueprint $t) {
            $t->id();
            $t->foreignId('san_pham_id')->constrained('san_pham');
            $t->string('ma_sku')->nullable();
            $t->string('mau_sac');
            $t->string('kich_thuoc');
            $t->unsignedInteger('gia');
            $t->unsignedInteger('ton_kho');
            $t->boolean('trang_thai')->default(true);
            $t->dateTime('ngay_tao')->nullable();
            $t->unique(['san_pham_id', 'mau_sac', 'kich_thuoc']);
        });
        Schema::create('ma_giam_gia', function (Blueprint $t) {
            $t->string('ma')->primary();
            $t->unsignedInteger('phan_tram');
            $t->unsignedInteger('don_toi_thieu')->default(0);
            $t->date('het_han')->nullable();
            $t->boolean('hoat_dong')->default(true);
        });
        Schema::create('don_hang', function (Blueprint $t) {
            $t->id();
            $t->string('ma_don')->unique();
            $t->foreignId('nguoi_dung_id')->constrained('nguoi_dung');
            $t->unsignedInteger('tong_tien');
            $t->string('ma_giam_gia')->nullable();
            $t->unsignedInteger('so_tien_giam')->default(0);
            $t->string('phuong_thuc_tt');
            $t->string('trang_thai');
            $t->dateTime('thoi_diem_giu_den')->nullable();
            $t->dateTime('ngay_dat');
            $t->dateTime('ngay_cap_nhat')->nullable();
        });
        Schema::create('thong_tin_giao_hang', function (Blueprint $t) {
            $t->id();
            $t->foreignId('don_hang_id')->unique()->constrained('don_hang');
            $t->string('ho_ten_nhan');
            $t->string('sdt_nhan');
            $t->string('dia_chi_nhan');
            $t->string('ghi_chu')->nullable();
            $t->dateTime('ngay_tao');
        });
        Schema::create('chi_tiet_don', function (Blueprint $t) {
            $t->foreignId('don_hang_id')->constrained('don_hang');
            $t->foreignId('san_pham_id')->constrained('san_pham');
            $t->foreignId('bien_the_id')->constrained('san_pham_bien_the');
            $t->string('mau_sac')->nullable();
            $t->string('kich_thuoc')->nullable();
            $t->unsignedInteger('so_luong');
            $t->unsignedInteger('don_gia');
            $t->primary(['don_hang_id', 'san_pham_id', 'bien_the_id']);
        });
        Schema::create('giao_dich_thanh_toan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('don_hang_id')->constrained('don_hang');
            $t->string('cong_thanh_toan');
            $t->string('ma_tham_chieu')->unique();
            $t->string('ma_giao_dich_cong')->nullable();
            $t->unsignedInteger('so_tien');
            $t->string('trang_thai');
            $t->string('ma_phan_hoi')->nullable();
            $t->boolean('chu_ky_hop_le')->nullable();
            $t->string('nguon_cap_nhat')->nullable();
            $t->text('du_lieu_raw')->nullable();
            $t->dateTime('ngay_tao');
            $t->dateTime('ngay_xu_ly')->nullable();
        });
        Schema::create('lich_su_kho', function (Blueprint $t) {
            $t->id();
            $t->foreignId('san_pham_id')->constrained('san_pham');
            $t->unsignedBigInteger('bien_the_id');
            $t->string('loai_giao_dich');
            $t->integer('so_luong_thay_doi');
            $t->unsignedInteger('ton_kho_sau');
            $t->string('ghi_chu')->nullable();
            $t->dateTime('ngay_tao');
        });
    }

    private function createPendingOrder(): void
    {
        DB::table('nguoi_dung')->insert([
            'id' => 1, 'email' => 'ipn-fixture@example.test',
            'mat_khau' => 'unused-test-value', 'ho_ten' => 'IPN Fixture',
        ]);
        DB::table('danh_muc')->insert([
            'id' => 1, 'ten' => 'Test category', 'slug' => 'test-category', 'trang_thai' => 1,
        ]);
        DB::table('san_pham')->insert([
            'id' => 1, 'danh_muc_id' => 1, 'ten' => 'Test product',
            'gia' => 150000, 'ton_kho' => 10,
        ]);
        DB::table('san_pham_bien_the')->insert([
            ['id' => 1, 'san_pham_id' => 1, 'ma_sku' => 'TEST-M',
                'mau_sac' => 'Den', 'kich_thuoc' => 'M', 'gia' => 200000, 'ton_kho' => 6, 'trang_thai' => 1],
            ['id' => 2, 'san_pham_id' => 1, 'ma_sku' => 'TEST-L',
                'mau_sac' => 'Den', 'kich_thuoc' => 'L', 'gia' => 150000, 'ton_kho' => 4, 'trang_thai' => 1],
        ]);
        // Real checkout service reserves one M and two L items.
        $this->order = app(DatHangService::class)->createCod(
            1, 'IPN-LOCAL-001', [1 => 1, 2 => 2], [1, 2],
            ['ho_ten' => 'IPN Fixture', 'sdt' => '0000000000', 'dia_chi' => 'Local test only',
                'ma_giam_gia' => '', 'giam_gia_du_kien' => 0],
            [1 => ['qty' => 1, 'price' => 200000], 2 => ['qty' => 2, 'price' => 150000]],
            'vnpay_sandbox'
        );
        $this->reference = (string) $this->payment()->ma_tham_chieu;
        $this->assertPending();
        $this->assertSame(self::TOTAL, (int) $this->order->tong_tien);
        $this->assertSame(self::TOTAL, (int) $this->payment()->so_tien);
    }

    private function payment(): object
    {
        return DB::table('giao_dich_thanh_toan')->where('don_hang_id', $this->order->id)->first();
    }

    private function signedQuery(array $overrides = []): array
    {
        $data = array_replace([
            'vnp_TmnCode' => self::MERCHANT,
            'vnp_TxnRef' => $this->reference,
            'vnp_Amount' => (string) (self::TOTAL * 100),
            'vnp_ResponseCode' => '00',
            'vnp_TransactionStatus' => '00',
            'vnp_TransactionNo' => '123456789',
            'vnp_BankCode' => 'NCB',
        ], $overrides);
        $data['vnp_SecureHash'] = VnpayService::sign($data, self::SECRET);
        return $data;
    }

    private function localRequest(string $path, array $data): Request
    {
        $query = http_build_query($data, '', '&', PHP_QUERY_RFC1738);
        $request = Request::create($path.'?'.$query, 'GET');
        $request->server->set('QUERY_STRING', $query);
        return $request;
    }

    private function ipn(array $data): string
    {
        // Invoke real controller in-process. This does not send an HTTP request
        // to a live site or pretend the gateway delivered a production callback.
        $response = app(VnpayController::class)->ipn(
            $this->localRequest('/vnpay-ipn', $data), app(VnpayService::class)
        );
        $this->assertSame(200, $response->getStatusCode());
        return (string) $response->getData(true)['RspCode'];
    }

    private function returnData(array $data): array
    {
        $request = $this->localRequest('/vnpay-return', $data);
        $request->setUserResolver(static fn () => (object) ['id' => 1]);
        // Inspect the actual controller's view data, not HTML rendering.
        return app(VnpayController::class)->result($request, app(VnpayService::class))->getData();
    }

    private function assertStock(int $m, int $l, int $total): void
    {
        $this->assertSame($m, (int) DB::table('san_pham_bien_the')->where('id', 1)->value('ton_kho'));
        $this->assertSame($l, (int) DB::table('san_pham_bien_the')->where('id', 2)->value('ton_kho'));
        $this->assertSame($total, (int) DB::table('san_pham')->where('id', 1)->value('ton_kho'));
    }

    private function assertPending(): void
    {
        $this->assertSame('cho_thanh_toan', $this->order->fresh()->trang_thai);
        $this->assertSame('cho_thanh_toan', $this->payment()->trang_thai);
        $this->assertNotNull($this->order->fresh()->thoi_diem_giu_den);
        $this->assertStock(5, 2, 7);
    }

    private function assertPaid(): void
    {
        $this->assertSame('da_thanh_toan', $this->order->fresh()->trang_thai);
        $this->assertNull($this->order->fresh()->thoi_diem_giu_den);
        $payment = $this->payment();
        $this->assertSame('thanh_cong', $payment->trang_thai);
        $this->assertSame('vnpay_ipn', $payment->nguon_cap_nhat);
        $this->assertSame('123456789', (string) $payment->ma_giao_dich_cong);
        $this->assertSame('00', $payment->ma_phan_hoi);
        $this->assertSame(1, (int) $payment->chu_ky_hop_le);
        $this->assertNotNull($payment->ngay_xu_ly);
        $this->assertStock(5, 2, 7);
        $this->assertSame(0, DB::table('lich_su_kho')->where('loai_giao_dich', 'hoan_kho')->count());
    }

    private function assertRestored(string $orderStatus, string $paymentStatus): void
    {
        $this->assertSame($orderStatus, $this->order->fresh()->trang_thai);
        $this->assertSame($paymentStatus, $this->payment()->trang_thai);
        $this->assertNull($this->order->fresh()->thoi_diem_giu_den);
        $this->assertStock(6, 4, 10);
        $logs = DB::table('lich_su_kho')->where('loai_giao_dich', 'hoan_kho')->orderBy('bien_the_id')->get();
        $this->assertCount(2, $logs);
        $this->assertSame([1, 2], $logs->pluck('bien_the_id')->map(fn ($v) => (int) $v)->all());
        $this->assertSame([1, 2], $logs->pluck('so_luong_thay_doi')->map(fn ($v) => (int) $v)->all());
        $this->assertSame([6, 4], $logs->pluck('ton_kho_sau')->map(fn ($v) => (int) $v)->all());
    }

    public function test_checkout_reserves_two_variants_for_15_minutes(): void
    {
        $order = $this->order->fresh();
        $created = Carbon::parse($order->ngay_dat, 'Asia/Ho_Chi_Minh');
        $expires = Carbon::parse($order->thoi_diem_giu_den, 'Asia/Ho_Chi_Minh');
        $this->assertSame(900, $expires->getTimestamp() - $created->getTimestamp());
        $this->assertSame(2, DB::table('chi_tiet_don')->where('don_hang_id', $order->id)->count());
        $this->assertSame(2, DB::table('lich_su_kho')->where('loai_giao_dich', 'giu_hang')->count());
    }

    public function test_ipn_before_return_confirms_order_without_deducting_stock_twice(): void
    {
        $data = $this->signedQuery();
        $this->assertSame('00', $this->ipn($data));
        $this->assertPaid();
        $this->assertTrue($this->returnData($data)['confirmed']);
        $this->assertPaid();
    }

    public function test_return_before_ipn_cannot_mark_order_paid(): void
    {
        $data = $this->signedQuery();
        $this->assertFalse($this->returnData($data)['confirmed']);
        $this->assertPending();
        $this->assertSame('00', $this->ipn($data));
        $this->assertTrue($this->returnData($data)['confirmed']);
        $this->assertPaid();
    }

    public function test_duplicate_success_ipn_is_idempotent(): void
    {
        $data = $this->signedQuery();
        $this->assertSame('00', $this->ipn($data));
        $before = (array) $this->payment();
        $logsBefore = DB::table('lich_su_kho')->count();
        $this->assertSame('02', $this->ipn($data));
        $this->assertSame($before, (array) $this->payment());
        $this->assertSame($logsBefore, DB::table('lich_su_kho')->count());
        $this->assertPaid();
    }

    public function test_valid_signature_with_wrong_amount_returns_04_and_preserves_reservation(): void
    {
        $data = $this->signedQuery(['vnp_Amount' => (string) ((self::TOTAL + 1000) * 100)]);
        $this->assertNotNull(app(VnpayService::class)->verify($data));
        $this->assertSame('04', $this->ipn($data));
        $this->assertPending();
        $this->assertNull($this->payment()->ma_giao_dich_cong);
        $this->assertSame(2, DB::table('lich_su_kho')->count());
    }

    public function test_failed_payment_restores_each_variant_exactly_once(): void
    {
        $data = $this->signedQuery(['vnp_ResponseCode' => '24', 'vnp_TransactionStatus' => '02']);
        $this->assertSame('00', $this->ipn($data));
        $this->assertRestored('da_huy_tt_that_bai', 'that_bai');
        $this->assertSame('02', $this->ipn($data));
        $this->assertRestored('da_huy_tt_that_bai', 'that_bai');
    }

    public function test_expired_order_restores_stock_once_and_late_success_needs_reconciliation(): void
    {
        // Make only the disposable test order overdue; do not wait 15 minutes.
        DB::table('don_hang')->where('id', $this->order->id)->update([
            'thoi_diem_giu_den' => now('Asia/Ho_Chi_Minh')->subMinute(),
        ]);
        $service = app(VnpayService::class);
        $this->assertSame(1, $service->expireDue());
        $this->assertSame(0, $service->expireDue());
        $this->assertRestored('het_han_giu', 'het_han');
        $data = $this->signedQuery();
        $this->assertSame('02', $this->ipn($data));
        $this->assertRestored('het_han_giu', 'can_doi_soat');
        $this->assertSame('02', $this->ipn($data));
        $this->assertRestored('het_han_giu', 'can_doi_soat');
    }

    public function test_pending_gateway_result_keeps_reservation(): void
    {
        $data = $this->signedQuery(['vnp_ResponseCode' => '00', 'vnp_TransactionStatus' => '01']);
        $this->assertSame('99', $this->ipn($data));
        $this->assertPending();
        $this->assertSame(0, DB::table('lich_su_kho')->where('loai_giao_dich', 'hoan_kho')->count());
    }
}
