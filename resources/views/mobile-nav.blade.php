@php
    use function Filament\Support\generate_icon_html;
    use Filament\Support\Enums\IconSize;

    $groups = filament()->getNavigation();
    $all = collect($groups)->flatMap(fn ($g) => $g->getItems())->reject(fn ($i) => $i->isHidden());
    $bar = $all->take(4);
@endphp

<style data-navigate-track>
    @media (max-width: 1023px) {
        /* Sidebar replaced by bottom bar + sheet. */
        .fi-sidebar, .fi-sidebar-close-overlay, .fi-topbar-open-sidebar-btn, .fi-layout-sidebar-toggle-btn-ctn { display: none !important; }
        .fi-main { padding-bottom: calc(4rem + env(safe-area-inset-bottom, 0px)) !important; }
    }
    @media (min-width: 1024px) { .mnav { display: none !important; } }
    .mnav-bar { position: fixed; inset: auto 0 0 0; z-index: 20; display: flex; height: 4rem; padding-bottom: env(safe-area-inset-bottom, 0px); background: #fff; border-top: 1px solid var(--gray-200); }
    .dark .mnav-bar { background: var(--gray-900); border-color: var(--gray-700); }
    .mnav-item { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .25rem; font-size: .625rem; font-weight: 500; color: var(--gray-500); background: none; border: 0; }
    .dark .mnav-item { color: var(--gray-400); }
    .mnav-item.on { color: var(--primary-600); }
    .dark .mnav-item.on { color: var(--primary-400); }
    .mnav-backdrop { position: fixed; inset: 0; z-index: 30; background: rgb(0 0 0 / .5); }
    .mnav-sheet { position: fixed; inset: auto 0 0 0; z-index: 40; max-height: 75vh; overflow-y: auto; padding: 1rem 1rem calc(1rem + env(safe-area-inset-bottom, 0px)); border-radius: 1rem 1rem 0 0; background: #fff; }
    .dark .mnav-sheet { background: var(--gray-900); }
    .mnav-handle { width: 2.5rem; height: .25rem; margin: 0 auto 1rem; border-radius: 9999px; background: var(--gray-300); }
    .mnav-group { margin: 1rem 0 .5rem; font-size: .75rem; font-weight: 600; color: var(--gray-500); text-transform: uppercase; }
    .mnav-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: .5rem; }
    .mnav-grid a { display: flex; flex-direction: column; align-items: center; gap: .25rem; padding: .75rem .25rem; border-radius: .75rem; font-size: .75rem; text-align: center; color: var(--gray-700); background: var(--gray-100); }
    .dark .mnav-grid a { color: var(--gray-200); background: var(--gray-800); }
    .mnav-grid a.on { color: var(--primary-600); }
</style>

<div class="mnav" x-data="{ open: false }" x-on:keydown.escape.window="open = false" x-on:livewire:navigated.window="open = false">
    <nav class="mnav-bar" aria-label="Bottom navigation">
        @foreach ($bar as $item)
            <a href="{{ $item->getUrl() }}" wire:navigate @class(['mnav-item', 'on' => $item->isActive()])>
                {{ generate_icon_html($item->getIcon() ?? 'heroicon-o-squares-2x2', size: IconSize::Large) }}
                <span>{{ $item->getLabel() }}</span>
            </a>
        @endforeach

        <button type="button" class="mnav-item" x-on:click="open = true" aria-label="More">
            {{ generate_icon_html('heroicon-o-ellipsis-horizontal', size: IconSize::Large) }}
            <span>More</span>
        </button>
    </nav>

    <div class="mnav-backdrop" x-show="open" x-cloak x-transition.opacity x-on:click="open = false"></div>

    <div class="mnav-sheet" x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
        <div class="mnav-handle"></div>
        @foreach ($groups as $group)
            @php $items = collect($group->getItems())->reject(fn ($i) => $i->isHidden()); @endphp
            @continue($items->isEmpty())
            @if ($group->getLabel())
                <div class="mnav-group">{{ $group->getLabel() }}</div>
            @endif
            <div class="mnav-grid">
                @foreach ($items as $item)
                    <a href="{{ $item->getUrl() }}" wire:navigate @class(['on' => $item->isActive()])>
                        {{ generate_icon_html($item->getIcon() ?? 'heroicon-o-squares-2x2', size: IconSize::Large) }}
                        <span>{{ $item->getLabel() }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
