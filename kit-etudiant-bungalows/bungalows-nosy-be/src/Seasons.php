<?php
declare(strict_types=1);

namespace Bungalows;

final class Seasons
{
    /** Retourne la durée minimale imposée par les nuits du séjour. */
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::estPeriodeNoel($nuit)) {
                return 5;
            }
            if (self::estHauteSaison($nuit)) {
                $minimum = 3;
            }
        }

        return $minimum;
    }

    /** @return list<string> */
    public static function verifierSejourMinimal(string $arrivee, string $depart): array
    {
        $nuits = Dates::ecartJours($arrivee, $depart);
        $minimum = self::sejourMinimal($arrivee, $depart);

        if ($nuits < $minimum) {
            return ["Le séjour doit durer au moins $minimum nuits pendant cette période."];
        }

        return [];
    }

    private static function estPeriodeNoel(string $nuit): bool
    {
        $moisJour = substr($nuit, 5);
        return $moisJour >= '12-24' || $moisJour === '01-01';
    }

    private static function estHauteSaison(string $nuit): bool
    {
        $moisJour = substr($nuit, 5);
        return ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05';
    }
}
