# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RAVELOMANANA Ny Andrianina Mariah Loroleï
**Numéro étudiant :** ETU4190
**Binôme avec :** ANDRIANAIVOSON Mirantsoa Tiavina (ETU3929)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée                              | Hash du commit | Jeu d'essai vérifié                 | Remarque                                                   |
| --- | ------------- | ------ | ---------------------------------------------- | -------------- | ------------------------------------- | ---------------------------------------------------------- |
| 1   | 18/12 12h20   | 1      | Validation des dates (R1)                      | `ca4936e`    | Départ = arrivée : refus            | `2027-2-5` acceptée à tort, lecture stricte du format  |
| 2   | 18/12 12h36   | 1      | Contrôle de capacité et d'adulte (R3, R4)    | `98d99da`    | Vanille 2 / 5 enfants : refus         | Arrondi supérieur oublié au premier essai                |
| 3   | 18/12 13h37   | 1      | Route `POST /devis`, affichage des refus     | `398a978`    | 15 essais du niveau 1                 | Tous réussis sauf la date invalide, testée avec `curl` |
| 4   | 18/12 14h30   | 2      | Saison de chaque nuit (R5)                     | `e1cbacb`    | 1er mai, 14 juillet, 15 décembre     | Haute saison de fin d'année : `ou`, pas `et`          |
| 5   | 18/12 12h50   | 2      | Prix d'une nuit, week-end, arrondi entier (R6) | `18f7a5d`    | Vanille vendredi 5 février : 216 000 | Calcul en entiers, plus de `float`                       |
| 6   | À faire        | 2      | Relecture et essais du devis niveau 2           | —            | Exemples A à H et séjours minimaux   | Vérifier les montants après l’assemblage de 3929          |
| 7   | À faire        | 3      | Réservation protégée par transaction (R15)     | —            | Deux demandes simultanées            | `BEGIN IMMEDIATE`, disponibilité et insertion ensemble   |
| 8   | À faire        | 3      | Route `POST /reserver`                           | —            | Réservation puis double réservation  | Refaire validation et calcul du devis                     |
| 9   | À faire        | 3      | Preuve de concurrence                           | —            | `concurrence.php`                    | Comparer le comportement sans verrou et avec verrou       |
| 10  | À faire        | 3      | Essais de réservation et de rollback             | —            | Double réservation, annulation puis recréation | Vérifier qu’une nouvelle transaction peut démarrer |

## Relectures croisées

| Niveau | Hash relu   | Remarque faite à l'autre                                                 | Suite donnée (hash) |
| ------ | ----------- | ------------------------------------------------------------------------- | -------------------- |
| 1      | `b73c0d8` | La requête compte deux fois les fermetures qui touchent une réservation | `7d8e3f4`          |
| 2      | `3b5a8f1` | Le pourcentage de fidélité est écrit en dur à deux endroits           | `f6e07c3`          |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash        |
| ------ | -------------- | ----------- |
| 1      | `niveau-1`   | `398a978` |
| 2      |                |             |
| 3      |                |             |
