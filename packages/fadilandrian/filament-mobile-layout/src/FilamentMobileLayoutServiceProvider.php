<?php

namespace FadilAndrian\FilamentMobileLayout;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\Columns\Column;
use Filament\Tables\Table;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\ServiceProvider;
use WeakMap;

class FilamentMobileLayoutServiceProvider extends ServiceProvider
{
    /**
     * @var WeakMap<Table, bool> | null
     */
    protected static ?WeakMap $compactTables = null;

    /**
     * @var WeakMap<Table, bool> | null
     */
    protected static ?WeakMap $processedActionTables = null;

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
        $this->registerMobileActionOverflowHook();
    }

    protected function registerTableMacros(): void
    {
        $supportsNativeStackedOnMobile = method_exists(Table::class, 'stackedOnMobile');

        if (! Table::hasMacro('compactOnMobile')) {
            Table::macro('compactOnMobile', function (bool | Closure $condition = true) use ($supportsNativeStackedOnMobile): Table {
                /** @var Table $this */
                $enabled = (bool) $this->evaluate($condition);

                FilamentMobileLayoutServiceProvider::setTableCompactOnMobile($this, $enabled);

                if ($supportsNativeStackedOnMobile) {
                    $this->stackedOnMobile($enabled);
                }

                if ($enabled) {
                    $table = $this;

                    $this->extraAttributes(static function () use ($table): array {
                        FilamentMobileLayoutServiceProvider::groupOverflowRecordActionsForMobile($table);

                        return [];
                    }, merge: true);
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

    protected function registerMobileActionOverflowHook(): void
    {
        if (! defined(TablesRenderHook::class . '::CONTENT_BEFORE')) {
            return;
        }

        FilamentView::registerRenderHook(
            constant(TablesRenderHook::class . '::CONTENT_BEFORE'),
            function (?Table $table = null): string {
                if ($table !== null) {
                    static::groupOverflowRecordActionsForMobile($table);
                }

                return '';
            },
        );
    }

    public static function setTableCompactOnMobile(Table $table, bool $enabled): void
    {
        static::$compactTables ??= new WeakMap;
        static::$compactTables[$table] = $enabled;
    }

    public static function isTableCompactOnMobile(Table $table): bool
    {
        return (bool) (static::$compactTables[$table] ?? false);
    }

    public static function groupOverflowRecordActionsForMobile(Table $table): void
    {
        if (! static::isTableCompactOnMobile($table)) {
            return;
        }

        static::$processedActionTables ??= new WeakMap;

        if (static::$processedActionTables[$table] ?? false) {
            return;
        }

        static::$processedActionTables[$table] = true;

        if (! method_exists($table, 'getRecordActions')) {
            return;
        }

        $actions = $table->getRecordActions();

        if ($actions === []) {
            return;
        }

        $flattened = [];
        $hasGroup = false;

        foreach ($actions as $action) {
            if ($action instanceof ActionGroup) {
                $hasGroup = true;

                foreach (static::flattenActionGroup($action) as $groupedAction) {
                    $flattened[] = [
                        'action' => $groupedAction,
                        'fromGroup' => true,
                    ];
                }
            } else {
                $flattened[] = [
                    'action' => $action,
                    'fromGroup' => false,
                ];
            }
        }

        if (! $hasGroup && count($flattened) <= 2) {
            return;
        }

        $updatedActions = [];
        $mobileOverflowItems = [];
        $directActionKeys = [];

        foreach (array_slice($flattened, 0, 2) as $entry) {
            $directActionKeys[spl_object_id($entry['action'])] = true;
        }

        // Preserve original desktop structure (hiding desktop-only overflow/groups below 1024px)
        foreach ($actions as $action) {
            if ($action instanceof ActionGroup) {
                $action->extraDropdownAttributes(['class' => 'fm-mobile-overflow-action'], merge: true);
                $updatedActions[] = $action;

                continue;
            }

            if (! isset($directActionKeys[spl_object_id($action)])) {
                $action->extraAttributes(['class' => 'fm-mobile-overflow-action'], merge: true);
            }

            $updatedActions[] = $action;
        }

        // Promote top 2 actions extracted from desktop ActionGroups for mobile direct display
        foreach (array_slice($flattened, 0, 2) as $entry) {
            if (! $entry['fromGroup']) {
                continue;
            }

            $updatedActions[] = static::cloneActionForMobileDirect($entry['action']);
        }

        // Group 3rd+ actions into a mobile-only ActionGroup in the top-right corner
        foreach (array_slice($flattened, 2) as $entry) {
            $mobileOverflowItems[] = static::cloneActionForMobileDropdown($entry['action']);
        }

        if ($mobileOverflowItems !== []) {
            $updatedActions[] = ActionGroup::make($mobileOverflowItems)
                ->extraDropdownAttributes(['class' => 'fm-mobile-more-action'], merge: true);
        }

        $table->recordActions($updatedActions);
    }

    /**
     * @return array<int, Action>
     */
    protected static function flattenActionGroup(ActionGroup $group): array
    {
        $items = [];

        foreach ($group->getActions() as $action) {
            if ($action instanceof ActionGroup) {
                array_push($items, ...static::flattenActionGroup($action));
            } else {
                $items[] = $action;
            }
        }

        return $items;
    }

    protected static function cloneActionForMobileDirect(Action $action): Action
    {
        return $action
            ->getClone()
            ->group(null)
            ->extraAttributes(['class' => 'fm-mobile-direct-action'], merge: true);
    }

    protected static function cloneActionForMobileDropdown(Action | ActionGroup $action): Action | ActionGroup
    {
        $clone = $action->getClone();

        if ($clone instanceof Action) {
            $clone->group(null)->grouped();
        }

        return $clone;
    }
}
