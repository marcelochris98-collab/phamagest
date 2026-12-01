<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

class Montant
{
    public static function centimes(string|int|float $montant): int
    {
        [$entier, $fraction] = array_pad(explode('.', (string) $montant, 2), 2, '');

        return ((int) $entier * 100) + (int) str_pad($fraction, 2, '0');
    }

    public static function decimal(int $centimes): string
    {
        return sprintf('%d.%02d', intdiv($centimes, 100), $centimes % 100);
    }

    public static function total(array $lignes): string
    {
        $total = 0;
        foreach ($lignes as $ligne) {
            $prix = self::centimes($ligne['prix_unitaire']);
            if ($prix > 0 && $ligne['quantite'] > intdiv(99_999_999_999_999 - $total, $prix)) {
                throw ValidationException::withMessages(['items' => 'Le montant total dépasse la limite autorisée.']);
            }
            $total += $prix * $ligne['quantite'];
        }

        return self::decimal($total);
    }

    public static function afficher(string|int|float $montant): string
    {
        $centimes = self::centimes($montant);

        return number_format(intdiv($centimes, 100), 0, ',', ' ').
            ($centimes % 100 === 0 ? '' : sprintf(',%02d', $centimes % 100));
    }
}
