<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order Summary')
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 4])
                    ->schema([
                        TextEntry::make('order_number')
                            ->weight('bold')
                            ->copyable(),
                        TextEntry::make('customer.name')
                            ->icon(Heroicon::OutlinedUser),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'processing' => 'info',
                                'shipped' => 'primary',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('ordered_at')
                            ->dateTime(),
                        TextEntry::make('payment_method')
                            ->formatStateUsing(fn (string $state): string => str($state)->replace('_', ' ')->title()),
                        TextEntry::make('subtotal')
                            ->money('IDR'),
                        TextEntry::make('shipping_cost')
                            ->money('IDR'),
                        TextEntry::make('total')
                            ->money('IDR')
                            ->weight('bold'),
                    ]),
                Section::make('Shipping Details')
                    ->columns(['default' => 1, 'sm' => 2])
                    ->collapsible()
                    ->schema([
                        TextEntry::make('shipping_address')
                            ->placeholder('No shipping address provided.'),
                        TextEntry::make('notes')
                            ->placeholder('No notes.'),
                    ]),
            ]);
    }
}
