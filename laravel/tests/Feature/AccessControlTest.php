<?php

namespace Tests\Feature;

use App\Http\Middleware\PhanQuyen;
use Illuminate\Http\Request;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'session.driver' => 'array',
            'cache.default' => 'array',
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
        ]);
    }

    private function makeUser(string $role)
    {
        $provider = config('auth.guards.web.provider');
        $model = config("auth.providers.{$provider}.model");

        $user = new $model();

        $user->forceFill([
            'id' => 9999,
            'vai_tro' => $role,
            'trang_thai' => 'hoat_dong',
        ]);

        return $user;
    }

    public function test_guest_cannot_access_admin(): void
    {
        $this->get('/quan-tri')
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_orders(): void
    {
        $this->get('/don-hang')
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin(): void
    {
        $this->actingAs($this->makeUser('khach_hang'), 'web');

        $this->get('/quan-tri')
            ->assertForbidden();
    }

    public function test_staff_cannot_manage_products(): void
    {
        $this->actingAs($this->makeUser('nhan_vien'), 'web');

        $this->get('/quan-tri/san-pham')
            ->assertForbidden();
    }

    public function test_admin_cannot_access_customer_orders(): void
    {
        $this->actingAs($this->makeUser('quan_tri'), 'web');

        $this->get('/don-hang')
            ->assertForbidden();
    }

    private function checkAllowed(
        string $role,
        array $allowedRoles
    ): void {
        $user = $this->makeUser($role);

        $request = Request::create('/', 'GET');
        $request->setUserResolver(fn () => $user);

        $response = app(PhanQuyen::class)->handle(
            $request,
            fn ($request) => response('OK', 200),
            ...$allowedRoles
        );

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_staff_has_order_processing_permission(): void
    {
        $this->checkAllowed(
            'nhan_vien',
            ['nhan_vien', 'quan_tri']
        );
    }

    public function test_admin_has_product_management_permission(): void
    {
        $this->checkAllowed(
            'quan_tri',
            ['quan_tri']
        );
    }

    public function test_customer_has_shopping_permission(): void
    {
        $this->checkAllowed(
            'khach_hang',
            ['khach_hang']
        );
    }
}
