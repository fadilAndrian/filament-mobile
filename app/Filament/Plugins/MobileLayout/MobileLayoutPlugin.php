<?php

namespace App\Filament\Plugins\MobileLayout;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Column;
use Filament\Tables\Table;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;

class MobileLayoutPlugin implements Plugin
{
    /**
     * @var array<int, array<string, mixed>> | Closure | null
     */
    protected array | Closure | null $bottomNavItems = null;

    /**
     * @var array<int, array<string, mixed>> | Closure | null
     */
    protected array | Closure | null $moreSheetItems = null;

    protected bool $showBottomNav = true;

    protected int $maxAutoBottomNavItems = 4;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'mobile-layout';
    }

    /**
     * @param  array<int, array<string, mixed>> | Closure  $items
     */
    public function bottomNavItems(array | Closure $items): static
    {
        $this->bottomNavItems = $items;

        return $this;
    }

    /**
     * @param  array<int, array<string, mixed>> | Closure  $items
     */
    public function moreSheetItems(array | Closure $items): static
    {
        $this->moreSheetItems = $items;

        return $this;
    }

    public function withoutBottomNav(bool $condition = true): static
    {
        $this->showBottomNav = ! $condition;

        return $this;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getBottomNavItems(): array
    {
        $items = $this->bottomNavItems;

        if ($items instanceof Closure) {
            $items = $items();
        }

        if ($items !== null) {
            return $items;
        }

        return array_slice($this->collectPanelNavigationItems(), 0, $this->maxAutoBottomNavItems);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getMoreSheetItems(): array
    {
        $items = $this->moreSheetItems;

        if ($items instanceof Closure) {
            $items = $items();
        }

        if ($items !== null) {
            return $items;
        }

        $bottomUrls = collect($this->getBottomNavItems())
            ->pluck('url')
            ->filter()
            ->map(fn (string $url): string => $this->normalizeUrl($url))
            ->all();

        $availableItems = collect($this->collectPanelNavigationItems())
            ->reject(fn (array $item): bool => in_array($this->normalizeUrl((string) ($item['url'] ?? '')), $bottomUrls, true))
            ->values();

        if (filament()->hasProfile() && filled($profileUrl = filament()->getProfileUrl())) {
            $normalizedProfileUrl = $this->normalizeUrl($profileUrl);
            $alreadyPresent = $availableItems->contains(
                fn (array $item): bool => $this->normalizeUrl((string) ($item['url'] ?? '')) === $normalizedProfileUrl
            ) || in_array($normalizedProfileUrl, $bottomUrls, true);

            if (! $alreadyPresent) {
                $availableItems->push([
                    'label' => 'Profile',
                    'url' => $profileUrl,
                    'icon' => Heroicon::OutlinedUser,
                    'active' => $this->normalizeUrl(url()->current()) === $normalizedProfileUrl,
                ]);
            }
        }

        return $availableItems->all();
    }

    public function hasBottomNav(): bool
    {
        return $this->showBottomNav;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function collectPanelNavigationItems(): array
    {
        $collected = [];

        /** @var NavigationGroup $group */
        foreach (filament()->getNavigation() as $group) {
            /** @var NavigationItem $item */
            foreach ($group->getItems() as $item) {
                if (! $item->isVisible()) {
                    continue;
                }

                if (filled($url = $item->getUrl())) {
                    $collected[] = $this->mapNavigationItem($item, $url);
                }

                foreach ($item->getChildItems() as $childItem) {
                    if (! $childItem->isVisible()) {
                        continue;
                    }

                    if (filled($childUrl = $childItem->getUrl())) {
                        $collected[] = $this->mapNavigationItem($childItem, $childUrl);
                    }
                }
            }
        }

        return $collected;
    }

    /**
     * @return array<string, mixed>
     */
    protected function mapNavigationItem(NavigationItem $item, string $url): array
    {
        $label = $item->getLabel();

        if ($label instanceof Htmlable) {
            $label = strip_tags($label->toHtml());
        }

        return [
            'label' => (string) $label,
            'url' => $url,
            'icon' => $item->getIcon() ?? Heroicon::OutlinedDocumentText,
            'active' => $item->isActive(),
        ];
    }

    protected function normalizeUrl(string $url): string
    {
        return rtrim($url, '/');
    }

    public function register(Panel $panel): void
    {
        $panel->renderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn () => view('filament.plugins.mobile-layout.styles'),
        );

        $panel->renderHook(
            PanelsRenderHook::LAYOUT_END,
            fn () => $this->hasBottomNav()
                ? view('filament.plugins.mobile-layout.bottom-nav', [
                    'bottomTabs' => $this->getBottomNavItems(),
                    'moreItems' => $this->getMoreSheetItems(),
                ])
                : '',
        );
    }

    public function boot(Panel $panel): void
    {
        if (! Table::hasMacro('compactOnMobile')) {
            Table::macro('compactOnMobile', function (): Table {
                /** @var Table $this */
                return $this
                    ->stackedOnMobile()
                    ->recordClasses('fm-mobile-card');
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
