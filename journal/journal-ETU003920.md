**Nom et prénom :** RAKOTONIRINA Tendry Manambitsoa Kevin
**Numéro étudiant :** ETU003920
**Binôme avec :** RAVELONARIVO Feno Harena Sahaza(ETU004161)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure | Niveau | Tâche réalisée                                                          | Hash du commit | Jeu d'essai vérifié                                                                                                                                                                                                                | Remarque                                       |
| --- | ------------- | ------ | ----------------------------------------------------------------------- | -------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------- |
| 1   | 18/12 12:22   | 1      | Validation R1, R3, R4 et route POST /devis                              | `69dc1c5`      | Ylang 2/1 : refus capacité (3 places pour 2) ; Vanille 2/4 : accepté ; Vanille 2/5 : refus capacité ; Vanille 0/1 : refus adulte ; 10 → 10 fév : refus départ ; 10 fév → 13 mars : refus 31 nuits ; 10 → 12 déc 2026 : refus passé | Une date invalide est renvoyée seule           |
| 2   | 18/12 13:40   | 1      | Correction : disponibilité contrôlée seulement si la demande est valide | `d5645bc`      | 30 fév (curl) : un seul refus « date invalide » ; 31 nuits : un seul refus ; les 15 jeux d'essai du niveau 1 conformes                                                                                                             | Avant : 2 refus affichés (date + indisponible) |
| 3   | 18/12 13:51   | 2      | R5 : saison de chaque nuit (coefSaison)                                 | `355b109`      | 14/07 → 120 ; 15/07 → 150 ; 14/12 → 100 ; 15/12 → 150 ; 05/01 → 150 ; 06/01 → 100                                                                                                                                                  | Bornes des saisons incluses                    |
| 4   | 18/12 13:56   | 2      | R6 : estWeekEnd (vendredi et samedi)                                    | `3fe73e3`      | jeu 4/02/2027 : non ; ven 5/02 : oui ; sam 6/02 : oui                                                                                                                                                                              | Message de commit « R5 » par erreur : c'est R6 |
| 5   | 18/12 13:58   | 2      | R6 : prixNuit                                                           | `99a5759`      | Vanille jeu 4/02/2027 : 180 000 ; ven 5/02 : 216 000 ; ven 16/07 : 324 000                                                                                                                                                         | Arrondi en entiers avec intdiv                 |
| 6   | 18/12 14:01   | 2      | R6 : mise en forme de prixNuit                                          | `ca9d7e9`      | Mêmes prix qu'à la ligne 6                                                                                                                                                                                                         | Aucun changement de calcul                     |
| 7   | 18/12 14:07   | 2      | R6 : detail, sousTotal, aHauteSaison                                    | `ea373d3`      | Sous-totaux A 612 000 ; B 1 332 000 ; F 3 700 000 ; H 1 728 000 ; 14 → 16/07 : haute saison oui ; 4 → 7/02 : non                                                                                                                   |                                                |
| 9   |               |        |                                                                         |                |                                                                                                                                                                                                                                    |                                                |
|     |               |        |                                                                         |                |                                                                                                                                                                                                                                    |                                                |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      | `f0eb3e2` | La disponibilité était contrôlée même quand la demande était invalide : le 30 février et les 31 nuits affichaient 2 refus | `d5645bc` |
| 2      |           |                          |                     |
| 3      |           |                          |                     |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash      |
| ------ | ------------- | --------- |
| 1      | `niveau-1`    | `d5645bc` |
| 2      | `niveau-2`    | `6eb8ce2` |
| 3      | `niveau-3`    |           |
