<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\Medicament;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicamentFournisseurController extends Controller
{
    public function store(Request $request, Medicament $medicament): RedirectResponse
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);
        $data = $request->validate([
            'fournisseur_id' => ['required', 'integer'],
            'reference' => ['nullable', 'string', 'max:100'],
            'prix_achat' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'delai_jours' => ['nullable', 'integer', 'min:0', 'max:3650'],
        ]);

        DB::transaction(function () use ($medicament, $data) {
            $medicament = Medicament::lockForUpdate()->findOrFail($medicament->id);
            $fournisseur = Fournisseur::lockForUpdate()->findOrFail($data['fournisseur_id']);
            $medicament->fournisseurs()->syncWithoutDetaching([
                $fournisseur->id => [
                    'entreprise_id' => $medicament->entreprise_id,
                    'reference' => $data['reference'] ?? null,
                    'prix_achat' => $data['prix_achat'] ?? null,
                    'delai_jours' => $data['delai_jours'] ?? null,
                ],
            ]);
        }, 3);

        return back()->with('success', 'Référence fournisseur enregistrée.');
    }

    public function destroy(Medicament $medicament, Fournisseur $fournisseur): RedirectResponse
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);
        DB::transaction(function () use ($medicament, $fournisseur) {
            $medicament = Medicament::lockForUpdate()->findOrFail($medicament->id);
            if ((int) $medicament->fournisseur_id === (int) $fournisseur->id) {
                $medicament->update(['fournisseur_id' => null]);
            }
            $medicament->fournisseurs()->detach($fournisseur->id);
        }, 3);

        return back()->with('success', 'Référence fournisseur retirée du catalogue.');
    }
}
