<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

/** Enregistre une réservation après revalidation, sous verrou SQLite immédiat. */
final class Reservation
{
    /**
     * @param array{id_bungalow:int, nom_client:string, email:string, arrivee:string, depart:string, adultes:int, enfants:int} $demande
     * @return array{devis:array, id:?int}
     */
    public static function enregistrer(PDO $db, array $demande, string $jour): array
    {
        $transactionOuverte = false;

        try {
            $db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $devis = Quote::calculer($db, $demande, $jour);
            if (!$devis['reservable']) {
                $db->exec('ROLLBACK');
                $transactionOuverte = false;
                return ['devis' => $devis, 'id' => null];
            }

            $requete = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                     'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
            );
            $requete->execute([
                'id_bungalow' => $demande['id_bungalow'],
                'nom_client' => $demande['nom_client'],
                'email' => $demande['email'],
                'arrivee' => $demande['arrivee'],
                'depart' => $demande['depart'],
                'adultes' => $demande['adultes'],
                'enfants' => $demande['enfants'],
                'net' => $devis['net'],
                'taxe' => $devis['taxe'],
                'verse' => $devis['acompte'],
                'cree_le' => $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            $transactionOuverte = false;

            return ['devis' => $devis, 'id' => $id];
        } catch (Throwable $erreur) {
            if ($transactionOuverte) {
                $db->exec('ROLLBACK');
            }
            throw $erreur;
        }
    }
}
