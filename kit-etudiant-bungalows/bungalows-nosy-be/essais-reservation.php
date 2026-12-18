<?php
declare(strict_types=1);

/**
 * Essais du commit et des rollbacks de Reservation.
 * À lancer depuis la racine du projet : php essais-reservation.php
 * Les essais utilisent une base SQLite temporaire.
 */
use Bungalows\Reservation;

require __DIR__ . '/vendor/autoload.php';

function connexionEssai(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0');

    return $db;
}

function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function nombreReservations(PDO $db): int
{
    return (int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn();
}

/** Vérifie qu'un rollback a libéré le verrou d'écriture SQLite. */
function verifierVerrouLibere(PDO $db): void
{
    $db->exec('BEGIN IMMEDIATE');
    $db->exec('ROLLBACK');
}

$fichier = tempnam(sys_get_temp_dir(), 'bungalows-reservation-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base SQLite temporaire.');
}

$dbA = null;
$dbB = null;

try {
    $dbA = connexionEssai($fichier);
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }
    $dbA->exec($schema);
    $dbA->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Essai', 4, 180000)");
    $dbB = connexionEssai($fichier);

    $demande = [
        'id_bungalow' => 1,
        'nom_client' => 'Client essai',
        'email' => 'essai@exemple.mg',
        'arrivee' => '2027-02-10',
        'depart' => '2027-02-12',
        'adultes' => 2,
        'enfants' => 0,
    ];
    $jour = '2026-12-18';

    echo "1. Réservation valide\n";
    $premiere = Reservation::enregistrer($dbA, $demande, $jour);
    verifier($premiere['id'] !== null, 'La première demande devait être acceptée.');
    verifier(nombreReservations($dbA) === 1, 'La réservation acceptée doit être enregistrée une fois.');
    $enregistree = $dbA->query('SELECT net, taxe, verse FROM reservation WHERE id = ' . $premiere['id'])->fetch();
    verifier(
        (int) $enregistree['net'] === $premiere['devis']['net']
        && (int) $enregistree['taxe'] === $premiere['devis']['taxe']
        && (int) $enregistree['verse'] === $premiere['devis']['acompte'],
        'Le net, la taxe et l’acompte enregistrés doivent correspondre au devis.'
    );
    echo "   COMMIT confirmé; net, taxe et acompte correspondent au devis.\n";

    echo "2. Refus d’un doublon et rollback de validation\n";
    $doublon = Reservation::enregistrer($dbB, $demande, $jour);
    verifier($doublon['id'] === null, 'La même demande ne doit pas être réservée deux fois.');
    verifier(nombreReservations($dbA) === 1, 'Le refus ne doit pas ajouter de ligne.');
    verifierVerrouLibere($dbB);
    echo "   Demande refusée; aucune ligne ajoutée et verrou libéré par ROLLBACK.\n";

    echo "3. Exception pendant l’insertion et rollback\n";
    $demandeAvecErreur = $demande;
    $demandeAvecErreur['arrivee'] = '2027-03-10';
    $demandeAvecErreur['depart'] = '2027-03-12';
    $dbA->exec(
        "CREATE TRIGGER provoquer_erreur_essai
         BEFORE INSERT ON reservation
         WHEN NEW.arrivee = '2027-03-10'
         BEGIN SELECT RAISE(ABORT, 'ERREUR_SIMULEE'); END"
    );

    $exceptionAttendue = false;
    try {
        Reservation::enregistrer($dbA, $demandeAvecErreur, $jour);
    } catch (PDOException $erreur) {
        $exceptionAttendue = str_contains($erreur->getMessage(), 'ERREUR_SIMULEE');
        if (!$exceptionAttendue) {
            throw $erreur;
        }
    }
    verifier($exceptionAttendue, 'Le déclencheur devait provoquer une exception SQL.');
    verifier(nombreReservations($dbA) === 1, 'L’échec de l’insertion ne doit pas laisser de ligne partielle.');
    verifierVerrouLibere($dbB);
    echo "   Exception capturée; aucune ligne partielle et verrou libéré par ROLLBACK.\n";

    $dbA->exec('DROP TRIGGER provoquer_erreur_essai');
    $apresErreur = Reservation::enregistrer($dbB, $demandeAvecErreur, $jour);
    verifier($apresErreur['id'] !== null, 'La réservation doit réussir après suppression de la panne simulée.');
    verifier(nombreReservations($dbA) === 2, 'La réservation après rollback doit être enregistrée.');
    echo "   Après suppression de la panne simulée, la réservation réussit.\n";
    echo "Tous les essais de réservation et de rollback sont réussis.\n";
} finally {
    $dbB = null;
    $dbA = null;
    unlink($fichier);
}
