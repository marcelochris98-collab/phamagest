<?php

namespace App\Services;

use App\Enums\VenteStatut;
use App\Models\Vente;
use App\Support\CurrentEntreprise;
use App\Support\Montant;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VenteValidationService
{
    public function __construct(private StockService $stock) {}

    public function valider(Vente $vente): array
    {
        return DB::transaction(function () use ($vente) {
            $vente = Vente::lockForUpdate()->findOrFail($vente->id);
            if ($vente->statut !== VenteStatut::Brouillon) {
                throw new InvalidArgumentException('Seules les ventes en brouillon peuvent être validées.');
            }

            $items = $vente->items()->orderBy('id')->get();
            if ($items->isEmpty()) {
                return ['valid' => false, 'errors' => ['Ajoutez au moins un article à la vente.']];
            }

            $groups = $items->groupBy('medicament_id');
            $products = $this->stock->verrouillerProduits($groups->keys()->all());
            $lots = [];
            $errors = [];
            foreach ($products as $id => $product) {
                $lots[$id] = $this->stock->lotsVendables($product);
                $disponible = $lots[$id]->sum('quantite');
                $demande = $groups[$id]->sum('quantite');
                if ($disponible < $demande) {
                    $errors[] = "« {$product->nom} » : {$disponible} unité(s) vendable(s), {$demande} demandée(s).";
                }
            }
            if ($errors !== []) {
                return ['valid' => false, 'errors' => $errors];
            }

            $lines = [];
            foreach ($items as $item) {
                $product = $products[$item->medicament_id];
                $remaining = $item->quantite;
                foreach ($lots[$item->medicament_id] as $lot) {
                    if ($lot->quantite === 0) {
                        continue;
                    }
                    $quantity = min($remaining, $lot->quantite);
                    $this->stock->mouvement($product, $lot, -$quantity, "Vente #{$vente->id} validée", ['vente_item_id' => $item->id]);
                    $remaining -= $quantity;
                    if ($remaining === 0) {
                        break;
                    }
                }
                $lines[] = ['nom' => $product->nom, 'dosage' => $product->dosage, 'quantite' => $item->quantite, 'prix_unitaire' => $item->prix_unitaire];
            }

            $vente->load(['client', 'user']);
            $total = Montant::total($lines);
            $vente->update([
                'statut' => VenteStatut::Validee,
                'date_vente' => now(),
                'total' => $total,
                'facture' => [
                    'entreprise' => app(CurrentEntreprise::class)->get()->only(['nom', 'adresse', 'email', 'telephone', 'numero_enregistrement']),
                    'client' => $vente->client->only(['nom', 'adresse', 'telephone']),
                    'vendeur' => $vente->user->name,
                    'lignes' => $lines,
                    'total' => $total,
                ],
            ]);

            return ['valid' => true, 'errors' => []];
        }, 3);
    }
}
