<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite{
    public static function existe(PDO $db, int $idBungalow): bool {
        $st = $db->prepare('SELECT 1 FROM bungalow WHERE id = :id');
        $st->bindValue(':id', $idBungalow, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchColumn() !== false;
    }

    public static function conflits(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $exclureReservation = null) : int {
        $query = 'SELECT COUNT(*) FROM (
        SELECT r.id FROM reservation r
        WHERE r.id_bungalow = :b1 AND r.statut = \'CONFIRMEE\'
        AND r.arrivee < :d1 AND r.depart > :a1 AND r.id <> COALESCE(:ignore, 0)
        UNION ALL
        SELECT f.id FROM fermeture f
        WHERE f.id_bungalow = :b2
        AND f.debut < :d2 AND f.fin > :a2
        )AS conflits';

        $st = $db->prepare($query);
        $st->bindValue(':b1', $idBungalow, PDO::PARAM_INT);
        $st->bindValue(':b2', $idBungalow, PDO::PARAM_INT);
        $st->bindValue(':a1', $arrivee);
        $st->bindValue(':a2', $arrivee);
        $st->bindValue(':d1', $depart);
        $st->bindValue(':d2', $depart);
        $st->bindValue(':ignore',
        $exclureReservation,
        $exclureReservation === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $st->execute();

        return (int) $st->fetchColumn();
    }

    public static function refus(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $exclureReservation = null) : ?string {
        if (!self::existe($db, $idBungalow)) {
            return 'Bungalow inexistant.';
        }
        if (self::conflits($db, $idBungalow, $arrivee, $depart, $exclureReservation) > 0) {
            return 'Bungalow indisponible sur ces nuits.';
        }
        return null;
    }
}
