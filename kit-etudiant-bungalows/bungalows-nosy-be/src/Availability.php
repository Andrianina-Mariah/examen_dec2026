<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Availability
{
    /**
     * Compte les réservations confirmées et fermetures qui partagent au moins
     * une nuit avec la période demandée.
     */
    public static function compterConflits(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerId = null
    ): int {
        $sql = <<<'SQL'
            SELECT COUNT(*)
            FROM (
                SELECT id
                FROM reservation
                WHERE id_bungalow = ?
                  AND statut = 'CONFIRMEE'
                  AND arrivee < ?
                  AND ? < depart
                  AND (? IS NULL OR id <> ?)

                UNION ALL

                SELECT id
                FROM fermeture
                WHERE id_bungalow = ?
                  AND debut < ?
                  AND ? < fin
            ) AS conflits
            SQL;

        $requete = $db->prepare($sql);
        $requete->execute([
            $idBungalow,
            $depart,
            $arrivee,
            $ignorerId,
            $ignorerId,
            $idBungalow,
            $depart,
            $arrivee,
        ]);

        return (int) $requete->fetchColumn();
    }

    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerId = null
    ): bool {
        return self::compterConflits($db, $idBungalow, $arrivee, $depart, $ignorerId) === 0;
    }
}
