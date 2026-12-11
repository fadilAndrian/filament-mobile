<?php

namespace FadilAndrian\FilamentMobileLayout;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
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
    protected static ?WeakMap $processedTables = null;

    /**
     * @var WeakMap<Table, bool> | null
     */
    protected static ?WeakMap $processedActionTables = null;

    /**
     * @var WeakMap<Column, string> | null
     */
    protected static ?WeakMap $columnSlots = null;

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

                    $prepare = static function () use ($table): array {
                        FilamentMobileLayoutServiceProvider::prepareCompactMobileTable($table);

                        return [];
                    };

                    // Filament v4 Table::render() evaluates viewData() before index.blade.php snapshots getRecordActions().
                    $this->viewData($prepare);
                    $this->extraAttributes($prepare, merge: true);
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
                FilamentMobileLayoutServiceProvider::setColumnMobileSlot($this, 'title');

                return $this->extraCellAttributes(['class' => 'fm-slot-title'], merge: true);
            });
        }

        if (! Column::hasMacro('mobileSubtitle')) {
            Column::macro('mobileSubtitle', function (): Column {
                /** @var Column $this */
                FilamentMobileLayoutServiceProvider::setColumnMobileSlot($this, 'subtitle');

                return $this->extraCellAttributes(['class' => 'fm-slot-subtitle'], merge: true);
            });
        }

        if (! Column::hasMacro('mobileBadge')) {
            Column::macro('mobileBadge', function (): Column {
                /** @var Column $this */
                FilamentMobileLayoutServiceProvider::setColumnMobileSlot($this, 'badge');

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
                    static::prepareCompactMobileTable($table);
                }

                return '';
            },
        );
    }

    public static function setColumnMobileSlot(Column $column, string $slot): void
    {
        static::$columnSlots ??= new WeakMap;
        static::$columnSlots[$column] = $slot;
    }

    public static function getColumnMobileSlot(Column $column): ?string
    {
        return static::$columnSlots[$column] ?? null;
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

    public static function prepareCompactMobileTable(Table $table): void
    {
        if (! static::isTableCompactOnMobile($table)) {
            return;
        }

        static::$processedTables ??= new WeakMap;

        if (static::$processedTables[$table] ?? false) {
            return;
        }

        static::$processedTables[$table] = true;

        static::assignDefaultMobileSlots($table);
        static::groupOverflowRecordActionsForMobile($table);
    }

    public static function assignDefaultMobileSlots(Table $table): void
    {
        if (! static::isTableCompactOnMobile($table)) {
            return;
        }

        if (method_exists($table, 'hasColumnsLayout') && $table->hasColumnsLayout()) {
            return;
        }

        $visibleColumns = $table->getVisibleColumns();

        foreach ($visibleColumns as $column) {
            if (in_array(static::getColumnMobileSlot($column), ['title', 'subtitle'], true)) {
                return;
            }
        }

        $candidates = [];

        foreach ($visibleColumns as $column) {
            if (static::getColumnMobileSlot($column) === 'badge') {
                continue;
            }

            if (method_exists($column, 'getVisibleFrom') && in_array($column->getVisibleFrom(), ['lg', 'xl', '2xl'], true)) {
                continue;
            }

            if (! ($column instanceof TextColumn)) {
                continue;
            }

            if (method_exists($column, 'isBadge') && $column->isBadge()) {
                continue;
            }

            $candidates[] = $column;

            if (count($candidates) === 2) {
                break;
            }
        }

        if (isset($candidates[0])) {
            $candidates[0]->mobileTitle();
        }

        if (isset($candidates[1])) {
            $candidates[1]->mobileSubtitle();
        }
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
                    if ($groupedAction->isBulk()) {
                        continue;
                    }

                    $flattened[] = [
                        'action' => $groupedAction,
                        'fromGroup' => true,
                    ];
                }
            } elseif (! $action->isBulk()) {
                $flattened[] = [
                    'action' => $action,
                    'fromGroup' => false,
                ];
            }
        }

        if (! $hasGroup && count($flattened) <= 2) {
            return;
        }

        $directEntries = array_slice($flattened, 0, 2);
        $overflowEntries = array_slice($flattened, 2);

        $directActionKeys = [];

        foreach ($directEntries as $entry) {
            $directActionKeys[spl_object_id($entry['action'])] = true;
        }

        // Clone mobile direct & overflow actions BEFORE marking desktop originals as hidden on mobile
        $mobileDirectActions = [];

        foreach ($directEntries as $entry) {
            if ($entry['fromGroup']) {
                $mobileDirectActions[] = static::cloneActionForMobileDirect($entry['action']);
            }
        }

        $mobileOverflowItems = [];

        foreach ($overflowEntries as $entry) {
            $mobileOverflowItems[] = static::cloneActionForMobileDropdown($entry['action']);
        }

        $updatedActions = [];

        // Preserve original desktop structure (hiding desktop-only overflow/groups below 1024px)
        foreach ($actions as $action) {
            if ($action instanceof ActionGroup) {
                if (method_exists($action, 'extraDropdownAttributes')) {
                    $action->extraDropdownAttributes(['class' => 'fm-mobile-overflow-action'], merge: true);
                }

                $action->extraAttributes(['class' => 'fm-mobile-desktop-group'], merge: true);
                $updatedActions[] = $action;

                continue;
            }

            if (! $action->isBulk() && ! isset($directActionKeys[spl_object_id($action)])) {
                $action->extraAttributes(['class' => 'fm-mobile-overflow-action'], merge: true);
            }

            $updatedActions[] = $action;
        }

        array_push($updatedActions, ...$mobileDirectActions);

        if ($mobileOverflowItems !== []) {
            $mobileMoreGroup = ActionGroup::make($mobileOverflowItems)
                ->extraAttributes(['class' => 'fm-mobile-more-action'], merge: true);

            if (method_exists($mobileMoreGroup, 'extraDropdownAttributes')) {
                $mobileMoreGroup->extraDropdownAttributes(['class' => 'fm-mobile-more-action'], merge: true);
            }

            $updatedActions[] = $mobileMoreGroup;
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
            ->defaultView(Action::LINK_VIEW)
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
