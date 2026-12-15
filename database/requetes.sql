-- ============================================================
-- Coopérative de livraison à moto — requetes.sql (MySQL)
-- Requêtes du sujet, numérotées comme dans l'énoncé.
-- Exécution : mysql -u root livraison_moto < database/requetes.sql
-- Parties : 4 bénéfices/rentabilité · 5 pannes
-- ============================================================

USE livraison_moto;

-- ============================================================
-- PARTIE 4 — Bénéfices et rentabilité
-- Bénéfice d'une tournée = recette − carburant
-- ============================================================

-- ------------------------------------------------------------
-- 1. Liste par jour des motos et du livreur correspondant
--    a. kilomètres effectués   (aller + retour, connu à l'avance)
--    b. montant recette
--    c. montant carburant
--    Une ligne par (jour, moto, livreur) : les tournées de la
--    journée sont cumulées.
-- ------------------------------------------------------------

SELECT DATE(t.debut)           AS jour,
       m.immatriculation       AS moto,
       l.nom                   AS livreur,
       SUM(tr.distance_km)     AS km_effectues,      -- 1.a
       SUM(t.recette)          AS montant_recette,   -- 1.b
       SUM(t.carburant)        AS montant_carburant  -- 1.c
FROM tournee t
JOIN moto    m ON m.id    = t.moto_id
JOIN livreur l ON l.id    = t.livreur_id
JOIN trajet  tr ON tr.id  = t.trajet_id
GROUP BY DATE(t.debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY jour, moto;

-- Variante détaillée : une ligne par tournée (avec l'heure).

SELECT DATE(t.debut)           AS jour,
       TIME(t.debut)           AS heure_debut,
       m.immatriculation       AS moto,
       l.nom                   AS livreur,
       tr.distance_km          AS km_effectues,
       t.recette               AS montant_recette,
       t.carburant             AS montant_carburant
FROM tournee t
JOIN moto    m ON m.id   = t.moto_id
JOIN livreur l ON l.id   = t.livreur_id
JOIN trajet  tr ON tr.id = t.trajet_id
ORDER BY jour, heure_debut;

-- ------------------------------------------------------------
-- 2. Total du montant bénéfice par moto (bénéfice = recette − carburant)
-- ------------------------------------------------------------

SELECT m.immatriculation,
       m.modele,
       SUM(t.recette - t.carburant) AS total_benefice,
       COUNT(*)                     AS nb_tournees
FROM tournee t
JOIN moto m ON m.id = t.moto_id
GROUP BY m.id, m.immatriculation, m.modele
ORDER BY total_benefice DESC;

-- ------------------------------------------------------------
-- 3. Total du montant bénéfice par jour
-- ------------------------------------------------------------

SELECT DATE(debut)              AS jour,
       SUM(recette - carburant) AS total_benefice,
       COUNT(*)                 AS nb_tournees
FROM tournee
GROUP BY DATE(debut)
ORDER BY jour;

-- ------------------------------------------------------------
-- 4. Tournées les plus rentables par jour
--    (bénéfice maximal de la journée ; en cas d'égalité, toutes
--     les tournées arrivant en tête sont affichées)
--    Requête sans fonction fenêtrée : compatible MySQL 5.7 et
--    MariaDB 10.x.
-- ------------------------------------------------------------

SELECT DATE(t.debut)              AS jour,
       m.immatriculation          AS moto,
       l.nom                      AS livreur,
       TIME(t.debut)              AS heure_debut,
       (t.recette - t.carburant)  AS benefice
FROM tournee t
JOIN moto    m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN (
        SELECT DATE(debut)              AS jour,
               MAX(recette - carburant) AS benefice_max
        FROM tournee
        GROUP BY DATE(debut)
) x ON x.jour = DATE(t.debut)
WHERE (t.recette - t.carburant) = x.benefice_max
ORDER BY jour, heure_debut;

-- ============================================================
-- PARTIE 5 — Pannes et disponibilité
-- ============================================================

-- ------------------------------------------------------------
-- 1. Motos disponibles à une date donnée (non en panne ce jour-là)
--    Date à remplacer par celle choisie, ex : '2026-11-25'.
--    Une panne « en cours » (date_fin NULL) est prise en compte.
-- ------------------------------------------------------------

SELECT m.id,
       m.immatriculation,
       m.modele
FROM moto m
WHERE NOT EXISTS (
        SELECT 1
        FROM panne p
        WHERE p.moto_id = m.id
          AND p.date_debut <= '2026-11-25'
          AND (p.date_fin IS NULL OR p.date_fin >= '2026-11-25')
)
ORDER BY m.immatriculation;

-- Variante : la même date saisie dans une variable.
-- SET @date_demandee = '2026-12-12';

-- ------------------------------------------------------------
-- 2. Taux de pannes par mois et par moto, en pourcentage
--    Base : 25 jours de travail par mois.
--    taux = jours de panne dans le mois / 25 × 100
--    Le mois est celui des tournées de la coopérative (nov. et déc.
--    2026 dans le jeu de données de test).
--    Cas de test : moto 3 en panne du 20/11 au 05/12 → elle
--    apparaît à la fois sur novembre (11 jours) et décembre (5 jours).
-- ------------------------------------------------------------

SELECT m.immatriculation                                     AS moto,
       mois.mois                                             AS mois,
       COALESCE(SUM(
           GREATEST(0,
               DATEDIFF(
                   LEAST(COALESCE(p.date_fin, '2099-12-31'), LAST_DAY(mois.mois)),
                   GREATEST(p.date_debut, mois.mois)
               ) + 1
           )
       ), 0)                                                 AS jours_panne,
       ROUND(100 * COALESCE(SUM(
           GREATEST(0,
               DATEDIFF(
                   LEAST(COALESCE(p.date_fin, '2099-12-31'), LAST_DAY(mois.mois)),
                   GREATEST(p.date_debut, mois.mois)
               ) + 1
           )
       ), 0) / 25, 1)                                        AS taux_pourcentage
FROM moto m
CROSS JOIN (
        SELECT DISTINCT DATE_FORMAT(debut, '%Y-%m-01') AS mois
        FROM tournee
) mois
LEFT JOIN panne p
       ON p.moto_id = m.id
      AND p.date_debut <= LAST_DAY(mois.mois)
      AND (p.date_fin IS NULL OR p.date_fin >= mois.mois)
GROUP BY m.id, m.immatriculation, mois.mois
ORDER BY mois, moto;

-- Vérification à la main (moto 3, panne du 20/11 au 05/12) :
--   novembre : du 20 au 30 inclus = 11 jours → 11 / 25 = 44 %
--   décembre : du 01 au 05 inclus =  5 jours →  5 / 25 = 20 %

