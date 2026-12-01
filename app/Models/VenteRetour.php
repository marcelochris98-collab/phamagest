<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VenteRetour extends Model
{
    use BelongsToEntreprise;

    protected $table = 'vente_retours';

    protected $fillable = ['vente_item_id', 'stock_lot_id', 'user_id', 'quantite', 'montant', 'motif', 'operation'];

    protected function casts(): array
    {
        return ['quantite' => 'integer', 'montant' => 'decimal:2'];
    }

    protected static function entrepriseForeignKeys(): array
    {
        return ['vente_item_id' => VenteItem::class, 'stock_lot_id' => StockLot::class];
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(StockLot::class, 'stock_lot_id');
    }
}
