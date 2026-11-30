<x-app-layout>
    <x-slot name="header">Stock · {{ $medicament->nom }}</x-slot>

    <x-pharma.record-details :back="route('stock.index')" :fields="[
        'Quantité en stock' => $medicament->quantite_stock,
        'Seuil d’alerte' => $medicament->seuil_alerte,
        'Date de péremption' => $medicament->date_peremption?->format('d/m/Y'),
        'Fournisseur' => $medicament->fournisseur?->nom,
    ]">
        <x-slot name="actions">
            @can(\App\Support\Permissions::MEDICAMENTS_MANAGE)
                <x-pharma.row-actions :edit="route('medicaments.edit', $medicament)"
                    :destroy="route('medicaments.destroy', $medicament)" confirmation="Supprimer ce médicament du catalogue ?" />
            @endcan
        </x-slot>
    </x-pharma.record-details>
</x-app-layout>
