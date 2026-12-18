<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\QuoteService;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, saison, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $erreurs = QuoteService::controler($db, $saisie, $jour);
    $devis = $erreurs === [] ? QuoteService::calculerDevis($db, $saisie, $jour) : null;

    $lignes = [];
    $detail = [];
    if ($devis !== null) {
        $lignes = [
            ['Nombre de nuits', $devis['nuits'] . ' nuits'],
            ['Sous-total', $devis['sous_total']],
            ['Remise ' . $devis['remise_type'] . ' (' . $devis['remise_pourcentage'] . ' %)', $devis['remise']],
            ['Net', $devis['net']],
            ['Taxe de séjour', $devis['taxe']],
            ['Total', $devis['total']],
            ['Acompte', $devis['acompte']],
        ];
        $detail = $devis['detail'];
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => $devis !== null,
        ],
        'message' => $erreurs === []
            ? ['type' => 'ok', 'texte' => 'Demande acceptable.']
            : null,
    ]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
