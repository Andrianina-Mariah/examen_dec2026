<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class NextFree
{
    public static function prochaineArrivee(
        PDO $db,
        int $idBungalow,
        int $nbNuits,
        string $debut
    ): ?string {
        if ($nbNuits < 1 || Dates::lire($debut) === null) {
            return null;
        }

        for ($decalage = 0; $decalage <= 365; $decalage++) {
            $arrivee = Dates::ajouter($debut, $decalage);
            $depart = Dates::ajouter($arrivee, $nbNuits);

            if (Availability::estLibre($db, $idBungalow, $arrivee, $depart)) {
                return $arrivee;
            }
        }

        return null;
    }
}
