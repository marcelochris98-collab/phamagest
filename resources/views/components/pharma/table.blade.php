@props(['paginator'])

<x-pharma.card class="flex min-h-0 flex-col">
    <div role="region" aria-labelledby="workspace-page-heading" tabindex="0"
        class="min-h-0 overflow-auto overscroll-contain focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-500 [&>table>thead]:sticky [&>table>thead]:top-0 [&>table>thead]:z-10">
        {{ $slot }}
    </div>

    @if ($paginator->hasPages())
        <div class="shrink-0 overflow-x-auto border-t border-slate-100 px-3 py-2 sm:px-4">
            {{ $paginator->links() }}
        </div>
    @endif
</x-pharma.card>
