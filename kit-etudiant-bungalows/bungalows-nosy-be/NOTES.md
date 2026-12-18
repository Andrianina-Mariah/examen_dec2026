# Notes du binôme

**Binôme :** Mariah RAVELOMANANA (A) et Mirantsoa ANDRIANAIVOSON (B)
**Groupe / classe : P18 B**

## Répartition du travail

| Niveau | Personne A | Personne B                |
| ------ | ---------- | ------------------------- |
| 1      | R1, R3, R4 | R2                        |
| 2      | R5, R6     | R7, R8, R9, R10, R11, R12 |
| 3      | R14, R15   | R13                       |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

```
src/Availability.php       recherche en base les réservations et fermetures qui chevauchent un séjour
src/Base.php               ouvre la connexion SQLite et initialise la base avec les données de démonstration
src/Cancellation.php       valide une annulation, calcule la pénalité et met à jour la réservation
src/Dates.php              valide et manipule les dates; calcule les écarts et liste les nuits d'un séjour
src/Discounts.php          calcule les remises de durée et de fidélité, puis choisit la plus avantageuse
src/Fees.php               calcule la taxe de séjour et l'acompte
src/Money.php              effectue les calculs monétaires entiers et les arrondis
src/Quote.php              valide une demande et calcule le devis complet sans modifier la base
src/Reservation.php        revalide la demande et enregistre la réservation dans une transaction SQLite
src/Seasons.php            détermine la saison de chaque nuit, le prix nuit par nuit et la durée minimale
src/ValidationDates.php    valide les dates du séjour et la date du jour simulée
src/ValidationSejour.php   contrôle la durée maximale, le nombre d'adultes et la capacité
```

## Cas limites repérés (au moins 5)

| N° | Exigence                         | Cas limite                                                  | Décision prise                                                                                                | Comment vérifié                                  |
| --- | -------------------------------- | ----------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------- |
| 1   | R1 — Dates valides              | Arrivée le 30 février                                     | Refus : la date doit être une vraie date au format AAAA-MM-JJ                                                 | Essai 5 avec `curl` dans `commande_essaie.txt` |
| 2   | R2 — Chevauchement              | Une arrivée le jour du départ du séjour précédent      | Accepté : le jour du départ n’est pas une nuit réservée                                                   | Essai 12 : Ylang, du 16 au 18 janvier              |
| 3   | R2 — Fermeture                  | Le séjour finit le jour où une fermeture commence         | Accepté : la première nuit de fermeture est exclue du séjour                                                | Essai 14 : Vanille, du 27 février au 1er mars     |
| 4   | R3 — Capacité                  | 2 adultes et 5 enfants dans un bungalow de 4 places         | Refus : les 5 enfants comptent pour 3 places, soit 5 places nécessaires au total                              | Essai 3 : Vanille, 2 adultes et 5 enfants          |
| 5   | R4 — Durée maximale            | Séjour de 31 nuits                                         | Refus : un séjour ne peut pas dépasser 30 nuits                                                              | Essai 7 : Vanille, du 10 février au 13 mars       |
| 6   | R15 — Rollback après exception | Une erreur SQL survient pendant l’insertion                | La transaction est annulée, aucune réservation partielle ne reste et une nouvelle transaction peut démarrer | `php essais-reservation.php`                     |
| 7   | R15 — Concurrence               | Deux connexions vérifient le même séjour avant insertion | Sans verrou, les deux insertions passent; avec `BEGIN IMMEDIATE`, la seconde est refusée                    | `php concurrence.php`                            |

## Table de décision de l'annulation

| Jours avant l'arrivée                             | Hors haute saison | Haute saison |
| -------------------------------------------------- | ----------------- | ------------ |
| 14 jours ou plus / 28 jours ou plus                | 0 %               | 0 %          |
| 7 à 13 jours / 14 à 27 jours                     | 30 %              | 30 %         |
| 2 à 6 jours / 4 à 13 jours                       | 70 %              | 70 %         |
| 0 à 1 jour / 0 à 3 jours, ou arrivée dépassée | 100 %             | 100 %        |

## Réponses aux questions

1. Pour deux période Pour deux périodes `[arrivée1, départ1[` et `[arrivée2, départ2[`, il y a chevauchement si : `arrivée1 < départ2` et `arrivée2 < départ1`. Les deux conditions doivent être vraies. Ainsi, une arrivée le jour du départ d'un autre séjour n'est pas un chevauchement.
2. Il faut accepter une arrivée le jour où un autre client part, car le bungalow peut être nettoyé et préparé après son départ, puis accueillir le client suivant le même jour. Le jour du départ n'est pas une nuit réservée.
3. À nombre de jours égal, la haute saison est plus sévère car les seuils sont doublés : une annulation 13 jours avant l'arrivée vaut 30 % hors haute saison, mais 70 % en haute saison.
4. Supprimer une réservation ferait perdre l'historique du client, la somme versée, la pénalité et la date d'annulation. L'annulation doit donc être logique avec le statut `ANNULEE`.

### Question bonus — Déclencheur et transaction

Non, le déclencheur ne rend pas `BEGIN IMMEDIATE` inutile. Le déclencheur protège la base au moment de l'insertion, y compris lorsqu'un `INSERT` vient d'un autre programme. `BEGIN IMMEDIATE` protège le parcours de réservation de l'application : il prend le verrou d'écriture avant le contrôle de disponibilité, puis garde ensemble ce contrôle et l'insertion dans la transaction. Le déclencheur vérifie seulement le chevauchement entre réservations confirmées; il ne remplace pas les autres contrôles du séjour, comme les fermetures ou la capacité. Les deux protections ont donc des rôles complémentaires.

La démonstration avec deux `INSERT` SQL directs est dans `essai-bonus-declencheur.php` et s'exécute avec `php essai-bonus-declencheur.php` depuis le dossier du projet. Le premier INSERT est accepté; le second, qui chevauche le premier, est refusé avec `CHEVAUCHEMENT`.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

- **Symptôme :** Les nuits du 20 décembre et du 3 janvier étaient classées en basse saison.
- **Cause :** La condition exigeait que la date soit à la fois après le 15 décembre et avant le 5 janvier, ce qui ne marche pas quand la période traverse le changement d’année.
- **Correction :** J’ai séparé les deux parties de la période avec `||` : du 15 au 31 décembre ou du 1er au 5 janvier.
- **Vérification :** J'ai vérifié que le 15 décembre et le 5 janvier sont en haute saison, et que le 14 décembre et le 6 janvier sont en basse saison.
- **Leçon :** Pour une période qui traverse le Nouvel An, il faut traiter séparément les dates de décembre et celles de janvier
