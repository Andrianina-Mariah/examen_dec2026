# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** ANDRIANAIVOSON Mirantsoa Tiavina
**Numéro étudiant :** ETU3929
**Binôme avec :** RAVELOMANANA Ny Andrianina Mariah Loroleï (ETU4190)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase)                                             | Réponse : gardée, modifiée ou rejetée | Vos modifications                                                                                                 | Vérification faite (jeu d'essai, relecture)                    | Hash du commit |
| --- | ----- | ---------------- | ---------------------------------------------------------------------------- | ----------------------------------------- | ----------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------- | -------------- |
| 1   | 12h00 | Copilot          | Condition de chevauchement de deux périodes et disponibilité               | Modifiée                                 | `<=` remplacé par `<` : le départ et l'arrivée du même jour étaient acceptées alors que c'est incorrect | Tableau de l'énoncé : Vanille `2027-03-02 → 2027-03-04` : | 6624683        |
| 2   | 13h58 | Copilot          | repartir le niveau enn plusieurs petites etapes et rectifier les incoherents | Gardée                                   | Lecture stricte du format avec `Dates::lire`                                                                    | Jeu d'essai « départ = arrivée » et essai avec `curl`     | 6d278e0        |
| 3   | 15h05 | Copilot          | Seuils d'annulation en haute saison                                          | Modifiée                                 | Seuil de 14 jours mal placé : refait avec ma table de décision                                                  | Annulations du 28 juillet et du 7 août 2027                    | 06f71c3        |

## Bilan personnel

1. L'IA a proposé `<=` pour le chevauchement. Je l'ai repéré avec le tableau fait à la main avant de coder : le cas « 10 → 14 et 14 → 16 » devait donner « pas de chevauchement ».
2. J'ai compris pourquoi la comparaison de textes `AAAA-MM-JJ` fonctionne pour les dates.
3. R14 : seule la nuit d'arrivée décide de la saison de l'annulation, pas le reste du séjour.

## Déclaration

- [X] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
