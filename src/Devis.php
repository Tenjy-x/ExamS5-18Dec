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
            $detail[] = [$nuit, Tarif::prixNuit($prixBase, $nuit)];
        } 

        $sousTotal = array_sum(array_column($detail, 1));
        $nbNuits = count($nuits);
        $longue = self::remiseLongueDuree($nbNuits);
        $fidelite = self::remiseFidelite($db, $email, $jour, $nuits);
        $remise = self::remise($sousTotal, $longue, $fidelite);
        $net = $sousTotal - $remise['montant'];
        $taxe = self::taxe($adultes, $nbNuits);
        $acompte = self::acompte($net, $arrivee, $jour);

        $lignes = [
            ['Nuits', (string) $nbNuits],
            ['Sous-total', $sousTotal],
            $remise['ligne'],
            ['Net', $net],
            ['Taxe de séjour', $taxe],
            ['Total', $net + $taxe],
            ['Acompte verse en ligne', $acompte]
        ];

        return [
            'lignes' => $lignes,
            'detail' => $detail,
            'net' => $net,
            'taxe' => $taxe,
            'acompte' => $acompte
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

    public static function nbSejoursTermines(PDO $db, string $email, string $jour): int{
        $st = $db->prepare('SELECT COUNT(*) FROM reservation WHERE statut = \'CONFIRMEE\' AND depart <= :jour AND LOWER(TRIM(email)) = LOWER(TRIM(:email))');
        $st->bindValue(':jour', $jour);
        $st->bindValue(':email', $email);
        $st->execute();
        return (int) $st->fetchColumn();
    }

    public static function remiseFidelite(PDO $db, string $email, string $jour, array $nuits): int{
        foreach ($nuits as $nuit) {
            if (Tarif::coefSaison($nuit) === 150) {
                return 0;
            }
        }
        $sejours = self::nbSejoursTermines($db, $email, $jour);
        if ($sejours >= 5 ) {
            return 8;
        }
        if ($sejours >= 2 ) {
            return 5;
        }
        return 0;
    }

    public static function remise(int $sousTotal, int $longue, int $fidelite): array {
        if($longue === 0 && $fidelite === 0){
            return ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0, 'ligne' => ['Remise', 'aucune']];
        }

        $type = $longue >= $fidelite ? 'longue duree' : 'fidelite';
        $pourcentage = $type === 'longue duree' ? $longue : $fidelite;
        $montant = intdiv($sousTotal * $pourcentage + 50, 100);
        
        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => $montant,
            'ligne' => ['Remise (' . $type . ' ' . $pourcentage . '%)', $montant]
        ];
    }

    public static function taxe(int $adultes, int $nbNuits): int {
        return 2000 * $adultes * min($nbNuits, 7);
    }

    public static function acompte(int $net, string $arrivee, string $jour) : int{
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }
        return min($net, intdiv($net * 30 + 99999, 100000) * 1000);
    }
}