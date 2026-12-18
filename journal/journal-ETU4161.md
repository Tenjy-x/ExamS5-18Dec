# Journal de bord individuel

**Nom et prénom :** RAVELONARIVO Feno Harena Sahaza
**Numéro étudiant :** ETU004161
**Binôme avec :** RAKOTONIRINA Tendry Manambitsoa Kevin (ETU003920)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 12:22 | 1 | Disponibilite (R2) | `f0eb3e2 ` | Bungalow indisponible sur ces nuits.|  |
| 1 | 18/12  14:17 | 2 | Remise Longue (R8) | `2dffaf2 `| A : 3 nuits → aucune ; B/C : 7 nuits → longue durée 10 % = 133 200 Ar ; F : 14 nuits → 15 % = 555 000 Ar. | |
| 2 | 18/12 14:27 | 2 | Remise de fidelite (R9) | `9c9ddd8` | D : faly (5 séjours terminés) → fidélité 8 % = 74 880 Ar ; D2 : rakoto (2 séjours) → 5 % = 46 800 Ar ; E : haute saison → aucune. | |
| 3 | 18/12 14:34 | 2 | Remise non cumule (R10) | `ac313f7` | 0	C : 10 % longue durée retenu contre 8 % fidélité = 133 200 Ar (pas de cumul) ; égalité 10 %/10 % → longue durée. | |
| 4 | 18/12 14:37 | 2 | Taxe de sejour (R11) | `ca8f23f` | F : 2 adultes, 14 nuits → 28 000 Ar (7 nuits max) ; D : 3 adultes, 5 nuits → 30 000 Ar ; H : 2 adultes + 2 enfants → 24 000 Ar. | |
| 5 | 18/12 14:41 | 2 | Acompte (R12) | `95b2e43` | A : net 612 000 → acompte 184 000 Ar ; G : jour 2027-02-26, arrivée 2027-03-01 → net entier 2 340 000 Ar ; H : 1 728 000 → 519 000 Ar.| |
| 6 | 18/12 15:15 | 2 | Fixer les erreurs | `878efc7` |Retour R9 en haute saison : E → aucune ; A/C/E/G conformes au TP après correction.| |
| 7 | 18/12 16:15 | 3 | Verification disponibilite (R15) | `5c32451` |Le boutton de reservation et versement d'acompte afficher, apres l'action effectuer: Reservation enregistree, acompte verse, si on reserve sur la meme nuit il y a deja une erreur car le bungalow est deja reserver: Bungalow indisponible sur ces nuits.| |




## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `f0eb3e2` | La disponibilité était contrôlée même quand la demande était invalide : le 30 février et les 31 nuits affichaient 2 refus | `d5645bc` |
| 2 | `69dc1c5` | La route `POST /devis` s'arrêtait à « Demande acceptable » : le calcul R8 à R12 n'était jamais appelé, donc aucune ligne de devis ne s'affichait | `878efc7` |
| 3 | `e18717d` | Dans `Annulation::pourcentage`, les seuils étaient les mêmes en haute saison : une arrivée le 15 juillet annulée à 13 jours prenait 30 % au lieu de 70 % | `3ee02f6` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |`d5645bc`|
| 2 | `niveau-2` |`6eb8ce2`|
| 3 | `niveau-3` |`84dc875` |
