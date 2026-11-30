<x-app-layout>
    <x-slot name="header">Alertes stock & péremption</x-slot>

    <div class="grid gap-8 lg:grid-cols-2">
        <x-pharma.card class="p-6">
            <h3 class="flex items-center gap-2 font-semibold text-amber-800">
                Stock critique
                <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span><span class="relative h-2 w-2 rounded-full bg-amber-500"></span></span>
            </h3>
            <ul class="mt-4 space-y-3">
                @forelse ($stockCritique as $m)
                    <li class="flex items-center justify-between gap-3 rounded-xl bg-amber-50 px-4 py-3 text-sm">
                        <span class="text-slate-800">{{ $m->nom }}</span>
                        <div class="flex shrink-0 items-center gap-2">
                            <span class="font-semibold tabular-nums text-amber-800">{{ $m->quantite_stock }} / {{ $m->seuil_alerte }}</span>
                            @can(\App\Support\Permissions::STOCK_VIEW)
                                <x-pharma.icon-action icon="view" label="Voir le détail du stock" :href="route('stock.show', $m)" />
                            @endcan
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Aucune alerte de rupture.</li>
                @endforelse
            </ul>
        </x-pharma.card>

        <x-pharma.card class="p-6">
            <h3 class="font-semibold text-rose-800">Péremption sous 3 mois</h3>
            <ul class="mt-4 space-y-3">
                @forelse ($peremptionProche as $m)
                    <li class="flex items-center justify-between gap-3 rounded-xl bg-rose-50 px-4 py-3 text-sm">
                        <span class="text-slate-800">{{ $m->nom }}</span>
                        <div class="flex shrink-0 items-center gap-2">
                            <span class="font-semibold tabular-nums text-rose-800">{{ $m->date_peremption->format('d/m/Y') }}</span>
                            @can(\App\Support\Permissions::STOCK_VIEW)
                                <x-pharma.icon-action icon="view" label="Voir le détail du stock" :href="route('stock.show', $m)" />
                            @endcan
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Aucune péremption proche.</li>
                @endforelse
            </ul>
        </x-pharma.card>
    </div>
</x-app-layout>
