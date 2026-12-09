<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Information')
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 3])
                    ->schema([
                        TextEntry::make('name')
                            ->weight('bold'),
                        TextEntry::make('sku')
                            ->label('SKU')
                            ->copyable(),
                        TextEntry::make('category.name')
                            ->badge(),
                        TextEntry::make('price')
                            ->money('IDR'),
                        TextEntry::make('stock')
                            ->numeric()
                            ->badge()
                            ->color(fn (int $state): string => $state <= 5 ? 'danger' : 'success'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'active' => 'success',
                                'draft' => 'warning',
                                default => 'gray',
                            }),
                        IconEntry::make('is_featured')
                            ->boolean(),
                        TextEntry::make('published_at')
                            ->dateTime(),
                        TextEntry::make('tags')
                            ->badge()
                            ->separator(','),
                    ]),
                Section::make('Description')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('description')
                            ->hiddenLabel()
                            ->html()
                            ->placeholder('No description provided.'),
                    ]),
                Section::make('Variants')
                    ->collapsible()
                    ->schema([
                        RepeatableEntry::make('variants')
                            ->hiddenLabel()
                            ->columns(['default' => 1, 'sm' => 3])
                            ->schema([
                                TextEntry::make('name'),
                                TextEntry::make('size')->placeholder('-'),
                                TextEntry::make('extra_price')->money('IDR'),
                            ]),
                    ]),
                Section::make('Specifications')
                    ->collapsible()
                    ->schema([
                        KeyValueEntry::make('specs')
                            ->hiddenLabel(),
                    ]),
            ]);
    }
}
