<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Disponibilite;
use Bungalows\Devis;
use Bungalows\Reservation;
use Bungalows\Annulation;


Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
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

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

// POST /devis : contrôle la demande, puis affiche les refus ou « demande acceptable »
Flight::route('POST /devis', function () {
    $demande = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    // Le bungalow choisi (null s'il n'existe pas)
    $requete = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $requete->execute([$demande['id_bungalow']]);
    $bungalow = $requete->fetch();
    if ($bungalow === false) {
        $bungalow = null;
    }
    
    // Niveau 1 : validation (A). B ajoutera la disponibilité ici.
    $erreurs = Validation::verifier($demande, $bungalow, $jour);
    
   if (count($erreurs) === 0) {
        $refus = Disponibilite::refus($db, $demande['id_bungalow'], $demande['arrivee'], $demande['depart']);
        if ($refus !== null) {
            $erreurs[] = $refus;
        }
    }
    
    if (count($erreurs) > 0) {
        page(['saisie' => $demande, 'resultat' => ['erreurs' => $erreurs]]);
        } else {
            $devis = Devis::calculer(
                $db,
                (int) $bungalow['prix_base'],
                $demande['arrivee'],
                $demande['depart'],
                $demande['adultes'],
                $demande['email'],
                $jour
            );
            page([
                'saisie' => $demande,
                'resultat' => $devis + ['reservable' => true],
            ]);
        }
    });

// À AJOUTER PLUS TARD :
//   POST /reserver       enregistre la réservation (niveau 3)

// POST /annuler/@id : annule une réservation (R13, R14)
Flight::route('POST /annuler/@id', function (string $id) {
    $resultat = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());

    if (isset($resultat['erreur'])) {
        page(['message' => ['type' => 'erreur', 'texte' => $resultat['erreur']]]);
        return;
    }

    page(['message' => ['type' => 'ok', 'texte' =>
        "Réservation n°$id annulée. Pénalité {$resultat['pourcentage']} % : {$resultat['penalite']} Ar, "
        . "remboursement : {$resultat['remboursement']} Ar, reste dû : {$resultat['reste']} Ar."]]);
});

Flight::route('POST /reserver', function (){
    $demande = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    try {
        Reservation::reserver($db, $demande, $jour);
        page([
            'saisie' => $demande,
            'message' => ['type' => 'ok', 'texte' => 'Reservation enregistree, acompte verse.'],
        ]);
    } catch (Throwable $e) {
        page([
            'saisie' => $demande,
            'resultat' => ['erreurs' => [$e->getMessage()]],
        ]);
    }
});
Flight::start();
