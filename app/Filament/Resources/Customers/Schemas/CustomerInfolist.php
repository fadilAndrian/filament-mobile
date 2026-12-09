<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer Overview')
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 3])
                    ->schema([
                        TextEntry::make('name')
                            ->weight('bold'),
                        TextEntry::make('email')
                            ->icon(Heroicon::OutlinedEnvelope)
                            ->copyable(),
                        TextEntry::make('phone')
                            ->icon(Heroicon::OutlinedPhone)
                            ->copyable(),
                        TextEntry::make('company')
                            ->placeholder('-'),
                        TextEntry::make('city')
                            ->placeholder('-'),
                        TextEntry::make('country'),
                        TextEntry::make('segment')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'vip' => 'warning',
                                'regular' => 'info',
                                default => 'gray',
                            }),
                        TextEntry::make('total_spent')
                            ->money('IDR'),
                        IconEntry::make('is_verified')
                            ->boolean()
                            ->label('Verified'),
                    ]),
                Section::make('Notes')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('notes')
                            ->hiddenLabel()
                            ->placeholder('No notes recorded.'),
                    ]),
            ]);
    }
}
