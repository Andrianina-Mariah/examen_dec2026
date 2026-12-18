# Journal de bord individuel (exemple rempli)

**Nom et prénom :** ANDRIANAIVOSON Mirantsoa Tiavina
**Numéro étudiant :** ETU3929
**Binôme avec :** RAVELOMANANA Ny Andrianina Mariah Loroleï (ETU4190)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée                                         | Hash du commit | Jeu d'essai vérifié                       | Remarque                                                                      |
| --- | ------------- | ------ | --------------------------------------------------------- | -------------- | ------------------------------------------- | ----------------------------------------------------------------------------- |
| 1   | 18/12 10h45   | 1      | Condition de chevauchement entre deux périodes (R2)      | `4e1f9a2`    | Tableau à la main : 4 cas sur 4            | Dessin de deux segments fait sur papier avant de coder                        |
| 2   | 18/12 13h12   | 1      | Requête SQL de disponibilité, réservations confirmées | 6624683        | Ylang 13 → 15 janvier : refus              | Réservation annulée encore bloquante, filtre sur le statut ajouté          |
| 3   | 18/12 13h12   | 1      | Fermetures dans la disponibilité                         | 6624683        | Vanille 8 → 10 mars : accepté             | Bornes identiques à celles des réservations                                 |
| 4   | 18/12 14h03   | 2      | Séjour minimal (R7)                                      | f7d78ce        | 24 → 27 décembre 2027 : refus             | La boucle sur les nuits ne s'arrête pas à la première nuit de haute saison |
| 5   | 18/12 13h56   | 2      | Remises, non-cumul, fidélité (R8 à R10)                | `3b5a8f1`    | Exemples C, D, D2, E                        | Fidélité absente en haute saison, testée sur E                             |
| 6   | 18/12 13h56   | 2      | Taxe et acompte (R11, R12)                                | `3b5a8f1`    | Exemples G et H                             | Acompte arrondi au millier supérieur                                         |
| 7   | 18/12 15h13   | 2      | Assemblage du devis niveau 2 (R7 à R12)                  | 110ebb9        | À faire avec le binôme                    | Ajouter le séjour minimal, les remises, la taxe et l’acompte au devis       |
| 8   | 18/12 15h13   | 2      | Vérification des exemples A à H                         | 110ebb9        | Exemples A, B, C, D, D2, E, F, G, H         | À réaliser après l’assemblage du niveau 2                                 |
| 9   | 18/12 15h46   | 3      | Table de décision des pénalités (R13, R14)             | 06f71c3        | Cas hors haute saison et haute saison       | Seuils doublés en haute saison                                               |
| 10  | 18/12 15h46   | 3      | Calcul de la pénalité d’annulation                     | 06f71c3        | Rakoto et les quatre cas haute saison       | Utiliser la nuit d’arrivée pour déterminer la saison                       |
| 11  | 18/12 15h46   | 3      | Annulation logique et route `/annuler/@id`              | 06f71c3        | Réservation inconnue ou déjà annulée    | Modifier le statut, ne jamais supprimer la ligne                              |
| 12  | 18/12 15h46   | 3      | Essais d’annulation et réutilisation du bungalow        | 06f71c3        | Annuler puis recréer la même réservation | À vérifier après le calcul du devis                                        |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre                                                       | Suite donnée (hash) |
| ------ | --------- | ------------------------------------------------------------------------------- | -------------------- |
| 1      | 6ea79d5   | Le contrôle de date mélange lecture et règle métier : à decider ensemble  | 6624683              |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash    |
| ------ | -------------- | ------- |
| 1      |                |         |
| 2      | `niveau-2`   | 3b76020 |
| 3      | niveau-3       | d26796f |
