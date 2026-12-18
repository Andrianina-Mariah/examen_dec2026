<?php
declare(strict_types=1);

/**
 * Démonstration du trigger avec deux INSERT SQL directs.
 * À lancer depuis ce dossier : php essai-bonus-declencheur.php
 * La démonstration utilise une base temporaire et ne modifie pas la base du projet.
 */
$fichier = tempnam(sys_get_temp_dir(), 'bungalows-trigger-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base SQLite temporaire.');
}

$db = null;
try {
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');

    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $declencheur = file_get_contents(__DIR__ . '/bonus-declencheur.sql');
    if ($schema === false || $declencheur === false) {
        throw new RuntimeException('Impossible de lire le schéma ou le déclencheur.');
    }

    $db->exec($schema);
    $db->exec($declencheur);
    $db->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Essai', 4, 180000)");

    echo "INSERT direct 1 : ";
    $db->exec("INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (1, 'Client A', 'a@exemple.mg', '2027-02-10', '2027-02-12', 2, 0, 'CONFIRMEE', 360000, 8000, 108000, '2026-12-18')");
    echo "accepté.\n";

    echo "INSERT direct 2 (chevauchement) : ";
    try {
        $db->exec("INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
            VALUES (1, 'Client B', 'b@exemple.mg', '2027-02-11', '2027-02-13', 2, 0, 'CONFIRMEE', 360000, 8000, 108000, '2026-12-18')");
        throw new RuntimeException('Le déclencheur aurait dû refuser le deuxième INSERT.');
    } catch (PDOException $erreur) {
        if (!str_contains($erreur->getMessage(), 'CHEVAUCHEMENT')) {
            throw $erreur;
        }
        echo "refusé : CHEVAUCHEMENT.\n";
    }

    $nombre = (int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn();
    if ($nombre !== 1) {
        throw new RuntimeException('Une seule réservation devait rester enregistrée.');
    }
    echo "Vérification : une seule réservation confirmée est enregistrée.\n";
} finally {
    $db = null;
    unlink($fichier);
}
