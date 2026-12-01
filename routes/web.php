<?php

use App\Http\Controllers\AssistantMessageController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntrepriseContextController;
use App\Http\Controllers\EntrepriseSubscriptionController;
use App\Http\Controllers\EntrepriseVerificationController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\MedicamentController;
use App\Http\Controllers\MedicamentFournisseurController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockAjustementController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\VenteRetourController;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->user()?->isPlatformAdmin()
        && ! auth()->user()->entreprises()->exists()) {
        return redirect()->route('platform.dashboard');
    }

    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome', [
            'plans' => SubscriptionPlan::where('is_active', true)->orderBy('id')->get(),
        ]);
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/entreprise/choisir', [EntrepriseContextController::class, 'choose'])
        ->name('entreprise.choose');
    Route::post('/entreprise/active', [EntrepriseContextController::class, 'update'])
        ->name('entreprise.active');
});

Route::middleware(['auth', 'entreprise'])->group(function () {
    Route::get('/entreprise/verification', [EntrepriseVerificationController::class, 'show'])
        ->name('entreprise.verification.status');
    Route::post('/entreprise/verification', [EntrepriseVerificationController::class, 'resubmit'])
        ->middleware('role:administrateur')
        ->name('entreprise.verification.resubmit');
    Route::get('/entreprise/abonnement', [EntrepriseSubscriptionController::class, 'show'])
        ->name('entreprise.subscription.status');
    Route::post('/entreprise/abonnement/demande', [EntrepriseSubscriptionController::class, 'requestPlan'])
        ->middleware('role:administrateur')
        ->name('entreprise.subscription.request');
});

Route::middleware(['auth', 'entreprise:optional'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'entreprise', 'entreprise.access'])->group(function () {
    Route::post('/assistant/messages', AssistantMessageController::class)
        ->middleware('throttle:15,1')
        ->name('assistant.messages.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    Route::get('/kpis', [DashboardController::class, 'kpis'])
        ->middleware('permission:kpis.view')
        ->name('kpis.index');

    Route::resource('fournisseurs', FournisseurController::class);
    Route::resource('medicaments', MedicamentController::class);
    Route::post('medicaments/{medicament}/fournisseurs', [MedicamentFournisseurController::class, 'store'])->name('medicaments.fournisseurs.store');
    Route::delete('medicaments/{medicament}/fournisseurs/{fournisseur}', [MedicamentFournisseurController::class, 'destroy'])->name('medicaments.fournisseurs.destroy');
    Route::resource('clients', ClientController::class);

    Route::resource('commandes', CommandeController::class);
    Route::post('commandes/{commande}/reception', [CommandeController::class, 'receive'])->name('commandes.receive');
    Route::post('commandes/{commande}/annuler', [CommandeController::class, 'cancel'])->name('commandes.cancel');

    Route::get('stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('stock/alertes', [StockController::class, 'alertes'])->name('stock.alertes');
    Route::get('stock/mouvements', [StockController::class, 'mouvements'])->name('stock.mouvements');
    Route::get('stock/mouvements/{mouvement}', [StockController::class, 'showMouvement'])->name('stock.mouvements.show');
    Route::get('stock/{medicament}', [StockController::class, 'show'])->name('stock.show');
    Route::post('stock/{medicament}/ajustements', StockAjustementController::class)->name('stock.ajustements.store');

    Route::resource('ventes', VenteController::class);
    Route::post('ventes/{vente}/valider', [VenteController::class, 'validateVente'])->name('ventes.validate');
    Route::post('ventes/{vente}/retours', VenteRetourController::class)->name('ventes.retours.store');
    Route::get('ventes/{vente}/facture', [VenteController::class, 'invoice'])->name('ventes.invoice');

});

require __DIR__.'/auth.php';
