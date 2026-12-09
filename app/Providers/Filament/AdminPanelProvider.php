<?php

namespace App\Providers\Filament;

use App\Filament\Plugins\MobileLayout\MobileLayoutPlugin;
use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile()
            ->brandName('Filament Mobile Lab')
            ->spa()
            ->sidebarCollapsibleOnDesktop()
            ->databaseNotifications()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->colors([
                'primary' => Color::Amber,
            ])
            ->navigationGroups([
                NavigationGroup::make('Shop'),
                NavigationGroup::make('Operations'),
                NavigationGroup::make('Playground'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->plugin(
                MobileLayoutPlugin::make()
                    ->bottomNavItems(fn (): array => [
                        [
                            'label' => 'Home',
                            'url' => Dashboard::getUrl(),
                            'icon' => Heroicon::OutlinedHome,
                            'activeRoute' => 'filament.admin.pages.dashboard',
                        ],
                        [
                            'label' => 'Orders',
                            'url' => OrderResource::getUrl(),
                            'icon' => Heroicon::OutlinedShoppingBag,
                            'activeRoute' => 'filament.admin.resources.orders.*',
                        ],
                        [
                            'label' => 'Products',
                            'url' => ProductResource::getUrl(),
                            'icon' => Heroicon::OutlinedCube,
                            'activeRoute' => 'filament.admin.resources.products.*',
                        ],
                        [
                            'label' => 'Customers',
                            'url' => CustomerResource::getUrl(),
                            'icon' => Heroicon::OutlinedUsers,
                            'activeRoute' => 'filament.admin.resources.customers.*',
                        ],
                    ]),
            );
    }
}
