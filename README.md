# Coopérative de livraison à moto — TP Préparation Examen (Décembre 2026)

Application web de gestion d'une coopérative de livraison à moto à Antananarivo.

- **Technique** : PHP 8 + framework Flight MVC + MySQL
- **Sujet** : voir `TP S3 Prepa Examen dec 2026 - Livraison moto.pdf`
- **Avancement** : voir `TODO.md` (une case cochée = un commit)

## Installation

À compléter (étape 12).

## Organisation

| Chemin | Rôle |
|---|---|
| `public/index.php` | Point d'entrée : routes Flight |
| `app/controllers.php` | Contrôleurs (une fonction par page) |
| `app/models.php` | Modèle (toutes les requêtes SQL) |
| `app/views/` | Vues (HTML) |
| `config/` | Configuration (connexion à la base) |
| `database/` | Scripts SQL : `create_tables.sql`, `insert_data.sql`, `requetes.sql` |
| `docs/` | Schéma de la base, documents |
| `tests/` | Tests |
