<x-app-layout :table-page="true">
    <x-slot name="header">Historique des mouvements</x-slot>
    <x-pharma.table :paginator="$mouvements">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Médicament</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Type</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Qté</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Motif</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($mouvements as $mv)
                    <tr class="hover:bg-slate-50/80">
                        <td data-label="Date" class="px-4 py-3">{{ $mv->date->format('d/m/Y H:i') }}</td>
                        <td data-label="Médicament" class="px-4 py-3 font-medium">{{ $mv->medicament->nom }}
                            @if ($mv->lot)<p class="text-xs font-normal text-slate-500">Lot {{ $mv->lot->numero }}</p>@endif
                        </td>
                        <td data-label="Type" class="px-4 py-3">
                            <x-pharma.badge :color="$mv->type->value === 'entree' ? 'emerald' : 'red'">{{ $mv->type->label() }}</x-pharma.badge>
                        </td>
                        <td data-label="Quantité" class="px-4 py-3 font-semibold">{{ $mv->quantite }}</td>
                        <td data-label="Motif" class="px-4 py-3 text-slate-600">{{ $mv->motif }}</td>
                        <td data-label="Actions" class="px-4 py-3 text-right">
                            <x-pharma.row-actions :show="route('stock.mouvements.show', $mv)" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-pharma.table>
</x-app-layout>
