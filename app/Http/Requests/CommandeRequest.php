<?php

namespace App\Http\Requests;

use App\Support\CurrentEntreprise;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CommandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'fournisseur_id' => [
                'required',
                Rule::exists('fournisseurs', 'id')
                    ->where('entreprise_id', app(CurrentEntreprise::class)->get()->getKey()),
            ],
            'date_commande' => ['required', 'date'],
            'date_livraison_prevue' => ['nullable', 'date', 'after_or_equal:date_commande'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.medicament_id' => [
                'required',
                Rule::exists('medicaments', 'id')
                    ->where('entreprise_id', app(CurrentEntreprise::class)->get()->getKey()),
            ],
            'items.*.quantite' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.prix_unitaire' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ];
    }

    public function attributes(): array
    {
        return [
            'items' => 'lignes',
            'items.*.medicament_id' => 'médicament',
            'items.*.quantite' => 'quantité',
            'items.*.prix_unitaire' => 'prix unitaire',
        ];
    }
}
