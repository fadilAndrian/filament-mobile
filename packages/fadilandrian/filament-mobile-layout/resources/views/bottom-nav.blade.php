@props([
    'bottomTabs' => [],
    'moreItems' => [],
    'hideMobileSidebarToggle' => true,
    'showLogout' => true,
    'allowMoreLayoutToggle' => true,
    'moreColumns' => null,
    'moreGridColumns' => null,
    'moreListColumns' => null,
    'moreLayout' => 'grid',
])

@php
    use Filament\Support\Icons\Heroicon;
    use Illuminate\Support\Str;

    $user = filament()->auth()->user();
    $userName = $user ? filament()->getUserName($user) : 'Admin';
    $userEmail = $user?->email ?? '';
    $initials = collect(explode(' ', trim((string) $userName)))
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))
        ->implode('') ?: 'AD';

    $resolvedMoreLayout = strtolower(trim((string) $moreLayout)) === 'list' ? 'list' : 'grid';

    $buildColumnStyleVars = static function (mixed $columns, int $defaultCount): string {
        if (is_int($columns)) {
            $resolved = ['default' => max(1, $columns)];
        } elseif (is_array($columns)) {
            $resolved = [
                'default' => max(1, (int) ($columns['default'] ?? $defaultCount)),
            ];

            foreach (['sm', 'md'] as $breakpoint) {
                if (isset($columns[$breakpoint])) {
                    $resolved[$breakpoint] = max(1, (int) $columns[$breakpoint]);
                }
            }
        } else {
            $resolved = ['default' => $defaultCount];
        }

        return collect([
            '--fm-more-columns: ' . $resolved['default'],
            isset($resolved['sm']) ? '--fm-more-columns-sm: ' . $resolved['sm'] : null,
            isset($resolved['md']) ? '--fm-more-columns-md: ' . $resolved['md'] : null,
        ])->filter()->implode('; ') . ';';
    };

    $gridColumnStyleVars = $buildColumnStyleVars($moreGridColumns ?? $moreColumns, 3);
    $listColumnStyleVars = $buildColumnStyleVars($moreListColumns ?? $moreColumns, 1);

    $isTabActive = static function (array $item): bool {
        if (array_key_exists('active', $item)) {
            return (bool) $item['active'];
        }

        if (! empty($item['activeRoute'])) {
            return request()->routeIs($item['activeRoute']);
        }

        return rtrim(url()->current(), '/') === rtrim((string) ($item['url'] ?? ''), '/');
    };

    $isMoreActive = collect($moreItems)->contains(fn (array $item): bool => $isTabActive($item));
    $hasMoreSheet = count($moreItems) > 0 || $showLogout;
@endphp

