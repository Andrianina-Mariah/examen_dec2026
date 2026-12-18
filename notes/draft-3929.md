# Brouillon de notes — ETU3929

## Niveau 1 — disponibilité

### Question 1 : condition de chevauchement

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non |
| 10 → 14 janvier | 13 → 15 janvier | Oui |
| 10 → 20 janvier | 12 → 13 janvier | Oui |
| 10 → 12 janvier | 10 → 12 janvier | Oui |

Deux périodes semi-ouvertes `[arrivee, depart[` se chevauchent si et seulement si :

```text
arrivee1 < depart2 ET arrivee2 < depart1
```

Les comparaisons sont strictes : un départ le 14 et une arrivée le 14 ne partagent aucune nuit.

### Question 2 : arrivée le jour d’un départ

Le jour du départ n’est pas une nuit occupée. Une chambre libérée le matin peut donc être nettoyée puis attribuée à un nouveau client qui arrive le même jour. Par exemple, le client A quitte le bungalow Vanille le 1er mars et le client B peut y arriver le 1er mars après le départ de A.

### Cas limites

| Exigence | Cas | Décision | Vérification |
|---|---|---|---|
| R2 | Arrivée le jour du départ précédent | Autoriser | Vanille `27/02→01/03` et Ylang `16/01→18/01` |
| R2 | Réservation `ANNULEE` | Ne pas compter | Test avec une réservation annulée du `01/04→03/04` |
| R2 | Modification de la réservation elle-même | Ignorer son identifiant | Test de `$ignorerId` sur Ylang `10/01→14/01` |
