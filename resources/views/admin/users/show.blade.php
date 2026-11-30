<x-app-layout>
    <x-slot name="header">{{ $user->name }}</x-slot>

    <x-pharma.record-details :back="route('admin.users.index')" :fields="[
        'E-mail' => $user->email,
        'Rôle dans l’entreprise' => $user->getRoleNames()->map(fn ($role) => ucfirst($role))->join(', '),
        'Permissions' => $permissions->join(' · '),
    ]">
        <x-slot name="actions">
            <x-pharma.row-actions :edit="route('admin.users.edit', $user)"
                :destroy="$user->id !== auth()->id() ? route('admin.users.destroy', $user) : null"
                destroy-label="Retirer l’accès" confirmation="Retirer l’accès de cet employé à l’entreprise ?" />
        </x-slot>
    </x-pharma.record-details>
</x-app-layout>
