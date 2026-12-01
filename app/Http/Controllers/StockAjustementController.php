<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Services\StockService;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockAjustementController extends Controller
{
    public function __invoke(Request $request, Medicament $medicament, StockService $stock): RedirectResponse
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);
        $data = $request->validate([
            'operation' => ['required', 'uuid'],
            'lot_id' => ['nullable', 'integer'],
            'numero' => ['required_without:lot_id', 'nullable', 'string', 'max:100'],
            'date_peremption' => ['required_without:lot_id', 'nullable', 'date_format:Y-m-d'],
            'type' => ['required', 'in:inventaire,perte'],
            'quantite' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'motif' => ['required', 'string', 'max:230'],
        ]);

        $changed = DB::transaction(function () use ($medicament, $stock, $data) {
            $product = $stock->verrouillerProduits([$medicament->id])[$medicament->id];
            if ($product->mouvementsStock()->where('operation', $data['operation'])->exists()) {
                return true;
            }
            if ($data['type'] === 'perte' && empty($data['lot_id'])) {
                throw ValidationException::withMessages(['lot_id' => 'Choisissez le lot concerné par la perte.']);
            }

            $lot = empty($data['lot_id'])
                ? $stock->lot($product, $data['numero'], $data['date_peremption'])
                : $product->lots()->findOrFail($data['lot_id']);
            $quantite = (int) $data['quantite'];
            $delta = $data['type'] === 'inventaire' ? $quantite - $lot->quantite : -$quantite;
            if ($delta === 0) {
                return false;
            }

            $label = $data['type'] === 'inventaire' ? 'Inventaire' : 'Perte';
            $stock->mouvement($product, $lot, $delta, $label.' · '.$data['motif'], ['operation' => $data['operation']]);

            return true;
        }, 3);

        return back()->with('success', $changed ? 'Ajustement enregistré.' : 'Le stock correspond déjà à la quantité saisie.');
    }
}
