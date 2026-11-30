<x-app-layout :table-page="true">
    <x-slot name="header">Clients grossistes</x-slot>
    @php($canManage = auth()->user()->can(\App\Support\Permissions::CLIENTS_MANAGE))

    <x-slot name="toolbar">
        @can(\App\Support\Permissions::CLIENTS_MANAGE)
            <x-pharma.button :href="route('clients.create')" icon="add">Nouveau client</x-pharma.button>
        @endcan
    </x-slot>
    <x-pharma.table :paginator="$clients">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Téléphone</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($clients as $c)
                    <tr class="hover:bg-slate-50/80">
                        <td data-label="Nom" class="px-6 py-4 font-medium">{{ $c->nom }}</td>
                        <td data-label="Type" class="px-6 py-4"><x-pharma.badge color="blue">{{ $c->type->label() }}</x-pharma.badge></td>
                        <td data-label="Téléphone" class="px-6 py-4">{{ $c->telephone ?? '—' }}</td>
                        <td data-label="Actions" class="px-6 py-4 text-right">
                            <x-pharma.row-actions :show="route('clients.show', $c)"
                                :edit="$canManage ? route('clients.edit', $c) : null"
                                :destroy="$canManage ? route('clients.destroy', $c) : null" confirmation="Supprimer ce client ?" />
                        </td>
                    </tr>
                @empty
                    <tr data-view-empty><td colspan="4" class="px-6 py-12 text-center text-slate-500">Aucun client.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-pharma.table>
</x-app-layout>
