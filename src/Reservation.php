<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;
use Throwable;

final class Reservation {
    public static function reserver(PDO $db, array $demande, string $jour, ?int $exclureReservation = null): array{
        $db->exec('BEGIN IMMEDIATE');
        $actif = true;

        try {
            $st = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
            $st->bindValue(':id', (int) $demande['id_bungalow'], PDO::PARAM_INT);
            $st->execute();
            $bungalow = $st->fetch();

            if ($bungalow === false) {
                throw new RuntimeException('Ce bungalow n\'existe pas.');
            }

            $erreurs = Validation::verifier($demande, $bungalow, $jour);
            if (count($erreurs) > 0) {
                throw new RuntimeException(implode(' ', $erreurs));
            }

            $refus = Disponibilite::refus($db, (int) $demande['id_bungalow'], (string) $demande['arrivee'], (string) $demande['depart'], $exclureReservation);
            if ($refus !== null) {
                throw new RuntimeException($refus);
            }

            $devis = Devis::calculer($db, (int) $bungalow['prix_base'], (string) $demande['arrivee'], (string) $demande['depart'], (int) $demande['adultes'], (string) $demande['email'], $jour);

            $insert = $db->prepare('INSERT INTO reservation (id_bungalow,nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES (:b, :nom, :email, :a, :d, :ad, :en, \'CONFIRMEE\', :net, :taxe, :verse, :jour)');
            $insert->execute([
                ':b' => (int) $demande['id_bungalow'],
                ':nom' => (string) $demande['nom_client'],
                ':email' => (string) $demande['email'],
                ':a' => (string) $demande['arrivee'],
                ':d' => (string) $demande['depart'],
                ':ad' => (int) $demande['adultes'],
                ':en' => (int) $demande['enfants'],
                ':net' => (int) $devis['net'],
                ':taxe' => (int) $devis['taxe'],
                ':verse' => (int) $devis['acompte'],
                ':jour' => (string) $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            $actif = false;

            return ['id' => $id, 'devis' => $devis];
        }finally{
            if ($actif) {
                try {
                    $db->exec('ROLLBACK');
                } catch (\Throwable $th) {
                }
            }
        }
    }
}