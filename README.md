# Filament Mobile

A Filament v5 Mobile Responsive Lab & demo application showcasing the [`fadilandrian/filament-mobile-layout`](packages/fadilandrian/filament-mobile-layout/README.md) plugin.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/fadilandrian/filament-mobile-layout.svg?style=flat-square)](https://packagist.org/packages/fadilandrian/filament-mobile-layout)
[![Total Downloads](https://img.shields.io/packagist/dt/fadilandrian/filament-mobile-layout.svg?style=flat-square)](https://packagist.org/packages/fadilandrian/filament-mobile-layout)
[![License: MIT](https://img.shields.io/packagist/l/fadilandrian/filament-mobile-layout.svg?style=flat-square)](packages/fadilandrian/filament-mobile-layout/LICENSE)

## About

This repository contains:

- **`packages/fadilandrian/filament-mobile-layout`** — Standalone zero-build-step Filament v4 & v5 plugin adding a mobile bottom navigation bar (`< 1024px`), a scrollable "More" bottom sheet (icon grid or list layout with configurable columns) synced with panel navigation, and automatic compact mobile card tables.
- **Filament v5 Mobile Lab** — Sample Laravel 13 + Filament v5 application (`Orders`, `Products`, `Customers`, `Categories`, `MobileLab`, and dashboard widgets) used to test and preview mobile layouts.

## Installing the Plugin in Your Project

The plugin is published on Packagist as [`fadilandrian/filament-mobile-layout`](https://packagist.org/packages/fadilandrian/filament-mobile-layout).

### Requirements

- PHP `^8.2`
- Filament `^4.0` or `^5.0`

### 1. Install via Composer

```bash
composer require fadilandrian/filament-mobile-layout
```

### 2. Register in Your Panel Provider

Add `MobileLayoutPlugin` to your Filament panel (for example `app/Providers/Filament/AdminPanelProvider.php`):

```php
use FadilAndrian\FilamentMobileLayout\MobileLayoutPlugin;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(
            MobileLayoutPlugin::make()
                ->fromNavigation(4),
        );
}
```

### 3. Optional: Publish Views

```bash
php artisan vendor:publish --tag=filament-mobile-layout-views
```

For full plugin options (`bottomNavItems`, `moreSheetItems`, `moreSheetLayout()`, `moreSheetAsList()`, `moreSheetColumns()`, `mobileTitle()`, `mobileSubtitle()`, `mobileBadge()`, `compactOnMobile()`), architecture notes, and CSS hook reference, see the [package documentation](packages/fadilandrian/filament-mobile-layout/README.md).

## Running the Mobile Lab Locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open `/admin` and sign in with the seeded demo account:

- **Email:** `admin@example.com`
- **Password:** `password`

Run the test suite:

```bash
php artisan test
```

## License

The `fadilandrian/filament-mobile-layout` package is open-sourced under the [MIT license](packages/fadilandrian/filament-mobile-layout/LICENSE).
