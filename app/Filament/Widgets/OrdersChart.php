<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class OrdersChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Orders (Last 7 Days)';

    protected int | string | array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $days = collect(range(6, 0))->map(fn (int $offset): Carbon => now()->subDays($offset)->startOfDay());

        $counts = $days->map(
            fn (Carbon $day): int => Order::whereDate('ordered_at', $day->toDateString())->count()
        );

        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $counts->all(),
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.2)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $days->map(fn (Carbon $day): string => $day->format('D, d M'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
