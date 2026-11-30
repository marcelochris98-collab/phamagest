<aside
    class="fixed inset-y-0 left-0 z-40 w-72 transform border-r border-white/10 bg-[#060b14] shadow-xl shadow-black/25 transition-transform duration-300 ease-in-out lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex h-full flex-col">
        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-sm transition-transform duration-300 hover:scale-105">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">PharmaGest</p>
                <p class="text-xs text-slate-400">Gestion pharmaceutique</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1">
            @foreach ($navItems as $item)
                @php
                    $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route']));
                @endphp
                <a
                    href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-300 ease-in-out
                        {{ $active
                            ? 'bg-emerald-500/15 text-emerald-100 ring-1 ring-inset ring-emerald-400/25'
                            : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}"
                >
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition-all duration-300 ease-in-out
                        {{ $active ? 'bg-emerald-400/20 text-emerald-200' : 'bg-[#151e2c] text-slate-300 group-hover:text-white' }}">
                        @include('layouts.partials.icons.' . $item['icon'])
                    </span>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if (!empty($item['pulse']))
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="rounded-2xl bg-white/[0.06] p-4 transition-colors duration-300 hover:bg-white/10">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Connecté</p>
                <p class="mt-1 truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs capitalize text-slate-300">{{ auth()->user()->getRoleNames()->first() }}</p>
            </div>
        </div>
    </div>
</aside>

<div
    x-show="sidebarOpen"
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"
    style="display: none;"
></div>
