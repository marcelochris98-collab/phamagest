<x-app-layout>
    <x-slot name="header">Mouvement de stock #{{ $mouvement->id }}</x-slot>

    <x-pharma.record-details :back="route('stock.mouvements')" :fields="[
        'Médicament' => $mouvement->medicament?->nom,
        'Type' => $mouvement->type->label(),
        'Quantité' => $mouvement->quantite,
        'Date' => $mouvement->date->format('d/m/Y H:i'),
        'Motif' => $mouvement->motif,
        'Lot' => $mouvement->lot?->numero,
        'Auteur' => $mouvement->auteur?->name,
        'Commande' => $mouvement->commandeItem?->commande_id,
        'Vente' => $mouvement->venteItem?->vente_id,
        'Retour' => $mouvement->vente_retour_id,
    ]" />
</x-app-layout>
