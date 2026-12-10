<?php

namespace FadilAndrian\FilamentMobileLayout;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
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
     * @var array<int, int | string> | int | Closure | null
     */
    protected array | int | Closure | null $fromNavigation = null;

    /**
     * @var array<int, array<string, mixed>> | Closure | null
     */
    protected array | Closure | null $moreSheetItems = null;

    /**
     * @var int | array<string, int> | Closure | null
     */
    protected int | array | Closure | null $moreSheetColumns = null;

    protected string | Closure $moreSheetLayout = 'grid';

    protected bool $showBottomNav = true;

    protected bool $compactTablesOnMobile = true;

    protected bool $hideMobileSidebarToggle = true;

    protected bool $includeProfileInMore = true;

    protected bool $includeLogoutInMore = true;

    protected bool $allowMoreLayoutToggle = true;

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
        return 'filament-mobile-layout';
    }

    /**
     * Select which panel navigation items appear in the bottom navbar.
     * Accepts 0-based indices (e.g. [0, 4, 2, 3]), Resource/Page class names,
     * item labels, or an integer count of leading items.
     *
     * @param  array<int, int | string> | int | Closure  $selection
     */
    public function fromNavigation(array | int | Closure $selection): static
    {
        $this->fromNavigation = $selection;

        return $this;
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

    /**
     * @param  int | array<string, int> | Closure  $columns
     */
    public function moreSheetColumns(int | array | Closure $columns): static
    {
        $this->moreSheetColumns = $columns;

        return $this;
    }

    public function moreSheetLayout(string | Closure $layout): static
    {
        $this->moreSheetLayout = $layout;

        return $this;
    }

    public function moreSheetAsList(bool $condition = true): static
    {
        $this->moreSheetLayout = $condition ? 'list' : 'grid';

        return $this;
    }

    public function withoutBottomNav(bool $condition = true): static
    {
        $this->showBottomNav = ! $condition;

        return $this;
    }

    public function withoutCompactTables(bool $condition = true): static
    {
        $this->compactTablesOnMobile = ! $condition;

        return $this;
    }

    public function hideMobileSidebarToggle(bool $condition = true): static
    {
        $this->hideMobileSidebarToggle = $condition;

        return $this;
    }

    public function withoutProfileInMore(bool $condition = true): static
    {
        $this->includeProfileInMore = ! $condition;

        return $this;
    }

    public function withoutLogoutInMore(bool $condition = true): static
    {
        $this->includeLogoutInMore = ! $condition;

        return $this;
    }

    public function withoutMoreLayoutToggle(bool $condition = true): static
    {
        $this->allowMoreLayoutToggle = ! $condition;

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

        $panelItems = $this->collectPanelNavigationItems();
        $selection = $this->fromNavigation instanceof Closure
            ? ($this->fromNavigation)()
            : $this->fromNavigation;

        if ($selection === null) {
            return array_slice($panelItems, 0, $this->maxAutoBottomNavItems);
        }

        if (is_int($selection)) {
            return array_slice($panelItems, 0, max(0, $selection));
        }

        return $this->resolveSelectedNavigationItems($panelItems, $selection);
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

        if ($this->includeProfileInMore && filament()->hasProfile() && filled($profileUrl = filament()->getProfileUrl())) {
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

    public function hasCompactTables(): bool
    {
        return $this->compactTablesOnMobile;
    }

    public function shouldHideMobileSidebarToggle(): bool
    {
        return $this->hideMobileSidebarToggle;
    }

    public function shouldIncludeLogoutInMore(): bool
    {
        return $this->includeLogoutInMore;
    }

    public function shouldAllowMoreLayoutToggle(): bool
    {
        return $this->allowMoreLayoutToggle;
    }

    public function getMoreSheetLayout(): string
    {
        $layout = $this->moreSheetLayout instanceof Closure
            ? ($this->moreSheetLayout)()
            : $this->moreSheetLayout;

        $normalized = strtolower(trim((string) $layout));

        return match ($normalized) {
            'list' => 'list',
            default => 'grid',
        };
    }

    /**
     * @return array{default: int, sm?: int, md?: int}
     */
    public function getMoreSheetColumns(?string $layout = null): array
    {
        $columns = $this->moreSheetColumns instanceof Closure
            ? ($this->moreSheetColumns)()
            : $this->moreSheetColumns;

        $resolvedLayout = $layout ?? $this->getMoreSheetLayout();
        $defaultCount = $resolvedLayout === 'list' ? 1 : 3;

        if ($columns === null) {
            return ['default' => $defaultCount];
        }

        if (is_int($columns)) {
            return ['default' => max(1, $columns)];
        }

        $resolved = [
            'default' => max(1, (int) ($columns['default'] ?? $defaultCount)),
        ];

        foreach (['sm', 'md'] as $breakpoint) {
            if (isset($columns[$breakpoint])) {
                $resolved[$breakpoint] = max(1, (int) $columns[$breakpoint]);
            }
        }

        return $resolved;
    }

    /**
     * @param  array<int, array<string, mixed>>  $panelItems
     * @param  array<int, int | string>  $selection
     * @return array<int, array<string, mixed>>
     */
    protected function resolveSelectedNavigationItems(array $panelItems, array $selection): array
    {
        $selected = [];
        $seenUrls = [];

        foreach ($selection as $selector) {
            $match = null;

            if (is_int($selector)) {
                $match = $panelItems[$selector] ?? null;
            } elseif (is_string($selector)) {
                if (
                    class_exists($selector) &&
                    method_exists($selector, 'getUrl') &&
                    (! method_exists($selector, 'canAccess') || $selector::canAccess())
                ) {
                    $targetUrl = $this->normalizeUrl((string) $selector::getUrl());

                    $match = collect($panelItems)->first(
                        fn (array $item): bool => $this->normalizeUrl((string) ($item['url'] ?? '')) === $targetUrl
                    );
                } else {
                    $match = collect($panelItems)->first(
                        fn (array $item): bool => strcasecmp((string) ($item['label'] ?? ''), $selector) === 0
                    );
                }
            }

            if ($match === null) {
                continue;
            }

            $normalizedUrl = $this->normalizeUrl((string) ($match['url'] ?? ''));

            if (in_array($normalizedUrl, $seenUrls, true)) {
                continue;
            }

            $seenUrls[] = $normalizedUrl;
            $selected[] = $match;
        }

        return $selected;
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
            fn () => view('filament-mobile-layout::styles'),
        );

        $panel->renderHook(
            PanelsRenderHook::LAYOUT_END,
            fn () => $this->hasBottomNav()
                ? view('filament-mobile-layout::bottom-nav', [
                    'bottomTabs' => $this->getBottomNavItems(),
                    'moreItems' => $this->getMoreSheetItems(),
                    'hideMobileSidebarToggle' => $this->shouldHideMobileSidebarToggle(),
                    'showLogout' => $this->shouldIncludeLogoutInMore(),
                    'allowMoreLayoutToggle' => $this->shouldAllowMoreLayoutToggle(),
                    'moreColumns' => $this->getMoreSheetColumns(),
                    'moreGridColumns' => $this->getMoreSheetColumns('grid'),
                    'moreListColumns' => $this->getMoreSheetColumns('list'),
                    'moreLayout' => $this->getMoreSheetLayout(),
                ])
                : '',
        );
    }

    public function boot(Panel $panel): void
    {
        if ($this->hasCompactTables()) {
            Table::configureUsing(function (Table $table): void {
                $table->compactOnMobile();
            });
        }
    }
}
