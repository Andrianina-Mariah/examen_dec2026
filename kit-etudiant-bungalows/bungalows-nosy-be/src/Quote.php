<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Valide une demande et calcule le devis complet sans modifier la base. */
final class Quote
{
    /**
     * @param array{id_bungalow:int, nom_client:string, email:string, arrivee:string, depart:string, adultes:int, enfants:int} $demande
     * @return array{erreurs:list<string>, lignes:list<array{string, int|string}>, detail:list<array{string, string, int}>, reservable:bool, nb_nuits:int, sous_total:int, net:int, taxe:int, acompte:int}
     */
    public static function calculer(PDO $db, array $demande, string $jour): array
    {
        $erreurs = ValidationDates::verifier($demande['arrivee'], $demande['depart'], $jour);
        $lignes = [];
        $detail = [];
        $nbNuits = 0;
        $sousTotal = 0;
        $net = 0;
        $taxe = 0;
        $acompte = 0;

        if ($erreurs === []) {
            $requete = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = :id');
            $requete->execute(['id' => $demande['id_bungalow']]);
            $bungalow = $requete->fetch();

            if ($bungalow === false) {
                $erreurs[] = 'Le bungalow sélectionné n’existe pas.';
            } else {
                $erreurs = ValidationSejour::verifier(
                    $demande['adultes'],
                    $demande['enfants'],
                    (int) $bungalow['capacite'],
                    $demande['arrivee'],
                    $demande['depart']
                );

                if ($erreurs === []) {
                    if (!Availability::estLibre(
                        $db,
                        $demande['id_bungalow'],
                        $demande['arrivee'],
                        $demande['depart']
                    )) {
                        $erreurs[] = 'Le bungalow est occupé ou fermé pour au moins une nuit du séjour.';
                    }

                    $erreurs = array_merge(
                        $erreurs,
                        Seasons::verifierSejourMinimal($demande['arrivee'], $demande['depart'])
                    );
                }

                if ($erreurs === []) {
                    $nuits = Dates::nuits($demande['arrivee'], $demande['depart']);
                    $nbNuits = count($nuits);
                    $hauteSaison = false;

                    foreach ($nuits as $nuit) {
                        $saison = Seasons::saison($nuit);
                        $hauteSaison = $hauteSaison || $saison['pourcentage'] === 150;
                        $prix = Seasons::prixNuit((int) $bungalow['prix_base'], $nuit);
                        $sousTotal += $prix;
                        $detail[] = [
                            $nuit,
                            ucfirst($saison['nom']) . ' (' . $saison['pourcentage'] . ' %)',
                            $prix,
                        ];
                    }

                    $nbTermines = Discounts::compterSejoursTermines($db, $demande['email'], $jour);
                    $remise = Discounts::choisirRemise($sousTotal, $nbNuits, $nbTermines, $hauteSaison);
                    $net = $sousTotal - $remise['montant'];
                    $taxe = Fees::taxeDeSejour($demande['adultes'], $nbNuits);
                    $acompte = Fees::acompte($net, $demande['arrivee'], $jour);

                    $lignes = [
                        ['Nombre de nuits', $nbNuits . ' nuits'],
                        ['Sous-total', $sousTotal],
                        ['Type de remise', $remise['type'] . ' (' . $remise['pourcentage'] . ' %)'],
                        ['Montant de la remise', $remise['montant']],
                        ['Net', $net],
                        ['Taxe de séjour (à payer sur place)', $taxe],
                        ['Total', $net + $taxe],
                        ['Acompte à verser', $acompte],
                    ];
                }
            }
        }

        return [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => $erreurs === [],
            'nb_nuits' => $nbNuits,
            'sous_total' => $sousTotal,
            'net' => $net,
            'taxe' => $taxe,
            'acompte' => $acompte,
        ];
    }
}