@if ($user)
    <style>
        .fm-mobile-nav-root {
            display: block;
        }

        @media (min-width: 1024px) {
            .fm-mobile-nav-root {
                display: none !important;
            }
        }

        @media (max-width: 1023px) {
            .fi-main {
                padding-bottom: 5.5rem !important;
            }

            @if ($hideMobileSidebarToggle)
                .fi-sidebar,
                .fi-sidebar-close-overlay,
                .fi-topbar-open-sidebar-btn,
                .fi-layout-sidebar-toggle-btn-ctn {
                    display: none !important;
                }
            @endif
        }

        .fm-bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 25;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid #e5e7eb;
            padding: 6px 8px calc(6px + env(safe-area-inset-bottom));
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(0, 1fr));
            align-items: center;
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.04);
        }

        .dark .fm-bottom-bar {
            background: rgba(24, 24, 27, 0.94);
            border-top-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.35);
        }

        .fm-bottom-tab {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            min-width: 0;
            padding: 6px 4px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 500;
            color: #6b7280;
            text-decoration: none;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .fm-bottom-tab span {
            display: block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dark .fm-bottom-tab {
            color: #a1a1aa;
        }

        .fm-bottom-tab.is-active {
            color: #d97706;
            font-weight: 600;
        }

        .dark .fm-bottom-tab.is-active {
            color: #fbbf24;
        }

        .fm-bottom-tab svg {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
        }

        .fm-sheet-backdrop {
            position: fixed;
            inset: 0;
            z-index: 45;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        .fm-sheet-panel {
            width: 100%;
            max-width: 520px;
            max-height: 82vh;
            max-height: 82dvh;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border-top-left-radius: 22px;
            border-top-right-radius: 22px;
            padding: 20px 0 calc(18px + env(safe-area-inset-bottom));
            box-shadow: 0 -12px 36px rgba(0, 0, 0, 0.16);
        }

        .dark .fm-sheet-panel {
            background: #18181b;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 -12px 36px rgba(0, 0, 0, 0.5);
        }

        .fm-sheet-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 20px;
            flex-shrink: 0;
        }

        .fm-sheet-avatar {
            width: 44px;
            height: 44px;
            border-radius: 9999px;
            background: #c96a09;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }

        .fm-sheet-user-meta {
            flex: 1 1 auto;
            min-width: 0;
        }

        .fm-sheet-user-name {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dark .fm-sheet-user-name {
            color: #f4f4f5;
        }

        .fm-sheet-user-email {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.35;
            margin-top: 1px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dark .fm-sheet-user-email {
            color: #a1a1aa;
        }

        .fm-layout-switch {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 3px;
            border-radius: 10px;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .dark .fm-layout-switch {
            background: #27272a;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .fm-layout-switch-btn {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            border: none;
            background: transparent;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .dark .fm-layout-switch-btn {
            color: #a1a1aa;
        }

        .fm-layout-switch-btn.is-active {
            background: #ffffff;
            color: #d97706;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        }

        .dark .fm-layout-switch-btn.is-active {
            background: #18181b;
            color: #fbbf24;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
        }

        .fm-layout-switch-btn svg {
            width: 16px;
            height: 16px;
        }

        .fm-sheet-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 16px 20px 14px;
            flex-shrink: 0;
        }

        .dark .fm-sheet-divider {
            background: rgba(255, 255, 255, 0.1);
        }

        .fm-sheet-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            padding: 4px 20px 8px;
        }

        .fm-sheet-grid {
            display: grid;
            grid-template-columns: repeat(var(--fm-more-columns, 3), minmax(0, 1fr));
            gap: 18px 12px;
        }

        .fm-sheet-list {
            display: grid;
            grid-template-columns: repeat(var(--fm-more-columns, 1), minmax(0, 1fr));
            gap: 6px;
        }

        @media (min-width: 640px) {
            .fm-sheet-grid[style*="--fm-more-columns-sm"],
            .fm-sheet-list[style*="--fm-more-columns-sm"] {
                grid-template-columns: repeat(var(--fm-more-columns-sm), minmax(0, 1fr));
            }
        }

        @media (min-width: 768px) {
            .fm-sheet-grid[style*="--fm-more-columns-md"],
            .fm-sheet-list[style*="--fm-more-columns-md"] {
                grid-template-columns: repeat(var(--fm-more-columns-md), minmax(0, 1fr));
            }
        }

        .fm-sheet-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #111827;
            -webkit-tap-highlight-color: transparent;
        }

        .dark .fm-sheet-tile {
            color: #f4f4f5;
        }

        .fm-sheet-tile-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1f2937;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            transition: transform 0.12s ease, border-color 0.15s ease, background-color 0.15s ease;
        }

        .dark .fm-sheet-tile-icon {
            background: #27272a;
            border-color: rgba(255, 255, 255, 0.12);
            color: #e4e4e7;
        }

        .fm-sheet-tile:active .fm-sheet-tile-icon {
            transform: scale(0.95);
        }

        .fm-sheet-tile.is-active .fm-sheet-tile-icon {
            border-color: #d97706;
            background: #fffbeb;
            color: #d97706;
        }

        .dark .fm-sheet-tile.is-active .fm-sheet-tile-icon {
            border-color: #f59e0b;
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
        }

        .fm-sheet-tile-icon svg {
            width: 22px;
            height: 22px;
        }

        .fm-sheet-tile-label {
            margin-top: 8px;
            max-width: 100%;
            font-size: 13px;
            font-weight: 500;
            text-align: center;
            line-height: 1.25;
            word-break: break-word;
        }

        .fm-sheet-list-item {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 9px 10px;
            border-radius: 12px;
            border: 1px solid transparent;
            text-decoration: none;
            color: #111827;
            -webkit-tap-highlight-color: transparent;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .dark .fm-sheet-list-item {
            color: #f4f4f5;
        }

        .fm-sheet-list-item:hover,
        .fm-sheet-list-item:active {
            background: #f9fafb;
        }

        .dark .fm-sheet-list-item:hover,
        .dark .fm-sheet-list-item:active {
            background: rgba(255, 255, 255, 0.06);
        }

        .fm-sheet-list-item.is-active {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }

        .dark .fm-sheet-list-item.is-active {
            background: rgba(245, 158, 11, 0.15);
            border-color: rgba(245, 158, 11, 0.35);
            color: #fbbf24;
        }

        .fm-sheet-list-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #374151;
            flex-shrink: 0;
        }

        .dark .fm-sheet-list-icon {
            background: #27272a;
            border-color: rgba(255, 255, 255, 0.12);
            color: #e4e4e7;
        }

        .fm-sheet-list-item.is-active .fm-sheet-list-icon {
            border-color: #f59e0b;
            background: #fef3c7;
            color: #d97706;
        }

        .dark .fm-sheet-list-item.is-active .fm-sheet-list-icon {
            border-color: #f59e0b;
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }

        .fm-sheet-list-icon svg {
            width: 18px;
            height: 18px;
        }

        .fm-sheet-list-label {
            flex: 1 1 auto;
            min-width: 0;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .fm-sheet-list-chevron {
            width: 16px;
            height: 16px;
            color: #9ca3af;
            flex-shrink: 0;
        }

        .dark .fm-sheet-list-chevron {
            color: #71717a;
        }

        .fm-sheet-list-item.is-active .fm-sheet-list-chevron {
            color: #d97706;
        }

        .dark .fm-sheet-list-item.is-active .fm-sheet-list-chevron {
            color: #fbbf24;
        }

        .fm-sheet-footer {
            flex-shrink: 0;
            padding: 14px 20px 0;
        }

        .fm-sheet-footer.has-items {
            margin-top: 8px;
            border-top: 1px solid #f3f4f6;
        }

        .dark .fm-sheet-footer.has-items {
            border-top-color: rgba(255, 255, 255, 0.08);
        }

        .fm-sheet-logout-form {
            margin-top: 0;
        }

        .fm-sheet-logout-btn {
            width: 100%;
            height: 44px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            color: #dc2626;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .fm-sheet-logout-btn:active,
        .fm-sheet-logout-btn:hover {
            background: #fef2f2;
        }

        .dark .fm-sheet-logout-btn {
            background: #27272a;
            border-color: rgba(255, 255, 255, 0.12);
            color: #f87171;
        }

        .dark .fm-sheet-logout-btn:active,
        .dark .fm-sheet-logout-btn:hover {
            background: rgba(239, 68, 68, 0.15);
        }

        .fm-sheet-logout-btn svg {
            width: 18px;
            height: 18px;
        }

        .fm-fade-enter {
            transition: opacity 200ms ease-out;
        }

        .fm-fade-leave {
            transition: opacity 150ms ease-in;
        }

        .fm-fade-start {
            opacity: 0;
        }

        .fm-fade-end {
            opacity: 1;
        }

        .fm-slide-enter {
            transition: transform 220ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .fm-slide-leave {
            transition: transform 160ms ease-in;
        }

        .fm-slide-start {
            transform: translateY(100%);
        }

        .fm-slide-end {
            transform: translateY(0);
        }
    </style>

    <div
        x-data="{
            moreOpen: false,
            moreLayout: @js($resolvedMoreLayout),
            init() {
                @if ($allowMoreLayoutToggle)
                    try {
                        const saved = window.localStorage.getItem('fm-more-layout');
                        if (saved === 'grid' || saved === 'list') {
                            this.moreLayout = saved;
                        }
                    } catch (e) {}
                @endif
            },
            setMoreLayout(layout) {
                this.moreLayout = layout;
                try {
                    window.localStorage.setItem('fm-more-layout', layout);
                } catch (e) {}
            },
        }"
        x-on:keydown.escape.window="moreOpen = false"
        x-on:livewire:navigating.window="moreOpen = false"
        class="fm-mobile-nav-root"
    >
        {{-- Fixed Bottom Navigation Bar --}}
        <nav aria-label="Mobile Bottom Navigation" class="fm-bottom-bar">
            @foreach ($bottomTabs as $tab)
                <a
                    href="{{ $tab['url'] }}"
                    wire:navigate
                    @class(['fm-bottom-tab', 'is-active' => $isTabActive($tab)])
                >
                    {{ \Filament\Support\generate_icon_html($tab['icon']) }}
                    <span>{{ $tab['label'] }}</span>
                </a>
            @endforeach

            @if ($hasMoreSheet)
                <button
                    type="button"
                    x-on:click="moreOpen = ! moreOpen"
                    x-bind:class="{ 'is-active': moreOpen || {{ $isMoreActive ? 'true' : 'false' }} }"
                    class="fm-bottom-tab"
                    aria-label="More menu"
                    x-bind:aria-expanded="moreOpen"
                >
                    {{ \Filament\Support\generate_icon_html(Heroicon::OutlinedSquares2x2) }}
                    <span>More</span>
                </button>
            @endif
        </nav>

        {{-- "More" Bottom Sheet --}}
        @if ($hasMoreSheet)
            <div
                x-cloak
                x-show="moreOpen"
                x-transition:enter="fm-fade-enter"
                x-transition:enter-start="fm-fade-start"
                x-transition:enter-end="fm-fade-end"
                x-transition:leave="fm-fade-leave"
                x-transition:leave-start="fm-fade-end"
                x-transition:leave-end="fm-fade-start"
                x-on:click.self="moreOpen = false"
                class="fm-sheet-backdrop"
                role="dialog"
                aria-modal="true"
                aria-label="More navigation menu"
            >
                <div
                    x-show="moreOpen"
                    x-transition:enter="fm-slide-enter"
                    x-transition:enter-start="fm-slide-start"
                    x-transition:enter-end="fm-slide-end"
                    x-transition:leave="fm-slide-leave"
                    x-transition:leave-start="fm-slide-end"
                    x-transition:leave-end="fm-slide-start"
                    class="fm-sheet-panel"
                >
                    {{-- Header: Avatar + User Name & Email + Grid/List Switch --}}
                    <div class="fm-sheet-header">
                        <div class="fm-sheet-avatar">{{ $initials }}</div>
                        <div class="fm-sheet-user-meta">
                            <div class="fm-sheet-user-name">{{ $userName }}</div>
                            <div class="fm-sheet-user-email">{{ $userEmail }}</div>
                        </div>

                        @if ($allowMoreLayoutToggle && count($moreItems) > 0)
                            <div class="fm-layout-switch" role="group" aria-label="More menu layout">
                                <button
                                    type="button"
                                    x-on:click="setMoreLayout('grid')"
                                    x-bind:class="{ 'is-active': moreLayout === 'grid' }"
                                    x-bind:aria-pressed="moreLayout === 'grid'"
                                    class="fm-layout-switch-btn"
                                    title="Grid view"
                                    aria-label="Grid view"
                                >
                                    {{ \Filament\Support\generate_icon_html(Heroicon::OutlinedSquares2x2) }}
                                </button>
                                <button
                                    type="button"
                                    x-on:click="setMoreLayout('list')"
                                    x-bind:class="{ 'is-active': moreLayout === 'list' }"
                                    x-bind:aria-pressed="moreLayout === 'list'"
                                    class="fm-layout-switch-btn"
                                    title="List view"
                                    aria-label="List view"
                                >
                                    {{ \Filament\Support\generate_icon_html(Heroicon::OutlinedListBullet) }}
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="fm-sheet-divider"></div>

                    {{-- Scrollable Navigation Items --}}
                    @if (count($moreItems) > 0)
                        <div class="fm-sheet-body">
                            @if ($allowMoreLayoutToggle || $resolvedMoreLayout === 'grid')
                                <div
                                    x-show="moreLayout === 'grid'"
                                    class="fm-sheet-grid"
                                    style="{{ $gridColumnStyleVars }}"
                                >
                                    @foreach ($moreItems as $item)
                                        <a
                                            href="{{ $item['url'] }}"
                                            wire:navigate
                                            x-on:click="moreOpen = false"
                                            @class(['fm-sheet-tile', 'is-active' => $isTabActive($item)])
                                        >
                                            <div class="fm-sheet-tile-icon">
                                                {{ \Filament\Support\generate_icon_html($item['icon']) }}
                                            </div>
                                            <span class="fm-sheet-tile-label">{{ $item['label'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            @if ($allowMoreLayoutToggle || $resolvedMoreLayout === 'list')
                                <div
                                    x-show="moreLayout === 'list'"
                                    class="fm-sheet-list"
                                    style="{{ $listColumnStyleVars }}"
                                >
                                    @foreach ($moreItems as $item)
                                        <a
                                            href="{{ $item['url'] }}"
                                            wire:navigate
                                            x-on:click="moreOpen = false"
                                            @class(['fm-sheet-list-item', 'is-active' => $isTabActive($item)])
                                        >
                                            <div class="fm-sheet-list-icon">
                                                {{ \Filament\Support\generate_icon_html($item['icon']) }}
                                            </div>
                                            <span class="fm-sheet-list-label">{{ $item['label'] }}</span>
                                            {{ \Filament\Support\generate_icon_html(Heroicon::OutlinedChevronRight, attributes: new \Illuminate\View\ComponentAttributeBag(['class' => 'fm-sheet-list-chevron'])) }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Pinned Full-width Log Out Button --}}
                    @if ($showLogout)
                        <div @class(['fm-sheet-footer', 'has-items' => count($moreItems) > 0])>
                            <form method="POST" action="{{ filament()->getLogoutUrl() }}" class="fm-sheet-logout-form">
                                @csrf
                                <button type="submit" class="fm-sheet-logout-btn">
                                    {{ \Filament\Support\generate_icon_html(Heroicon::OutlinedPower) }}
                                    <span>Log Out</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endif
