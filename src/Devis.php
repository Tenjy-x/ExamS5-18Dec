<?php 
declare(strict_types=1);

namespace Bungalows;

use PDO;

use Bungalows\Tarif;

final class Devis {
    public static function calculer(PDO $db, int $prixBase, string $arrivee, string $depart, int $adultes, string $email, string $jour): array {
        $nuits = Dates::nuits($arrivee, $depart);
        $detail = [];
        foreach($nuits as $nuit){
            $detail[] = [$nuits, Tarif::prixNuit($prixBase, $nuits)];
        } 

        $sousTotal = self::sousTotal($detail);
        $nbNuits = count($nuits);
        $longue = self::remiseLongueDuree($nbNuits);
        $montant = intdiv($sousTotal * $longue + 50, 100);
        $net = $sousTotal - $montant;

        $lignes = [
            ['Nuits', (string) $nbNuits],
            ['Sous-total', $sousTotal],
            [$longue > 0 ? "Remise (longue duree $longue %)" : 'Remise', $longue > 0 ? $montant : 'aucune'],
            ['Net', $net],
        ];

        return [
            'lignes' => $lignes,
            'detail' => $detail,
            'net' => $net
        ];
    }
    
    public static function remiseLongueDuree(int $nbNuits): int {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7 ) {
            return 10;
        }
        return 0;
    }
}