# Filament Mobile Layout

[![Latest Version on Packagist](https://img.shields.io/packagist/v/fadilandrian/filament-mobile-layout.svg?style=flat-square)](https://packagist.org/packages/fadilandrian/filament-mobile-layout)
[![Total Downloads](https://img.shields.io/packagist/dt/fadilandrian/filament-mobile-layout.svg?style=flat-square)](https://packagist.org/packages/fadilandrian/filament-mobile-layout)
[![License: MIT](https://img.shields.io/packagist/l/fadilandrian/filament-mobile-layout.svg?style=flat-square)](LICENSE)

A zero-build-step Filament v4 & v5 plugin providing:

- **Mobile Bottom Navigation Bar (`< 1024px`)** with safe-area support and SPA (`wire:navigate`) support
- **"More" Bottom Sheet** featuring a pinned user header with a built-in Grid/List view switch (persisted in `localStorage`), a scrollable menu area (icon grid or compact list with configurable columns) auto-synced from the remaining available panel navigation items (+ Profile), and a pinned Log Out button
- **Automatic Compact Mobile Card Tables** for **all** Filament tables via `Table::configureUsing(...)` — keeping standard Filament tables on desktop (`>= 1024px`) and transforming into clean cards below `1024px` (`1` column on `< 640px`, `2` columns on `640px–1023px`) while preserving `TextColumn::make()`, `visibleFrom()`, sorting, selection checkboxes, and action buttons

## Screenshots

| Compact Table Cards | Row More Actions (`⋮`) | More Sheet (Grid) | More Sheet (List) |
| :---: | :---: | :---: | :---: |
| ![Compact Mobile Table Cards](https://raw.githubusercontent.com/fadilAndrian/filament-mobile-layout/main/art/compact-table-cards.jpg) | ![Compact Table More Actions](https://raw.githubusercontent.com/fadilAndrian/filament-mobile-layout/main/art/compact-table-more-action.jpg) | ![More Bottom Sheet Grid Layout](https://raw.githubusercontent.com/fadilAndrian/filament-mobile-layout/main/art/more-sheet-grid.jpg) | ![More Bottom Sheet List Layout](https://raw.githubusercontent.com/fadilAndrian/filament-mobile-layout/main/art/more-sheet-list.jpg) |

## Requirements

- PHP `^8.2`
- Filament `^4.0` or `^5.0`

## Installation

Install the package via Composer:

```bash
composer require fadilandrian/filament-mobile-layout
```

Optionally, publish the Blade views if you want to customize the styles or bottom navigation markup:

```bash
php artisan vendor:publish --tag=filament-mobile-layout-views
```

## Usage

Register the plugin in your Filament `PanelProvider` (e.g. `app/Providers/Filament/AdminPanelProvider.php`):

```php
use FadilAndrian\FilamentMobileLayout\MobileLayoutPlugin;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(
            MobileLayoutPlugin::make()
                ->fromNavigation([0, 4, 2, 3]), // or [Dashboard::class, OrderResource::class, ...]
        );
}
```

By default, the plugin automatically picks up to the first 4 visible panel navigation items for the bottom bar, puts the remaining items (+ Profile & Log Out) into the **More** bottom sheet, hides the mobile sidebar toggle below `1024px`, and renders all Filament tables as compact mobile cards below `1024px`.

### Plugin Configuration

```php
MobileLayoutPlugin::make()
    // Pick bottom bar items by 0-based index, Resource/Page class, label, or leading count
    ->fromNavigation(4)

    // Or define custom bottom bar / More sheet items explicitly
    ->bottomNavItems([
        [
            'label' => 'Home',
            'url' => '/admin',
            'icon' => \Filament\Support\Icons\Heroicon::OutlinedHome,
        ],
    ])
    ->moreSheetItems([
        // ...
    ])

    // "More" sheet layout & columns
    ->moreSheetLayout('grid')       // 'grid' (default) or 'list'
    ->moreSheetAsList()             // Shorthand for ->moreSheetLayout('list')
    ->moreSheetColumns(3)           // e.g. 4 or ['default' => 2, 'sm' => 4]
    ->withoutMoreLayoutToggle()     // Hide the Grid/List switch button in the More header

    // Visibility & layout toggles
    ->withoutBottomNav()            // Disable bottom navigation bar & More sheet
    ->withoutCompactTables()        // Disable global auto-compact mobile tables
    ->hideMobileSidebarToggle(false)// Keep Filament's mobile sidebar toggle visible
    ->withoutProfileInMore()        // Hide Profile tile from the More sheet
    ->withoutLogoutInMore()         // Hide Log Out button from the More sheet
```

### Optional Card Header Slots

You can optionally mark columns with `->mobileTitle()`, `->mobileSubtitle()`, and `->mobileBadge()` for a structured card header:

```php
$table->columns([
    TextColumn::make('order_number')->mobileTitle(),
    TextColumn::make('customer.name')->mobileSubtitle(),
    TextColumn::make('status')->badge()->mobileBadge(),
    TextColumn::make('payment_method')->visibleFrom('lg'),
    TextColumn::make('ordered_at')->date('d M Y'),
    TextColumn::make('total')->money('IDR'),
]);
```

### Opting Out

- Opt out for a single table: `$table->compactOnMobile(false)`
- Disable global auto-compact tables and opt in per table with `$table->compactOnMobile()`:
  ```php
  MobileLayoutPlugin::make()->withoutCompactTables()
  ```

---

## Technical Reference

### Architecture & Lifecycle

1. **Service Provider (`FadilAndrian\FilamentMobileLayout\FilamentMobileLayoutServiceProvider`)**
   - Loads package views under the `filament-mobile-layout` namespace and registers the `filament-mobile-layout-views` publish tag.
   - Registers macros on `Filament\Tables\Table` and `Filament\Tables\Columns\Column`:
     - `Table::compactOnMobile(bool | Closure $condition = true)`
     - `Column::mobileTitle()` — adds `.fm-slot-title` via `extraCellAttributes(['class' => 'fm-slot-title'], merge: true)`
     - `Column::mobileSubtitle()` — adds `.fm-slot-subtitle` via `extraCellAttributes(['class' => 'fm-slot-subtitle'], merge: true)`
     - `Column::mobileBadge()` — adds `.fm-slot-badge` via `extraCellAttributes(['class' => 'fm-slot-badge'], merge: true)`
   - **Automatic mobile card header & action overflow (`prepareCompactMobileTable()`):** When a table uses `compactOnMobile()`:
     - If no column explicitly sets `mobileTitle()` / `mobileSubtitle()` (and the table does not use `Split`/`Stack` columns layout), the first 2 mobile-visible non-badge `TextColumn`s are automatically assigned `.fm-slot-title` and `.fm-slot-subtitle` so every table shares the clean card header layout.
     - Remaining visible columns render in a 2-column label-value grid, with bulk selection checkboxes in the top-left, the top 2 direct record actions styled as side-by-side full-width buttons at the bottom (supporting both `->button()` and standard table link actions), and 3rd+ actions (including actions inside a desktop `ActionGroup`, skipping `BulkAction`) grouped into a top-right mobile `ActionGroup` (`.fm-mobile-more-action`), while desktop (`>= 1024px`) preserves original actions and `.fm-mobile-desktop-group` triggers unchanged.
     - When `mobileBadge()` is used, the badge stays anchored in the top-right header when there is no More action (`<= 2` actions), and automatically falls back into its natural 2-column body grid order (with its column label) when `.fm-mobile-more-action` is present so the two never collide.
   - **Filament v4.0–v4.6 / v5.0–v5.1 compatibility:** On versions prior to native `Table::stackedOnMobile()` (`v4.7+` / `v5.2+`), `compactOnMobile()` skips calling `stackedOnMobile()` and the service provider registers a `Column::configureUsing()` hook to populate `data-fm-label` attributes so mobile cards still display field labels via CSS `[data-fm-label]::before`.

2. **Plugin Registration & Boot (`FadilAndrian\FilamentMobileLayout\MobileLayoutPlugin`)**
   - Plugin ID: `'filament-mobile-layout'` (accessible via `MobileLayoutPlugin::get()`).
   - `register(Panel $panel)`:
     - Injects `filament-mobile-layout::styles` at `PanelsRenderHook::STYLES_AFTER`.
     - Injects `filament-mobile-layout::bottom-nav` at `PanelsRenderHook::LAYOUT_END` when bottom navigation is enabled.
   - `boot(Panel $panel)`:
     - Applies `Table::configureUsing(fn (Table $table) => $table->compactOnMobile())` when compact mobile tables are enabled.

### `MobileLayoutPlugin` API Reference

| Method | Signature | Default | Description |
| --- | --- | --- | --- |
| `fromNavigation()` | `array<int, int \| string> \| int \| Closure` | `null` (first 4 items) | Selects panel navigation items for the bottom bar by 0-based index, Resource/Page FQCN, label, or leading count. |
| `bottomNavItems()` | `array<int, array<string, mixed>> \| Closure` | `null` | Replaces auto-collected bottom navigation items with explicit item arrays. |
| `moreSheetItems()` | `array<int, array<string, mixed>> \| Closure` | `null` | Replaces auto-collected "More" sheet items with explicit item arrays. |
| `moreSheetLayout()` | `string \| Closure` | `'grid'` | Sets the "More" menu layout (`'grid'` for icon tiles, `'list'` for horizontal rows). |
| `moreSheetAsList()` | `bool $condition = true` | `false` | Shorthand for switching the "More" sheet between `'list'` (`true`) and `'grid'` (`false`). |
| `moreSheetColumns()` | `int \| array<string, int> \| Closure` | `3` (`grid`) / `1` (`list`) | Sets column count in the "More" sheet. Supports an integer or breakpoint map (`default`, `sm`, `md`). |
| `withoutBottomNav()` | `bool $condition = true` | `false` | Disables rendering the bottom navigation bar and "More" sheet. |
| `withoutCompactTables()` | `bool $condition = true` | `false` | Disables global `Table::configureUsing` mobile card styling. |
| `hideMobileSidebarToggle()` | `bool $condition = true` | `true` | Hides Filament's sidebar & mobile drawer toggle below `1024px`. |
| `withoutProfileInMore()` | `bool $condition = true` | `false` | Excludes the auto-appended Profile item from the "More" sheet. |
| `withoutLogoutInMore()` | `bool $condition = true` | `false` | Hides the Log Out form button from the "More" sheet footer. |
| `withoutMoreLayoutToggle()` | `bool $condition = true` | `false` | Hides the user Grid/List layout toggle switch in the "More" sheet header and locks the configured layout. |

### Custom Item Array Schema

Each item passed to `bottomNavItems()` or `moreSheetItems()` supports:

```php
[
    'label' => 'Orders',                                         // Required: display label
    'url' => '/admin/orders',                                    // Required: target URL
    'icon' => \Filament\Support\Icons\Heroicon::OutlinedShoppingBag, // Required: BackedEnum or icon string
    'active' => true,                                            // Optional: explicit active state (bool)
    'activeRoute' => 'filament.admin.resources.orders.*',        // Optional: route pattern when 'active' is omitted
]
```

### Responsive Breakpoints & "More" Sheet Scroll Behavior

- **`< 1024px` (`max-width: 1023px`):**
  - Displays `.fm-mobile-nav-root` (`.fm-bottom-bar` at `z-index: 25`, staying below Filament sidebars at `z-30` and modals/slide-overs at `z-40`/`z-50`) and adds `padding-bottom: 5.5rem` to `.fi-main` so page content clears the fixed bottom bar.
  - Transforms tables containing `tr.fm-mobile-card` into mobile card grids (`1` column at `< 640px`, `2` columns at `640px–1023px`), hiding `visibleFrom('lg' | 'xl' | '2xl')` columns and respecting `sm:fi-visible`, `md:fi-visible`, `sm:fi-hidden`, and `md:fi-hidden`.
  - Places row bulk-selection checkboxes (`.fi-ta-selection-cell`) in the **top-left corner** of each mobile card, places the "More" action dropdown (`.fi-dropdown` / `.fm-mobile-more-action`) in the **top-right corner** (with `.fm-slot-badge` positioned top-right only when `.fm-mobile-more-action` is absent, otherwise returning to its natural body grid order), and renders up to the top 2 direct record actions as equal-width side-by-side buttons at the card footer (1st outlined, 2nd primary-filled for standard link actions).
- **`>= 1024px` (`min-width: 1024px`):**
  - Hides `.fm-mobile-nav-root` completely and keeps Filament's standard desktop table and sidebar layout intact.
- **"More" Bottom Sheet Structure:**
  - `.fm-sheet-panel` uses a flex column bounded to `max-height: 82dvh` (with `82vh` fallback).
  - `.fm-sheet-header` (user avatar, name, email, and `.fm-layout-switch` Grid/List toggle) and `.fm-sheet-footer` (Log Out button) remain pinned while `.fm-sheet-body` scrolls vertically (`overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch;`).
  - User switch preference is persisted under `localStorage` key `fm-more-layout` unless disabled via `withoutMoreLayoutToggle()`.
  - Column counts are driven via inline CSS custom properties (`--fm-more-columns`, `--fm-more-columns-sm`, `--fm-more-columns-md`) on `.fm-sheet-grid` / `.fm-sheet-list`.

### Upgrading with Published Views

If you previously published views to `resources/views/vendor/filament-mobile-layout`, re-publish after upgrading so new layout features (such as scrollable "More" sheet, list layout, and v4 fallback CSS) take effect:

```bash
php artisan vendor:publish --tag=filament-mobile-layout-views --force
php artisan view:clear
```

## License

The MIT License (MIT). Please see [LICENSE](LICENSE) for more information.
