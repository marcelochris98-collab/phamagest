<?php

namespace Tests\Feature;

use App\Enums\ClientType;
use App\Enums\CommandeStatut;
use App\Enums\MouvementStockType;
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

class InventoryIntegrityTest extends TestCase
{
    use RefreshDatabase;

    private Entreprise $company;

    private User $admin;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->company = Entreprise::create([
            'nom' => 'Émetteur test', 'slug' => 'emetteur-test',
            'verification_status' => 'approved', 'subscription_status' => 'active', 'subscription_plan' => 'essentiel',
        ]);
        app(CurrentEntreprise::class)->set($this->company);
        $this->admin = User::factory()->create();
        $this->admin->entreprises()->attach($this->company);
        $this->admin->assignRole(app(EntrepriseRoleService::class)->createDefaultRoles($this->company));
        $this->actingAs($this->admin);
        $this->client = Client::create(['nom' => 'Client original', 'type' => ClientType::Pharmacie]);
    }

    public function test_duplicate_sale_lines_are_checked_together_before_any_debit(): void
    {
        $product = $this->product('Dix unités', 10);
        $other = $this->product('Autre produit', 2);
        $sale = $this->sale([$this->line($other, 1), $this->line($product, 6), $this->line($product, 6)]);

        $this->from(route('ventes.show', $sale))->post(route('ventes.validate', $sale))
            ->assertSessionHas('stock_errors');
        $this->assertSame(VenteStatut::Brouillon, $sale->fresh()->statut);
        $this->assertSame(10, $product->fresh()->quantite_stock);
        $this->assertSame(2, $other->fresh()->quantite_stock);
        $this->assertSame(0, $product->mouvementsStock()->where('type', MouvementStockType::Sortie)->count());
    }

    public function test_sales_consume_the_earliest_valid_lot_and_keep_a_frozen_invoice(): void
    {
        $product = $this->product('Produit original', 3);
        $this->adjust($product, 2, 'COURT', today()->addMonth()->toDateString());
        $this->adjust($product, 5, 'EXPIRE', today()->subDay()->toDateString());
        $sale = $this->sale([$this->line($product, 1, '100.49'), $this->line($product, 1, '100.49')]);

        $this->post(route('ventes.validate', $sale))->assertRedirect(route('ventes.show', $sale));
        $this->assertSame(8, $product->fresh()->quantite_stock);
        $this->assertSame(0, $product->lots()->where('numero', 'COURT')->sole()->quantite);
        $this->assertSame(5, $product->lots()->where('numero', 'EXPIRE')->sole()->quantite);
        $this->assertEquals('200.98', $sale->fresh()->total);
        $this->assertSame(2, $product->mouvementsStock()->whereNotNull('vente_item_id')->count());

        $product->update(['nom' => 'Produit renommé']);
        $this->client->update(['nom' => 'Client renommé']);
        $this->company->update(['nom' => 'Émetteur renommé']);
        $html = view('ventes.invoice-pdf', ['vente' => $sale->fresh()])->render();
        $this->assertStringContainsString('Produit original', $html);
        $this->assertStringContainsString('Client original', $html);
        $this->assertStringContainsString('Émetteur test', $html);
        $this->assertStringContainsString('TOTAL : 200,98 FCFA', $html);
        $this->assertStringNotContainsString('renommé', $html);
        $this->get(route('ventes.invoice', $sale))->assertDownload("facture-phamagest-{$sale->id}.pdf");
        $this->get(route('ventes.show', $sale))->assertOk()->assertSee('Enregistrer le retour');
        $this->get(route('stock.alertes'))->assertOk()->assertSee('Lots expirés')->assertSee('EXPIRE');

        $tooMuch = $this->sale([$this->line($product, 4)]);
        $this->from(route('ventes.show', $tooMuch))->post(route('ventes.validate', $tooMuch))->assertSessionHas('stock_errors');
        $this->assertSame(8, $product->fresh()->quantite_stock);
    }

    public function test_partial_receipts_record_the_actual_amount_and_ignore_a_repeated_submission(): void
    {
        $product = $this->product('Produit commandé');
        $supplier = Fournisseur::create(['nom' => 'Fournisseur test', 'pays' => 'Cameroun']);
        $order = Commande::create([
            'fournisseur_id' => $supplier->id, 'statut' => CommandeStatut::EnAttente, 'date_commande' => today(),
        ]);
        $item = $order->items()->create($this->line($product, 100));
        $this->get(route('commandes.show', $order))->assertOk()->assertSee('Enregistrer une réception');

        $receipt = [
            'operation' => (string) Str::uuid(),
            'receptions' => [$item->id => ['quantite' => 80, 'numero' => 'LOT-80', 'date_peremption' => today()->addYear()->toDateString()]],
        ];

        $this->post(route('commandes.receive', $order), $receipt)->assertSessionHas('success');
        $this->post(route('commandes.receive', $order), $receipt)->assertSessionHas('success');
        $this->assertSame(80, $product->fresh()->quantite_stock);
        $this->assertSame(80, $item->fresh()->quantite_recue);
        $this->assertSame(CommandeStatut::EnAttente, $order->fresh()->statut);
        $this->get(route('commandes.show', $order))->assertOk()->assertSee('Partiellement réceptionnée');
        $this->delete(route('commandes.destroy', $order))->assertSessionHas('error');

        $receipt['operation'] = (string) Str::uuid();
        $receipt['receptions'][$item->id]['quantite'] = 21;
        $this->post(route('commandes.receive', $order), $receipt)->assertSessionHasErrors('receptions');
        $this->assertSame(80, $product->fresh()->quantite_stock);

        $receipt['receptions'][$item->id]['quantite'] = 20;
        $receipt['receptions'][$item->id]['numero'] = 'LOT-20';
        $this->post(route('commandes.receive', $order), $receipt)->assertSessionHas('success');

        $this->assertSame(CommandeStatut::Livree, $order->fresh()->statut);
        $this->assertSame(100, $product->fresh()->quantite_stock);
        $this->assertSame(2, $product->mouvementsStock()->where('commande_item_id', $item->id)->where('user_id', $this->admin->id)->count());
    }

    public function test_stock_adjustments_and_sale_returns_preserve_the_ledger(): void
    {
        $product = $this->product('Produit ajusté', 10);
        $lot = $product->lots()->sole();
        $this->put(route('medicaments.update', $product), [
            'nom' => $product->nom, 'seuil_alerte' => 2, 'quantite_stock' => 50,
        ])->assertSessionHasErrors('quantite_stock');
        $this->get(route('stock.show', $product))->assertOk()->assertSee('Ajustement du stock');

        $this->post(route('stock.ajustements.store', $product), [
            'operation' => (string) Str::uuid(), 'lot_id' => $lot->id, 'type' => 'perte', 'quantite' => 2, 'motif' => 'Écart constaté',
        ])->assertSessionHas('success');
        $sale = $this->sale([$this->line($product, 3)]);
        $this->post(route('ventes.validate', $sale))->assertSessionHas('success');
        $item = $sale->items()->sole();

        $return = [
            'operation' => (string) Str::uuid(), 'item_id' => $item->id, 'lot_id' => $lot->id,
            'quantite' => 1, 'motif' => 'Retour client',
        ];
        $this->post(route('ventes.retours.store', $sale), $return)->assertSessionHas('success');
        $this->post(route('ventes.retours.store', $sale), $return)->assertSessionHas('success');
        $this->assertSame(6, $product->fresh()->quantite_stock);
        $this->assertSame(1, $item->retours()->count());
        $this->assertSame('100.00', $item->retours()->sole()->montant);
        $this->assertSame(4, $product->mouvementsStock()->count());
        $this->assertSame(1, $product->mouvementsStock()->whereNotNull('vente_retour_id')->count());
        $return['operation'] = (string) Str::uuid();
        $return['quantite'] = 3;
        $this->post(route('ventes.retours.store', $sale), $return)->assertSessionHasErrors('quantite');
        $this->assertSame(6, $product->fresh()->quantite_stock);
    }

    public function test_a_product_accepts_multiple_supplier_references(): void
    {
        $product = $this->product('Produit multi-fournisseurs');
        foreach (['A', 'B'] as $label) {
            $supplier = Fournisseur::create(['nom' => 'Fournisseur '.$label, 'pays' => 'Cameroun']);
            $this->post(route('medicaments.fournisseurs.store', $product), [
                'fournisseur_id' => $supplier->id, 'reference' => 'REF-'.$label, 'prix_achat' => '85.50', 'delai_jours' => 3,
            ])->assertSessionHas('success');
        }
        $this->assertSame(2, $product->fournisseurs()->count());
        $this->get(route('medicaments.show', $product))->assertOk()->assertSee('REF-A')->assertSee('REF-B');
    }

    private function product(string $name, int $stock = 0): Medicament
    {
        $this->post(route('medicaments.store'), [
            'nom' => $name,
            'quantite_stock' => $stock,
            'seuil_alerte' => 2,
            'numero_lot' => 'INITIAL',
            'date_peremption' => today()->addYear()->toDateString(),
        ])->assertSessionHasNoErrors();

        return Medicament::where('nom', $name)->sole();
    }

    private function adjust(Medicament $product, int $quantity, string $number, string $date): void
    {
        $this->post(route('stock.ajustements.store', $product), [
            'operation' => (string) Str::uuid(),
            'numero' => $number, 'date_peremption' => $date, 'type' => 'inventaire',
            'quantite' => $quantity, 'motif' => 'Inventaire initial du lot',
        ])->assertSessionHas('success');
    }

    private function line(Medicament $product, int $quantity, string $price = '100'): array
    {
        return ['medicament_id' => $product->id, 'quantite' => $quantity, 'prix_unitaire' => $price];
    }

    private function sale(array $items): Vente
    {
        $this->post(route('ventes.store'), ['client_id' => $this->client->id, 'items' => $items])->assertSessionHasNoErrors();

        return Vente::latest('id')->firstOrFail();
    }
}
