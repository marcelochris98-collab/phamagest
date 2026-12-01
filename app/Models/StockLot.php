<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLot extends Model
{
    use BelongsToEntreprise;

    protected $fillable = ['medicament_id', 'numero', 'date_peremption', 'quantite'];

    protected function casts(): array
    {
        return ['date_peremption' => 'date', 'quantite' => 'integer'];
    }

    protected static function entrepriseForeignKeys(): array
    {
        return ['medicament_id' => Medicament::class];
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }

    public function scopeVendable(Builder $query): void
    {
        $query->where('quantite', '>', 0)->where(fn (Builder $query) => $query
            ->whereNull('date_peremption')->orWhere('date_peremption', '>=', today()->toDateString()));
    }
}
