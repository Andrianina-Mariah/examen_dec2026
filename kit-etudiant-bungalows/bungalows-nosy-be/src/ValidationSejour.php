<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationSejour
{
    /** @return list<string> */
    public static function verifier(
        int $adultes,
        int $enfants,
        int $capacite,
        string $arrivee,
        string $depart
    ): array {
        $erreurs = [];
        $nuits = Dates::ecartJours($arrivee, $depart);

        if ($nuits > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }
        if ($adultes < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }
        if ($enfants < 0) {
            $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif.';
        }

        $placesEnfants = intdiv(max(0, $enfants) + 1, 2);
        $placesRequises = $adultes + $placesEnfants;
        if ($placesRequises > $capacite) {
            $erreurs[] = "La capacité est dépassée : $placesRequises places nécessaires pour $capacite disponibles.";
        }

        return $erreurs;
    }
}
