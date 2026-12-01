<x-app-layout>
    <x-slot name="header">Alertes stock & péremption</x-slot>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-pharma.card class="p-5">
            <h2 class="font-semibold text-amber-800">Stock vendable sous le seuil</h2>
            <ul class="mt-4 space-y-3">
                @forelse ($stockCritique as $m)
                    <li class="flex items-center justify-between gap-3 rounded-xl bg-amber-50 p-3 text-sm">
                        <span>{{ $m->nom }}</span>
                        <div class="flex shrink-0 items-center gap-2 font-semibold text-amber-800">
                            {{ (int) $m->quantite_vendable }} / {{ $m->seuil_alerte }}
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

        @foreach (['Lots expirés' => $lotsExpires, 'Lots à échéance sous 3 mois' => $peremptionProche] as $label => $lots)
            <x-pharma.card class="p-5">
                <h2 class="font-semibold text-rose-800">{{ $label }}</h2>
                <ul class="mt-4 space-y-3">
                    @forelse ($lots as $lot)
                        <li class="flex items-center justify-between gap-3 rounded-xl bg-rose-50 p-3 text-sm">
                            <div class="min-w-0 break-words">
                                <p>{{ $lot->medicament->nom }}</p>
                                <p class="text-xs text-slate-600">Lot {{ $lot->numero }} · {{ $lot->quantite }} unité(s)</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2 font-semibold text-rose-800">
                                {{ $lot->date_peremption->format('d/m/Y') }}
                                @can(\App\Support\Permissions::STOCK_VIEW)
                                    <x-pharma.icon-action icon="view" label="Voir le détail du stock" :href="route('stock.show', $lot->medicament)" />
                                @endcan
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-slate-500">Aucun lot concerné.</li>
                    @endforelse
                </ul>
            </x-pharma.card>
        @endforeach
    </div>
</x-app-layout>
