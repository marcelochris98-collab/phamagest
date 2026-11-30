<x-app-layout>
    <x-slot name="header">Gestion des employés</x-slot>

    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between mb-6">
        <p class="text-sm text-slate-500 max-w-xl">
            Réservé à l'administrateur : créez les comptes, attribuez un rôle (Admin, Magasinier, Vendeur) et configurez les permissions granulaires.
        </p>
        <x-pharma.button :href="route('admin.users.create')" icon="add">Nouvel employé</x-pharma.button>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Employé</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Rôle</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Permissions</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="transition-colors duration-200 hover:bg-slate-50/80">
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-900">{{ $user->name }}</p>
                                <p class="text-sm text-slate-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium capitalize text-slate-700">
                                    {{ $user->getRoleNames()->first() ?? '—' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-600">
                                    @if ($user->hasRole('administrateur'))
                                        Accès total
                                    @else
                                        {{ $user->permissions->count() }} permission(s)
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <x-pharma.row-actions :show="route('admin.users.show', $user)" :edit="route('admin.users.edit', $user)"
                                    :destroy="$user->id !== auth()->id() ? route('admin.users.destroy', $user) : null"
                                    destroy-label="Retirer l’accès" confirmation="Retirer l’accès de cet employé à l’entreprise ?" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">
                                Aucun employé enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
