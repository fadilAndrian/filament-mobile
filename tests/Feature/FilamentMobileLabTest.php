<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilamentMobileLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_filament_pages_render_successfully(): void
    {
        $this->seed();

        $user = User::where('email', 'admin@example.com')->firstOrFail();
        $customer = Customer::firstOrFail();
        $product = Product::firstOrFail();
        $order = Order::firstOrFail();

        $this->get('/admin/login')->assertOk();

        $this->actingAs($user);

        $urls = [
            '/admin',
            '/admin/categories',
            '/admin/customers',
            '/admin/customers/create',
            "/admin/customers/{$customer->id}",
            "/admin/customers/{$customer->id}/edit",
            '/admin/products',
            '/admin/products/create',
            "/admin/products/{$product->id}",
            "/admin/products/{$product->id}/edit",
            '/admin/orders',
            '/admin/orders/create',
            "/admin/orders/{$order->id}",
            "/admin/orders/{$order->id}/edit",
            '/admin/mobile-lab',
            '/admin/profile',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertOk();
        }

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Mobile Bottom Navigation')
            ->assertSee('Admin Demo')
            ->assertSee('admin@example.com')
            ->assertSee('Categories')
            ->assertSee('Mobile Lab')
            ->assertSee('Profile')
            ->assertSee('Log Out')
            ->assertSee('fm-mobile-card');

        $this->get('/admin/products')
            ->assertOk()
            ->assertSee('fi-ta-table-stacked-on-mobile')
            ->assertSee('fm-mobile-card');

        $this->get('/admin/categories')
            ->assertOk()
            ->assertSee('fi-ta-table-stacked-on-mobile')
            ->assertSee('fm-mobile-card');

        $this->get('/admin/orders')
            ->assertOk()
            ->assertSee('fi-ta-table-stacked-on-mobile')
            ->assertSee('fm-mobile-card')
            ->assertSee('fm-slot-title')
            ->assertSee('fm-slot-subtitle')
            ->assertSee('fm-slot-badge')
            ->assertSee('Order Date')
            ->assertSee('Total')
            ->assertSee('Lihat')
            ->assertSee('Preview');
    }
}
