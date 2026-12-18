<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    /** Renvoie la liste des refus. Liste vide = demande valide. */
    public static function verifier(array $demande, ?array $bungalow, string $jour): array
    {
        // Bungalow inconnu
        if ($bungalow === null) {
            return ["Ce bungalow n'existe pas."];
        }

        // R1 : vraie date ? Si non, ce refus s'affiche seul.
        if (Dates::lire($demande['arrivee']) === null || Dates::lire($demande['depart']) === null) {
            return ['Date invalide (format AAAA-MM-JJ, date qui existe).'];
        }

        // R1 : arrivée pas dans le passé, départ après l'arrivée
        $erreurs = [];
        if ($demande['arrivee'] < $jour) {
            $erreurs[] = "L'arrivée est dans le passé.";
        }
        if ($demande['depart'] <= $demande['arrivee']) {
            $erreurs[] = "Le départ doit être après l'arrivée.";
        }
        if (count($erreurs) > 0) {
            return $erreurs;
        }

        // R4 : 30 nuits au plus
        $nuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
        if ($nuits > 30) {
            $erreurs[] = "Un séjour dure 30 nuits au plus (ici $nuits).";
        }

        $minimum = self::nuitsMinimales($demande['arrivee'], $demande['depart']);
        if ($nuits < $minimum) {
            $erreurs[] = "Séjour trop court : $minimum nuits minimum (ici $nuits).";
        }

        // R4 : au moins un adulte
        if ($demande['adultes'] < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }
        if ($demande['enfants'] < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }

        // R3 : capacité. 2 enfants = 1 place, arrondi au-dessus : intdiv(enfants + 1, 2)
        $places = $demande['adultes'] + intdiv(max(0, $demande['enfants']) + 1, 2);
        if ($places > $bungalow['capacite']) {
            $erreurs[] = "Capacité dépassée : $places places pour {$bungalow['capacite']}.";
        }

        return $erreurs;
    }

    private static function nuitsMinimales(string $arrivee, string $depart): int
    {
        $liste = Dates::nuits($arrivee, $depart);
        foreach ($liste as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
        }
        foreach ($liste as $nuit) {
            if (Tarif::coefSaison($nuit) === 150) {
                return 3;
            }
        }
        return 1;
    }
}