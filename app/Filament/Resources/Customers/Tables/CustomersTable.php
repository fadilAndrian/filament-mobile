<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('name')
                            ->weight('bold')
                            ->searchable()
                            ->sortable(),
                        TextColumn::make('email')
                            ->icon(Heroicon::OutlinedEnvelope)
                            ->color('gray')
                            ->searchable(),
                    ]),
                    Stack::make([
                        TextColumn::make('company')
                            ->icon(Heroicon::OutlinedBuildingOffice2)
                            ->placeholder('Personal')
                            ->searchable(),
                        TextColumn::make('city')
                            ->icon(Heroicon::OutlinedMapPin)
                            ->color('gray'),
                    ]),
                    TextColumn::make('segment')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'vip' => 'warning',
                            'regular' => 'info',
                            default => 'gray',
                        })
                        ->grow(false),
                    TextColumn::make('total_spent')
                        ->money('IDR')
                        ->sortable()
                        ->alignment('end')
                        ->grow(false),
                    IconColumn::make('is_verified')
                        ->boolean()
                        ->grow(false),
                ])->from('md'),
            ])
            ->filters([
                SelectFilter::make('segment')
                    ->options([
                        'vip' => 'VIP',
                        'regular' => 'Regular',
                        'new' => 'New',
                    ]),
                TernaryFilter::make('is_verified')
                    ->label('Verified'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
