<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $revenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $ordersCount = Order::count();
        $pendingCount = Order::where('status', 'pending')->count();
        $customersCount = Customer::count();
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        return [
            Stat::make('Total Revenue', 'Rp ' . number_format((float) $revenue, 0, ',', '.'))
                ->description('All non-cancelled orders')
                ->descriptionIcon(Heroicon::ArrowTrendingUp)
                ->chart([7, 12, 9, 15, 18, 14, 22])
                ->color('success'),
            Stat::make('Total Orders', (string) $ordersCount)
                ->description("{$pendingCount} pending confirmation")
                ->descriptionIcon(Heroicon::OutlinedShoppingBag)
                ->chart([3, 5, 4, 8, 6, 9, 11])
                ->color('warning'),
            Stat::make('Customers', (string) $customersCount)
                ->description('Active & VIP accounts')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->chart([2, 4, 6, 5, 8, 10, 12])
                ->color('info'),
            Stat::make('Low Stock Items', (string) $lowStockCount)
                ->description('Stock 5 units or fewer')
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->chart([8, 6, 7, 5, 4, 6, 3])
                ->color($lowStockCount > 0 ? 'danger' : 'success'),
        ];
    }
}
