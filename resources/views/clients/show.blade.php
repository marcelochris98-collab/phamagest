<x-app-layout>
    <x-slot name="header">{{ $client->nom }}</x-slot>

    <x-pharma.record-details :back="route('clients.index')" :fields="[
        'Type' => $client->type->label(),
        'Téléphone' => $client->telephone,
        'Adresse' => $client->adresse,
        'Ventes associées' => $client->ventes_count,
    ]">
        <x-slot name="actions">
            @can(\App\Support\Permissions::CLIENTS_MANAGE)
                <x-pharma.row-actions :edit="route('clients.edit', $client)"
                    :destroy="route('clients.destroy', $client)" confirmation="Supprimer ce client ?" />
            @endcan
        </x-slot>
    </x-pharma.record-details>
</x-app-layout>
