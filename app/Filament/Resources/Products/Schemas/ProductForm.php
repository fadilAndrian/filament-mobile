<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Product Details')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('General')
                            ->icon(Heroicon::OutlinedInformationCircle)
                            ->columns(['default' => 1, 'sm' => 2])
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('sku')
                                    ->label('SKU')
                                    ->required()
                                    ->unique(ignoreRecord: true),
                                Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload(),
                                Select::make('status')
                                    ->options([
                                        'draft' => 'Draft',
                                        'active' => 'Active',
                                        'archived' => 'Archived',
                                    ])
                                    ->default('active')
                                    ->required(),
                                TagsInput::make('tags')
                                    ->placeholder('Add tag...')
                                    ->columnSpanFull(),
                                RichEditor::make('description')
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Pricing & Inventory')
                            ->icon(Heroicon::OutlinedCurrencyDollar)
                            ->columns(['default' => 1, 'sm' => 2])
                            ->schema([
                                TextInput::make('price')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required()
                                    ->default(0),
                                TextInput::make('stock')
                                    ->numeric()
                                    ->required()
                                    ->default(0),
                                DateTimePicker::make('published_at')
                                    ->native(false),
                                Toggle::make('is_featured')
                                    ->label('Featured Product')
                                    ->inline(false),
                            ]),
                        Tab::make('Variants & Specs')
                            ->icon(Heroicon::OutlinedSquares2x2)
                            ->schema([
                                Repeater::make('variants')
                                    ->columns(['default' => 1, 'sm' => 3])
                                    ->schema([
                                        TextInput::make('name')
                                            ->placeholder('e.g. Midnight Black')
                                            ->required(),
                                        TextInput::make('size')
                                            ->placeholder('e.g. M / 42mm'),
                                        TextInput::make('extra_price')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->default(0),
                                    ])
                                    ->addActionLabel('Add Variant'),
                                KeyValue::make('specs')
                                    ->keyLabel('Specification')
                                    ->valueLabel('Value')
                                    ->reorderable(),
                            ]),
                    ]),
            ]);
    }
}
