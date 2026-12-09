<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Product;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                static::getDetailsSection(),
                static::getItemsSection(),
                static::getShippingSection(),
            ]);
    }

    public static function getDetailsSection(): Section
    {
        return Section::make('Order Information')
            ->columns(['default' => 1, 'sm' => 2])
            ->schema([
                TextInput::make('order_number')
                    ->default(fn (): string => 'ORD-' . strtoupper(substr(uniqid(), -6)))
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                ToggleButtons::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'shipped' => 'Shipped',
                        'delivered' => 'Delivered',
                        'cancelled' => 'Cancelled',
                    ])
                    ->colors([
                        'pending' => 'warning',
                        'processing' => 'info',
                        'shipped' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                    ])
                    ->inline()
                    ->default('pending')
                    ->required()
                    ->columnSpanFull(),
                Select::make('payment_method')
                    ->options([
                        'bank_transfer' => 'Bank Transfer',
                        'credit_card' => 'Credit Card',
                        'e_wallet' => 'E-Wallet (QRIS / GoPay)',
                        'cod' => 'Cash on Delivery',
                    ])
                    ->default('bank_transfer')
                    ->required(),
                DateTimePicker::make('ordered_at')
                    ->default(now())
                    ->native(false),
            ]);
    }

    public static function getItemsSection(): Section
    {
        return Section::make('Order Items')
            ->schema([
                Repeater::make('items')
                    ->relationship()
                    ->columns(['default' => 1, 'sm' => 4])
                    ->schema([
                        Select::make('product_id')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get, ?string $state): void {
                                $price = Product::find($state)?->price ?? 0;
                                $qty = (int) ($get('quantity') ?: 1);
                                $set('unit_price', $price);
                                $set('total_price', $price * $qty);
                            })
                            ->columnSpan(['default' => 1, 'sm' => 2]),
                        TextInput::make('quantity')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                $price = (float) ($get('unit_price') ?: 0);
                                $set('total_price', $price * max(1, (int) $state));
                            }),
                        TextInput::make('unit_price')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                $qty = (int) ($get('quantity') ?: 1);
                                $set('total_price', (float) $state * $qty);
                            }),
                        TextInput::make('total_price')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->columnSpanFull(),
                    ])
                    ->defaultItems(1)
                    ->live()
                    ->afterStateUpdated(fn (Set $set, Get $get) => static::recalculateTotals($set, $get)),
            ]);
    }

    public static function getShippingSection(): Section
    {
        return Section::make('Shipping & Totals')
            ->columns(['default' => 1, 'sm' => 3])
            ->schema([
                TextInput::make('subtotal')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->readOnly(),
                TextInput::make('shipping_cost')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(25000)
                    ->live()
                    ->afterStateUpdated(fn (Set $set, Get $get) => static::recalculateTotals($set, $get)),
                TextInput::make('total')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(25000)
                    ->readOnly(),
                Textarea::make('shipping_address')
                    ->rows(2)
                    ->columnSpanFull(),
                Textarea::make('notes')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }

    protected static function recalculateTotals(Set $set, Get $get): void
    {
        $items = $get('items') ?? [];
        $subtotal = collect($items)->sum(fn (array $item): float => (float) ($item['total_price'] ?? 0));
        $shipping = (float) ($get('shipping_cost') ?? 0);
        $set('subtotal', $subtotal);
        $set('total', $subtotal + $shipping);
    }
}
