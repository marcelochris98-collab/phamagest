<x-app-layout>
    <x-slot name="header">{{ $medicament->nom }}</x-slot>

    <x-pharma.record-details :back="route('medicaments.index')" :fields="[
        'DCI' => $medicament->dci,
        'Forme' => $medicament->forme,
        'Dosage' => $medicament->dosage,
        'Fournisseur' => $medicament->fournisseur?->nom,
        'Quantité en stock' => $medicament->quantite_stock,
        'Seuil d’alerte' => $medicament->seuil_alerte,
        'Date de péremption' => $medicament->date_peremption?->format('d/m/Y'),
    ]">
        <x-slot name="actions">
            @can(\App\Support\Permissions::MEDICAMENTS_MANAGE)
                <x-pharma.row-actions :edit="route('medicaments.edit', $medicament)"
                    :destroy="route('medicaments.destroy', $medicament)" confirmation="Supprimer ce médicament ?" />
            @endcan
        </x-slot>
    </x-pharma.record-details>
</x-app-layout>
