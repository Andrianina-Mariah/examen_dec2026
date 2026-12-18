<?php
declare(strict_types=1);

namespace Bungalows;

final class Seasons
{
    /**
     * Donne la saison et son coefficient pour la nuit indiquée.
     *
     * @return array{nom: string, pourcentage: int}
     */
    public static function saison(string $nuit): array
    {
        $moisJour = substr($nuit, 5);

        if (self::estHauteSaison($nuit)) {
            return ['nom' => 'haute', 'pourcentage' => 150];
        }

        if (($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            return ['nom' => 'moyenne', 'pourcentage' => 120];
        }

        return ['nom' => 'basse', 'pourcentage' => 100];
    }

    /** Calcule le prix d'une nuit, avec saison et majoration du vendredi/samedi. */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new \InvalidArgumentException('La nuit doit être une date valide au format AAAA-MM-JJ.');
        }

        $pourcentageWeekend = in_array((int) $date->format('N'), [5, 6], true) ? 120 : 100;
        $pourcentageSaison = self::saison($nuit)['pourcentage'];

        return Money::arrondir(
            $prixBase,
            $pourcentageSaison * $pourcentageWeekend,
            10_000
        );
    }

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
