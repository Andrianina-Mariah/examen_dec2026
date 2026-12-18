<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Cancellation;
use Bungalows\NextFree;
use Bungalows\Quote;
use Bungalows\Reservation;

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
    $devis = Quote::calculer(Base::ouvrir(), $saisie, $jour);

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => $devis,
        'message' => $devis['erreurs'] === []
            ? ['type' => 'ok', 'texte' => 'Demande acceptable.']
            : null,
    ]);
});

Flight::route('POST /reserver', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();

    try {
        $enregistrement = Reservation::enregistrer(Base::ouvrir(), $saisie, $jour);
    } catch (\Throwable $erreur) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => null,
            'message' => ['type' => 'erreur', 'texte' => 'La réservation n’a pas pu être enregistrée. Réessayez.'],
        ]);
        return;
    }

    $devis = $enregistrement['devis'];
    $devis['reservable'] = false;
    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => $devis,
        'message' => $enregistrement['id'] === null
            ? null
            : ['type' => 'ok', 'texte' => 'Réservation confirmée, numéro ' . $enregistrement['id'] . '.'],
    ]);
});

Flight::route('POST /annuler/@id', function ($id): void {
    $jour = jourDuFormulaire();
    $resultat = Cancellation::annuler(Base::ouvrir(), (int) $id, $jour);

    page([
        'jour' => $jour,
        'resultat' => [
            'erreurs' => $resultat['erreurs'],
            'lignes' => $resultat['erreurs'] === [] ? [
                ['Pénalité', $resultat['penalite']],
                ['Remboursement', $resultat['remboursement']],
                ['Reste dû', $resultat['reste_du']],
            ] : [],
            'detail' => [],
            'reservable' => false,
        ],
        'message' => $resultat['erreurs'] === []
            ? ['type' => 'ok', 'texte' => 'Réservation annulée.']
            : null,
    ]);
});

Flight::route('POST /prochaine-arrivee', function (): void {
    $demande = Flight::request()->data;
    $idBungalow = (int) $demande->id_bungalow;
    $nbNuits = (int) $demande->nb_nuits;
    $debut = (string) $demande->debut;
    $arrivee = NextFree::prochaineArrivee(Base::ouvrir(), $idBungalow, $nbNuits, $debut);

    page([
        'message' => [
            'type' => $arrivee === null ? 'erreur' : 'ok',
            'texte' => $arrivee === null
                ? 'Aucune arrivée libre trouvée dans les 365 prochains jours.'
                : "Prochaine arrivée libre : $arrivee pour $nbNuits nuit(s).",
        ],
    ]);
});

Flight::start();
