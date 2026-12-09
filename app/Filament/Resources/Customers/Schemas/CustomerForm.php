<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile')
                    ->columns(['default' => 1, 'sm' => 2])
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(50),
                        TextInput::make('company')
                            ->maxLength(255),
                    ]),
                Section::make('Location & Segment')
                    ->columns(['default' => 1, 'sm' => 2])
                    ->schema([
                        TextInput::make('city')
                            ->maxLength(255),
                        TextInput::make('country')
                            ->default('Indonesia')
                            ->maxLength(255),
                        Select::make('segment')
                            ->options([
                                'vip' => 'VIP',
                                'regular' => 'Regular',
                                'new' => 'New',
                            ])
                            ->default('regular')
                            ->required(),
                        TextInput::make('total_spent')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),
                        Toggle::make('is_verified')
                            ->label('Verified Account')
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
