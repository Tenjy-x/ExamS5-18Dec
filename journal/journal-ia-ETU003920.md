# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTONIRINA Tendry Manambitsoa Kevin
**Numéro étudiant :** ETU003920
**Binôme avec :** RAVELONARIVO Feno Harena Sahaza (ETU004161)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N°  | Heure       | Outil et modèle | Demande (résumé en une phrase)                                                                | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture)                                              | Hash du commit |
| --- | ----------- | --------------- | --------------------------------------------------------------------------------------------- | ------------------------------------- | ----------------- | ---------------------------------------------------------------------------------------- | -------------- |
| 0   | 18/12 12:07 | Claude OPUS     | Fonction Validation::verifier (R1, R3, R4)                                                    | gardée                                | aucune            | Ylang 2/1 : « Capacité dépassée : 3 places pour 2. » ; Vanille 0/1 : refus adulte        | `69dc1c5`      |
| 1   | 18/12 14:12 | Claude OPUS     | Fonctions Tarif : coefSaison (R5), estWeekEnd, prixNuit, detail, sousTotal, aHauteSaison (R6) | gardée                                | aucune            | Vanille 4/02 : 180 000 ; 5/02 : 216 000 ; 16/07 : 324 000 ; sous-total A : 612 000       | `ea373d3`      |
| 2   | 18/12 15:45 | Claude OPUS     | Fonctions Annulation : pourcentage et calculer (R13)                                          | gardée                                | aucune            | Rakoto 27/12, 03/01, 05/01 : 0 % / 30 % / 70 %, remboursement 137 000 / 200 / 0          | `e09a8b3`      |
| 3   | 18/12 15:50 | Claude OPUS     | Fonction Annulation::annuler et route POST /annuler/@id                                       | gardée                                | aucune            | Rakoto annulé le 03/01 : 30 % ; refus « déjà annulée », « inconnue », « séjour terminé » | `e18717d`      |
| 4   |             |                 |                                                                                               |                                       |                   |                                                                                          | `3ee02f6`      |
|     |             |                 |                                                                                               |                                       |                   |                                                                                          |                |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
