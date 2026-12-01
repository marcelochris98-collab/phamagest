<?php

namespace App\Services;

use App\Enums\CommandeStatut;
use App\Models\Commande;
use App\Models\MouvementStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class CommandeReceptionService
{
    public function __construct(private StockService $stock) {}

    public function receive(Commande $commande, array $receptions, string $operation): void
    {
        DB::transaction(function () use ($commande, $receptions, $operation) {
            $commande = Commande::lockForUpdate()->findOrFail($commande->id);
            $items = $commande->items()->orderBy('id')->get()->keyBy('id');
            if (MouvementStock::whereIn('commande_item_id', $items->keys())->where('operation', $operation)->exists()) {
                return;
            }
            if ($commande->statut !== CommandeStatut::EnAttente) {
                throw new InvalidArgumentException('Seules les commandes en attente peuvent être réceptionnées.');
            }

            $receptions = array_filter($receptions, fn ($line) => (int) ($line['quantite'] ?? 0) > 0);
            if ($receptions === []) {
                throw ValidationException::withMessages(['receptions' => 'Saisissez au moins une quantité reçue.']);
            }

            foreach ($receptions as $id => $line) {
                $item = $items->get($id);
                if (! $item || $line['quantite'] > $item->quantite - $item->quantite_recue) {
                    throw ValidationException::withMessages(['receptions' => 'Une ligne est invalide ou la quantité dépasse le reliquat.']);
                }
                if (blank($line['numero'] ?? null) || blank($line['date_peremption'] ?? null)) {
                    throw ValidationException::withMessages(['receptions' => 'Indiquez le lot et la péremption de chaque ligne réceptionnée.']);
                }
            }

            $products = $this->stock->verrouillerProduits($items->only(array_keys($receptions))->pluck('medicament_id')->all());
            foreach ($receptions as $id => $line) {
                $item = $items[$id];
                $product = $products[$item->medicament_id];
                $lot = $this->stock->lot($product, $line['numero'], $line['date_peremption']);
                $this->stock->mouvement($product, $lot, (int) $line['quantite'], "Réception commande #{$commande->id}", [
                    'commande_item_id' => $item->id,
                    'operation' => $operation,
                ]);
                $item->increment('quantite_recue', (int) $line['quantite']);
            }

            if ($items->every(fn ($item) => $item->quantite_recue === $item->quantite)) {
                $commande->update(['statut' => CommandeStatut::Livree]);
            }
        }, 3);
    }
}
