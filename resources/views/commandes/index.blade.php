<x-app-layout :table-page="true">
    <x-slot name="header">Commandes fournisseurs</x-slot>
    @php
        $canManage = auth()->user()->can(\App\Support\Permissions::COMMANDES_MANAGE);
    @endphp

    <x-slot name="toolbar">
        @can(\App\Support\Permissions::COMMANDES_MANAGE)
            <x-pharma.button :href="route('commandes.create')" icon="add">Nouvelle commande</x-pharma.button>
        @endcan
    </x-slot>
    <x-pharma.table :paginator="$commandes">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">#</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Fournisseur</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Statut</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($commandes as $c)
                    <tr class="hover:bg-slate-50/80">
                        <td data-label="#" class="px-4 py-3">#{{ $c->id }}</td>
                        <td data-label="Fournisseur" class="px-4 py-3 font-medium">{{ $c->fournisseur->nom }}</td>
                        <td data-label="Date" class="px-4 py-3">{{ $c->date_commande->format('d/m/Y') }}</td>
                        <td data-label="Statut" class="px-4 py-3">
                            @php $color = match($c->statut->value) { 'livree' => 'emerald', 'annulee' => 'red', default => 'amber' }; @endphp
                            <x-pharma.badge :color="$color">{{ $c->statut === \App\Enums\CommandeStatut::EnAttente && $c->total_recu ? 'Partiellement réceptionnée' : $c->statut->label() }}</x-pharma.badge>
                        </td>
                        <td data-label="Actions" class="px-4 py-3 text-right">
                            <x-pharma.row-actions :show="route('commandes.show', $c)"
                                :edit="$canManage && $c->statut === \App\Enums\CommandeStatut::EnAttente && ! $c->total_recu ? route('commandes.edit', $c) : null"
                                :destroy="$canManage && $c->statut !== \App\Enums\CommandeStatut::Livree && ! $c->total_recu ? route('commandes.destroy', $c) : null"
                                confirmation="Supprimer cette commande ?" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-pharma.table>
</x-app-layout>
