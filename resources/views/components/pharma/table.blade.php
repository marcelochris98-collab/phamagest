@props(['paginator'])

<x-pharma.card class="flex min-h-0 flex-col">
    <div x-data="tableView" class="flex min-h-0 flex-1 flex-col">
        <div class="flex shrink-0 justify-end border-b border-slate-100 px-3 py-2 sm:px-4">
            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1" role="group" aria-label="Mode d’affichage">
                <button type="button" @click="setMode('grid')" :aria-pressed="mode === 'grid'"
                    aria-label="Afficher en grille" title="Afficher en grille"
                    class="rounded-lg p-2 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                    :class="mode === 'grid' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-500 hover:text-slate-800'">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    </svg>
                </button>
                <button type="button" @click="setMode('list')" :aria-pressed="mode === 'list'"
                    aria-label="Afficher en liste" title="Afficher en liste"
                    class="rounded-lg p-2 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                    :class="mode === 'list' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-500 hover:text-slate-800'">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M9 5h12M9 12h12M9 19h12M4 5h.01M4 12h.01M4 19h.01" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>
        <div role="region" aria-labelledby="workspace-page-heading" tabindex="0"
            :class="{ 'data-view-grid': mode === 'grid' }"
            class="data-view-scroll min-h-0 flex-1 overflow-auto overscroll-contain focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-500 [&>table>thead]:sticky [&>table>thead]:top-0 [&>table>thead]:z-10">
            {{ $slot }}
        </div>
    </div>

    @if ($paginator->hasPages())
        <div class="shrink-0 overflow-x-auto border-t border-slate-100 px-3 py-2 sm:px-4">
            {{ $paginator->links() }}
        </div>
    @endif
</x-pharma.card>
