<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Models\MouvementStock;
use App\Models\StockLot;
use App\Support\Permissions;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(): View
    {
        $this->authorizePermission(Permissions::STOCK_VIEW);

        $medicaments = Medicament::avecEtatStock()->with('fournisseur')
            ->orderBy('nom')
            ->paginate(20);

        return view('stock.index', compact('medicaments'));
    }

    public function show(Medicament $medicament): View
    {
        $this->authorizePermission(Permissions::STOCK_VIEW);

        return view('stock.show', [
            'medicament' => Medicament::avecEtatStock()->with('fournisseur', 'lots')->findOrFail($medicament->id),
        ]);
    }

    public function alertes(): View
    {
        $this->authorizePermission(Permissions::STOCK_ALERTS);

        $stockCritique = Medicament::avecEtatStock()->enStockCritique()->orderBy('nom')->get();
        $lotsDates = StockLot::with('medicament')->where('quantite', '>', 0)->whereNotNull('date_peremption');
        $peremptionProche = (clone $lotsDates)
            ->whereBetween('date_peremption', [today()->toDateString(), today()->addMonths(3)->toDateString()])
            ->orderBy('date_peremption')->get();
        $lotsExpires = $lotsDates->where('date_peremption', '<', today()->toDateString())
            ->orderBy('date_peremption')->get();

        return view('stock.alertes', compact('stockCritique', 'peremptionProche', 'lotsExpires'));
    }

    public function mouvements(): View
    {
        $this->authorizePermission(Permissions::STOCK_MOVEMENTS);

        $mouvements = MouvementStock::with('medicament', 'lot')
            ->orderByDesc('date')
            ->paginate(25);

        return view('stock.mouvements', compact('mouvements'));
    }

    public function showMouvement(MouvementStock $mouvement): View
    {
        $this->authorizePermission(Permissions::STOCK_MOVEMENTS);

        return view('stock.mouvement', ['mouvement' => $mouvement->load('medicament', 'lot', 'auteur', 'commandeItem', 'venteItem')]);
    }
}
