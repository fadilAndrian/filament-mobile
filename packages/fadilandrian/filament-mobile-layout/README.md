# Filament Mobile Layout

A zero-build-step Filament v5 plugin providing:

- **Mobile Bottom Navigation Bar (`< 1024px`)** with safe-area support and SPA (`wire:navigate`) support
- **"More" Bottom Sheet** featuring user avatar, name, email, a 3-column icon grid auto-synced from the remaining available panel navigation items (+ Profile), and a Log Out button
- **Automatic Compact Mobile Card Tables** for **all** Filament tables via `Table::configureUsing(...)` — keeping standard Filament tables on desktop (`>= 1024px`) and transforming into clean cards below `1024px` (`1` column on `< 640px`, `2` columns on `640px–1023px`) while preserving `TextColumn::make()`, `visibleFrom()`, sorting, selection checkboxes, and action buttons

## Usage

Register the plugin in your `AdminPanelProvider`:

```php
use FadilAndrian\FilamentMobileLayout\MobileLayoutPlugin;

$panel->plugin(
    MobileLayoutPlugin::make()
        ->fromNavigation([0, 4, 2, 3]), // or [Dashboard::class, OrderResource::class, ...]
);
```

All standard Filament tables in the panel will automatically render as compact mobile cards below `1024px`.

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
- Disable global auto-compact tables (opt-in per table with `$table->compactOnMobile()`):
  ```php
  MobileLayoutPlugin::make()->withoutCompactTables()
  ```
