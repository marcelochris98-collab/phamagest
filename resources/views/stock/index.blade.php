<x-app-layout :table-page="true">
    <x-slot name="header">État du stock</x-slot>
    @php($canManage = auth()->user()->can(\App\Support\Permissions::MEDICAMENTS_MANAGE))
    <x-slot name="toolbar">
        @can(\App\Support\Permissions::STOCK_ALERTS)
            <x-pharma.button :href="route('stock.alertes')" variant="secondary">Alertes</x-pharma.button>
        @endcan
        @can(\App\Support\Permissions::STOCK_MOVEMENTS)
            <x-pharma.button :href="route('stock.mouvements')" variant="ghost">Mouvements</x-pharma.button>
        @endcan
    </x-slot>
    <x-pharma.table :paginator="$medicaments">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Médicament</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Fournisseur</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Stock total / vendable</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Seuil</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($medicaments as $m)
                    <tr class="hover:bg-slate-50/80">
                        <td data-label="Médicament" class="px-4 py-3 font-medium">{{ $m->nom }}</td>
                        <td data-label="Fournisseur" class="px-4 py-3 text-slate-600">{{ $m->fournisseur?->nom ?? '—' }}</td>
                        <td data-label="Total / vendable" class="px-4 py-3">
                            @if ($m->stock_critique)
                                <x-pharma.badge color="amber">{{ $m->quantite_stock }} / {{ (int) $m->quantite_vendable }}</x-pharma.badge>
                            @else
                                {{ $m->quantite_stock }} / {{ (int) $m->quantite_vendable }}
                            @endif
                        </td>
                        <td data-label="Seuil" class="px-4 py-3">{{ $m->seuil_alerte }}</td>
                        <td data-label="Actions" class="px-4 py-3 text-right">
                            <x-pharma.row-actions :show="route('stock.show', $m)"
                                :edit="$canManage ? route('medicaments.edit', $m) : null"
                                :destroy="$canManage ? route('medicaments.destroy', $m) : null" confirmation="Supprimer ce médicament du catalogue ?" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-pharma.table>
</x-app-layout>
