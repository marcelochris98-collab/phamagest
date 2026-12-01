<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommandeItem extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'commande_id',
        'medicament_id',
        'quantite',
        'quantite_recue',
        'prix_unitaire',
    ];

    protected function casts(): array
    {
        return [
            'quantite' => 'integer',
            'quantite_recue' => 'integer',
            'prix_unitaire' => 'decimal:2',
        ];
    }

    protected static function entrepriseForeignKeys(): array
    {
        return [
            'commande_id' => Commande::class,
            'medicament_id' => Medicament::class,
        ];
    }

    public function receptions(): HasMany
    {
        return $this->hasMany(MouvementStock::class)->orderBy('id');
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }
}
