# Filament Mobile Layout

[![Latest Version on Packagist](https://img.shields.io/packagist/v/fadilandrian/filament-mobile-layout.svg?style=flat-square)](https://packagist.org/packages/fadilandrian/filament-mobile-layout)
[![Total Downloads](https://img.shields.io/packagist/dt/fadilandrian/filament-mobile-layout.svg?style=flat-square)](https://packagist.org/packages/fadilandrian/filament-mobile-layout)
[![License: MIT](https://img.shields.io/packagist/l/fadilandrian/filament-mobile-layout.svg?style=flat-square)](LICENSE)

A zero-build-step Filament v4 & v5 plugin providing:

- **Mobile Bottom Navigation Bar (`< 1024px`)** with safe-area support and SPA (`wire:navigate`) support
- **"More" Bottom Sheet** featuring a pinned user header, a scrollable menu area (icon grid or compact list with configurable columns) auto-synced from the remaining available panel navigation items (+ Profile), and a pinned Log Out button
- **Automatic Compact Mobile Card Tables** for **all** Filament tables via `Table::configureUsing(...)` — keeping standard Filament tables on desktop (`>= 1024px`) and transforming into clean cards below `1024px` (`1` column on `< 640px`, `2` columns on `640px–1023px`) while preserving `TextColumn::make()`, `visibleFrom()`, sorting, selection checkboxes, and action buttons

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

## License

The MIT License (MIT). Please see [LICENSE](LICENSE) for more information.
