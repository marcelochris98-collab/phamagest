<?php

namespace Tests\Feature;

use App\Enums\ClientType;
use App\Enums\CommandeStatut;
use App\Enums\VenteStatut;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Entreprise;
use App\Models\Fournisseur;
use App\Models\Medicament;
use App\Models\User;
use App\Models\Vente;
use App\Services\EntrepriseRoleService;
use App\Support\CurrentEntreprise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkspaceRecordActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_operations_preserve_finalized_records_and_their_history(): void
    {
        $entreprise = Entreprise::create([
            'nom' => 'Entreprise test',
            'slug' => 'entreprise-test',
            'verification_status' => 'approved',
            'subscription_status' => 'active',
        ]);
        $admin = User::factory()->create();
        $admin->entreprises()->attach($entreprise);
        $admin->assignRole(app(EntrepriseRoleService::class)->createDefaultRoles($entreprise));
        app(CurrentEntreprise::class)->set($entreprise);
        $this->actingAs($admin);

        $client = Client::create(['nom' => 'Client test', 'type' => ClientType::Pharmacie]);
        $fournisseur = Fournisseur::create(['nom' => 'Fournisseur test', 'pays' => 'Cameroun']);
        $medicament = Medicament::create(['nom' => 'Produit test', 'quantite_stock' => 0, 'seuil_alerte' => 2]);
        $item = ['medicament_id' => $medicament->id, 'quantite' => 3, 'prix_unitaire' => 100];

        $commande = Commande::create([
            'fournisseur_id' => $fournisseur->id,
            'statut' => CommandeStatut::EnAttente,
            'date_commande' => now(),
        ]);
        $ligne = $commande->items()->create($item);
        $this->get(route('commandes.index'))
            ->assertOk()
            ->assertSee('aria-label="Supprimer"', false)
            ->assertSee('aria-label="Afficher en grille"', false)
            ->assertSee('aria-label="Afficher en liste"', false)
            ->assertSee('data-label="Fournisseur"', false);
        $this->post(route('commandes.receive', $commande), [
            'operation' => (string) Str::uuid(),
            'receptions' => [$ligne->id => ['quantite' => 3, 'numero' => 'LOT-TEST', 'date_peremption' => today()->addYear()->toDateString()]],
        ])->assertRedirect(route('commandes.show', $commande));
        $this->delete(route('commandes.destroy', $commande))->assertSessionHas('error');
        $this->assertSame(CommandeStatut::Livree, $commande->fresh()->statut);
        $this->get(route('commandes.index'))->assertOk()->assertDontSee('aria-label="Supprimer"', false);

        $draft = Vente::create([
            'client_id' => $client->id,
            'user_id' => $admin->id,
            'statut' => VenteStatut::Brouillon,
            'total' => 300,
            'date_vente' => now(),
        ]);
        $sale = $draft->replicate();
        $sale->save();
        $sale->items()->create($item);
        $this->post(route('ventes.validate', $sale))->assertRedirect(route('ventes.show', $sale));
        $this->delete(route('ventes.destroy', $sale))->assertSessionHas('error');
        $this->assertSame(VenteStatut::Validee, $sale->fresh()->statut);
        $this->delete(route('ventes.destroy', $draft))->assertRedirect(route('ventes.index'));
        $this->assertModelMissing($draft);
        $this->get(route('ventes.index'))->assertOk()
            ->assertSee('aria-label="Télécharger la facture PDF"', false)
            ->assertDontSee('aria-label="Supprimer"', false);

        $this->delete(route('medicaments.destroy', $medicament))->assertSessionHas('error');
        $this->delete(route('clients.destroy', $client))->assertSessionHas('error');
        $this->delete(route('fournisseurs.destroy', $fournisseur))->assertSessionHas('error');
        $this->assertSame(0, $medicament->fresh()->quantite_stock);
        $this->assertSame(2, $medicament->mouvementsStock()->count());
    }
}
