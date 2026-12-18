# TODO clarifié — TP Bungalows de Nosy Be

Ce document suit le TP `tp-etudiant.md` et la répartition réellement visible dans les journaux d’exemple.

## Répartition à respecter

| Étudiant         | Travail principal                                                                       | Fichiers principaux                                                         |
| ----------------- | --------------------------------------------------------------------------------------- | --------------------------------------------------------------------------- |
| **ETU3929** | Disponibilité, séjour minimal, remises, taxe, acompte, puis annulation                | `Availability.php`, `Discounts.php`, `Fees.php`, `Cancellation.php` |
| **ETU4190** | Validation, route `/devis` niveau 1, saisons, prix des nuits, puis réservation sûre | `StayValidator.php`, `Seasons.php`, `NightPrice.php`, `Booking.php` |

Les journaux indiquent déjà les travaux suivants :

- **3929** : disponibilité du niveau 1 ; séjour minimal, remises, fidélité, taxe et acompte du niveau 2.
- **4190** : validation du niveau 1, route `/devis` du niveau 1 ; saisons et prix des nuits du niveau 2.

Avant de cocher une tâche comme terminée, vérifier que le commit existe bien, que le hash est dans le journal et que les essais correspondent au TP.

## Règles de travail communes

- Un fichier de code a un seul propriétaire. L’autre peut le relire, mais ne le modifie pas sans accord.
- Avant une tâche : `git pull`. Après la tâche : un commit, une ligne dans le journal de bord, puis `git push`.
- Un commit correspond à une tâche identifiable, avec un message court en français.
- Ne jamais modifier `src/Base.php`, `src/Dates.php`, `schema.sql`, `seed.sql` ni les modèles de journaux.
- Dates au format `AAAA-MM-JJ`, montants en entiers, jamais de `float`.
- La date du jour est toujours passée en paramètre ; ne pas appeler `date()` dans une règle métier.
- Toute utilisation de l’IA doit être déclarée dans `journal/journal-ia-ETUxxxx.md`.

## 1. Préparation du projet — à faire ensemble

### 1.1 Dépôt et installation

- [ ] 4190 ou 3929 crée un dépôt public vide et ajoute l’autre comme collaborateur.
- [ ] Importer le kit, faire `composer install`, initialiser Git et pousser le commit `Projet de départ`.
- [ ] L’autre clone le dépôt, fait `composer install` et vérifie `php -S localhost:8000 -t public`.
- [ ] Vérifier que le dépôt est visible en navigation privée.

### 1.2 Outils communs — propriétaire : 3929

- [ ] Créer `src/Money.php` avec `arrondir(...)` et `pourcentageAuMilleSuperieur(...)`.
- [ ] Tester l’arrondi au plus proche, avec `0,5` vers le haut, et l’arrondi au millier supérieur.
- [ ] Commit puis push.

### 1.3 Journaux et brouillons — chacun pour soi

- [ ] Copier `journal/modele-journal.md` vers son propre `journal/journal-ETUxxxx.md`.
- [ ] Copier `journal/modele-journal-ia.md` vers son propre journal IA.
- [ ] Créer `notes/draft-3929.md` ou `notes/draft-4190.md` avec les rubriques : cas limites, réponses aux questions, bogue instructif.
- [ ] Commit puis push.

## 2. Niveau 1 — disponibilité et validation

Le TP demande que `/devis` refuse les demandes invalides (R1, R3, R4) et les bungalows indisponibles (R2).

### 2.1 Tâches de ETU3929 — disponibilité (R2)

D’après le journal 3929, ces tâches ont déjà été commencées ou réalisées :

