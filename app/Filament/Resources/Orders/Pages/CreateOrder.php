<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Support\Icons\Heroicon;

class CreateOrder extends CreateRecord
{
    use HasWizard;

    protected static string $resource = OrderResource::class;

    protected function getSteps(): array
    {
        return [
            Step::make('Order Details')
                ->description('Customer, payment method & status')
                ->icon(Heroicon::OutlinedDocumentText)
                ->schema([
                    OrderForm::getDetailsSection(),
                ]),
            Step::make('Line Items')
                ->description('Select products & quantities')
                ->icon(Heroicon::OutlinedShoppingCart)
                ->schema([
                    OrderForm::getItemsSection(),
                ]),
            Step::make('Shipping & Totals')
                ->description('Address, shipping cost & notes')
                ->icon(Heroicon::OutlinedTruck)
                ->schema([
                    OrderForm::getShippingSection(),
                ]),
        ];
    }
}
