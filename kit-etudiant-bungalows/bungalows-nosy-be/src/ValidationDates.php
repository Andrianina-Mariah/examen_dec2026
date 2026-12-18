<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationDates
{
    /** @return list<string> */
    public static function verifier(string $arrivee, string $depart, string $jour): array
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null) {
            return ['Les dates d’arrivée et de départ doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $dateJour = Dates::lire($jour);
        if ($dateJour === null) {
            return ['La date du jour (simulation) doit être une vraie date au format AAAA-MM-JJ.'];
        }

        $erreurs = [];
        if ($dateArrivee < $dateJour) {
            $erreurs[] = 'La date d’arrivée ne peut pas être dans le passé.';
        }
        if ($dateDepart <= $dateArrivee) {
            $erreurs[] = 'La date de départ doit être strictement après la date d’arrivée.';
        }

        return $erreurs;
    }
}
