<?php

namespace FadilAndrian\FilamentMobileLayout;

use Closure;
use Filament\Tables\Columns\Column;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\ServiceProvider;

class FilamentMobileLayoutServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'filament-mobile-layout');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/filament-mobile-layout'),
            ], 'filament-mobile-layout-views');
        }

        $this->registerTableMacros();
    }

    protected function registerTableMacros(): void
    {
        $supportsNativeStackedOnMobile = method_exists(Table::class, 'stackedOnMobile');

        if (! Table::hasMacro('compactOnMobile')) {
            Table::macro('compactOnMobile', function (bool | Closure $condition = true) use ($supportsNativeStackedOnMobile): Table {
                /** @var Table $this */
                $enabled = (bool) $this->evaluate($condition);

                if ($supportsNativeStackedOnMobile) {
                    $this->stackedOnMobile($enabled);
                }

                return $this->recordClasses($enabled ? 'fm-mobile-card' : null);
            });
        }

        // Filament v4.0-v4.6 and v5.0-v5.1 lack stackedOnMobile() and .fi-ta-cell-label DOM wrappers.
        if (! $supportsNativeStackedOnMobile) {
            Column::configureUsing(function (Column $column): void {
                $column->extraCellAttributes(function (Column $column): array {
                    $label = $column->getLabel();

                    if ($label instanceof Htmlable) {
                        $label = trim(strip_tags($label->toHtml()));
                    }

                    return filled($label) ? ['data-fm-label' => (string) $label] : [];
                }, merge: true);
            });
        }

        if (! Column::hasMacro('mobileTitle')) {
            Column::macro('mobileTitle', function (): Column {
                /** @var Column $this */
                return $this->extraCellAttributes(['class' => 'fm-slot-title'], merge: true);
            });
        }

        if (! Column::hasMacro('mobileSubtitle')) {
            Column::macro('mobileSubtitle', function (): Column {
                /** @var Column $this */
                return $this->extraCellAttributes(['class' => 'fm-slot-subtitle'], merge: true);
            });
        }

        if (! Column::hasMacro('mobileBadge')) {
            Column::macro('mobileBadge', function (): Column {
                /** @var Column $this */
                return $this->extraCellAttributes(['class' => 'fm-slot-badge'], merge: true);
            });
        }
    }
}
