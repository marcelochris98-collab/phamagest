<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'nom',
        'pays',
        'contact',
        'email',
        'telephone',
    ];

    public function medicaments(): HasMany
    {
        return $this->hasMany(Medicament::class);
    }

    public function catalogue(): BelongsToMany
    {
        return $this->belongsToMany(Medicament::class, 'fournisseur_medicament');
    }

    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class);
    }
}
