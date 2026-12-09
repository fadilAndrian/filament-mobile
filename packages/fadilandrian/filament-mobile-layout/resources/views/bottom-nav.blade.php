@props([
    'bottomTabs' => [],
    'moreItems' => [],
    'hideMobileSidebarToggle' => true,
    'showLogout' => true,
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
            z-index: 40;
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
            z-index: 50;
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
            background: #ffffff;
            border-top-left-radius: 22px;
            border-top-right-radius: 22px;
            padding: 20px 20px calc(22px + env(safe-area-inset-bottom));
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

        .fm-sheet-user-name {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            line-height: 1.3;
        }

        .dark .fm-sheet-user-name {
            color: #f4f4f5;
        }

        .fm-sheet-user-email {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.35;
            margin-top: 1px;
        }

        .dark .fm-sheet-user-email {
            color: #a1a1aa;
        }

        .fm-sheet-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 16px 0 20px;
        }

        .dark .fm-sheet-divider {
            background: rgba(255, 255, 255, 0.1);
        }

        .fm-sheet-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px 12px;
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
            font-size: 13px;
            font-weight: 500;
            text-align: center;
            line-height: 1.25;
        }

        .fm-sheet-logout-form {
            margin-top: 22px;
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
        x-data="{ moreOpen: false }"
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
                    {{-- Header: Avatar + User Name & Email --}}
                    <div class="fm-sheet-header">
                        <div class="fm-sheet-avatar">{{ $initials }}</div>
                        <div style="min-width: 0;">
                            <div class="fm-sheet-user-name">{{ $userName }}</div>
                            <div class="fm-sheet-user-email">{{ $userEmail }}</div>
                        </div>
                    </div>

                    <div class="fm-sheet-divider"></div>

                    {{-- 3-Column Icon Tiles --}}
                    @if (count($moreItems) > 0)
                        <div class="fm-sheet-grid">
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

                    {{-- Full-width Log Out Button --}}
                    @if ($showLogout)
                        <form method="POST" action="{{ filament()->getLogoutUrl() }}" class="fm-sheet-logout-form">
                            @csrf
                            <button type="submit" class="fm-sheet-logout-btn">
                                {{ \Filament\Support\generate_icon_html(Heroicon::OutlinedPower) }}
                                <span>Log Out</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endif
