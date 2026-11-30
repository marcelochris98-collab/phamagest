<x-app-layout :table-page="true">
    <x-slot name="header">Fournisseurs</x-slot>
    @php($canManage = auth()->user()->can(\App\Support\Permissions::FOURNISSEURS_MANAGE))

    <x-slot name="toolbar">
        @can(\App\Support\Permissions::FOURNISSEURS_MANAGE)
            <x-pharma.button :href="route('fournisseurs.create')" icon="add">Nouveau fournisseur</x-pharma.button>
        @endcan
    </x-slot>
    <x-pharma.table :paginator="$fournisseurs">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Pays</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Contact</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($fournisseurs as $f)
                    <tr class="hover:bg-slate-50/80 transition-colors duration-200">
                        <td data-label="Nom" class="px-6 py-4 font-medium">{{ $f->nom }}</td>
                        <td data-label="Pays" class="px-6 py-4 text-sm text-slate-600">{{ $f->pays }}</td>
                        <td data-label="Contact" class="px-6 py-4 text-sm text-slate-600">{{ $f->telephone ?? $f->email ?? '—' }}</td>
                        <td data-label="Actions" class="px-6 py-4 text-right">
                            <x-pharma.row-actions :show="route('fournisseurs.show', $f)"
                                :edit="$canManage ? route('fournisseurs.edit', $f) : null"
                                :destroy="$canManage ? route('fournisseurs.destroy', $f) : null" confirmation="Supprimer ce fournisseur ?" />
                        </td>
                    </tr>
                @empty
                    <tr data-view-empty><td colspan="4" class="px-6 py-12 text-center text-slate-500">Aucun fournisseur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-pharma.table>
</x-app-layout>
