<?php

namespace Tests\Feature;

use App\Enums\ClientType;
use App\Enums\MouvementStockType;
use App\Http\Requests\CommandeRequest;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Entreprise;
use App\Models\Fournisseur;
use App\Models\Medicament;
use App\Models\User;
use App\Support\CurrentEntreprise;
use App\Support\Permissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class TenantDataIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_models_only_return_records_from_the_active_company(): void
    {
        $firstEntreprise = $this->createEntreprise('Entreprise A', 'entreprise-a');
        $secondEntreprise = $this->createEntreprise('Entreprise B', 'entreprise-b');

        $this->setCurrentEntreprise($firstEntreprise);
        $firstFournisseur = Fournisseur::create(['nom' => 'Fournisseur A', 'pays' => 'Cameroun']);

        $this->setCurrentEntreprise($secondEntreprise);
        $secondFournisseur = Fournisseur::create(['nom' => 'Fournisseur B', 'pays' => 'Cameroun']);

        $this->setCurrentEntreprise($firstEntreprise);

        $this->assertSame([$firstFournisseur->id], Fournisseur::pluck('id')->all());
        $this->assertNull(Fournisseur::find($secondFournisseur->id));
    }

    public function test_model_relations_and_validation_reject_other_company_records(): void
    {
        $firstEntreprise = $this->createEntreprise('Entreprise A', 'entreprise-a');
        $secondEntreprise = $this->createEntreprise('Entreprise B', 'entreprise-b');

        $this->setCurrentEntreprise($secondEntreprise);
        $secondFournisseur = Fournisseur::create(['nom' => 'Fournisseur B', 'pays' => 'Cameroun']);
        $secondMedicament = Medicament::create([
            'nom' => 'Médicament B',
            'quantite_stock' => 10,
            'seuil_alerte' => 2,
        ]);

        $this->setCurrentEntreprise($firstEntreprise);

        $validator = Validator::make([
            'fournisseur_id' => $secondFournisseur->id,
            'date_commande' => now()->toDateString(),
            'items' => [[
                'medicament_id' => $secondMedicament->id,
                'quantite' => 1,
                'prix_unitaire' => 1,
            ]],
        ], (new CommandeRequest)->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('fournisseur_id', $validator->errors()->toArray());
        $this->assertArrayHasKey('items.0.medicament_id', $validator->errors()->toArray());

        $this->expectException(ValidationException::class);
        Commande::create([
            'fournisseur_id' => $secondFournisseur->id,
            'date_commande' => now()->toDateString(),
        ]);
    }

    public function test_implicit_route_binding_hides_another_companys_records(): void
    {
        $firstEntreprise = $this->createEntreprise('Entreprise A', 'entreprise-a');
        $secondEntreprise = $this->createEntreprise('Entreprise B', 'entreprise-b');

        $this->setCurrentEntreprise($secondEntreprise);
        $secondFournisseur = Fournisseur::create(['nom' => 'Fournisseur B', 'pays' => 'Cameroun']);
        $secondClient = Client::create(['nom' => 'Client B', 'type' => ClientType::Pharmacie]);
        $secondMedicament = Medicament::create(['nom' => 'Médicament B', 'quantite_stock' => 10, 'seuil_alerte' => 2]);
        $secondMouvement = $secondMedicament->mouvementsStock()->create([
            'type' => MouvementStockType::Entree,
            'quantite' => 10,
            'motif' => 'Réception test',
            'date' => now(),
        ]);

        $user = User::factory()->create();
        $user->entreprises()->attach($firstEntreprise);

        $this->actingAs($user)
            ->get(route('fournisseurs.edit', $secondFournisseur))
            ->assertNotFound();

        $this->get(route('fournisseurs.show', $secondFournisseur))->assertNotFound();
        $this->get(route('clients.show', $secondClient))->assertNotFound();
        $this->get(route('medicaments.show', $secondMedicament))->assertNotFound();
        $this->get(route('stock.show', $secondMedicament))->assertNotFound();
        $this->get(route('stock.mouvements.show', $secondMouvement))->assertNotFound();
    }

    public function test_catalog_viewers_can_open_details_without_editing_or_deleting(): void
    {
        $entreprise = $this->createEntreprise('Entreprise A', 'entreprise-a');
        $this->setCurrentEntreprise($entreprise);
        $medicament = Medicament::create(['nom' => 'Médicament A', 'quantite_stock' => 10, 'seuil_alerte' => 2]);
        $viewer = User::factory()->create();
        $viewer->entreprises()->attach($entreprise);
        app(PermissionRegistrar::class)->setPermissionsTeamId($entreprise->id);
        $permission = Permission::create(['name' => Permissions::MEDICAMENTS_VIEW, 'guard_name' => 'web']);
        $viewer->givePermissionTo($permission);

        $this->actingAs($viewer)->get(route('medicaments.index'))
            ->assertOk()
            ->assertSee('aria-label="Voir les détails"', false)
            ->assertDontSee('aria-label="Modifier"', false)
            ->assertDontSee('aria-label="Supprimer"', false);

        $this->get(route('medicaments.show', $medicament))->assertOk()->assertSee($medicament->nom);
        $this->get(route('medicaments.edit', $medicament))->assertForbidden();
        $this->delete(route('medicaments.destroy', $medicament))->assertForbidden();
    }

    public function test_company_administrators_only_manage_their_own_users(): void
    {
        $firstEntreprise = $this->createEntreprise('Entreprise A', 'entreprise-a');
        $secondEntreprise = $this->createEntreprise('Entreprise B', 'entreprise-b');
        $admin = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin->entreprises()->attach($firstEntreprise);
        $otherUser->entreprises()->attach($secondEntreprise);
        app(PermissionRegistrar::class)->setPermissionsTeamId($firstEntreprise->id);
        $admin->assignRole(Role::create([
            'name' => 'administrateur',
            'guard_name' => 'web',
            'team_id' => $firstEntreprise->id,
        ]));

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertDontSee($otherUser->email);

        $this->get(route('admin.users.edit', $otherUser))
            ->assertNotFound();
        $this->get(route('admin.users.show', $otherUser))->assertNotFound();
        $this->get(route('admin.users.show', $admin))->assertOk()->assertSee($admin->email);
    }

    public function test_a_users_role_in_one_company_does_not_apply_to_another(): void
    {
        $firstEntreprise = $this->createEntreprise('Entreprise A', 'entreprise-a');
        $secondEntreprise = $this->createEntreprise('Entreprise B', 'entreprise-b');
        $user = User::factory()->create();
        $user->entreprises()->attach([$firstEntreprise->id, $secondEntreprise->id]);

        $registrar = app(PermissionRegistrar::class);
        $registrar->setPermissionsTeamId($firstEntreprise->id);
        $administrator = Role::create([
            'name' => 'administrateur',
            'guard_name' => 'web',
            'team_id' => $firstEntreprise->id,
        ]);
        $user->assignRole($administrator);
        $this->assertTrue($user->fresh()->hasRole('administrateur'));

        $registrar->setPermissionsTeamId($secondEntreprise->id);
        $this->assertFalse($user->fresh()->hasRole('administrateur'));
    }

    public function test_removing_a_user_from_one_company_preserves_their_other_memberships(): void
    {
        $firstEntreprise = $this->createEntreprise('Entreprise A', 'entreprise-a');
        $secondEntreprise = $this->createEntreprise('Entreprise B', 'entreprise-b');
        $admin = User::factory()->create();
        $member = User::factory()->create();
        $admin->entreprises()->attach($firstEntreprise);
        $member->entreprises()->attach([$firstEntreprise->id, $secondEntreprise->id]);

        $registrar = app(PermissionRegistrar::class);
        $registrar->setPermissionsTeamId($firstEntreprise->id);
        $admin->assignRole(Role::create([
            'name' => 'administrateur',
            'guard_name' => 'web',
            'team_id' => $firstEntreprise->id,
        ]));

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $member))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $member->id]);
        $this->assertDatabaseMissing('entreprise_user', [
            'user_id' => $member->id,
            'entreprise_id' => $firstEntreprise->id,
        ]);
        $this->assertDatabaseHas('entreprise_user', [
            'user_id' => $member->id,
            'entreprise_id' => $secondEntreprise->id,
        ]);
    }

    private function createEntreprise(string $nom, string $slug): Entreprise
    {
        return Entreprise::create([
            'nom' => $nom,
            'slug' => $slug,
            'verification_status' => 'approved',
            'subscription_status' => 'active',
        ]);
    }

    private function setCurrentEntreprise(Entreprise $entreprise): void
    {
        app(CurrentEntreprise::class)->set($entreprise);
    }
}
