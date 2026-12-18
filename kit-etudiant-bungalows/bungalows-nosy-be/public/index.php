<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Availability;
use Bungalows\Dates;
use Bungalows\Seasons;
use Bungalows\ValidationDates;
use Bungalows\ValidationSejour;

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
    $erreurs = ValidationDates::verifier($saisie['arrivee'], $saisie['depart'], $jour);
    $prixBase = null;
    $detail = [];

    if ($erreurs === []) {
        $db = Base::ouvrir();
        $requete = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $saisie['id_bungalow']]);
        $bungalow = $requete->fetch();

        if ($bungalow === false) {
            $erreurs[] = 'Le bungalow sélectionné n’existe pas.';
        } else {
            $prixBase = (int) $bungalow['prix_base'];
            $erreurs = ValidationSejour::verifier(
                $saisie['adultes'],
                $saisie['enfants'],
                (int) $bungalow['capacite'],
                $saisie['arrivee'],
                $saisie['depart']
            );
        }

        if ($erreurs === [] && !Availability::estLibre(
            $db,
            $saisie['id_bungalow'],
            $saisie['arrivee'],
            $saisie['depart']
        )) {
            $erreurs[] = 'Le bungalow est occupé ou fermé pour au moins une nuit du séjour.';
        }

        if ($erreurs === [] && $prixBase !== null) {
            foreach (Dates::nuits($saisie['arrivee'], $saisie['depart']) as $nuit) {
                $saison = Seasons::saison($nuit);
                $detail[] = [
                    $nuit,
                    ucfirst($saison['nom']) . ' (' . $saison['pourcentage'] . ' %)',
                    Seasons::prixNuit($prixBase, $nuit),
                ];
            }
        }
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => $detail,
            'reservable' => false,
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
