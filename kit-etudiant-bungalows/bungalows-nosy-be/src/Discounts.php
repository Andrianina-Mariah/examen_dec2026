<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Discounts
{
    public static function pourcentageLongueDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }

        return 0;
    }

    public static function compterSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $requete = $db->prepare(
            "SELECT COUNT(*)
             FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :jour
               AND LOWER(TRIM(email)) = LOWER(TRIM(:email))"
        );
        $requete->execute([
            'jour' => $jour,
            'email' => $email,
        ]);

        return (int) $requete->fetchColumn();
    }

    public static function pourcentageFidelite(int $nbTermines, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }
        if ($nbTermines >= 5) {
            return 8;
        }
        if ($nbTermines >= 2) {
            return 5;
        }

        return 0;
    }

    /** @return array{type: string, pourcentage: int, montant: int} */
    public static function choisirRemise(
        int $sousTotal,
        int $nbNuits,
        int $nbTermines,
        bool $hauteSaison
    ): array {
        $longueDuree = self::pourcentageLongueDuree($nbNuits);
        $fidelite = self::pourcentageFidelite($nbTermines, $hauteSaison);

        if ($longueDuree >= $fidelite && $longueDuree > 0) {
            return [
                'type' => 'longue_duree',
                'pourcentage' => $longueDuree,
                'montant' => Money::arrondir($sousTotal, $longueDuree, 100),
            ];
        }
        if ($fidelite > 0) {
            return [
                'type' => 'fidelite',
                'pourcentage' => $fidelite,
                'montant' => Money::arrondir($sousTotal, $fidelite, 100),
            ];
        }

        return ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0];
    }
}
