<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Orders')
                ->badge(Order::count()),
            'pending' => Tab::make('Pending')
                ->badge(Order::where('status', 'pending')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'pending')),
            'processing' => Tab::make('Processing')
                ->badge(Order::where('status', 'processing')->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'processing')),
            'shipped' => Tab::make('Shipped')
                ->badge(Order::where('status', 'shipped')->count())
                ->badgeColor('primary')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'shipped')),
            'delivered' => Tab::make('Delivered')
                ->badge(Order::where('status', 'delivered')->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'delivered')),
            'cancelled' => Tab::make('Cancelled')
                ->badge(Order::where('status', 'cancelled')->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'cancelled')),
        ];
    }
}
