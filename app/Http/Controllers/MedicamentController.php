<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicamentRequest;
use App\Models\Entreprise;
use App\Models\Fournisseur;
use App\Models\Medicament;
use App\Services\StockService;
use App\Services\SubscriptionLimitService;
use App\Support\CurrentEntreprise;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MedicamentController extends Controller
{
    public function index(): View
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_VIEW);

        $medicaments = Medicament::avecEtatStock()->with('fournisseur')
            ->orderBy('nom')
            ->paginate(15);

        return view('medicaments.index', compact('medicaments'));
    }

    public function create(): View
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);

        return view('medicaments.create', ['fournisseurs' => Fournisseur::orderBy('nom')->get()]);
    }

    public function store(MedicamentRequest $request, StockService $stock): RedirectResponse
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);

        $entreprise = app(CurrentEntreprise::class)->get();
        $created = DB::transaction(function () use ($entreprise, $request, $stock) {
            $lockedEntreprise = Entreprise::query()->lockForUpdate()->findOrFail($entreprise->id);
            if (! app(SubscriptionLimitService::class)->canAddProduct($lockedEntreprise)) {
                return false;
            }

            $medicament = Medicament::create($request->safe()->except(['quantite_stock', 'numero_lot', 'date_peremption']));
            $medicament->refresh();
            $quantite = (int) $request->validated('quantite_stock', 0);
            if ($quantite > 0) {
                if (blank($request->validated('numero_lot')) || blank($request->validated('date_peremption'))) {
                    throw ValidationException::withMessages(['numero_lot' => 'Le lot et la date de péremption sont requis pour enregistrer le stock initial.']);
                }
                $lot = $stock->lot($medicament, $request->validated('numero_lot'), $request->validated('date_peremption'));
                $stock->mouvement($medicament, $lot, $quantite, 'Stock initial');
            }
            if ($medicament->fournisseur_id) {
                $medicament->fournisseurs()->attach($medicament->fournisseur_id, ['entreprise_id' => $entreprise->id]);
            }

            return true;
        });

        if (! $created) {
            return back()->withInput()->with('error', 'La limite de produits de votre forfait est atteinte. Contactez PharmaGest pour changer de forfait.');
        }

        return redirect()->route('medicaments.index')->with('success', 'Médicament ajouté au catalogue.');
    }

    public function show(Medicament $medicament): View
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_VIEW);

        return view('medicaments.show', [
            'medicament' => $medicament->load('fournisseur', 'fournisseurs'),
            'fournisseurs' => auth()->user()->can(Permissions::MEDICAMENTS_MANAGE) ? Fournisseur::orderBy('nom')->get() : collect(),
        ]);
    }

    public function edit(Medicament $medicament): View
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);

        return view('medicaments.edit', [
            'medicament' => $medicament,
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
        ]);
    }

    public function update(MedicamentRequest $request, Medicament $medicament): RedirectResponse
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);

        DB::transaction(function () use ($medicament, $request) {
            $medicament = Medicament::lockForUpdate()->findOrFail($medicament->id);
            if ($request->has('quantite_stock') && $medicament->quantite_stock !== (int) $request->validated('quantite_stock')) {
                throw ValidationException::withMessages(['quantite_stock' => 'Enregistrez un ajustement depuis la fiche du stock.']);
            }
            $medicament->update($request->safe()->except(['quantite_stock', 'numero_lot', 'date_peremption']));
            if ($medicament->fournisseur_id && ! $medicament->fournisseurs()->whereKey($medicament->fournisseur_id)->exists()) {
                $medicament->fournisseurs()->attach($medicament->fournisseur_id, ['entreprise_id' => $medicament->entreprise_id]);
            }
        });

        return redirect()->route('medicaments.index')->with('success', 'Médicament mis à jour.');
    }

    public function destroy(Medicament $medicament): RedirectResponse
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);

        $deleted = DB::transaction(function () use ($medicament) {
            $medicament = Medicament::lockForUpdate()->findOrFail($medicament->id);

            return ! $medicament->commandeItems()->exists()
                && ! $medicament->venteItems()->exists()
                && ! $medicament->mouvementsStock()->exists()
                && $medicament->delete();
        });

        if (! $deleted) {
            return back()->with('error', 'Ce médicament est lié à des commandes, des ventes ou des mouvements de stock.');
        }

        return redirect()->route('medicaments.index')->with('success', 'Médicament supprimé.');
    }
}
