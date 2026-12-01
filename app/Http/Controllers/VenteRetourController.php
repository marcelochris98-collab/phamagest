<?php

namespace App\Http\Controllers;

use App\Enums\MouvementStockType;
use App\Enums\VenteStatut;
use App\Models\Vente;
use App\Services\StockService;
use App\Support\Montant;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VenteRetourController extends Controller
{
    public function __invoke(Request $request, Vente $vente, StockService $stock): RedirectResponse
    {
        $this->authorizePermission(Permissions::VENTES_VALIDATE);
        $data = $request->validate([
            'operation' => ['required', 'uuid'],
            'item_id' => ['required', 'integer'],
            'lot_id' => ['nullable', 'integer'],
            'quantite' => ['required', 'integer', 'min:1', 'max:1000000'],
            'motif' => ['required', 'string', 'max:230'],
        ]);

        DB::transaction(function () use ($vente, $stock, $data) {
            $vente = Vente::lockForUpdate()->findOrFail($vente->id);
            $item = $vente->items()->findOrFail($data['item_id']);
            if ($item->retours()->where('operation', $data['operation'])->exists()) {
                return;
            }

            $quantite = (int) $data['quantite'];
            if ($vente->statut !== VenteStatut::Validee || $item->retours()->sum('quantite') + $quantite > $item->quantite) {
                throw ValidationException::withMessages(['quantite' => 'La quantité retournée doit correspondre au solde d’une vente validée.']);
            }

            $lot = null;
            if (! empty($data['lot_id'])) {
                $product = $stock->verrouillerProduits([$item->medicament_id])[$item->medicament_id];
                $lot = $product->lots()->findOrFail($data['lot_id']);
                $sorties = $item->mouvements()->where('stock_lot_id', $lot->id)->where('type', MouvementStockType::Sortie)->sum('quantite');
                $returned = $item->retours()->where('stock_lot_id', $lot->id)->sum('quantite');
                if (($lot->date_peremption && $lot->date_peremption->isBefore(today())) || $sorties - $returned < $quantite) {
                    throw ValidationException::withMessages(['lot_id' => 'Le lot doit être vendable et provenir de cette ligne de vente.']);
                }
            }

            $retour = $item->retours()->create([
                'stock_lot_id' => $lot?->id,
                'user_id' => auth()->id(),
                'quantite' => $quantite,
                'montant' => Montant::decimal(Montant::centimes($item->prix_unitaire) * $quantite),
                'motif' => $data['motif'],
                'operation' => $data['operation'],
            ]);

            if ($lot) {
                $stock->mouvement($product, $lot, $quantite, "Retour vente #{$vente->id}", [
                    'vente_item_id' => $item->id,
                    'vente_retour_id' => $retour->id,
                ]);
            }
        }, 3);

        return back()->with('success', 'Retour enregistré.');
    }
}
