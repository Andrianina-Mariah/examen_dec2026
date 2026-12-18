<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class QuoteService
{
    /** @return list<string> */
    public static function controler(PDO $db, array $demande, string $jour): array
    {
        $requete = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $requete->execute(['id' => (int) $demande['id_bungalow']]);
        $bungalow = $requete->fetch() ?: null;

        $erreurs = ValidationDates::verifier(
            (string) $demande['arrivee'],
            (string) $demande['depart'],
            $jour
        );
        if ($erreurs !== []) {
            return $erreurs;
        }

        if ($bungalow === null) {
            return ['Le bungalow sélectionné n’existe pas.'];
        }

        $erreurs = ValidationSejour::verifier(
            (int) $demande['adultes'],
            (int) $demande['enfants'],
            (int) $bungalow['capacite'],
            (string) $demande['arrivee'],
            (string) $demande['depart']
        );

        if ($erreurs !== []) {
            return $erreurs;
        }

        $erreurs = Seasons::verifierSejourMinimal(
            (string) $demande['arrivee'],
            (string) $demande['depart']
        );

        if (!Availability::estLibre(
            $db,
            (int) $demande['id_bungalow'],
            (string) $demande['arrivee'],
            (string) $demande['depart']
        )) {
            $erreurs[] = 'Le bungalow est occupé ou fermé pour au moins une nuit du séjour.';
        }

        return $erreurs;
    }

    /**
     * @return array{
     *   nuits: int, sous_total: int, remise_type: string,
     *   remise_pourcentage: int, remise: int, net: int, taxe: int,
     *   total: int, acompte: int, detail: list<array{string,string,int}>
     * }
     */
    public static function calculerDevis(PDO $db, array $demande, string $jour): array
    {
        $requete = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $requete->execute(['id' => (int) $demande['id_bungalow']]);
        $prixBase = (int) $requete->fetchColumn();

        $nuits = Dates::nuits((string) $demande['arrivee'], (string) $demande['depart']);
        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;

        foreach ($nuits as $nuit) {
            $saison = Seasons::saison($nuit);
            $prix = Seasons::prixNuit($prixBase, $nuit);
            $detail[] = [$nuit, ucfirst($saison['nom']) . ' (' . $saison['pourcentage'] . ' %)', $prix];
            $sousTotal += $prix;
            $hauteSaison = $hauteSaison || $saison['nom'] === 'haute';
        }

        $nbTermines = Discounts::compterSejoursTermines($db, (string) $demande['email'], $jour);
        $remise = Discounts::choisirRemise($sousTotal, count($nuits), $nbTermines, $hauteSaison);
        $net = $sousTotal - $remise['montant'];
        $taxe = Fees::taxeDeSejour((int) $demande['adultes'], count($nuits));

        return [
            'nuits' => count($nuits),
            'sous_total' => $sousTotal,
            'remise_type' => $remise['type'],
            'remise_pourcentage' => $remise['pourcentage'],
            'remise' => $remise['montant'],
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => Fees::acompte($net, (string) $demande['arrivee'], $jour),
            'detail' => $detail,
        ];
    }
}
