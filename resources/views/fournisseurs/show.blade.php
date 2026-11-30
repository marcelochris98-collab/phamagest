<x-app-layout>
    <x-slot name="header">{{ $fournisseur->nom }}</x-slot>

    <x-pharma.record-details :back="route('fournisseurs.index')" :fields="[
        'Pays' => $fournisseur->pays,
        'Contact' => $fournisseur->contact,
        'E-mail' => $fournisseur->email,
        'Téléphone' => $fournisseur->telephone,
        'Médicaments associés' => $fournisseur->medicaments_count,
        'Commandes associées' => $fournisseur->commandes_count,
    ]">
        <x-slot name="actions">
            @can(\App\Support\Permissions::FOURNISSEURS_MANAGE)
                <x-pharma.row-actions :edit="route('fournisseurs.edit', $fournisseur)"
                    :destroy="route('fournisseurs.destroy', $fournisseur)" confirmation="Supprimer ce fournisseur ?" />
            @endcan
        </x-slot>
    </x-pharma.record-details>
</x-app-layout>
