# TODO : TP Bungalows de Nosy Be

**A = 3929** · **B = 4190**

Objectif : chacun travaille dans **ses propres fichiers**. L'assemblage ne se fait qu'aux moments marqués 🔗.

---

## 0. Règles pour éviter les conflits

1. **Un fichier = un seul propriétaire** (voir tableau plus bas). On ne modifie jamais le fichier de l'autre.
2. Seuls 3 fichiers sont partagés, avec des règles strictes :
   - `public/index.php` : 3 zones séparées, une par route. Chacun ne touche que sa zone.
   - `src/QuoteService.php` : modifié seulement aux assemblages, par une seule personne à la fois.
   - `NOTES.md` : écrit une seule fois, à la fin (étape 8). Avant, chacun écrit dans son brouillon `notes/draft-<numéro>.md`.
3. **Git** :
   - `git pull` avant chaque tâche.
   - `git push` juste après chaque commit.
   - Si le push est refusé : `git pull --no-rebase`, puis `git push`.
   - Jamais `git pull --rebase` ni `git commit --amend` : le hash changerait et ne correspondrait plus au journal.
4. **Un commit par tâche**, message court en français (« Ajout du contrôle de capacité »).
5. Après chaque commit : une ligne dans **son** journal de bord. Si une IA a servi : une ligne dans **son** journal IA.
6. **Nommage** : fichiers et classes en anglais, fonctions en français (`verifierDates`). Exceptions imposées par le TP : `NOTES.md`, `concurrence.php`, `bonus-declencheur.sql`, `journal/journal-<numéro>`.
7. Dates en `AAAA-MM-JJ`, montants en entiers, jamais de `float`, date du jour toujours en paramètre.

---

## 1. Plan général

| Étape | Contenu | A (3929) | B (4190) | Assembler ? |
|---|---|---|---|---|
| 0 | Préparation | dépôt, `Money`, zones de routes | clone, journaux | Ensemble |
| 1 | Niveau 1 | Validation (R1, R3, R4) | Disponibilité (R2) | Chacun seul |
| 🔗 1 | Assemblage niveau 1 | écrit `/devis` | teste les 15 essais | + relecture + tag `niveau-1` |
| 2 | Niveau 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) | Chacun seul |
| 🔗 2 | Assemblage niveau 2 | teste les essais A à H | complète `/devis` | + relecture + tag `niveau-2` |
| 3 | Niveau 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) | Chacun seul |
| 🔗 3 | Assemblage niveau 3 | teste avec B | teste avec A | + relecture + tag `niveau-3` |
| 7 | Bonus (facultatif) | Bonus A | Bonus B | Chacun seul |
| 8 | Finalisation | captures, relecture | fusion de `NOTES.md` | Ensemble |

---

## 2. Qui touche quoi

