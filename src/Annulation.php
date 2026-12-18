<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    /** R13 : pourcentage de pénalité selon les jours entre l'annulation et l'arrivée. */
    public static function pourcentage(string $arrivee, string $jour): int
    {
        $jours = Dates::ecartJours($jour, $arrivee);   // négatif si l'arrivée est dépassée

        if ($jours >= 14) {
            return 0;
        }
        if ($jours >= 7) {
            return 30;
        }
        if ($jours >= 2) {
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
}
