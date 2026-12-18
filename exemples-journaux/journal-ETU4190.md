# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RAVELOMANANA Ny Andrianina Mariah Loroleï
**Numéro étudiant :** ETU4190
**Binôme avec :** ANDRIANAIVOSON Mirantsoa Tiavina (ETU3929)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée                              | Hash du commit | Jeu d'essai vérifié                            | Remarque                                                   |
| --- | ------------- | ------ | ---------------------------------------------- | -------------- | ------------------------------------------------ | ---------------------------------------------------------- |
| 1   | 18/12 12h20   | 1      | Validation des dates (R1)                      | `ca4936e`    | Départ = arrivée : refus                       | `2027-2-5` acceptée à tort, lecture stricte du format  |
| 2   | 18/12 12h36   | 1      | Contrôle de capacité et d'adulte (R3, R4)    | `98d99da`    | Vanille 2 / 5 enfants : refus                    | Arrondi supérieur oublié au premier essai                |
| 3   | 18/12 13h37   | 1      | Route `POST /devis`, affichage des refus     | `398a978`    | 15 essais du niveau 1                            | Tous réussis sauf la date invalide, testée avec `curl` |
| 4   | 18/12 14h30   | 2      | Saison de chaque nuit (R5)                     | `e1cbacb`    | 1er mai, 14 juillet, 15 décembre                | Haute saison de fin d'année : `ou`, pas `et`          |
| 5   | 18/12 14h40   | 2      | Prix d'une nuit, week-end, arrondi entier (R6) | `baebe4c`    | Vanille vendredi 5 février : 216 000            | Calcul en entiers, plus de `float`                       |
| 6   | 18/12 15h05   | 3      | Réservation protégée par transaction (R15)  | `90dea18`    | Deux demandes simultanées                       | `BEGIN IMMEDIATE`, disponibilité et insertion ensemble  |
| 7   | 18/12 15h05   | 3      | Route `POST /reserver`                       | `90dea18`    | Réservation puis double réservation            | Refaire validation et calcul du devis                      |
| 8   | 18/12 15h28   | 3      | Preuve de concurrence                          | `9143bf5`    | `concurrence.php`                              | Comparer le comportement sans verrou et avec verrou        |
| 9   | 18/12 15h43   | 3      | Essais de réservation et de rollback          | `50922c5`    | Double réservation, annulation puis recréation | Vérifier qu’une nouvelle transaction peut démarrer      |

## Relectures croisées

| Niveau | Hash relu   | Remarque faite à l'autre                                                                                                       | Suite donnée (hash) |
| ------ | ----------- | ------------------------------------------------------------------------------------------------------------------------------- | -------------------- |
| 1      | `06f71c3` | La date simulée n’est pas validée avant son utilisation ; une date invalide peut provoquer une erreur pendant l’annulation. | `4646194`          |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash        |
| ------ | -------------- | ----------- |
| 1      | `niveau-1`   | `398a978` |
| 2      |                |             |
| 3      |                |             |
