# Schéma de la base de données — Coopérative de livraison à moto

## 1. Règles de gestion

1. Un livreur peut changer de moto d'un jour à l'autre, mais **jamais en cours de tournée**
   (ni dans la même journée : sur une journée, un livreur = une moto et inversement).
2. Une tournée va d'un **dépôt** vers une **zone de livraison** (ALLER) puis **RETOUR**
   au dépôt : la distance connue à l'avance est l'aller + retour.
3. On saisit par tournée : date/heure de début, date/heure de fin, recette, carburant.
4. Bénéfice d'une tournée = recette − carburant.
5. Une moto peut être en panne sur une période (date de début, date de fin = NULL si en cours).
6. Le **versement** d'un livreur = total des recettes de sa moto pour la journée.
   Salaire = 25 % du versement si versement ≥ versement minimum de la moto,
   sinon 8 %. Les pourcentages et les minimums sont **historisés** (date d'effet)
   : modifier un pourcentage ne change jamais les salaires déjà calculés.
7. Taux de pannes = jours de panne dans le mois / 25 jours de travail, en pourcentage.

## 2. MCD (Modèle Conceptuel de Données)

```mermaid
erDiagram
    MOTO ||--o{ TOURNEE : "est utilisée dans"
    LIVREUR ||--o{ TOURNEE : "effectue"
    TRAJET ||--o{ TOURNEE : "correspond à"
    DEPOT ||--|| TRAJET : "départ"
    ZONE ||--|| TRAJET : "livraison"
    MOTO ||--o{ PANNE : "peut tomber en"
    MOTO ||--o{ VERSEMENT_MINIMUM : "a un"
    MOTO {
        int id PK
        string immatriculation
        string modele
    }
    LIVREUR {
        int id PK
        string nom
    }
    DEPOT {
        int id PK
        string nom
    }
    ZONE {
        int id PK
        string nom
    }
    TRAJET {
        int id PK
        int depot_id FK
        int zone_id FK
        float distance_km
    }
    TOURNEE {
        int id PK
        int moto_id FK
        int livreur_id FK
        int trajet_id FK
        datetime debut
        datetime fin
        int recette
        int carburant
    }
    PANNE {
        int id PK
        int moto_id FK
        date date_debut
        date date_fin
        string motif
    }
    PARAMETRE_SALAIRE {
        date date_effet PK
        float taux_atteint
        float taux_non_atteint
    }
    VERSEMENT_MINIMUM {
        int moto_id FK
        date date_effet
        int montant
    }
```

## 3. MLD (Modèle Logique de Données)

```
moto              (id, immatriculation, modele)
livreur           (id, nom)
depot             (id, nom)
zone              (id, nom)
trajet            (id, #depot_id, #zone_id, distance_km)     UNIQUE(depot_id, zone_id)
tournee           (id, #moto_id, #livreur_id, #trajet_id, debut, fin, recette, carburant)
panne             (id, #moto_id, date_debut, date_fin, motif)
parametre_salaire (date_effet, taux_atteint, taux_non_atteint)
versement_minimum (#moto_id, date_effet, montant)
```

- `#` = clé étrangère. Script correspondant : `database/create_tables.sql`.
- Les contrôles de saisie (fin > début, pas de changement de moto dans la journée,
  moto non en panne) sont faits en PHP dans `app/models.php` — plus simple à expliquer
  que des déclencheurs SQL.
