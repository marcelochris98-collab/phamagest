<?php

namespace App\Models;

use App\Enums\MouvementStockType;
use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'mouvements_stock';

    protected $fillable = [
        'medicament_id',
        'type',
        'quantite',
        'motif',
        'date',
        'stock_lot_id',
        'commande_item_id',
        'vente_item_id',
        'vente_retour_id',
        'user_id',
        'operation',
    ];

    protected function casts(): array
    {
        return [
            'type' => MouvementStockType::class,
            'quantite' => 'integer',
            'date' => 'datetime',
        ];
    }

    protected static function entrepriseForeignKeys(): array
    {
        return [
            'medicament_id' => Medicament::class,
            'stock_lot_id' => StockLot::class,
            'commande_item_id' => CommandeItem::class,
            'vente_item_id' => VenteItem::class,
            'vente_retour_id' => VenteRetour::class,
        ];
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(StockLot::class, 'stock_lot_id');
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function commandeItem(): BelongsTo
    {
        return $this->belongsTo(CommandeItem::class);
    }

    public function venteItem(): BelongsTo
    {
        return $this->belongsTo(VenteItem::class);
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }
}
