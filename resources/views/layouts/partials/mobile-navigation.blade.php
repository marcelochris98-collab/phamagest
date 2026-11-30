@php
    $shortcuts = [
        'dashboard' => 'Accueil',
        'ventes.index' => 'Ventes',
        'medicaments.index' => 'Produits',
        'stock.index' => 'Stock',
    ];
    $itemsByRoute = $navItems->keyBy('route');
    $currentRoute = request()->route()?->getName();
    $activeItem = $itemsByRoute->get($currentRoute)
        ?? $navItems->first(fn ($item) => str_ends_with($item['route'], '.index')
            && request()->routeIs(str_replace('.index', '.*', $item['route'])));
    $activeRoute = $activeItem['route'] ?? null;
    $tabClass = 'flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 rounded-xl px-1 py-1.5 text-[11px] font-semibold';
@endphp

<div class="lg:hidden" x-data="{ menuOpen: false }"
    @resize.window="if (menuOpen && matchMedia('(min-width: 1024px)').matches) $refs.menu.close()">
    <nav class="fixed inset-x-0 bottom-0 z-30 flex items-center gap-0.5 border-t border-slate-200 bg-white/90 px-2 pt-1.5 pb-[max(0.375rem,env(safe-area-inset-bottom))] shadow-lg backdrop-blur" aria-label="Raccourcis de l’espace entreprise">
        @foreach ($shortcuts as $route => $label)
            @if ($item = $itemsByRoute->get($route))
                <a href="{{ route($route) }}" @if ($activeRoute === $route) aria-current="page" @endif
                    @class([$tabClass, 'bg-emerald-50 text-emerald-800' => $activeRoute === $route, 'text-slate-600 hover:bg-slate-100' => $activeRoute !== $route])>
                    <span aria-hidden="true">@include('layouts.partials.icons.' . $item['icon'])</span>
                    {{ $label }}
                </a>
            @endif
        @endforeach

        <button type="button" x-ref="trigger" aria-haspopup="dialog" aria-controls="workspace-mobile-menu" aria-expanded="false"
            :aria-expanded="menuOpen" @click="$refs.menu.showModal(); menuOpen = true"
            @class([$tabClass, 'bg-emerald-50 text-emerald-800' => $activeRoute !== null && ! isset($shortcuts[$activeRoute]), 'text-slate-600 hover:bg-slate-100' => $activeRoute === null || isset($shortcuts[$activeRoute])])>
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/>
            </svg>
            Plus
        </button>
    </nav>

    <dialog id="workspace-mobile-menu" x-ref="menu" @close="menuOpen = false; $refs.trigger.focus({ preventScroll: true })" @click.self="$el.close()"
        aria-labelledby="workspace-mobile-menu-title"
        class="workspace-mobile-menu fixed inset-x-0 bottom-0 top-auto m-0 max-h-[85dvh] w-full max-w-none overflow-y-auto overscroll-contain rounded-t-3xl border-t border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/60">
        <div class="mx-auto max-w-xl px-4 pt-3 pb-[max(1rem,env(safe-area-inset-bottom))] sm:px-6">
            <div aria-hidden="true" class="mx-auto h-1 w-10 rounded-full bg-slate-200"></div>
            <header class="mb-2 flex items-center justify-between gap-4 border-b border-slate-200 py-3">
                <h2 id="workspace-mobile-menu-title" class="text-lg font-bold">Menu PharmaGest</h2>
                <button type="button" autofocus @click="$refs.menu.close()" aria-label="Fermer le menu"
                    class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </header>

            <nav class="grid gap-1" aria-label="Modules PharmaGest">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" @if ($activeRoute === $item['route']) aria-current="page" @endif
                        @class([
                            'flex min-h-11 items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold',
                            'bg-emerald-50 text-emerald-800' => $activeRoute === $item['route'],
                            'text-slate-700 hover:bg-slate-100' => $activeRoute !== $item['route'],
                        ])>
                        <span aria-hidden="true">@include('layouts.partials.icons.' . $item['icon'])</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
                @if (auth()->user()->isPlatformAdmin())
                    <a href="{{ route('platform.dashboard') }}" class="flex min-h-11 items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        <span aria-hidden="true">@include('layouts.partials.icons.building')</span>
                        Plateforme
                    </a>
                @endif
            </nav>

            <div class="mt-3 space-y-3 border-t border-slate-200 pt-3">
                @isset($activeEntreprise)
                    <p class="break-words text-sm font-semibold text-slate-800">{{ $activeEntreprise->nom }}</p>
                    @if ($availableEntreprises->count() > 1)
                        @include('layouts.partials.entreprise-switcher', ['selectId' => 'mobile_active_entreprise_id'])
                    @endif
                @endisset
                <div class="flex items-center justify-between gap-2">
                    <p class="min-w-0 break-words text-sm text-slate-600">{{ auth()->user()->name }}</p>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="min-h-11 rounded-xl bg-slate-100 px-3 text-sm font-semibold text-slate-700 hover:bg-slate-200">Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </dialog>
</div>