- [ ] Compléter dans `notes/draft-3929.md` le tableau des quatre chevauchements et répondre à la question 1.
- [ ] Créer `src/Availability.php` et implémenter `compterConflits(...)` avec une seule requête SQL et des paramètres liés.
- [ ] Compter les réservations `CONFIRMEE` et les fermetures du bungalow ; ignorer une réservation si `$ignorerId` est fourni.
- [ ] Implémenter `estLibre(...)`, vrai uniquement si le nombre de conflits vaut zéro.
- [ ] Tester Ylang `14→16`, `13→15`, `12→16`, `16→18` et les fermetures de Vanille `2→4 mars`, `27 février→1er mars`, `8→10 mars`.
- [ ] Répondre à la question 2 dans `notes/draft-3929.md` et noter au moins un cas limite.
- [ ] Vérifier que chaque tâche possède son vrai hash dans le journal et que le code passe encore les essais.

Règle : deux périodes se chevauchent si `arrivee1 < depart2` **et** `arrivee2 < depart1`. Une arrivée le jour du départ est autorisée.

### 2.2 Tâches de ETU4190 — validation (R1, R3, R4)

D’après le journal 4190 :

- [ ] Créer `src/StayValidator.php`.
- [ ] Implémenter `verifierDates` : date valide, format strict, arrivée non passée, départ après arrivée.
- [ ] Implémenter `verifierDuree` : maximum 30 nuits.
- [ ] Implémenter `verifierAdultes` : au moins un adulte.
- [ ] Implémenter `verifierCapacite` : adultes + `ceil(enfants / 2)` ne dépasse pas la capacité.
- [ ] Implémenter `verifier` : bungalow obligatoire ; date invalide = seule erreur ; sinon cumuler durée, adultes et capacité.
- [ ] Tester les huit premiers cas du TP.
- [ ] Préparer la zone `/devis` dans `public/index.php` et afficher les erreurs ou « demande acceptable ».
- [ ] Vérifier le cas `2027-02-30` avec `curl`, car un champ HTML date peut empêcher la saisie.
- [ ] Vérifier que les tests et les hashes sont bien reportés dans le journal.

### 2.3 Assemblage du niveau 1 — à faire ensemble

À commencer seulement quand les deux parties sont poussées.

1. Les deux font `git pull`.
2. **4190 assemble `src/QuoteService.php` et la zone `/devis`** : charger le bungalow, appeler `StayValidator::verifier`, puis `Availability::estLibre` seulement si la demande est valide.
3. **3929 teste les 15 cas du TP** et envoie à 4190 les échecs avec le cas précis.
4. Relecture : 3929 relit `StayValidator.php`, 4190 relit `Availability.php`.
5. Chacun note la remarque et la correction dans son journal.
6. Poser `niveau-1`, puis `git push --tags`.

Résultat attendu : les 15 essais du niveau 1 passent, avec la date invalide testée par requête HTTP.

## 3. Niveau 2 — tarification

Ordre imposé par le TP : `nuits → prix des nuits → sous-total → remise → net → taxe → total → acompte`.

### 3.1 Tâches de ETU4190 — saisons et prix des nuits (R5, R6)

D’après le journal 4190 :

- [ ] Créer `src/Seasons.php` avec `coefficientDeLaNuit`, `estHauteSaison` et `contientHauteSaison`.
- [ ] Vérifier les dates : 15 juillet, 15 décembre, 5 janvier, 6 janvier et 14 décembre.
- [ ] Implémenter `sejourMinimal` et `verifierSejourMinimal` en testant toutes les nuits.
- [ ] Créer `src/NightPrice.php` avec `estWeekEnd`, `prixDeLaNuit`, `detail` et `sousTotal`.
- [ ] Utiliser `Money::arrondir`, sans `float`.
- [ ] Vérifier Vanille : jeudi 4 février = 180 000, vendredi 5 février = 216 000, vendredi 16 juillet = 324 000.
- [ ] Vérifier les trois séjours minimaux : `24→27 décembre` refusé, `14→16 juillet` refusé, `20→23 décembre` accepté.
- [ ] Vérifier les sous-totaux A à H et les hashes du journal.

### 3.2 Tâches de ETU3929 — remises, taxe et acompte (R8 à R12)

