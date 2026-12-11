<?php

namespace Tests\Feature;

use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use FadilAndrian\FilamentMobileLayout\FilamentMobileLayoutServiceProvider;
use FadilAndrian\FilamentMobileLayout\MobileLayoutPlugin;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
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
            ->assertSee('fm-mobile-card')
            ->assertSee('fm-slot-title')
            ->assertSee('fm-slot-subtitle');

        $this->get('/admin/categories')
            ->assertOk()
            ->assertSee('fi-ta-table-stacked-on-mobile')
            ->assertSee('fm-mobile-card')
            ->assertSee('fm-slot-title')
            ->assertSee('fm-slot-subtitle');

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

    public function test_compact_mobile_card_places_selection_top_left_more_action_top_right_and_keeps_top_two_actions(): void
    {
        $stylesHtml = view('filament-mobile-layout::styles')->render();

        $this->assertStringContainsString('left: 0.875rem !important;', $stylesHtml);
        $this->assertStringContainsString('padding-left: 2rem !important;', $stylesHtml);
        $this->assertStringContainsString('top: 0.375rem !important;', $stylesHtml);
        $this->assertStringContainsString('right: 0.375rem !important;', $stylesHtml);
        $this->assertStringContainsString('min-width: 2.75rem !important;', $stylesHtml);
        $this->assertStringContainsString('min-height: 2.75rem !important;', $stylesHtml);
        $this->assertStringContainsString('.fi-dropdown-list:has(> .fi-btn)', $stylesHtml);
        $this->assertStringContainsString('.fm-mobile-direct-action', $stylesHtml);
        $this->assertStringContainsString('.fm-mobile-overflow-action', $stylesHtml);
        $this->assertStringContainsString('.fm-mobile-desktop-group', $stylesHtml);
        $this->assertStringContainsString('.fi-dropdown:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)', $stylesHtml);
        $this->assertStringContainsString('.fm-mobile-more-action', $stylesHtml);
        $this->assertStringContainsString('.fi-dropdown:has(.fm-mobile-more-action)', $stylesHtml);
        $this->assertStringContainsString('.fi-link:not(.fm-mobile-overflow-action)', $stylesHtml);
        $this->assertStringContainsString(':not(:has(.fm-mobile-more-action)) > .fm-slot-badge', $stylesHtml);
        $this->assertStringNotContainsString(':not(:has(.fi-dropdown-list > *))', $stylesHtml);

        filament()->setCurrentPanel(filament()->getPanel('admin'));
        filament()->bootCurrentPanel();

        $livewire = app(ListProducts::class);

        $table = Table::make($livewire)
            ->columns([
                TextColumn::make('name'),
            ])
            ->recordActions([
                Action::make('view'),
                Action::make('edit'),
                Action::make('delete'),
                Action::make('archive'),
            ]);

        FilamentMobileLayoutServiceProvider::groupOverflowRecordActionsForMobile($table);

        $actions = $table->getRecordActions();
        $this->assertCount(5, $actions);
        $this->assertSame('view', $actions[0]->getName());
        $this->assertSame('edit', $actions[1]->getName());
        $this->assertSame('delete', $actions[2]->getName());
        $this->assertSame('archive', $actions[3]->getName());
        $this->assertInstanceOf(ActionGroup::class, $actions[4]);

        $this->assertSame([], $actions[0]->getExtraAttributes());
        $this->assertSame([], $actions[1]->getExtraAttributes());
        $this->assertSame('fm-mobile-overflow-action', $actions[2]->getExtraAttributes()['class'] ?? null);
        $this->assertSame('fm-mobile-overflow-action', $actions[3]->getExtraAttributes()['class'] ?? null);
        $this->assertSame('fm-mobile-more-action', $actions[4]->getExtraDropdownAttributes()['class'] ?? null);

        $groupedNames = array_map(
            static fn (Action | ActionGroup $action): string => $action->getName(),
            $actions[4]->getActions(),
        );
        $this->assertSame(['delete', 'archive'], $groupedNames);
        $this->assertSame(Action::GROUPED_VIEW, $actions[4]->getActions()[0]->getView());
        $this->assertSame([], $actions[4]->getActions()[0]->getExtraAttributes());
        $this->assertSame([], $actions[4]->getActions()[1]->getExtraAttributes());

        $optedOutTable = Table::make($livewire)
            ->compactOnMobile(false)
            ->recordActions([
                Action::make('view'),
                Action::make('edit'),
                Action::make('delete'),
            ]);

        FilamentMobileLayoutServiceProvider::groupOverflowRecordActionsForMobile($optedOutTable);
        $this->assertCount(3, $optedOutTable->getRecordActions());

        // Verify extraAttributes evaluation triggers overflow grouping even without CONTENT_BEFORE hook
        $lazyTable = Table::make($livewire)
            ->columns([
                TextColumn::make('name'),
            ])
            ->recordActions([
                Action::make('view'),
                Action::make('edit'),
                Action::make('delete'),
            ]);

        $lazyTable->getExtraAttributes();
        $this->assertCount(4, $lazyTable->getRecordActions());
        $this->assertInstanceOf(ActionGroup::class, $lazyTable->getRecordActions()[3]);

        // Desktop all-in-ActionGroup (4 actions) -> top 2 direct + remaining 2 in mobile ActionGroup
        $groupedAllTable = Table::make($livewire)
            ->columns([
                TextColumn::make('name'),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('lihat')->button(),
                    Action::make('preview')->button(),
                    Action::make('edit')->button(),
                    Action::make('delete'),
                ]),
            ]);

        $groupedAllTable->getExtraAttributes();
        $groupedActions = $groupedAllTable->getRecordActions();
        $this->assertCount(4, $groupedActions);
        $this->assertInstanceOf(ActionGroup::class, $groupedActions[0]);
        $this->assertSame('fm-mobile-desktop-group', $groupedActions[0]->getExtraAttributes()['class'] ?? null);
        $this->assertSame('fm-mobile-overflow-action', $groupedActions[0]->getExtraDropdownAttributes()['class'] ?? null);
        $this->assertSame('lihat', $groupedActions[1]->getName());
        $this->assertSame('fm-mobile-direct-action', $groupedActions[1]->getExtraAttributes()['class'] ?? null);
        $this->assertSame(Action::BUTTON_VIEW, $groupedActions[1]->getView());
        $this->assertSame('preview', $groupedActions[2]->getName());
        $this->assertSame('fm-mobile-direct-action', $groupedActions[2]->getExtraAttributes()['class'] ?? null);
        $this->assertInstanceOf(ActionGroup::class, $groupedActions[3]);
        $this->assertSame('fm-mobile-more-action', $groupedActions[3]->getExtraAttributes()['class'] ?? null);
        $this->assertSame('fm-mobile-more-action', $groupedActions[3]->getExtraDropdownAttributes()['class'] ?? null);
        $this->assertSame(['edit', 'delete'], array_map(
            static fn (Action | ActionGroup $action): string => $action->getName(),
            $groupedActions[3]->getActions(),
        ));
        $this->assertSame(Action::GROUPED_VIEW, $groupedActions[3]->getActions()[0]->getView());

        // Desktop all-in-ActionGroup (only 2 actions) -> top 2 direct, no empty More ActionGroup
        $groupedTwoTable = Table::make($livewire)
            ->columns([
                TextColumn::make('name'),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('lihat')->button(),
                    Action::make('preview')->button(),
                ]),
            ]);

        $groupedTwoTable->getExtraAttributes();
        $groupedTwoActions = $groupedTwoTable->getRecordActions();
        $this->assertCount(3, $groupedTwoActions);
        $this->assertInstanceOf(ActionGroup::class, $groupedTwoActions[0]);
        $this->assertSame('fm-mobile-desktop-group', $groupedTwoActions[0]->getExtraAttributes()['class'] ?? null);
        $this->assertSame('fm-mobile-overflow-action', $groupedTwoActions[0]->getExtraDropdownAttributes()['class'] ?? null);
        $this->assertSame('lihat', $groupedTwoActions[1]->getName());
        $this->assertSame('preview', $groupedTwoActions[2]->getName());

        // Filament v4 ViewComponent::render() evaluates viewData() before reading getRecordActions()
        $viewDataTable = Table::make($livewire)
            ->columns([
                TextColumn::make('name'),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('lihat'),
                    Action::make('ubah'),
                    Action::make('hapus'),
                ]),
            ]);

        $viewDataTable->getViewData();
        $viewDataActions = $viewDataTable->getRecordActions();
        $this->assertCount(4, $viewDataActions);
        $this->assertSame('lihat', $viewDataActions[1]->getName());
        $this->assertSame(Action::LINK_VIEW, $viewDataActions[1]->getView());
        $this->assertSame('ubah', $viewDataActions[2]->getName());
        $this->assertSame(Action::LINK_VIEW, $viewDataActions[2]->getView());
        $this->assertInstanceOf(ActionGroup::class, $viewDataActions[3]);
        $this->assertSame('fm-mobile-more-action', $viewDataActions[3]->getExtraAttributes()['class'] ?? null);
        $this->assertSame(['hapus'], array_map(
            static fn (Action | ActionGroup $action): string => $action->getName(),
            $viewDataActions[3]->getActions(),
        ));

        // Auto-assign mobileTitle & mobileSubtitle when not explicitly configured
        $autoSlotTable = Table::make($livewire)
            ->columns([
                TextColumn::make('desktop_id')->visibleFrom('lg'),
                TextColumn::make('invoice_number'),
                TextColumn::make('customer.name'),
                TextColumn::make('status')->badge(),
                TextColumn::make('total'),
            ]);

        $autoSlotTable->getExtraAttributes();
        $columns = $autoSlotTable->getVisibleColumns();
        $this->assertNull(FilamentMobileLayoutServiceProvider::getColumnMobileSlot($columns['desktop_id']));
        $this->assertSame('title', FilamentMobileLayoutServiceProvider::getColumnMobileSlot($columns['invoice_number']));
        $this->assertSame('subtitle', FilamentMobileLayoutServiceProvider::getColumnMobileSlot($columns['customer.name']));
        $this->assertNull(FilamentMobileLayoutServiceProvider::getColumnMobileSlot($columns['status']));
        $this->assertNull(FilamentMobileLayoutServiceProvider::getColumnMobileSlot($columns['total']));
    }
}
