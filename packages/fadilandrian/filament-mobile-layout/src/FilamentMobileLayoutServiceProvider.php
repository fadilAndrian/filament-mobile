<?php

namespace FadilAndrian\FilamentMobileLayout;

use Closure;
use Filament\Tables\Columns\Column;
use Filament\Tables\Table;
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
        if (! Table::hasMacro('compactOnMobile')) {
            Table::macro('compactOnMobile', function (bool | Closure $condition = true): Table {
                /** @var Table $this */
                $enabled = (bool) $this->evaluate($condition);

                return $this
                    ->stackedOnMobile($enabled)
                    ->recordClasses($enabled ? 'fm-mobile-card' : null);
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