D’après le journal 3929 :

- [ ] Créer `src/Discounts.php` et implémenter les remises longue durée et fidélité.
- [ ] Compter les séjours terminés : statut `CONFIRMEE`, départ ≤ date du jour, courriel sans tenir compte de la casse ni des espaces.
- [ ] Choisir la remise la plus forte ; en cas d’égalité, choisir la longue durée ; fidélité à 0 % en haute saison.
- [ ] Créer `src/Fees.php`.
- [ ] Implémenter la taxe : `2 000 × adultes × min(nuits, 7)`.
- [ ] Implémenter l’acompte : 30 % du net au millier supérieur, plafonné au net ; net entier si l’arrivée est dans moins de 7 jours.
- [ ] Tester A à H, notamment C, D, D2, E, F, G et H.
- [ ] Vérifier les réponses aux questions 3 et 4 et les cas limites dans `notes/draft-3929.md`.

### 3.3 Assemblage du niveau 2 — à faire ensemble

À commencer après l’assemblage du niveau 1 et le push des tâches du niveau 2.

1. Les deux font `git pull`.
2. **3929 complète `src/QuoteService.php`** : contrôle du séjour minimal, puis calcul du devis dans l’ordre du TP.
3. Retourner : `nuits`, `sous_total`, `remise_type`, `remise_pourcentage`, `remise`, `net`, `taxe`, `total`, `acompte`, `detail`.
4. **3929 complète l’affichage de `/devis`** : lignes du devis, détail nuit par nuit et `reservable=true`.
5. **4190 teste** A à H et les trois séjours minimaux ; signaler chaque écart avec le montant attendu et obtenu.
6. Relecture : 3929 relit `Seasons.php` et `NightPrice.php` ; 4190 relit `Discounts.php` et `Fees.php`.
7. Poser `niveau-2`, puis `git push --tags`.

Résultat attendu : tous les montants A à H du TP sont identiques.

## 4. Niveau 3 — réservation sûre et annulation

### 4.1 Tâches de ETU3929 — annulation (R13, R14)

- [ ] Dans `notes/draft-3929.md`, construire la table des pénalités 0 %, 30 %, 70 %, 100 %, avec seuils doublés en haute saison.
- [ ] Créer `src/Cancellation.php` avec `palierPourcentage`, `calculer`, `verifier` et `annuler`.
- [ ] Utiliser uniquement la saison de la nuit d’arrivée ; calculer pénalité, remboursement et reste dû sur le net.
- [ ] Refuser réservation inconnue, déjà annulée, ou annulation à la date du départ ou après.
- [ ] Faire une annulation logique par `UPDATE`, jamais `DELETE`.
- [ ] Ajouter la route `/annuler/@id` dans sa zone uniquement.
- [ ] Tester les trois cas Rakoto et les quatre cas haute saison du TP.
- [ ] Vérifier qu’une réservation annulée ne bloque plus le bungalow.
- [ ] Ajouter les réponses aux questions 5 et 6 et les cas limites.

### 4.2 Tâches de ETU4190 — réservation et concurrence (R15)

- [ ] Créer `src/Booking.php` avec `reserver`.
- [ ] Démarrer par `BEGIN IMMEDIATE`, vérifier la disponibilité puis insérer dans la même transaction.
- [ ] Enregistrer `CONFIRMEE`, le net, la taxe, l’acompte comme montant versé et la date de création.
- [ ] Faire `COMMIT` en cas de succès et `ROLLBACK` dans tous les autres cas, y compris une exception.
- [ ] Ajouter la route `/reserver` dans sa zone ; refaire validation et calcul du devis avant `Booking`.
- [ ] Créer `concurrence.php` : double réservation sans verrou, puis refus avec `BEGIN IMMEDIATE`.
- [ ] Tester deux réservations identiques, annulation puis recréation, et une erreur suivie d’une nouvelle transaction.
- [ ] Répondre à la question 7 et noter les cas limites dans `notes/draft-4190.md`.

