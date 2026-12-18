# Notes du binôme

**Binôme :** RAKOTONIRINA Tendry Manambitsoa Kevin (A) et RAVELONARIVO Feno Harena sahaza(B)
**Groupe / classe :** Groupe B P18 S5

## Répartition du travail

| Niveau | Personne A   | Personne B |
| ------ | ------------ | ---------- |
| 1      | r1 , r3 , r4 | r2         |
| 2      | r5 -> r7     | r8 -> r12  |
| 3      | r13 , r14    | r15        |

## Architecture choisie

Les routes sont dans `public/index.php` et restent courtes : elles lisent le formulaire, appellent les classes de `src/` et affichent la page. Toutes les règles sont dans `src/`, la date du jour est toujours passée en paramètre.

| Classe | Rôle | Qui |
| ------ | ---- | --- |
| `Base` (fournie) | Ouvre la base SQLite, la crée avec les données de démo la première fois | — |
| `Dates` (fournie) | Lire une date (null si elle existe pas), écart en jours, liste des nuits d'un séjour | — |
| `Validation` | `verifier` : renvoie la liste des refus de la demande (R1, R3, R4), vide si tout est bon | A |
| `Disponibilite` | `conflits` compte en une requête SQL les réservations et fermetures qui chevauchent ; `refus` donne le message (R2) | B |
| `Tarif` | Saison d'une nuit, week-end, prix d'une nuit, détail nuit par nuit, sous-total, haute saison ou pas (R5, R6) | A |
| `Devis` | Remises durée et fidélité, la plus forte gardée, taxe, acompte, et `calculer` qui assemble tout le devis (R8 à R12) | B |
| `Annulation` | `pourcentage` de pénalité (R13, R14), `calculer` les montants, `annuler` fait les refus et passe la ligne en ANNULEE | A |

Routes : `GET /` (page), `POST /devis` (contrôles puis devis), `POST /annuler/@id` (annulation). `POST /reserver` est à ajouter par B.

## Cas limites repérés (au moins 5)

| N°  | Exigence | Cas limite | Décision prise | Comment vérifié |
| --- | -------- | ---------- | -------------- | --------------- |
| 1   | R2 | Un client arrive le jour même où l'autre part (Ylang 16 → 18 janv, Rasoa part le 16) | On accepte, le jour du départ c'est pas une nuit donc on compare avec `<` et pas `<=` | Testé dans l'interface : demande acceptable |
| 2   | R2 | Le départ tombe le jour où la fermeture commence (Vanille 27/02 → 01/03, fermeture à partir du 01/03) | Accepté, même logique que pour les réservations, la fin de fermeture est exclue aussi | Testé dans l'interface : accepté ; et 2 → 4 mars refusé |
| 3   | R1 | Date qui existe pas, 30 février 2027 | Refus « date invalide » et seulement ça, on vérifie pas la dispo derrière | Avec curl car le champ date du navigateur bloque. Au début ça affichait 2 refus, corrigé |
| 4   | R3 | Nombre d'enfants impair : 2 adultes + 1 enfant dans Ylang (2 places) | On arrondit vers le haut, 1 enfant = 1 place, donc 3 places et refus | Ylang 2/1 refusé, Vanille 2/4 accepté (4 places pile) |
| 5   | R5 | Les nuits pile sur les bornes des saisons (14/07, 15/07, 05/01, 06/01) | Les bornes sont comprises : 15/07 et 05/01 c'est haute saison, 14/07 moyenne, 06/01 basse | Avec php -r sur coefSaison : 120, 150, 150, 100 |
| 6   | R14 | Séjour qui commence le 14/07 mais continue en haute saison | Pour l'annulation on regarde que la nuit d'arrivée, donc pas haute saison | 14/07 annulé 13 jours avant : 30 %, 15/07 : 70 % |
| 7   | R13 | Annuler alors que le client est déjà arrivé mais pas encore parti | Autorisé mais 100 % de pénalité ; par contre le jour du départ ou après c'est refusé (séjour fini) | Rakoto annulé le 11/01 : 100 % ; Rasoa annulé le 16/01 : refus |

## Table de décision de l'annulation

Jours = date d'arrivée − date d'annulation (négatif si l'arrivée est dépassée). Haute saison = la **nuit d'arrivée** a le coefficient 150 (R14 : seuils doublés).

| Pénalité (% du net) | Hors haute saison : jours avant | Haute saison : jours avant | Cas de test hors haute saison (Rakoto, arrivée 10/01/2027) | Cas de test haute saison (Vanille, arrivée 10/08/2027) |
| ------------------- | ------------------------------- | -------------------------- | ---------------------------------------------------------- | ------------------------------------------------------ |
| 0 %                 | 14 ou plus                      | 28 ou plus                 | annulé le 27/12/2026 (14 j)                                | annulé le 13/07/2027 (28 j)                            |
| 30 %                | 7 à 13                          | 14 à 27                    | annulé le 03/01/2027 (7 j)                                 | annulé le 20/07/2027 (21 j)                            |
| 70 %                | 2 à 6                           | 4 à 13                     | annulé le 05/01/2027 (5 j)                                 | annulé le 28/07/2027 (13 j) et le 06/08/2027 (4 j)     |
| 100 %               | 0 ou 1, ou arrivée dépassée     | 0 à 3, ou arrivée dépassée | annulé le 09/01/2027 (1 j)                                 | annulé le 07/08/2027 (3 j)                             |

Pénalité = `intdiv(net × % + 50, 100)` ; remboursement = `max(0, versé − pénalité)` ; reste dû = `max(0, pénalité − versé)`.
Refus : réservation inconnue, déjà annulée, date d'annulation égale ou postérieure au départ.

## Réponses aux questions

1.Deux séjours se chevauchent si et seulement si arrivée1 < départ2 ET arrivée2 < départ1
2.Parce que le jour du départ n'est pas une nuit : Rakoto quitte Ylang le 14 janvier au matin et Rasoa y arrive le soir même, sans qu'ils y dorment ensemble.
3.Non applicable (R9) veut dire que la remise de fidélité n'a pas droit d'exister : dans l'exemple E, le séjour a une nuit de haute saison, donc Faly n'y a pas droit. Non cumulable (R10) veut dire qu'elle existe mais qu'on ne garde que la plus forte : dans l'exemple C, Faly a droit à 8 % de fidélité, mais la remise longue durée de 10 % est plus forte et la remplace.
4.Parce que la taxe de séjour (R11) se paie au plus pour 7 nuits : 2 000 Ar × 2 adultes × 7 nuits = 28 000 Ar, même si le séjour dure 14 nuits.
5.Parce que R14 ne regarde que la nuit d'arrivée : le 15 juillet est en haute saison, donc les seuils sont doublés et 13 jours tombent dans le palier 4 à 13 jours (70 %), alors que le 14 juillet est en saison moyenne et 13 jours tombent dans le palier 7 à 13 jours (30 %). 6.
Parce que la gérante perdrait la trace de l'argent et de l'historique : elle ne connaîtrait plus la pénalité et le remboursement dus au client, ni la date d'annulation.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
