<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    public static function coefSaison(string $nuit) : int {
        $md = substr($nuit , 5);
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }

        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        return 100;
    }

    public static function estWeekEnd(string $nuit): bool
    {
        $jour = (int) Dates::lire($nuit)->format('N'); 
        return $jour === 5 || $jour === 6;
    }

    public static function prixNuit(int $base, string $nuit): int {
        $weekEnd = self::estWeekEnd($nuit) ? 120 : 100;
        return intdiv($base * self::coefSaison($nuit) * $weekEnd + 5000, 10000);
    }

        public static function detail(int $base, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($base, $nuit)];
        }
        return $detail;
    }

     /** Somme des prix des nuits. */
    public static function sousTotal(int $base, string $arrivee, string $depart): int
    {
        $total = 0;
        foreach (self::detail($base, $arrivee, $depart) as [$nuit, $prix]) {
            $total += $prix;
        }
        return $total;
    }

    public static function aHauteSaison(string $arrivee, string $depart): bool
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::coefSaison($nuit) === 150) {
                return true;
            }
        }
        return false;
    }
}