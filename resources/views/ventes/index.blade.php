<x-app-layout :table-page="true">
    <x-slot name="header">Ventes</x-slot>
    @php
        $canCreate = auth()->user()->can(\App\Support\Permissions::VENTES_CREATE);
    @endphp

    <x-slot name="toolbar">
        @can(\App\Support\Permissions::VENTES_CREATE)
            <x-pharma.button :href="route('ventes.create')" icon="add">Nouvelle vente</x-pharma.button>
        @endcan
    </x-slot>
    <x-pharma.table :paginator="$ventes">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">#</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Client</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Vendeur</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Statut</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($ventes as $v)
                    <tr class="hover:bg-slate-50/80">
                        <td data-label="#" class="px-4 py-3">#{{ $v->id }}</td>
                        <td data-label="Client" class="px-4 py-3 font-medium">{{ $v->client->nom }}</td>
                        <td data-label="Vendeur" class="px-4 py-3 text-slate-600">{{ $v->user->name }}</td>
                        <td data-label="Total" class="px-4 py-3">{{ \App\Support\Montant::afficher($v->total) }} F</td>
                        <td data-label="Statut" class="px-4 py-3">
                            @php $vc = match($v->statut->value) { 'validee' => 'emerald', 'annulee' => 'red', default => 'slate' }; @endphp
                            <x-pharma.badge :color="$vc">{{ $v->statut->label() }}</x-pharma.badge>
                        </td>
                        <td data-label="Actions" class="px-4 py-3 text-right">
                            @php($canEdit = $canCreate && $v->statut === \App\Enums\VenteStatut::Brouillon)
                            <x-pharma.row-actions :show="route('ventes.show', $v)"
                                :edit="$canEdit ? route('ventes.edit', $v) : null"
                                :destroy="$canEdit ? route('ventes.destroy', $v) : null" confirmation="Supprimer ce brouillon ?">
                                @if ($v->statut === \App\Enums\VenteStatut::Validee)
                                    @can(\App\Support\Permissions::VENTES_INVOICE)
                                        <x-pharma.icon-action icon="download" label="Télécharger la facture PDF"
                                            :href="route('ventes.invoice', $v)" data-no-page-loader />
                                    @endcan
                                @endif
                            </x-pharma.row-actions>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-pharma.table>
</x-app-layout>
