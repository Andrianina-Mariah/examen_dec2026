<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Availability;
use Bungalows\Base;

assert_options(ASSERT_ACTIVE, 1);
assert_options(ASSERT_EXCEPTION, 1);

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

// Les réservations Ylang du 10→14 et du 14→16 janvier sont confirmées.
assert(Availability::compterConflits($db, 1, '2027-01-14', '2027-01-16') === 1);
assert(Availability::compterConflits($db, 1, '2027-01-13', '2027-01-15') === 2);
assert(Availability::compterConflits($db, 1, '2027-01-12', '2027-01-16') === 2);
assert(Availability::estLibre($db, 1, '2027-01-16', '2027-01-18'));

// Les bornes sont semi-ouvertes : le départ et l'arrivée le même jour ne se chevauchent pas.
assert(Availability::estLibre($db, 2, '2027-02-27', '2027-03-01'));
assert(Availability::compterConflits($db, 2, '2027-03-02', '2027-03-04') === 1);
assert(!Availability::estLibre($db, 2, '2027-03-02', '2027-03-04'));
assert(Availability::estLibre($db, 2, '2027-03-08', '2027-03-10'));

// Une réservation annulée ne bloque plus le bungalow.
$db->exec("INSERT INTO reservation
    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
    VALUES (2, 'Test', 'test@exemple.mg', '2027-04-01', '2027-04-03', 1, 0, 'ANNULEE', 100, 0, 0, '2026-12-18')");
assert(Availability::estLibre($db, 2, '2027-04-01', '2027-04-03'));

// Une réservation peut être ignorée, utile lors d'une modification.
$id = (int) $db->query("SELECT id FROM reservation WHERE id_bungalow = 1 AND arrivee = '2027-01-10'")->fetchColumn();
assert(Availability::estLibre($db, 1, '2027-01-10', '2027-01-14', $id));

echo "Availability : OK\n";
