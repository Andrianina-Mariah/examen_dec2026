<?php
declare(strict_types=1);

namespace Bungalows;

final class Fees
{
    public static function taxeDeSejour(int $adultes, int $nbNuits): int
    {
        return 2_000 * $adultes * min($nbNuits, 7);
    }

    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        return min($net, Money::pourcentageAuMilleSuperieur($net, 30));
    }
}
