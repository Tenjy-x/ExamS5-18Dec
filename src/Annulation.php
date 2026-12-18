<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    /** R13 : pourcentage de pénalité selon les jours entre l'annulation et l'arrivée. */
    public static function pourcentage(string $arrivee, string $jour): int
    {
        $jours = Dates::ecartJours($jour, $arrivee);   // négatif si l'arrivée est dépassée
        $f = Tarif::coefSaison($arrivee) === 150 ? 2 : 1;

        if ($jours >= 14 * $f) {
            return 0;
        }
        if ($jours >= 7 * $f) {
            return 30;
        }
        if ($jours >= 2 * $f) {
            return 70;
        }
        return 100;
    }

    public static function calculer(int $net, int $verse, string $arrivee, string $jour): array
    {
        $pct = self::pourcentage($arrivee, $jour);
        $penalite = intdiv($net * $pct + 50, 100);
        return [
            'pourcentage' => $pct,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste' => max(0, $penalite - $verse),
        ];
    }

   
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        $requete = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $requete->execute([$id]);
        $r = $requete->fetch();

        if ($r === false) {
            return ['erreur' => 'Réservation inconnue.'];
        }
        if ($r['statut'] === 'ANNULEE') {
            return ['erreur' => 'Cette réservation est déjà annulée.'];
        }
        if ($jour >= $r['depart']) {
            return ['erreur' => 'Séjour terminé : annulation impossible.'];
        }

        $resultat = self::calculer($r['net'], $r['verse'], $r['arrivee'], $jour);

        // Suppression logique : la ligne reste, seul son statut change
        $maj = $db->prepare("UPDATE reservation
            SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ?
            WHERE id = ?");
        $maj->execute([$resultat['penalite'], $resultat['remboursement'], $jour, $id]);

        return $resultat;
    }
}
