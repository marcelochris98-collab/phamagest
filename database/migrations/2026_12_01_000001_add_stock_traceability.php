<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises');
            $table->foreignId('medicament_id')->constrained('medicaments')->cascadeOnDelete();
            $table->string('numero', 100);
            $table->date('date_peremption')->nullable();
            $table->unsignedInteger('quantite')->default(0);
            $table->timestamps();
            $table->unique(['medicament_id', 'numero']);
            $table->index(['entreprise_id', 'date_peremption']);
        });

        Schema::table('commande_items', function (Blueprint $table) {
            $table->unsignedInteger('quantite_recue')->default(0);
        });
        Schema::table('ventes', function (Blueprint $table) {
            $table->json('facture')->nullable();
        });

        Schema::create('vente_retours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises');
            $table->foreignId('vente_item_id')->constrained('vente_items')->restrictOnDelete();
            $table->foreignId('stock_lot_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('quantite');
            $table->decimal('montant', 14, 2);
            $table->string('motif');
            $table->uuid('operation');
            $table->timestamps();
            $table->unique(['vente_item_id', 'operation']);
        });

        Schema::table('mouvements_stock', function (Blueprint $table) {
            $table->foreignId('stock_lot_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('commande_item_id')->nullable()->constrained('commande_items')->restrictOnDelete();
            $table->foreignId('vente_item_id')->nullable()->constrained('vente_items')->restrictOnDelete();
            $table->foreignId('vente_retour_id')->nullable()->constrained('vente_retours')->restrictOnDelete();
            $table->uuid('operation')->nullable();
            $table->unique(['commande_item_id', 'operation']);
            $table->unique(['medicament_id', 'operation', 'stock_lot_id']);
        });

        Schema::create('fournisseur_medicament', function (Blueprint $table) {
            $table->foreignId('entreprise_id')->constrained('entreprises');
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->cascadeOnDelete();
            $table->foreignId('medicament_id')->constrained('medicaments')->cascadeOnDelete();
            $table->string('reference', 100)->nullable();
            $table->decimal('prix_achat', 12, 2)->nullable();
            $table->unsignedInteger('delai_jours')->nullable();
            $table->primary(['medicament_id', 'fournisseur_id']);
        });

        DB::transaction(function () {
            DB::table('medicaments')->orderBy('id')->chunkById(200, function ($medicaments) {
                foreach ($medicaments as $medicament) {
                    $stock = (int) $medicament->quantite_stock;
                    $historique = DB::table('mouvements_stock')->where('medicament_id', $medicament->id)
                        ->selectRaw("COALESCE(SUM(CASE WHEN type = 'entree' THEN quantite ELSE -CAST(quantite AS SIGNED) END), 0) AS solde")
                        ->value('solde');
                    $delta = $stock - (int) $historique;
                    $lotId = null;
                    if ($stock > 0) {
                        $lotId = DB::table('stock_lots')->insertGetId([
                            'entreprise_id' => $medicament->entreprise_id,
                            'medicament_id' => $medicament->id,
                            'numero' => 'REPRISE-'.$medicament->id,
                            'date_peremption' => $medicament->date_peremption,
                            'quantite' => $stock,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    if ($delta !== 0) {
                        DB::table('mouvements_stock')->insert([
                            'entreprise_id' => $medicament->entreprise_id,
                            'medicament_id' => $medicament->id,
                            'stock_lot_id' => $lotId,
                            'type' => $delta > 0 ? 'entree' : 'sortie',
                            'quantite' => abs($delta),
                            'motif' => 'Rapprochement du stock lors de la reprise de l’historique',
                            'date' => now(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    if ($medicament->fournisseur_id !== null) {
                        DB::table('fournisseur_medicament')->insert([
                            'entreprise_id' => $medicament->entreprise_id,
                            'medicament_id' => $medicament->id,
                            'fournisseur_id' => $medicament->fournisseur_id,
                        ]);
                    }
                }
            });

            DB::table('commande_items')->whereIn('commande_id', DB::table('commandes')->where('statut', 'livree')->select('id'))
                ->update(['quantite_recue' => DB::raw('quantite')]);

            DB::table('ventes')->where('statut', 'validee')->orderBy('id')->chunkById(100, function ($ventes) {
                foreach ($ventes as $vente) {
                    $fields = DB::table('entreprises')->where('id', $vente->entreprise_id)->first(['nom', 'adresse', 'email', 'telephone', 'numero_enregistrement']);
                    $client = DB::table('clients')->where('id', $vente->client_id)->first(['nom', 'adresse', 'telephone']);
                    $lines = DB::table('vente_items')->join('medicaments', 'medicaments.id', '=', 'vente_items.medicament_id')
                        ->where('vente_id', $vente->id)->orderBy('vente_items.id')
                        ->get(['medicaments.nom', 'medicaments.dosage', 'vente_items.quantite', 'vente_items.prix_unitaire']);
                    DB::table('ventes')->where('id', $vente->id)->update(['facture' => json_encode([
                        'entreprise' => $fields,
                        'client' => $client,
                        'vendeur' => DB::table('users')->where('id', $vente->user_id)->value('name'),
                        'lignes' => $lines,
                        'total' => $vente->total,
                    ], JSON_THROW_ON_ERROR)]);
                }
            });
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fournisseur_medicament');
        DB::table('mouvements_stock')->where('motif', 'Rapprochement du stock lors de la reprise de l’historique')->delete();
        $columns = ['stock_lot_id', 'user_id', 'commande_item_id', 'vente_item_id', 'vente_retour_id'];
        Schema::table('mouvements_stock', function (Blueprint $table) use ($columns) {
            foreach ($columns as $column) {
                $table->dropForeign([$column]);
            }
            $table->dropUnique(['commande_item_id', 'operation']);
            $table->dropUnique(['medicament_id', 'operation', 'stock_lot_id']);
            $table->dropColumn([...$columns, 'operation']);
        });
        Schema::dropIfExists('vente_retours');
        Schema::dropIfExists('stock_lots');
        Schema::table('ventes', fn (Blueprint $table) => $table->dropColumn('facture'));
        Schema::table('commande_items', fn (Blueprint $table) => $table->dropColumn('quantite_recue'));
    }
};
