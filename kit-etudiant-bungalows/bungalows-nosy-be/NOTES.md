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

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
| --- | -------- | ---------- | --------------- | ----------------- |
| 1   |          |            |                 |                   |
| 2   |          |            |                 |                   |
| 3   |          |            |                 |                   |
| 4   |          |            |                 |                   |
| 5   |          |            |                 |                   |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
| ---------------------- | ----------------- | ------------ |
| 14 jours ou plus / 28 jours ou plus | 0 % | 0 % |
| 7 à 13 jours / 14 à 27 jours | 30 % | 30 % |
| 2 à 6 jours / 4 à 13 jours | 70 % | 70 % |
| 0 à 1 jour / 0 à 3 jours, ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. Pour deux période Pour deux périodes `[arrivée1, départ1[` et `[arrivée2, départ2[`, il y a chevauchement si : `arrivée1 < départ2` et `arrivée2 < départ1`. Les deux conditions doivent être vraies. Ainsi, une arrivée le jour du départ d'un autre séjour n'est pas un chevauchement.
2. Il faut accepter une arrivée le jour où un autre client part, car le bungalow peut être nettoyé et préparé après son départ, puis accueillir le client suivant le même jour. Le jour du départ n'est pas une nuit réservée.
5. À nombre de jours égal, la haute saison est plus sévère car les seuils sont doublés : une annulation 13 jours avant l'arrivée vaut 30 % hors haute saison, mais 70 % en haute saison.
6. Supprimer une réservation ferait perdre l'historique du client, la somme versée, la pénalité et la date d'annulation. L'annulation doit donc être logique avec le statut `ANNULEE`.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
