# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** RAVELOMANANA Ny Andrianina Mariah Loroleï
**Numéro étudiant :** ETU4190
**Binôme avec :** ANDRIANAIVOSON Mirantsoa Tiavina (ETU3929)

## Journal

| N° | Heure | Outil et modèle                   | Demande (résumé en une phrase)                                                   | Réponse : gardée, modifiée ou rejetée                      | Vos modifications                                                                                                                   | Vérification faite (jeu d'essai, relecture)                                                                       | Hash du commit |
| --- | ----- | ---------------------------------- | ---------------------------------------------------------------------------------- | -------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------ | -------------- |
| 1   | 10h50 | Assistant X, modèle Y             | Différence entre `BEGIN` et `BEGIN IMMEDIATE` en SQLite                       | Gardée (explication)                                          | Aucune, réécrit à ma façon dans `NOTES.md`                                                                                    | Essai à la main avec deux connexions                                                                              | `4e1f9a2`    |
| 2   | 12h30 | Assistant X, modèle Y             | Écrire tout le calcul du devis                                                    | **Rejetée**                                             | Code à base de nombres à virgule : réécrit en entiers                                                                           | Vanille vendredi 5 février : 216 000 Ar                                                                           | `18f7a5d`    |
| 3   | 13h40 | Assistant X, modèle Y             | Cas de test pour la remise de fidélité                                           | Modifiée                                                      | Un cas donnait 5 % en haute saison, contraire à R9 : supprimé                                                                     | Exemples C, D, D2, E de l'énoncé                                                                                 | `3b5a8f1`    |
| 4   | 12h03 | Copilot SDK (modèle non indiqué) | Aide progressive pour la validation des dates (R1)                                 | Gardée (explications et proposition de validation)            | Validation R1 intégrée à la route de devis; date simulée transmise en paramètre                                                | `php -l`; essais date impossible, format, arrivée passée/aujourd’hui, départ égal/avant; vérification HTTP | `ca4936e`    |
| 5   | 12h21 | Copilot SDK (modèle non indiqué) | Continuer avec les contrôles de capacité et de durée (R3, R4)                   | Gardée (aide à l’implémentation)                           | Contrôles de durée maximale, adulte minimum et capacité intégrés au devis; enfants comptés par groupes de deux                | `php -l`; Ylang 2+1, Vanille 2+4, 30/31 nuits, absence d’adulte, refus cumulés et date invalide seule          | `98b99da`    |
| 6   | 13h27 | Copilot SDK (modèle non indiqué) | Relier la vérification de disponibilité R2 existante à la route `/devis`      | Gardée (explication et commandes d’essai proposées)         | La route utilise `Availability` après les validations R1, R3 et R4; les commandes des 15 essais sont à exécuter                | Les 15 essais à faire qui sont dans commande_essai.txt                                                            | `398a978`    |
| 7   | 14h24 | ChatGPT, GPT-6 Codex               | Clarifier les bornes des saisons et la méthode de classement d’une nuit selon R5 | Gardée (explication des périodes et de leur représentation) | Ajout de Seasons::saison() pour retourner le nom de la saison et son pourcentage, en gardant la règle de durée minimale distincte | Relecture des bornes R5 dans le code; essais des dates limites à faire                                            | `e1cbacb`    |
| 8 | 14h36 | ChatGPT, GPT-6 Codex | Expliquer et intégrer le tarif d’une nuit selon la saison, le vendredi/samedi et l’arrondi entier (R6) | Gardée (règle de calcul et cas d’essai proposés) | Ajout du calcul du prix d’une nuit et affichage du détail avec saison et tarif dans le devis | Relecture du calcul entier; essais Vanille 4 février, 5 février et 16 juillet à faire | — (à renseigner après commit) |

## Bilan personnel

1. L'IA a écrit le devis avec des nombres à virgule. Le résultat donnait 215 999,99 au lieu de 216 000 sur une nuit de week-end.
2. J'ai compris pourquoi la transaction doit commencer avant la vérification de disponibilité.
3. R10 : les remises ne se cumulent pas, la plus forte gagne, la longue durée l'emporte à égalité.

## Déclaration

- [X] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [X] Je peux expliquer l'ensemble du code livré.
