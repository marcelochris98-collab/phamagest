<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicamentRequest;
use App\Models\Entreprise;
use App\Models\Fournisseur;
use App\Models\Medicament;
use App\Services\SubscriptionLimitService;
use App\Support\CurrentEntreprise;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MedicamentController extends Controller
{
    public function index(): View
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_VIEW);

        $medicaments = Medicament::with('fournisseur')
            ->orderBy('nom')
            ->paginate(15);

        return view('medicaments.index', compact('medicaments'));
    }

    public function create(): View
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);

        return view('medicaments.create', ['fournisseurs' => Fournisseur::orderBy('nom')->get()]);
    }

    public function store(MedicamentRequest $request): RedirectResponse
    {
        $this->authorizePermission(Permissions::MEDICAMENTS_MANAGE);

        $entreprise = app(CurrentEntreprise::class)->get();
        $created = DB::transaction(function () use ($entreprise, $request) {
            $lockedEntreprise = Entreprise::query()->lockForUpdate()->findOrFail($entreprise->id);
            if (! app(SubscriptionLimitService::class)->canAddProduct($lockedEntreprise)) {
                return false;
            }

            Medicament::create($request->validated());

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

        return view('medicaments.show', ['medicament' => $medicament->load('fournisseur')]);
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

        $medicament->update($request->validated());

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
