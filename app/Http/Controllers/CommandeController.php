<?php

namespace App\Http\Controllers;

use App\Enums\CommandeStatut;
use App\Http\Requests\CommandeRequest;
use App\Models\Commande;
use App\Models\Fournisseur;
use App\Models\Medicament;
use App\Services\CommandeReceptionService;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CommandeController extends Controller
{
    public function __construct(
        protected CommandeReceptionService $receptionService
    ) {}

    public function index(): View
    {
        $this->authorizePermission(Permissions::COMMANDES_VIEW);

        $commandes = Commande::with('fournisseur')->withCount('items')->withSum('items as total_recu', 'quantite_recue')
            ->orderByDesc('date_commande')
            ->paginate(15);

        return view('commandes.index', compact('commandes'));
    }

    public function create(): View
    {
        $this->authorizePermission(Permissions::COMMANDES_MANAGE);

        return view('commandes.create', [
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
            'medicaments' => Medicament::orderBy('nom')->get(['id', 'nom', 'quantite_stock']),
        ]);
    }

    public function store(CommandeRequest $request): RedirectResponse
    {
        $this->authorizePermission(Permissions::COMMANDES_MANAGE);

        $commande = DB::transaction(function () use ($request) {
            $commande = Commande::create([
                'fournisseur_id' => $request->validated('fournisseur_id'),
                'statut' => CommandeStatut::EnAttente,
                'date_commande' => $request->validated('date_commande'),
                'date_livraison_prevue' => $request->validated('date_livraison_prevue'),
            ]);

            foreach ($request->validated('items') as $item) {
                $commande->items()->create($item);
            }

            return $commande;
        });

        return redirect()->route('commandes.show', $commande)->with('success', 'Commande créée.');
    }

    public function show(Commande $commande): View
    {
        $this->authorizePermission(Permissions::COMMANDES_VIEW);

        $commande->load(['fournisseur', 'items.medicament', 'items.receptions.lot', 'items.receptions.auteur']);

        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande): View|RedirectResponse
    {
        $this->authorizePermission(Permissions::COMMANDES_MANAGE);

        if ($commande->statut !== CommandeStatut::EnAttente || $commande->items()->where('quantite_recue', '>', 0)->exists()) {
            return redirect()->route('commandes.show', $commande)
                ->with('error', 'La commande doit être en attente et sans réception pour être modifiée.');
        }

        return view('commandes.edit', [
            'commande' => $commande->load('items.medicament'),
            'fournisseurs' => Fournisseur::orderBy('nom')->get(),
            'medicaments' => Medicament::orderBy('nom')->get(['id', 'nom', 'quantite_stock']),
        ]);
    }

    public function update(CommandeRequest $request, Commande $commande): RedirectResponse
    {
        $this->authorizePermission(Permissions::COMMANDES_MANAGE);

        $updated = DB::transaction(function () use ($request, $commande) {
            $commande = Commande::lockForUpdate()->findOrFail($commande->id);

            if ($commande->statut !== CommandeStatut::EnAttente || $commande->items()->where('quantite_recue', '>', 0)->exists()) {
                return false;
            }

            $commande->update([
                'fournisseur_id' => $request->validated('fournisseur_id'),
                'date_commande' => $request->validated('date_commande'),
                'date_livraison_prevue' => $request->validated('date_livraison_prevue'),
            ]);

            $commande->items()->delete();

            foreach ($request->validated('items') as $item) {
                $commande->items()->create($item);
            }

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Commande non modifiable.');
        }

        return redirect()->route('commandes.show', $commande)->with('success', 'Commande mise à jour.');
    }

    public function destroy(Commande $commande): RedirectResponse
    {
        $this->authorizePermission(Permissions::COMMANDES_MANAGE);

        $deleted = DB::transaction(function () use ($commande) {
            $commande = Commande::lockForUpdate()->findOrFail($commande->id);

            return $commande->statut !== CommandeStatut::Livree
                && ! $commande->items()->where('quantite_recue', '>', 0)->exists()
                && $commande->delete();
        });

        if (! $deleted) {
            return back()->with('error', 'Une commande qui a déjà été réceptionnée ne peut pas être supprimée.');
        }

        return redirect()->route('commandes.index')->with('success', 'Commande supprimée.');
    }

    public function receive(Request $request, Commande $commande): RedirectResponse
    {
        $this->authorizePermission(Permissions::COMMANDES_RECEIVE);

        $validated = $request->validate([
            'operation' => ['required', 'uuid'],
            'receptions' => ['required', 'array', 'max:100'],
            'receptions.*' => ['required', 'array:quantite,numero,date_peremption'],
            'receptions.*.quantite' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'receptions.*.numero' => ['nullable', 'string', 'max:100'],
            'receptions.*.date_peremption' => ['nullable', 'date_format:Y-m-d'],
        ]);

        try {
            $this->receptionService->receive($commande, $validated['receptions'], $validated['operation']);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('commandes.show', $commande)
            ->with('success', 'Réception enregistrée. Le stock a été mis à jour.');
    }

    public function cancel(Commande $commande): RedirectResponse
    {
        $this->authorizePermission(Permissions::COMMANDES_MANAGE);

        $cancelled = DB::transaction(function () use ($commande) {
            $commande = Commande::lockForUpdate()->findOrFail($commande->id);

            return $commande->statut === CommandeStatut::EnAttente
                && ! $commande->items()->where('quantite_recue', '>', 0)->exists()
                && $commande->update(['statut' => CommandeStatut::Annulee]);
        });

        if (! $cancelled) {
            return back()->with('error', 'Seules les commandes en attente sans réception peuvent être annulées.');
        }

        return redirect()->route('commandes.show', $commande)->with('success', 'Commande annulée.');
    }
}
