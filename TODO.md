# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom | Nomenjanahary Kiady Eddy |
| Étudiant 1 : numéro étudiant | ETU004936 |
| Étudiant 1 : user Git | Beloha06 |
| Étudiant 2 : nom, prénom | Tsimahafotsy Dera Andriantsiresy |
| Étudiant 2 : numéro étudiant | ETU004770 |
| Étudiant 2 : user Git | FrozDee |
| SGBD choisi (MySQL ou PostgreSQL) | MySQL |
| Lien du dépôt Git | repo local `ExamS3-1` (remote à ajouter) |
| Date de dernière mise à jour | 14/12/2026 |
## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | 3 / 6 |
| 1. Conception de la base | 8 / 8 |
| 2. Jeu de données de test | 6 / 6 |
| 3. Saisie des tournées | 5 / 5 |
| 4. Requêtes : bénéfices et rentabilité | / 6 |
| 5. Pannes et disponibilité | / 5 |
| 6. Salaire des livreurs | / 7 |
| 7. Application web (Flight MVC) | / 7 |
| 8. Finalisation | / 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Dépôt Git créé et partagé avec l'enseignant | | En cours | repo local créé, remote à ajouter |
| [ ] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | | À faire | |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | Kiady | Fait | dossiers créés à la racine |
| [ ] | Connexion à la base configurée et testée | | À faire | `config/db.php` écrit, non testé (pas de MySQL ici) |
| [x] | Répartition des tâches entre les deux membres du binôme | | Fait | 1-2 Kiady · 3-4-5 Dera · 6-7 Kiady · 8 Dera |
| [x] | Lecture complète du sujet et liste des questions au besoin | | Fait | sujet PDF lu en entier |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | Kiady | Fait | `docs/schema.md` §1 |
| [x] | Modèle conceptuel de données (MCD) dessiné | Kiady | Fait | `docs/schema.md` §2 (mermaid) |
| [x] | Modèle logique de données (MLD) rédigé | Kiady | Fait | `docs/schema.md` §3 |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison | Kiady | Fait | `database/create_tables.sql` |
| [x] | Distance en km définie par couple (dépôt de départ, zone de livraison) | Kiady | Fait | table `trajet`, UNIQUE(depot_id, zone_id) |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | Kiady | Fait | table `tournee` + CHECK fin > début |
| [x] | Table des pannes de moto (date de début, date de fin) | Kiady | Fait | table `panne`, date_fin NULL = en cours |
| [x] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) | Kiady | Fait | `parametre_salaire` + `versement_minimum` par date d'effet |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé | Dera | Fait | `database/insert_data.sql` (38 tournées) |
| [x] | Au moins 4 motos et 4 livreurs | Dera | Fait | 5 motos, 5 livreurs |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances | Dera | Fait | 2 dépôts, 5 zones, 10 trajets |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | Dera | Fait | nov. + déc. 2026, 2 à 3 par jour |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | Dera | Fait | livreur 1 : moto 1 le 02/11, moto 2 le 03/11 |
| [x] | Pannes insérées, dont une qui chevauche deux mois | Dera | Fait | moto 3 : 20/11 → 05/12 |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début | Dera | Fait | champ `datetime-local`, `app/views/tournee_form.php` |
| [x] | Formulaire de saisie : date et heure de fin | Dera | Fait | champ `datetime-local` |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) | Dera | Fait | champ `number`, entier ≥ 0 |
| [x] | Formulaire de saisie : montant du carburant | Dera | Fait | champ `number`, entier ≥ 0 |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | Dera | Fait | `controlerTournee()` dans `app/models.php` |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | 1. Liste par jour des motos et du livreur correspondant | | À faire | |
| [ ] | 1.a Colonne « kilomètres effectués » | | À faire | |
| [ ] | 1.b Colonne « montant recette » | | À faire | |
| [ ] | 1.c Colonne « montant carburant » | | À faire | |
| [ ] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | | À faire | |
| [ ] | 3. Total du montant bénéfice par jour | | À faire | |
| [ ] | 4. Tournées les plus rentables par jour | | À faire | |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Saisie d'une période de panne pour une moto | | À faire | |
| [ ] | 1. Motos disponibles à une date donnée (non en panne à cette date) | | À faire | |
| [ ] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) | | À faire | |
| [ ] | Cas testé : panne à cheval sur deux mois | | À faire | |
| [ ] | Résultats vérifiés à la main sur un exemple | | À faire | |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Saisie du versement minimum par moto | | À faire | |
| [ ] | Versement du jour = total des recettes de la moto pour la journée | | À faire | |
| [ ] | Règle : 25 % du versement si versement ≥ minimum | | À faire | |
| [ ] | Règle : 8 % du versement si versement < minimum | | À faire | |
| [ ] | Pourcentages (25 % et 8 %) modifiables depuis l'application | | À faire | |
| [ ] | Affichage du salaire journalier de chaque livreur | | À faire | |
| [ ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | | À faire | |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Routes définies et documentées | | À faire | |
| [ ] | Page liste journalière motos / livreurs (requête 1) | | À faire | |
| [ ] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | | À faire | |
| [ ] | Page des tournées les plus rentables par jour (requête 4) | | À faire | |
| [ ] | Pages pannes : saisie, motos disponibles, taux de pannes | | À faire | |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | | À faire | |
| [ ] | Navigation entre les pages (menu) | | À faire | |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Application testée de bout en bout avec le jeu de données | | À faire | |
| [ ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | | À faire | |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail | | À faire | |
| [ ] | Dernier commit poussé avant l'heure limite | | À faire | |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | | À faire | |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| 14/12/2026 | Repo Git initialisé, `TODO.md`, arborescence MVC, README, sujet lu | Identifiants du binôme pas encore fournis | Installer Flight MVC et afficher la page d'accueil |
| 14/12/2026 | Partie 1 : règles de gestion, MCD/MLD, `create_tables.sql`, `config/db.php` | Pas de MySQL local pour tester le script | Jeu de données de test (`insert_data.sql`) |
| 14/12/2026 | Partie 2 : `insert_data.sql` — 5 motos, 5 livreurs, 2 dépôts, 5 zones, 38 tournées, 3 pannes | Vérification manuelle des chevauchements livreur/moto | Formulaire de saisie des tournées (partie 3) |
| 14/12/2026 | Partie 3 : formulaire de saisie des tournées, routes, contrôles `controlerTournee()` | Pas de MySQL local : test à faire avec le jeu de données | Requêtes 1 à 4 (partie 4) |
| | | | |