### 4.3 Assemblage du niveau 3 — à faire ensemble

1. Les deux font `git pull`.
2. Avec une base neuve, tester Vanille `10→15 août 2027` : net 1 458 000, taxe 20 000, acompte 438 000.
3. Tester les quatre dates d’annulation haute saison et les trois dates Rakoto, avec une base neuve pour chaque scénario.
4. Réserver deux fois le même séjour : la seconde demande est refusée.
5. Annuler puis recréer le même séjour : la nouvelle réservation est acceptée.
6. Vérifier que les séjours annulés et futurs ne comptent pas dans la fidélité.
7. Lancer `php concurrence.php` et conserver les deux résultats démontrés.
8. Relecture : 3929 relit `Booking.php` et `concurrence.php` ; 4190 relit `Cancellation.php`.
9. Poser `niveau-3`, puis `git push --tags`.

## 5. Bonus facultatifs

- [ ] **3929 — prochaine arrivée libre** : créer `src/NextFree.php`, chercher sur 365 jours avec `Availability::estLibre` et afficher le résultat.
- [ ] **4190 — déclencheur SQL** : créer `bonus-declencheur.sql`, refuser les chevauchements avec `CHEVAUCHEMENT`, puis répondre à la question bonus.

## 6. Finalisation et livraison

### 6.1 `NOTES.md`

- [ ] Terminer les deux brouillons.
- [ ] **3929 rédige** `NOTES.md` : noms, répartition, architecture, au moins cinq cas limites, table de décision, réponses 1 à 7 et un bogue instructif.
- [ ] **4190 relit** `NOTES.md` ; 3929 corrige les remarques.
- [ ] Supprimer `notes/` seulement après récupération de toutes les informations utiles.

### 6.2 Captures et journaux

- [ ] 3929 fournit `screenshots/refusal.png` et `screenshots/quote.png`.
- [ ] 4190 fournit `screenshots/booking.png` et `screenshots/cancellation.png`.
- [ ] Chaque journal contient les tâches, hashes réels, essais, relectures et tags.
- [ ] Chaque journal IA contient les usages de l’IA, les modifications et les vérifications.

### 6.3 Vérification finale

- [ ] `git push --tags` : `niveau-1`, `niveau-2` et `niveau-3` sont visibles en ligne.
- [ ] Cloner le dépôt dans un dossier neuf, faire `composer install`, puis tester devis, réservation et annulation.
- [ ] Vérifier le dépôt en navigation privée.
- [ ] Vérifier qu’aucun mot de passe, clé ou donnée personnelle réelle n’est publié.
- [ ] Les deux étudiants savent expliquer tout le code livré.

## Fichiers par propriétaire

| Fichier                                                                 | Propriétaire                           |
| ----------------------------------------------------------------------- | --------------------------------------- |
| `src/Money.php`                                                       | 3929                                    |
| `src/Availability.php`, `tests/availability-test.php`               | 3929                                    |
| `src/StayValidator.php`, `tests/validation-test.php`                | 4190                                    |
| `src/Seasons.php`, `src/NightPrice.php`, `tests/pricing-test.php` | 4190                                    |
| `src/Discounts.php`, `src/Fees.php`, `tests/fees-test.php`        | 3929                                    |
| `src/Cancellation.php`, `tests/cancellation-test.php`               | 3929                                    |
| `src/Booking.php`, `concurrence.php`, `tests/booking-test.php`    | 4190                                    |
| `public/index.php`, zone `/devis`                                   | 4190 au niveau 1, puis 3929 au niveau 2 |
| `public/index.php`, zone `/annuler/@id`                             | 3929                                    |
| `public/index.php`, zone `/reserver`                                | 4190                                    |
| `NOTES.md`                                                            | 3929 rédige, 4190 relit                |
| journaux et journaux IA                                                 | chacun pour soi                         |
