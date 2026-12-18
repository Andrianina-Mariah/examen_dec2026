<?php
declare(strict_types=1);

/**
 * Démonstration R15 : comparaison d'une réservation sans verrou et avec
 * BEGIN IMMEDIATE. À lancer depuis la racine du projet : php concurrence.php
 */
use Bungalows\Availability;
use Bungalows\Quote;
use Bungalows\Reservation;

require __DIR__ . '/vendor/autoload.php';

function ouvrirConnexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0');

    return $db;
}

/** Insère une réservation avec les montants indiqués pour la démonstration. */
function insererExemple(PDO $db, array $demande, int $net, int $taxe, int $verse, string $jour): void
{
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
        'net' => $net,
        'taxe' => $taxe,
        'verse' => $verse,
        'cree_le' => $jour,
    ]);
}

$fichier = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base SQLite temporaire.');
}

$dbA = null;
$dbB = null;
$verrouAOuvert = false;

try {
    $dbA = ouvrirConnexion($fichier);
    $dbA->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $dbA->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Démo', 4, 180000)");
    $dbB = ouvrirConnexion($fichier);

    $demande = [
        'id_bungalow' => 1,
        'nom_client' => 'Client de démonstration',
        'email' => 'demo@exemple.mg',
        'arrivee' => '2027-02-10',
        'depart' => '2027-02-12',
        'adultes' => 2,
        'enfants' => 0,
    ];
    $jour = '2026-12-18';

    echo "A — Sans transaction\n";
    $libreA = Availability::estLibre($dbA, 1, $demande['arrivee'], $demande['depart']);
    $libreB = Availability::estLibre($dbB, 1, $demande['arrivee'], $demande['depart']);
    echo 'Connexion A voit le bungalow libre : ' . ($libreA ? 'oui' : 'non') . "\n";
    echo 'Connexion B voit le bungalow libre : ' . ($libreB ? 'oui' : 'non') . "\n";

    if (!$libreA || !$libreB) {
        throw new RuntimeException('La base temporaire devait être libre au début de la démonstration.');
    }

    // Les deux connexions ont vérifié avant que l'une ou l'autre n'insère.
    insererExemple($dbA, $demande, 360000, 8000, 108000, $jour);
    insererExemple($dbB, $demande, 360000, 8000, 108000, $jour);
    $doublons = (int) $dbA->query('SELECT COUNT(*) FROM reservation')->fetchColumn();
    echo "Les deux insertions sans verrou ont réussi; réservations en conflit : $doublons\n\n";
    if ($doublons !== 2) {
        throw new RuntimeException('La démonstration sans verrou devait créer deux réservations en conflit.');
    }

    $dbA->exec('DELETE FROM reservation');

    echo "B — Avec BEGIN IMMEDIATE\n";
    $dbA->exec('BEGIN IMMEDIATE');
    $verrouAOuvert = true;
    $premierDevis = Quote::calculer($dbA, $demande, $jour);
    if (!$premierDevis['reservable']) {
        throw new RuntimeException('La première demande devait être acceptable.');
    }
    insererExemple(
        $dbA,
        $demande,
        $premierDevis['net'],
        $premierDevis['taxe'],
        $premierDevis['acompte'],
        $jour
    );
    echo "Connexion A a vérifié et inséré, transaction toujours ouverte.\n";

    try {
        Reservation::enregistrer($dbB, $demande, $jour);
        throw new RuntimeException('La connexion B ne devait pas démarrer pendant le verrou de A.');
    } catch (PDOException $erreur) {
        if (!str_contains(strtolower($erreur->getMessage()), 'locked')) {
            throw $erreur;
        }
        echo "Connexion B refusée pendant le verrou de A : ";
        echo "base verrouillée (attendu).\n";
    }

    $dbA->exec('COMMIT');
    $verrouAOuvert = false;

    $secondeTentative = Reservation::enregistrer($dbB, $demande, $jour);
    if ($secondeTentative['id'] !== null) {
        throw new RuntimeException('La seconde réservation devait être refusée après le COMMIT de A.');
    }
    echo "Après le COMMIT de A, la nouvelle tentative de B est refusée car le séjour est occupé.\n";
} finally {
    if ($verrouAOuvert && $dbA instanceof PDO) {
        $dbA->exec('ROLLBACK');
    }
    $dbB = null;
    $dbA = null;
    unlink($fichier);
}
