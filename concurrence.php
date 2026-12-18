<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\Reservation;

Base::ouvrir();
$source = __DIR__ . '/data/bungalows.sqlite';

function copieBase(string $source): string
{
    $copie = sys_get_temp_dir() . '/concurrence-' . bin2hex(random_bytes(4)) . '.sqlite';
    copy($source, $copie);
    return $copie;
}

function connecter(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 5000');
    return $db;
}

function insertionDirecte(PDO $db, array $d): void
{
    $st = $db->prepare(
        'INSERT INTO reservation
         (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
          statut, net, taxe, verse, cree_le)
         VALUES
         (:b, :nom, :email, :a, :d, :ad, :en, \'CONFIRMEE\', :net, :taxe, :verse, :jour)'
    );
    $st->execute([
        ':b' => $d['id_bungalow'], ':nom' => $d['nom_client'], ':email' => $d['email'],
        ':a' => $d['arrivee'], ':d' => $d['depart'], ':ad' => $d['adultes'], ':en' => $d['enfants'],
        ':net' => 360000, ':taxe' => 12000, ':verse' => 108000, ':jour' => '2026-12-18',
    ]);
}

function demande(): array
{
    return [
        'id_bungalow' => 1,
        'nom_client' => 'Concurrent',
        'email' => 'concurrent@exemple.mg',
        'arrivee' => '2027-02-10',
        'depart' => '2027-02-13',
        'adultes' => 1,
        'enfants' => 0,
    ];
}

$d = demande();

$copieA = copieBase($source);
$a = connecter($copieA);
$b = connecter($copieA);

echo "SANS VERROU\n";
echo '  conflits vus par A : ' . Disponibilite::conflits($a, 1, $d['arrivee'], $d['depart']) . "\n";
echo '  conflits vus par B : ' . Disponibilite::conflits($b, 1, $d['arrivee'], $d['depart']) . "\n";
insertionDirecte($a, $d);
insertionDirecte($b, $d);
$nb = (int) $a->query("SELECT COUNT(*) FROM reservation WHERE arrivee='2027-02-10' AND depart='2027-02-13'")->fetchColumn();
echo "  réservations créées : $nb (double réservation)\n";

$copieB = copieBase($source);
$c = connecter($copieB);
$e = connecter($copieB);

echo "AVEC BEGIN IMMEDIATE\n";
$c->exec('BEGIN IMMEDIATE');
echo '  conflits vus par C : ' . Disponibilite::conflits($c, 1, $d['arrivee'], $d['depart']) . "\n";
insertionDirecte($c, $d);
echo "  1re demande : verrou pris, insertion non commitée\n";
try {
    Reservation::reserver($e, $d, '2026-12-18');
    echo "  2e demande : ACCEPTÉE (erreur)\n";
} catch (Throwable $ex) {
    echo '  2e demande : refusée — ' . $ex->getMessage() . "\n";
}
$c->exec('ROLLBACK');

try {
    $r = Reservation::reserver($e, $d, '2026-12-18');
    echo "  après libération : acceptée, id {$r['id']}\n";
    Reservation::reserver($e, $d, '2026-12-18');
    echo "  2e réservation du même séjour : ACCEPTÉE (erreur)\n";
} catch (Throwable $ex) {
    echo '  2e réservation du même séjour : refusée — ' . $ex->getMessage() . "\n";
}

unlink($copieA);
unlink($copieB);