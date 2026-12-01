<?php

namespace App\Services;

use App\Enums\MouvementStockType;
use App\Models\Medicament;
use App\Models\MouvementStock;
use App\Models\StockLot;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function verrouillerProduits(array $ids): Collection
    {
        $products = new Collection;
        $ids = array_unique($ids);
        sort($ids, SORT_NUMERIC);
        foreach ($ids as $id) {
            $products->push(Medicament::lockForUpdate()->findOrFail($id));
        }

        return $products->keyBy('id');
    }

    public function lot(Medicament $product, string $numero, ?string $expiration): StockLot
    {
        $lot = $product->lots()->firstOrCreate(['numero' => $numero], ['date_peremption' => $expiration, 'quantite' => 0]);

        if ($lot->date_peremption?->toDateString() !== $expiration) {
            throw ValidationException::withMessages(['stock' => "La date de péremption du lot {$numero} est différente de celle déjà enregistrée."]);
        }

        return $lot;
    }

    public function lotsVendables(Medicament $product): Collection
    {
        return $product->lots()->vendable()
            ->orderByRaw('CASE WHEN date_peremption IS NULL THEN 1 ELSE 0 END')
            ->orderBy('date_peremption')->orderBy('id')->lockForUpdate()->get();
    }

    // Callers hold the product row lock for the entire business operation.
    public function mouvement(Medicament $product, StockLot $lot, int $delta, string $motif, array $source = []): MouvementStock
    {
        if (DB::transactionLevel() === 0 || (int) $lot->medicament_id !== (int) $product->id || $delta === 0) {
            throw new \LogicException('Mouvement de stock hors transaction ou lot incompatible.');
        }
        if ($lot->quantite + $delta < 0 || $product->quantite_stock + $delta < 0) {
            throw ValidationException::withMessages(['stock' => "Stock insuffisant pour {$product->nom}, lot {$lot->numero}."]);
        }
        if ($lot->quantite + $delta > 4_294_967_295 || $product->quantite_stock + $delta > 4_294_967_295) {
            throw ValidationException::withMessages(['stock' => 'La quantité dépasse la capacité maximale du stock.']);
        }

        $lot->update(['quantite' => $lot->quantite + $delta]);
        $product->update(['quantite_stock' => $product->quantite_stock + $delta]);

        return $product->mouvementsStock()->create([
            'stock_lot_id' => $lot->id,
            'type' => $delta > 0 ? MouvementStockType::Entree : MouvementStockType::Sortie,
            'quantite' => abs($delta),
            'motif' => $motif,
            'date' => now(),
            'user_id' => auth()->id(),
            ...$source,
        ]);
    }
}
