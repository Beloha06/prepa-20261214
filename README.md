# Coopérative de livraison à moto — TP Préparation Examen (Décembre 2026)

Application web de gestion d'une coopérative de livraison à moto à Antananarivo.

- **Technique** : PHP 8 + framework Flight MVC + MySQL
- **Sujet** : voir `TP S3 Prepa Examen dec 2026 - Livraison moto.pdf`
- **Avancement** : voir `TODO.md` (une case cochée = un commit)
- **Schéma de la base** : voir `docs/schema.md`

## Prérequis

- PHP ≥ 8.0 avec l'extension `pdo_mysql`
- MySQL 8 ou MariaDB ≥ 10.3
- Le framework Flight est déjà fourni dans `lib/` : aucune installation
  Composer n'est nécessaire.

## Installation

1. Créer la base et charger le schéma puis le jeu de données :

   ```bash
   mysql -u root -p < database/create_tables.sql
   mysql -u root -p < database/insert_data.sql
   ```

2. Renseigner la connexion dans `config/db.php` (valeurs par défaut :
   `localhost`, base `livraison_moto`, utilisateur `root`, mot de passe vide —
   configuration XAMPP standard). Chaque paramètre peut aussi être surchargé
   par variable d'environnement : `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`,
   `DB_PASS`.

3. Lancer le serveur de développement depuis la racine du projet :

   ```bash
   php -S 127.0.0.1:8099 -t public public/index.php
   ```

4. Ouvrir <http://127.0.0.1:8099/>.

### Identifiants de test

| Champ | Valeur |
|---|---|
| Base de données | `livraison_moto` |
| Utilisateur MySQL | `root` |
| Mot de passe MySQL | vide (XAMPP) — sinon celui de votre serveur |
| Hôte / port | `localhost` / 3306 (défaut) |
| Comptes applicatifs | l'application n'a pas d'authentification (usage interne au TP) |

Jeu de données : 5 motos, 5 livreurs, 2 dépôts, 5 zones, 38 tournées sur
novembre et décembre 2026, 3 pannes (dont une du 20/11 au 05/12, à cheval sur
deux mois).

## Routes

Toutes les routes sont déclarées dans `public/index.php`.

| Méthode | Chemin | Page | Tâche du sujet |
|---|---|---|---|
| GET | `/` | Accueil (sommaire) | — |
| GET | `/tournee/nouvelle` | Formulaire de saisie d'une tournée | 3 |
| POST | `/tournee` | Enregistre une tournée (avec contrôles) | 3 |
| GET | `/journal` | Liste par jour des motos / livreurs : km, recette, carburant | 4.1 a b c |
| GET | `/benefice/moto` | Total du bénéfice par moto | 4.2 |
| GET | `/benefice/jour` | Total du bénéfice par jour | 4.3 |
| GET | `/rentables` | Tournées les plus rentables par jour | 4.4 |
| GET | `/pannes` | Saisie d'une panne + historique | 5 |
| POST | `/panne` | Enregistre une période de panne (chevauchements refusés) | 5 |
| GET | `/pannes/disponibles?date=AAAA-MM-JJ` | Motos disponibles à une date donnée | 5.1 |
| GET | `/pannes/taux` | Taux de pannes par mois et par moto (base 25 jours) | 5.2 |
| GET | `/salaires?date=AAAA-MM-JJ` | Salaire journalier de chaque livreur | 6.1 |
| GET | `/parametres` | Pourcentages et versements minimums (historisés) | 6 |
| POST | `/parametres/taux` | Enregistre de nouveaux pourcentages datés | 6 |
| POST | `/parametres/minimum` | Enregistre un versement minimum daté | 6 |

## Requêtes SQL

`database/requetes.sql` contient les requêtes du sujet, numérotées comme dans
l'énoncé (4.1 → 4.4, 5.1 → 5.2, 6.1) avec les commentaires de vérification.
Exécution :

```bash
mysql -u root -p livraison_moto < database/requetes.sql
```

## Tests

`tests/testes.php` vérifie le jeu de données, les quatre requêtes de la
partie 4, la disponibilité et les taux de pannes, les salaires, tous les
contrôles de saisie, l'historisation des pourcentages, puis (si `TEST_URL`
est défini) les 11 pages HTTP.

```bash
php tests/testes.php                                            # requêtes SQL
TEST_URL=http://127.0.0.1:8099 php tests/testes.php             # + pages HTTP
```

Bilan attendu : `50 vérification(s), 0 échec(s).`

## Organisation

| Chemin | Rôle |
|---|---|
| `public/index.php` | Point d'entrée : routes Flight |
| `app/controllers.php` | Contrôleurs (une fonction par page) |
| `app/models.php` | Modèle (toutes les requêtes SQL) |
| `app/views/` | Vues (HTML) |
| `config/` | Configuration (connexion à la base) |
| `database/` | Scripts SQL : `create_tables.sql`, `insert_data.sql`, `requetes.sql` |
| `docs/` | Schéma de la base (MCD/MLD), documents |
| `lib/` | Framework Flight (fourni) |
| `tests/` | Tests de bout en bout |

## Répartition du travail

| Partie | Responsable |
|---|---|
| 0. Préparation | Kiady |
| 1. Conception de la base, 2. Jeu de données | Kiady |
| 3. Saisie des tournées, 4. Requêtes, 5. Pannes | Dera |
| 6. Salaire, 7. Application web | Kiady |
| 8. Finalisation (tests, README, dépôt) | Dera |

Détail case par case : `TODO.md`.
