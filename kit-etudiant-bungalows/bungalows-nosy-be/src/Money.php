<?php
declare(strict_types=1);

namespace Bungalows;

/** Opérations monétaires réalisées uniquement avec des entiers. */
final class Money
{
    /**
     * Calcule valeur × multiplicateur / diviseur, arrondi à l'entier le plus
     * proche, avec 0,5 arrondi vers le haut.
     */
    public static function arrondir(int $valeur, int $multiplicateur, int $diviseur): int
    {
        if ($diviseur <= 0) {
            throw new \InvalidArgumentException('Le diviseur doit être positif.');
        }

        return intdiv(
            $valeur * $multiplicateur + intdiv($diviseur, 2),
            $diviseur
        );
    }

    /** Calcule un pourcentage et arrondit le résultat au millier supérieur. */
    public static function pourcentageAuMilleSuperieur(int $montant, int $pourcentage): int
    {
        return intdiv($montant * $pourcentage + 99_999, 100_000) * 1_000;
    }
}
