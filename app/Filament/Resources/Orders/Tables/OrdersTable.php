<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('ordered_at', 'desc')
            ->compactOnMobile()
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order Number')
                    ->weight(FontWeight::SemiBold)
                    ->size(TextSize::Medium)
                    ->searchable()
                    ->sortable()
                    ->mobileTitle(),
                TextColumn::make('customer.name')
                    ->label('Customer')
                    ->color('gray')
                    ->searchable()
                    ->sortable()
                    ->mobileSubtitle(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => '• Pending',
                        'processing' => '• Processing',
                        'shipped' => '• Shipped',
                        'delivered' => '• Delivered',
                        'cancelled' => '• Cancelled',
                        default => '• ' . ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'shipped' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->mobileBadge(),
                TextColumn::make('payment_method')
                    ->label('Payment')
                    ->formatStateUsing(fn (string $state): string => str($state)->replace('_', ' ')->title())
                    ->visibleFrom('lg')
                    ->toggleable(),
                TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Items')
                    ->badge()
                    ->color('gray')
                    ->visibleFrom('lg'),
                TextColumn::make('ordered_at')
                    ->label('Order Date')
                    ->date('d M Y')
                    ->weight(FontWeight::Medium)
                    ->description(fn (Order $record): string => $record->ordered_at?->diffForHumans() ?? '-', position: 'below')
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->weight(FontWeight::SemiBold)
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'shipped' => 'Shipped',
                        'delivered' => 'Delivered',
                        'cancelled' => 'Cancelled',
                    ]),
                SelectFilter::make('payment_method')
                    ->options([
                        'bank_transfer' => 'Bank Transfer',
                        'credit_card' => 'Credit Card',
                        'e_wallet' => 'E-Wallet',
                        'cod' => 'Cash on Delivery',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->button()
                    ->outlined()
                    ->color('gray')
                    ->icon(null)
                    ->tableIcon(null),
                Action::make('preview')
                    ->label('Preview')
                    ->button()
                    ->color('primary')
                    ->icon(null)
                    ->slideOver()
                    ->modalHeading(fn (Order $record): string => "Preview {$record->order_number}")
                    ->modalSubmitActionLabel('Update Status')
                    ->fillForm(fn (Order $record): array => [
                        'status' => $record->status,
                        'notes' => $record->notes,
                    ])
                    ->schema([
                        Section::make('Ringkasan Order')
                            ->columns(['default' => 2])
                            ->schema([
                                TextEntry::make('customer.name')
                                    ->label('Customer'),
                                TextEntry::make('total')
                                    ->label('Total')
                                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('shipping_address')
                                    ->label('Alamat Pengiriman')
                                    ->columnSpanFull(),
                            ]),
                        Select::make('status')
                            ->label('Update Status')
                            ->options([
                                'pending' => 'Pending',
                                'processing' => 'Processing',
                                'shipped' => 'Shipped',
                                'delivered' => 'Delivered',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required(),
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $record->update($data);

                        Notification::make()
                            ->title("Order {$record->order_number} diperbarui")
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
