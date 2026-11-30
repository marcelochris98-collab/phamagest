<x-app-layout>
    <x-slot name="header">Mouvement de stock #{{ $mouvement->id }}</x-slot>

    <x-pharma.record-details :back="route('stock.mouvements')" :fields="[
        'Médicament' => $mouvement->medicament?->nom,
        'Type' => $mouvement->type->label(),
        'Quantité' => $mouvement->quantite,
        'Date' => $mouvement->date->format('d/m/Y H:i'),
        'Motif' => $mouvement->motif,
    ]" />
</x-app-layout>
