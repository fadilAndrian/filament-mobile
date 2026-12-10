<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use FadilAndrian\FilamentMobileLayout\MobileLayoutPlugin;
use Filament\Support\Icons\Heroicon;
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

    public function test_more_sheet_supports_custom_columns_scrolling_and_list_layout(): void
    {
        $this->seed();

        $user = User::where('email', 'admin@example.com')->firstOrFail();
        $this->actingAs($user);
        filament()->setCurrentPanel(filament()->getPanel('admin'));

        $defaultPlugin = new MobileLayoutPlugin();
        $this->assertSame('grid', $defaultPlugin->getMoreSheetLayout());
        $this->assertSame(['default' => 3], $defaultPlugin->getMoreSheetColumns());
        $this->assertSame(['default' => 1], $defaultPlugin->getMoreSheetColumns('list'));
        $this->assertTrue($defaultPlugin->shouldAllowMoreLayoutToggle());

        $customGridPlugin = (new MobileLayoutPlugin())
            ->moreSheetColumns(['default' => 2, 'sm' => 4, 'md' => 5]);
        $this->assertSame(['default' => 2, 'sm' => 4, 'md' => 5], $customGridPlugin->getMoreSheetColumns());

        $listPlugin = (new MobileLayoutPlugin())->moreSheetAsList()->withoutMoreLayoutToggle();
        $this->assertSame('list', $listPlugin->getMoreSheetLayout());
        $this->assertSame(['default' => 1], $listPlugin->getMoreSheetColumns());
        $this->assertFalse($listPlugin->shouldAllowMoreLayoutToggle());

        $listTwoColsPlugin = (new MobileLayoutPlugin())
            ->moreSheetLayout('list')
            ->moreSheetColumns(2);
        $this->assertSame('list', $listTwoColsPlugin->getMoreSheetLayout());
        $this->assertSame(['default' => 2], $listTwoColsPlugin->getMoreSheetColumns());

        $manyMoreItems = collect(range(1, 14))->map(fn (int $i): array => [
            'label' => "Extra Menu {$i}",
            'url' => "/admin/extra-{$i}",
            'icon' => Heroicon::OutlinedFolder,
            'active' => $i === 1,
        ])->all();

        $gridHtml = view('filament-mobile-layout::bottom-nav', [
            'bottomTabs' => [],
            'moreItems' => $manyMoreItems,
            'allowMoreLayoutToggle' => $customGridPlugin->shouldAllowMoreLayoutToggle(),
            'moreGridColumns' => $customGridPlugin->getMoreSheetColumns('grid'),
            'moreListColumns' => $customGridPlugin->getMoreSheetColumns('list'),
            'moreLayout' => $customGridPlugin->getMoreSheetLayout(),
        ])->render();

        $this->assertStringContainsString('fm-sheet-body', $gridHtml);
        $this->assertStringContainsString('z-index: 25;', $gridHtml);
        $this->assertStringContainsString('fm-layout-switch', $gridHtml);
        $this->assertStringContainsString('fm-more-layout', $gridHtml);
        $this->assertStringContainsString('fm-sheet-footer', $gridHtml);
        $this->assertStringContainsString('fm-sheet-grid', $gridHtml);
        $this->assertStringContainsString('--fm-more-columns: 2; --fm-more-columns-sm: 4; --fm-more-columns-md: 5;', $gridHtml);
        $this->assertStringContainsString('fm-sheet-tile', $gridHtml);
        $this->assertStringContainsString('Extra Menu 14', $gridHtml);

        $listHtml = view('filament-mobile-layout::bottom-nav', [
            'bottomTabs' => [],
            'moreItems' => $manyMoreItems,
            'allowMoreLayoutToggle' => false,
            'moreGridColumns' => $listTwoColsPlugin->getMoreSheetColumns('grid'),
            'moreListColumns' => $listTwoColsPlugin->getMoreSheetColumns('list'),
            'moreLayout' => $listTwoColsPlugin->getMoreSheetLayout(),
        ])->render();

        $this->assertStringContainsString('fm-sheet-body', $listHtml);
        $this->assertStringNotContainsString('class="fm-layout-switch"', $listHtml);
        $this->assertStringNotContainsString('class="fm-sheet-tile"', $listHtml);
        $this->assertStringContainsString('fm-sheet-list', $listHtml);
        $this->assertStringContainsString('--fm-more-columns: 2;', $listHtml);
        $this->assertStringContainsString('fm-sheet-list-item', $listHtml);
        $this->assertStringContainsString('fm-sheet-list-chevron', $listHtml);
        $this->assertStringContainsString('Extra Menu 14', $listHtml);
    }
}
