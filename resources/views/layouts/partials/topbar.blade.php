<header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-sm lg:px-8">
    <div class="flex min-w-0 items-center gap-2 lg:hidden">
        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-emerald-50 text-emerald-800" aria-hidden="true">
            @include('layouts.partials.icons.pill')
        </span>
        <span class="truncate text-sm font-bold text-slate-900">{{ config('app.name', 'PharmaGest') }}</span>
    </div>

    <div class="hidden lg:block">
        <p class="text-sm text-slate-500">Bienvenue,</p>
        <p class="font-medium text-slate-900">{{ auth()->user()->name }}</p>
    </div>

    <div class="ml-auto flex items-center gap-3">
        <button
            type="button"
            x-data="themeToggle"
            @click="toggle()"
            :aria-label="dark ? 'Activer le thème clair' : 'Activer le thème sombre'"
            :aria-pressed="dark"
            title="Changer de thème"
            class="rounded-xl border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 hover:text-emerald-800"
        >
            <svg x-show="!dark" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M20.2 15.6A8.5 8.5 0 0 1 8.4 3.8 8.5 8.5 0 1 0 20.2 15.6Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <svg x-show="dark" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.7"/>
                <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
        </button>

        @if (auth()->user()->isPlatformAdmin())
            <a href="{{ route('platform.dashboard') }}" class="hidden rounded-xl px-3 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-50 lg:inline-flex">
                Plateforme
            </a>
        @endif

        @isset($activeEntreprise)
            @if ($availableEntreprises->count() > 1)
                <div class="hidden lg:block">
                    @include('layouts.partials.entreprise-switcher', ['selectId' => 'active_entreprise_id'])
                </div>
            @else
                <span class="hidden text-sm font-medium text-slate-600 lg:inline">{{ $activeEntreprise->nom }}</span>
            @endif
        @endif

        <a
            href="{{ route('profile.edit') }}"
            class="rounded-xl px-3 py-2 text-sm font-medium text-slate-600 transition-all duration-300 ease-in-out hover:bg-slate-100 hover:text-slate-900"
        >
            Profil
        </a>
        <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
            @csrf
            <button
                type="submit"
                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition-all duration-300 ease-in-out hover:bg-slate-800 hover:shadow-md active:scale-[0.98]"
            >
                Déconnexion
            </button>
        </form>
    </div>
</header>