| Fichier | Propriétaire | Étape |
|---|---|---|
| `src/Money.php` | A (créé à l'étape 0, ensuite personne) | 0 |
| `src/StayValidator.php` | A | 1 |
| `src/Availability.php` | B | 1 |
| `src/QuoteService.php` | A (🔗 1), puis B (🔗 2) | 🔗 |
| `src/Seasons.php` | A | 2 |
| `src/NightPrice.php` | A | 2 |
| `src/Discounts.php` | B | 2 |
| `src/Fees.php` | B | 2 |
| `src/Cancellation.php` | A | 3 |
| `src/Booking.php` | B | 3 |
| `concurrence.php` | B | 3 |
| `src/NextFree.php` | A | 7 |
| `bonus-declencheur.sql` | B | 7 |
| `tests/validation-test.php` | A | 1 |
| `tests/availability-test.php` | B | 1 |
| `tests/pricing-test.php` | A | 2 |
| `tests/fees-test.php` | B | 2 |
| `tests/cancellation-test.php` | A | 3 |
| `tests/booking-test.php` | B | 3 |
| `journal/journal-3929.md`, `journal/journal-ia-3929.md` | A | tout |
| `journal/journal-4190.md`, `journal/journal-ia-4190.md` | B | tout |
| `notes/draft-3929.md` | A | tout |
| `notes/draft-4190.md` | B | tout |
| `public/index.php` : zone `/devis` | A (🔗 1), B (🔗 2) | 🔗 |
| `public/index.php` : zone `/annuler/@id` | A | 3 |
| `public/index.php` : zone `/reserver` | B | 3 |
| `NOTES.md` | B écrit, A relit | 8 |
| `screenshots/` | A et B (fichiers différents) | 8 |

Ne pas modifier : `src/Base.php`, `src/Dates.php`, `schema.sql`, `seed.sql`, `journal/modele-*.md`.

---

## 3. Contrat d'interfaces

Ces signatures sont **fixes**. Chacun code contre elles, sans attendre l'autre. Changer une signature seulement si les deux sont d'accord.

**Outils partagés** (A crée à l'étape 0)

| Méthode | Rôle |
|---|---|
| `Money::arrondir(int $valeur, int $multiplicateur, int $diviseur): int` | `valeur × multiplicateur / diviseur`, arrondi au plus proche, 0,5 vers le haut |
| `Money::pourcentageAuMilleSuperieur(int $montant, int $pourcentage): int` | pourcentage du montant, arrondi au millier supérieur |

**Niveau 1**

| Méthode | Propriétaire | Retour |
|---|---|---|
| `StayValidator::verifierDates(string $arrivee, string $depart, string $jour): array` | A | liste de textes d'erreur |
| `StayValidator::verifierDuree(string $arrivee, string $depart): array` | A | idem |
| `StayValidator::verifierAdultes(int $adultes): array` | A | idem |
| `StayValidator::verifierCapacite(int $adultes, int $enfants, int $capacite): array` | A | idem |
| `StayValidator::verifier(array $demande, ?array $bungalow, string $jour): array` | A | idem |
| `Availability::compterConflits(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): int` | B | nombre de conflits |
| `Availability::estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool` | B | `true` si 0 conflit |

**Niveau 2**

| Méthode | Propriétaire | Retour |
|---|---|---|
| `Seasons::coefficientDeLaNuit(string $nuit): int` | A | 100, 120 ou 150 |
| `Seasons::estHauteSaison(string $nuit): bool` | A | |
| `Seasons::contientHauteSaison(array $nuits): bool` | A | |
| `Seasons::sejourMinimal(string $arrivee, string $depart): int` | A | 1, 3 ou 5 |
| `Seasons::verifierSejourMinimal(string $arrivee, string $depart): array` | A | liste d'erreurs |
| `NightPrice::estWeekEnd(string $nuit): bool` | A | vendredi ou samedi |
| `NightPrice::prixDeLaNuit(int $prixBase, string $nuit): int` | A | prix entier |
| `NightPrice::detail(int $prixBase, string $arrivee, string $depart): array` | A | `[[nuit, prix], ...]` |
| `NightPrice::sousTotal(array $detail): int` | A | somme des prix |
| `Discounts::pourcentageLongueDuree(int $nbNuits): int` | B | 0, 10 ou 15 |
| `Discounts::compterSejoursTermines(PDO $db, string $email, string $jour): int` | B | |
| `Discounts::pourcentageFidelite(int $nbTermines, bool $hauteSaison): int` | B | 0, 5 ou 8 |
| `Discounts::choisirRemise(int $sousTotal, int $nbNuits, int $nbTermines, bool $hauteSaison): array` | B | `['type', 'pourcentage', 'montant']` |
| `Fees::taxeDeSejour(int $adultes, int $nbNuits): int` | B | |
| `Fees::acompte(int $net, string $arrivee, string $jour): int` | B | |

**Niveau 3**

| Méthode | Propriétaire | Retour |
|---|---|---|
| `Cancellation::palierPourcentage(int $joursAvant, bool $hauteSaison): int` | A | 0, 30, 70 ou 100 |
| `Cancellation::calculer(array $reservation, string $jour): array` | A | `['penalite', 'remboursement', 'reste_du']` |
| `Cancellation::verifier(?array $reservation, string $jour): array` | A | liste d'erreurs |
| `Cancellation::annuler(PDO $db, int $id, string $jour): array` | A | `['erreurs', 'penalite', 'remboursement', 'reste_du']` |
| `Booking::reserver(PDO $db, array $demande, array $devis, string $jour): array` | B | `['ok', 'erreurs', 'id']` |

**Forme du devis** (tableau retourné par `QuoteService::calculerDevis`) :
`nuits`, `sous_total`, `remise_type`, `remise_pourcentage`, `remise`, `net`, `taxe`, `total`, `acompte`, `detail`.

---

## Étape 0 : Préparation (ensemble)

### 0.1 Dépôt Git : A
- [ ] Créer le dépôt **public** vide, ajouter B comme collaborateur.
- [ ] Dézipper le kit, `composer install`, `git init`.
- [ ] Commit « Projet de départ », puis `git remote add origin …` et `git push -u origin main`.

### 0.2 Outils d'arrondi : A
- [ ] **Créer** `src/Money.php` : méthodes `arrondir` et `pourcentageAuMilleSuperieur` (voir contrat).
- [ ] Indice : `arrondir` = `intdiv($valeur * $multiplicateur + intdiv($diviseur, 2), $diviseur)`.
- [ ] Indice : millier supérieur = `intdiv($montant * $pourcentage + 99999, 100000) * 1000`.
- [ ] Commit « Ajout des outils d'arrondi ».

### 0.3 Zones de routes : A
- [ ] **Modifier** `public/index.php` : remplacer le commentaire « À AJOUTER PAR VOUS » par 3 zones vides :
  ```
  // ===== ZONE /devis (A au niveau 1, B au niveau 2) =====
  // ===== ZONE /annuler/@id (A) =====
  // ===== ZONE /reserver (B) =====
  ```
- [ ] Commit « Ajout des zones de routes », puis `git push`.

### 0.4 Clone : B
- [ ] `git clone`, `composer install`, lancer `php -S localhost:8000 -t public`, vérifier que la page s'affiche.
- [ ] Vérifier que le dépôt s'ouvre en navigation privée.

### 0.5 Journaux et brouillons : chacun pour soi
- [ ] Copier `journal/modele-journal.md` vers `journal/journal-<son numéro>.md`. Remplir l'en-tête.
- [ ] Copier `journal/modele-journal-ia.md` vers `journal/journal-ia-<son numéro>.md`. Remplir l'en-tête.
- [ ] **Créer** `notes/draft-<son numéro>.md` avec les titres : cas limites, réponses aux questions, bogue instructif.
- [ ] Commit « Ajout du journal de <numéro> », puis `git push`.
- [ ] Ne pas modifier les fichiers `modele-*.md`.

✅ **Contrôle** : A et B font `git pull` et voient tous les fichiers.

---

## Étape 1 : Niveau 1 (en parallèle)

### Personne A : Validation (R1, R3, R4)

**A1.1 Dates (R1)**
- Fichier : **créer** `src/StayValidator.php` (classe `StayValidator`).
- Faire : `verifierDates`. Utiliser `Dates::lire`. Refuser : date invalide, arrivée dans le passé, départ pas après l'arrivée.
- Essai : 30 février, `2027-2-5`, 10 → 10 février, arrivée le 12 décembre 2026.
- Commit : « Ajout de la validation des dates ».

**A1.2 Durée et adulte (R4)**
- Fichier : `src/StayValidator.php`.
- Faire : `verifierDuree` (30 nuits au plus), `verifierAdultes` (au moins 1).
- Essai : 10 février → 13 mars (refus), adultes = 0 (refus).
- Commit : « Ajout du contrôle de durée et d'adulte ».

**A1.3 Capacité (R3)**
- Fichier : `src/StayValidator.php`.
- Faire : `verifierCapacite`. Places = adultes + enfants/2, arrondi au supérieur.
- Indice : `intdiv($enfants + 1, 2)`.
- Essai : Vanille 2 / 4 accepté, 2 / 5 refusé. Ylang 2 / 1 refusé.
- Commit : « Ajout du contrôle de capacité ».

**A1.4 Contrôle global**
- Fichier : `src/StayValidator.php`.
- Faire : `verifier`. Bungalow `null` : refus. Si une date est invalide : **seul** ce refus. Sinon : durée, adulte et capacité ensemble.
- Commit : « Ajout du contrôle global de la demande ».

**A1.5 Script d'essai**
- Fichier : **créer** `tests/validation-test.php`.
- Faire : tester les 8 premiers cas du tableau de l'énoncé (capacité, adulte, date, durée, passé). Date du jour : 2026-12-18.
- Commit : « Ajout des essais de validation ».

### Personne B : Disponibilité (R2)

**B1.1 Tableau à la main**
- Fichier : `notes/draft-4190.md`.
- Faire : compléter le tableau des 4 périodes. Écrire la réponse à la **question 1** (condition à deux comparaisons).
- Commit : « Ajout du tableau de chevauchement et réponse 1 ».

**B1.2 Requête de conflits (R2)**
- Fichier : **créer** `src/Availability.php` (classe `Availability`).
- Faire : `compterConflits` avec **une seule requête SQL** et des paramètres liés. Compter :
  - les réservations `CONFIRMEE` du bungalow ;
  - les fermetures du bungalow.
- Faire : paramètre `$ignorerId` pour ignorer une réservation.
- Indice : deux périodes se chevauchent si `arrivee1 < depart2` ET `arrivee2 < depart1`.
- Commit : « Ajout du comptage des conflits ».

**B1.3 Libre ou non**
- Fichier : `src/Availability.php`.
- Faire : `estLibre` (vrai si 0 conflit).
- Commit : « Ajout de la méthode estLibre ».

**B1.4 Script d'essai**
- Fichier : **créer** `tests/availability-test.php`.
- Faire : `Base::enMemoire()`, puis charger `seed.sql`. Tester les 4 cas du tableau, puis les cas du niveau 1 : Ylang 14 → 16, 13 → 15, 12 → 16 (occupés), 16 → 18 (libre), Vanille 2 → 4 mars (fermé), 27 février → 1er mars (libre), 8 → 10 mars (libre).
- Commit : « Ajout des essais de disponibilité ».

**B1.5 Notes**
- Fichier : `notes/draft-4190.md`.
- Faire : réponse à la **question 2**. Ajouter 1 ou 2 cas limites (exigence, cas, décision, comment vérifié).
- Commit : « Ajout de la réponse 2 et de cas limites ».

---

## 🔗 Assemblage 1 : niveau 1

**Quand** : A et B ont poussé toutes leurs tâches de l'étape 1.

1. Les deux font `git pull`.
2. **A écrit** :
   - **créer** `src/QuoteService.php` avec `controler(PDO $db, array $demande, string $jour): array`. Elle charge le bungalow, appelle `StayValidator::verifier`, puis `Availability::estLibre` **seulement si la demande est valide**.
   - **modifier** `public/index.php`, zone `/devis` : lire `demande()`, appeler `controler`, afficher les refus ou « demande acceptable » avec `page()`. Penser à `saisie`.
   - Commit : « Ajout de la route devis du niveau 1 ».
3. **B teste** les 15 jeux d'essai du niveau 1 sur la page (la date invalide avec `curl`) :
   ```
   curl -X POST localhost:8000/devis -d "id_bungalow=2&arrivee=2027-02-30&depart=2027-03-04&adultes=2&enfants=0&jour=2026-12-18"
   ```
   B envoie à A la liste des échecs. A corrige dans ses fichiers.
4. **Relecture croisée** : A relit `src/Availability.php`, B relit `src/StayValidator.php`. Chacun note une remarque dans **son** journal (tableau « Relectures croisées ») et le propriétaire corrige (hash de « suite donnée »).
5. **A pose l'étiquette** : `git tag niveau-1`, puis `git push --tags`. A la note dans son journal. B n'a rien à poser (une étiquette par niveau pour tout le binôme).

✅ **Contrôle** : 15 essais réussis, étiquette visible sur le dépôt en ligne.

---

## Étape 2 : Niveau 2 (en parallèle)

### Personne A : Saisons, week-end, séjour minimal (R5 à R7)

**A2.1 Saison d'une nuit (R5)**
- Fichier : **créer** `src/Seasons.php` (classe `Seasons`).
- Faire : `coefficientDeLaNuit`, `estHauteSaison`, `contientHauteSaison`.
- Indice : comparer `substr($nuit, 5)` (« MM-JJ ») avec des bornes comme `'07-15'`. Les périodes de fin d'année passent par `ou`, pas `et`.
- Essai : 1er mai (120), 14 juillet (120), 15 juillet (150), 15 décembre (150), 5 janvier (150), 6 janvier (100), 14 décembre (100).
- Commit : « Ajout des saisons ».

**A2.2 Séjour minimal (R7)**
- Fichier : `src/Seasons.php`.
- Faire : `sejourMinimal` (5 / 3 / 1, la règle la plus forte gagne), `verifierSejourMinimal`.
- Indice : « au moins une nuit » : tester **toutes** les nuits avec `Dates::nuits`.
- Essai : 24 → 27 décembre 2027 (refus, 5), 14 → 16 juillet 2027 (refus, 3), 20 → 23 décembre 2027 (accepté).
- Commit : « Ajout du séjour minimal ».

**A2.3 Prix d'une nuit (R6)**
- Fichier : **créer** `src/NightPrice.php` (classe `NightPrice`).
- Faire : `estWeekEnd` (vendredi et samedi), `prixDeLaNuit` avec `Money::arrondir`. Pas de `float`.
- Indice : jour de la semaine avec `Dates::lire($nuit)->format('N')` (5 = vendredi, 6 = samedi).
- Essai (Vanille 180 000) : jeudi 4 février 180 000, vendredi 5 février 216 000, vendredi 16 juillet 324 000.
- Commit : « Ajout du prix d'une nuit ».

**A2.4 Détail et sous-total**
- Fichier : `src/NightPrice.php`.
- Faire : `detail` (paires nuit / prix), `sousTotal`.
- Essai : Vanille 4 → 7 février 2027 : 612 000.
- Commit : « Ajout du détail nuit par nuit ».

**A2.5 Script d'essai**
- Fichier : **créer** `tests/pricing-test.php`.
- Faire : tester les sous-totaux A à H du tableau (Vanille, Baobab), les 3 séjours minimaux et les saisons.
- Commit : « Ajout des essais de tarification ».

**A2.6 Notes**
- Fichier : `notes/draft-3929.md`.
- Faire : réponse à la **question 4** (taxe de 28 000 Ar pour 14 nuits). Ajouter 1 ou 2 cas limites (exemple : 15 juillet, 1er janvier).
- Commit : « Ajout de la réponse 4 et de cas limites ».

### Personne B : Remises, taxe, acompte (R8 à R12)

**B2.1 Remise de longue durée (R8)**
- Fichier : **créer** `src/Discounts.php` (classe `Discounts`).
- Faire : `pourcentageLongueDuree` (0 / 10 / 15).
- Essai : 6, 7, 13, 14 nuits.
- Commit : « Ajout de la remise de longue durée ».

**B2.2 Remise de fidélité (R9)**
- Fichier : `src/Discounts.php`.
- Faire : `compterSejoursTermines` : une requête SQL sur `reservation`. Statut `CONFIRMEE`, départ ≤ date du jour, courriel comparé sans majuscules ni espaces.
- Faire : `pourcentageFidelite` (0 / 5 / 8). Si `$hauteSaison` est vrai : 0.
- Essai : `rakoto@exemple.mg` = 2 séjours terminés (5 %). `faly@exemple.mg` = 5 (8 %). Un courriel écrit « ` FALY@Exemple.mg `» est reconnu.
- Commit : « Ajout de la remise de fidélité ».

**B2.3 Choix de la remise (R10)**
- Fichier : `src/Discounts.php`.
- Faire : `choisirRemise`. Prendre la plus forte. Égalité : longue durée. Montant avec `Money::arrondir`. La haute saison arrive en booléen (pas d'appel à `Seasons`).
- Essai : 7 nuits + Faly : 10 % longue durée (pas 8 %). 5 nuits + Faly : 8 % fidélité.
- Commit : « Ajout du choix de la remise ».

**B2.4 Taxe de séjour (R11)**
- Fichier : **créer** `src/Fees.php` (classe `Fees`).
- Faire : `taxeDeSejour` : 2 000 Ar × adultes × min(nuits, 7).
- Essai : 3 nuits, 2 adultes : 12 000. 14 nuits, 2 adultes : 28 000. 5 nuits, 3 adultes : 30 000.
- Commit : « Ajout de la taxe de séjour ».

**B2.5 Acompte (R12)**
- Fichier : `src/Fees.php`.
- Faire : `acompte`. 30 % du net, arrondi au millier supérieur, au plus le net. Si l'arrivée est dans moins de 7 jours : net entier. Utiliser `Money::pourcentageAuMilleSuperieur` et `Dates::ecartJours`.
- Essai : net 612 000 : 184 000. Net 2 340 000 avec arrivée dans moins de 7 jours : 2 340 000.
- Commit : « Ajout de l'acompte ».

**B2.6 Script d'essai**
- Fichier : **créer** `tests/fees-test.php`.
- Faire : tester remises, taxe et acompte avec les valeurs **écrites en dur** du tableau (sous-total, nuits, courriel, saison). Lignes A à H, D2 comprise. Ne pas dépendre du code de A.
- Commit : « Ajout des essais de remises et de frais ».

**B2.7 Notes**
- Fichier : `notes/draft-4190.md`.
- Faire : réponse à la **question 3** (« non cumulable » et « non applicable »). Ajouter 1 ou 2 cas limites (exemple : 7 nuits avec Faly, égalité de pourcentage).
- Commit : « Ajout de la réponse 3 et de cas limites ».

---

## 🔗 Assemblage 2 : niveau 2

**Quand** : A et B ont poussé toutes leurs tâches de l'étape 2. L'assemblage 1 est terminé.

1. Les deux font `git pull`.
2. **B écrit** dans `src/QuoteService.php` (fichier de A : seul B le modifie à ce moment, A ne touche à rien) :
   - ajouter le contrôle `Seasons::verifierSejourMinimal` dans `controler`, **seulement si la demande est valide**. Le refus de séjour minimal et le refus d'indisponibilité peuvent s'afficher ensemble ;
   - **ajouter** `calculerDevis(PDO $db, array $demande, string $jour): array`. Ordre : nuits, prix de chaque nuit, sous-total, remise, net, taxe, total, acompte. Retourner la forme du devis (voir contrat).
3. **B modifie** `public/index.php`, zone `/devis` : afficher le devis (nuits, sous-total, remise avec type et pourcentage, net, taxe, total, acompte) dans `lignes`, le `detail`, et `reservable` à vrai.
4. Commit : « Ajout du calcul du devis du niveau 2 ».
5. **A teste** : les exemples A, B, C, D, D2, E, F, G, H et les 3 séjours minimaux sur la page. A envoie à B la liste des échecs. Le propriétaire corrige.
6. **Relecture croisée** : A relit `src/Discounts.php` et `src/Fees.php`. B relit `src/Seasons.php` et `src/NightPrice.php`. Remarque dans chaque journal, puis suite donnée.
7. **B pose l'étiquette** : `git tag niveau-2`, puis `git push --tags`. B la note dans son journal.

✅ **Contrôle** : tous les exemples A à H donnent les bons montants.

---

## Étape 3 : Niveau 3 (en parallèle)

### Personne A : Annulation (R13, R14)

**A3.1 Table de décision**
- Fichier : `notes/draft-3929.md`.
- Faire : une ligne par palier, pour les deux saisons (seuils normaux, seuils doublés).
- Commit : « Ajout de la table de décision de l'annulation ».

**A3.2 Pénalité (R13, R14)**
- Fichier : **créer** `src/Cancellation.php` (classe `Cancellation`).
- Faire : `palierPourcentage` (0 / 30 / 70 / 100). Seuils : 14, 7, 2 jours. En haute saison : 28, 14, 4.
- Faire : `calculer` : jours avant = `Dates::ecartJours($jour, $arrivee)`. Seule la **nuit d'arrivée** décide de la saison. Pénalité avec `Money::arrondir`. Remboursement = `max(0, versé − pénalité)`. Reste dû = `max(0, pénalité − versé)`.
- Essai : Rakoto 27 décembre (0), 3 janvier (136 800), 5 janvier (319 200).
- Commit : « Ajout du calcul de la pénalité d'annulation ».

**A3.3 Refus et annulation logique**
- Fichier : `src/Cancellation.php`.
- Faire : `verifier` : refus si réservation inconnue, déjà annulée, ou date d'annulation égale ou après le départ.
- Faire : `annuler` : `UPDATE` du statut en `ANNULEE`, avec pénalité, remboursement et `annulee_le`. Jamais de `DELETE`.
- Commit : « Ajout de l'annulation logique ».

**A3.4 Route d'annulation**
- Fichier : **modifier** `public/index.php`, zone `/annuler/@id` uniquement.
- Faire : appeler `Cancellation::annuler`, puis `page()` avec un `message` (type `ok` ou `erreur`) qui indique pénalité, remboursement et reste dû.
- Commit : « Ajout de la route d'annulation ».

**A3.5 Script d'essai**
- Fichier : **créer** `tests/cancellation-test.php`.
- Faire : sans attendre B, insérer directement en SQL une réservation Vanille 10 → 15 août 2027 (net 1 458 000, versé 438 000). Tester les 3 annulations de Rakoto et les 4 de la haute saison (13 juillet, 28 juillet, 6 août, 7 août 2027). Tester les refus (déjà annulée, séjour terminé).
- Commit : « Ajout des essais d'annulation ».

**A3.6 Notes**
- Fichier : `notes/draft-3929.md`.
- Faire : réponses aux **questions 5 et 6**. Ajouter 1 ou 2 cas limites (exemple : annulation à la date du départ, 14 juillet contre 15 juillet).
- Commit : « Ajout des réponses 5 et 6 et de cas limites ».

### Personne B : Réservation sûre (R9, R15)

**B3.1 Réservation protégée (R15)**
- Fichier : **créer** `src/Booking.php` (classe `Booking`).
- Faire : `reserver`. Démarrer avec `$db->exec('BEGIN IMMEDIATE')` (pas `beginTransaction`). Dans la transaction : `Availability::estLibre`, puis `INSERT` (statut `CONFIRMEE`, net, taxe, versé = acompte, `cree_le` = date du jour).
- Faire : `COMMIT` en cas de succès. `ROLLBACK` dans **tous** les autres cas, même en cas d'exception (`try` / `catch` / `finally`).
- Commit : « Ajout de la réservation protégée par transaction ».

**B3.2 Route de réservation**
- Fichier : **modifier** `public/index.php`, zone `/reserver` uniquement.
- Faire : refaire `QuoteService::controler` et `calculerDevis`, puis `Booking::reserver`. Afficher un `message` de confirmation ou d'erreur avec `page()`.
- Commit : « Ajout de la route de réservation ».

**B3.3 Preuve de concurrence**
- Fichier : **créer** `concurrence.php` (à la racine).
- Faire : copier le schéma dans un fichier SQLite temporaire, ouvrir **deux connexions** `PDO` sur ce fichier.
- Faire (a) : sans verrou, vérification puis insertion sur les deux connexions : la double réservation passe. Afficher le résultat.
- Faire (b) : connexion 1 fait `BEGIN IMMEDIATE`. Connexion 2 essaie la réservation protégée : elle est refusée tant que la première est en cours. Afficher le résultat.
- Commit : « Ajout du script de preuve de concurrence ».

**B3.4 Script d'essai**
- Fichier : **créer** `tests/booking-test.php`.
- Faire : réserver deux fois le même séjour (2e refusé). Annuler par un `UPDATE` direct, puis recréer : accepté. Provoquer une erreur dans la transaction (bungalow inexistant) et vérifier qu'une nouvelle transaction démarre ensuite sans blocage (preuve du `ROLLBACK`).
- Commit : « Ajout des essais de réservation ».

**B3.5 Notes**
- Fichier : `notes/draft-4190.md`.
- Faire : réponse à la **question 7** (séquence qui produit la double réservation, rôle de `BEGIN IMMEDIATE`). Ajouter 1 ou 2 cas limites (exemple : séjour annulé qui ne compte pas dans la fidélité).
- Commit : « Ajout de la réponse 7 et de cas limites ».

---

## 🔗 Assemblage 3 : niveau 3

**Quand** : A et B ont poussé toutes leurs tâches de l'étape 3. Les deux routes sont déjà dans leurs zones, donc pas de conflit.

1. Les deux font `git pull`, puis relancent `composer install` si besoin.
2. **Ensemble**, sur la page, avec une base neuve (supprimer `data/bungalows.sqlite`) :
   - créer la réservation Vanille 10 → 15 août 2027 via le formulaire (attendu : net 1 458 000, taxe 20 000, acompte 438 000, date du jour 2026-12-18) ;
   - l'annuler aux 4 dates (13 juillet, 28 juillet, 6 août, 7 août 2027), base neuve à chaque fois ;
   - annuler Rakoto aux 3 dates ;
   - réserver deux fois de suite le même séjour : le 2e est refusé ;
   - annuler, puis recréer le même séjour : accepté ;
   - vérifier que les séjours annulés ou futurs ne comptent pas pour la fidélité (R9).
3. Lancer `php concurrence.php` : (a) montre la double réservation, (b) montre le refus.
4. **Relecture croisée** : A relit `src/Booking.php` et `concurrence.php`. B relit `src/Cancellation.php`. Remarque dans chaque journal, puis suite donnée.
5. **A pose l'étiquette** : `git tag niveau-3`, puis `git push --tags`. A la note dans son journal.

✅ **Contrôle** : tous les essais d'annulation et de réservation passent, étiquette visible en ligne.

---

## Étape 7 : Bonus (facultatif, en parallèle)

**A7.1 Bonus A : prochaine arrivée libre**
- Fichier : **créer** `src/NextFree.php`. Méthode `prochaineArrivee(PDO $db, int $idBungalow, int $nbNuits, string $debut): ?string`.
- Faire : parcourir jusqu'à 365 jours avec `Availability::estLibre`. Retourner `null` si aucune date.
- Faire : afficher le résultat sur la page. A est seul à modifier `public/index.php` et `app/views/accueil.php` pendant le bonus.
- Commit : « Ajout de la prochaine arrivée libre ».

**B7.1 Bonus B : déclencheur SQL**
- Fichier : **créer** `bonus-declencheur.sql`.
- Faire : un `TRIGGER` `BEFORE INSERT` sur `reservation` qui refuse une réservation `CONFIRMEE` en chevauchement, avec le message `CHEVAUCHEMENT`. Ajouter en bas deux `INSERT` directs pour le montrer.
- Faire : réponse à la **question bonus** dans `notes/draft-4190.md`.
- Commit : « Ajout du déclencheur de chevauchement ».

---

## Étape 8 : Finalisation (ensemble)

### 8.1 NOTES.md : B écrit, A relit
- [ ] Les deux ont terminé leurs brouillons `notes/draft-<numéro>.md`.
- [ ] B **modifie** `NOTES.md` : noms du binôme, répartition (utiliser le plan général), architecture (une ligne par classe), au moins 5 cas limites (6 prévus), table de décision, réponses aux questions 1 à 7, un bogue instructif (le meilleur des deux brouillons).
- [ ] B supprime le dossier `notes/` (`git rm -r notes`).
- [ ] A relit `NOTES.md` et signale les erreurs. B corrige.
- [ ] Commit : « Complétion de NOTES.md ».

### 8.2 Captures d'écran : en parallèle
- [ ] A crée `screenshots/refusal.png` (un refus) et `screenshots/quote.png` (un devis).
- [ ] B crée `screenshots/booking.png` (une réservation) et `screenshots/cancellation.png` (une annulation).
- [ ] Commit chacun : « Ajout des captures d'écran ».

### 8.3 Journaux : chacun pour soi
- [ ] Journal de bord : toutes les tâches ont une ligne avec un hash vrai (visible dans l'historique en ligne). Tableaux « Relectures croisées » et « Étiquettes » remplis.
- [ ] Journal IA : une ligne par usage de l'IA qui a influencé le travail (si aucun, l'écrire en une phrase). Bilan personnel de 3 à 5 lignes (IA qui s'est trompée, chose comprise, règle expliquée sans l'IA). Cases de la déclaration cochées.
- [ ] Commit : « Complétion des journaux de <numéro> », puis `git push`.

### 8.4 Vérification finale
- [ ] `git push --tags` : les 3 étiquettes sont en ligne.
- [ ] Cloner le dépôt dans un dossier neuf, `composer install`, lancer le serveur, refaire un devis, une réservation et une annulation.
- [ ] Ouvrir le dépôt en navigation privée (public, sans connexion).
- [ ] Aucun mot de passe, aucune clé, aucune donnée réelle dans le dépôt.
- [ ] Chacun relit le code de l'autre et sait expliquer **tout** le code en séance.

### Contenu attendu du dépôt à la livraison
- [ ] `public/index.php` (3 routes) et `src/` complet
- [ ] `concurrence.php`
- [ ] `journal/journal-3929.md`, `journal/journal-4190.md`
- [ ] `journal/journal-ia-3929.md`, `journal/journal-ia-4190.md`
- [ ] `NOTES.md` complété
- [ ] `screenshots/` : devis, refus, réservation, annulation
- [ ] Bonus si fait : `src/NextFree.php`, `bonus-declencheur.sql`
