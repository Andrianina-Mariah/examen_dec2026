<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Cancellation
{
    public static function palierPourcentage(int $joursAvant, bool $hauteSaison): int
    {
        $seuilGratuit = $hauteSaison ? 28 : 14;
        $seuilTrente = $hauteSaison ? 14 : 7;
        $seuilSoixanteDix = $hauteSaison ? 4 : 2;

        if ($joursAvant >= $seuilGratuit) {
            return 0;
        }
        if ($joursAvant >= $seuilTrente) {
            return 30;
        }
        if ($joursAvant >= $seuilSoixanteDix) {
            return 70;
        }

        return 100;
    }

    /** @return array{penalite: int, remboursement: int, reste_du: int} */
    public static function calculer(array $reservation, string $jour): array
    {
        $joursAvant = Dates::ecartJours($jour, (string) $reservation['arrivee']);
        $hauteSaison = Seasons::saison((string) $reservation['arrivee'])['pourcentage'] === 150;
        $pourcentage = self::palierPourcentage($joursAvant, $hauteSaison);
        $penalite = Money::arrondir((int) $reservation['net'], $pourcentage, 100);
        $verse = (int) $reservation['verse'];

        return [
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }

    /** @return list<string> */
    public static function verifier(?array $reservation, string $jour): array
    {
        if ($reservation === null) {
            return ['La réservation demandée n’existe pas.'];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['Cette réservation est déjà annulée.'];
        }
        if (Dates::ecartJours($jour, (string) $reservation['depart']) <= 0) {
            return ['La réservation ne peut plus être annulée après le début du séjour.'];
        }

        return [];
    }

    /** @return array{erreurs: list<string>, penalite: int, remboursement: int, reste_du: int} */
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $requete->execute(['id' => $id]);
        $reservation = $requete->fetch() ?: null;
        $erreurs = self::verifier($reservation, $jour);

        if ($erreurs !== []) {
            return ['erreurs' => $erreurs, 'penalite' => 0, 'remboursement' => 0, 'reste_du' => 0];
        }

        $montants = self::calculer($reservation, $jour);
        $requete = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = :penalite,
                 remboursement = :remboursement, annulee_le = :annulee_le
             WHERE id = :id"
        );
        $requete->execute([
            'penalite' => $montants['penalite'],
            'remboursement' => $montants['remboursement'],
            'annulee_le' => $jour,
            'id' => $id,
        ]);

        return ['erreurs' => [], ...$montants];
    }
}
