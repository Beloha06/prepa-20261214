-- ============================================================
-- Coopérative de livraison à moto — insert_data.sql (MySQL)
-- Jeu de données de test — exécuter APRÈS create_tables.sql :
--   mysql -u root < database/create_tables.sql
--   mysql -u root < database/insert_data.sql
-- 5 motos, 5 livreurs, 2 dépôts, 5 zones, 10 trajets,
-- 38 tournées sur novembre + décembre 2026, 3 pannes
-- dont une chevauche deux mois (20/11 → 05/12).
-- ============================================================

USE livraison_moto;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE tournee;
TRUNCATE TABLE panne;
TRUNCATE TABLE versement_minimum;
TRUNCATE TABLE parametre_salaire;
TRUNCATE TABLE trajet;
TRUNCATE TABLE zone;
TRUNCATE TABLE depot;
TRUNCATE TABLE livreur;
TRUNCATE TABLE moto;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- Motos (5 ≥ 4) ----------

INSERT INTO moto (id, immatriculation, modele) VALUES
(1, 'MOTO-001', 'Honda CG 125'),
(2, 'MOTO-002', 'Yamaha Crypton 110'),
(3, 'MOTO-003', 'Suzuki Address 110'),
(4, 'MOTO-004', 'TVS HLX 125'),
(5, 'MOTO-005', 'Bajaj Boxer 100');

-- ---------- Livreurs (5 ≥ 4) ----------

INSERT INTO livreur (id, nom) VALUES
(1, 'Rakoto Hery'),
(2, 'Ranaivo Mialy'),
(3, 'Andry Fetra'),
(4, 'Nirina Voahangy'),
(5, 'Tiana Sarobidy');

-- ---------- Dépôts (2 ≥ 2) ----------

INSERT INTO depot (id, nom) VALUES
(1, 'Analakely'),
(2, 'Ivandry');

-- ---------- Zones de livraison (5 ≥ 4) ----------

INSERT INTO zone (id, nom) VALUES
(1, 'Analakely'),
(2, 'Ivandry'),
(3, 'Andraharo'),
(4, 'Ankorondrano'),
(5, '67 Ha');

-- ---------- Distances aller + retour par couple (dépôt, zone) ----------

INSERT INTO trajet (id, depot_id, zone_id, distance_km) VALUES
(1,  1, 1,  4.0),
(2,  1, 2, 14.0),
(3,  1, 3, 10.0),
(4,  1, 4,  8.0),
(5,  1, 5,  6.0),
(6,  2, 1, 14.0),
(7,  2, 2,  6.0),
(8,  2, 3, 12.0),
(9,  2, 4, 10.0),
(10, 2, 5, 12.0);

-- ---------- Pannes ----------
-- moto 3 : panne des 20/11 au 05/12 → chevauche novembre et décembre
-- (cas testé partie 5)

INSERT INTO panne (id, moto_id, date_debut, date_fin, motif) VALUES
(1, 1, '2026-11-06', '2026-11-08', 'Crevaison roue avant'),
(2, 3, '2026-11-20', '2026-12-05', 'Réparation moteur — chevauche deux mois'),
(3, 4, '2026-12-10', NULL,         'Fourchette cassée — panne en cours');

-- ---------- Paramètres du salaire (valeurs initiales historisées) ----------

INSERT INTO parametre_salaire (date_effet, taux_atteint, taux_non_atteint) VALUES
('2026-01-01', 25.00, 8.00);

INSERT INTO versement_minimum (moto_id, date_effet, montant) VALUES
(1, '2026-01-01', 60000),
(2, '2026-01-01', 55000),
(3, '2026-01-01', 55000),
(4, '2026-01-01', 50000),
(5, '2026-01-01', 50000);

-- ---------- Tournées (novembre + décembre 2026, plusieurs par jour) ----------
-- Recette et carburant en Ariary.
-- Cas particulier : livreur 1 sur moto 1 le 02/11 puis sur moto 2 le 03/11.

INSERT INTO tournee (id, moto_id, livreur_id, trajet_id, debut, fin, recette, carburant) VALUES
-- --- Novembre 2026 ---
(1,  1, 1, 2,  '2026-11-02 08:00', '2026-11-02 10:30', 40000, 12000),
(2,  2, 2, 4,  '2026-11-02 09:00', '2026-11-02 11:00', 35000, 10000),
(3,  3, 3, 8,  '2026-11-02 13:00', '2026-11-02 16:00', 55000, 15000),

(4,  2, 1, 3,  '2026-11-03 08:00', '2026-11-03 11:00', 45000, 13000),
(5,  4, 2, 6,  '2026-11-03 09:30', '2026-11-03 12:00', 50000, 14000),
(6,  5, 4, 5,  '2026-11-03 14:00', '2026-11-03 16:30', 30000,  9000),

(7,  1, 1, 1,  '2026-11-04 08:30', '2026-11-04 10:00', 25000,  7000),
(8,  3, 3, 9,  '2026-11-04 13:00', '2026-11-04 15:30', 40000, 11000),

(9,  2, 2, 2,  '2026-11-05 08:00', '2026-11-05 10:00', 38000, 11000),
(10, 4, 4, 10, '2026-11-05 11:00', '2026-11-05 14:00', 48000, 14000),
-- moto 1 en panne du 06/11 au 08/11 : aucune tournée sur ces jours

(11, 1, 1, 4,  '2026-11-09 08:00', '2026-11-09 10:30', 42000, 12000),
(12, 2, 3, 3,  '2026-11-09 09:00', '2026-11-09 12:00', 46000, 13000),
(13, 5, 5, 7,  '2026-11-09 14:00', '2026-11-09 16:00', 33000,  9500),

(14, 3, 2, 6,  '2026-11-10 08:00', '2026-11-10 11:00', 52000, 15000),
(15, 4, 4, 5,  '2026-11-10 13:00', '2026-11-10 15:00', 31000,  9000),

(16, 1, 1, 2,  '2026-11-16 08:00', '2026-11-16 10:30', 41000, 12000),
(17, 2, 2, 4,  '2026-11-16 09:00', '2026-11-16 11:30', 39000, 11500),
(18, 5, 5, 8,  '2026-11-16 13:00', '2026-11-16 16:00', 50000, 14500),

(19, 3, 3, 1,  '2026-11-17 08:30', '2026-11-17 10:00', 26000,  7500),
(20, 4, 4, 9,  '2026-11-17 12:00', '2026-11-17 15:00', 47000, 13500),
-- moto 3 en panne à partir du 20/11

(21, 1, 1, 3,  '2026-11-23 08:00', '2026-11-23 11:00', 44000, 13000),
(22, 2, 2, 5,  '2026-11-23 13:00', '2026-11-23 15:00', 32000,  9500),

(23, 4, 3, 7,  '2026-11-24 08:00', '2026-11-24 10:00', 36000, 10500),
(24, 5, 5, 4,  '2026-11-24 12:00', '2026-11-24 15:00', 49000, 14000),

(25, 1, 1, 2,  '2026-11-30 08:00', '2026-11-30 10:30', 43000, 12500),
(26, 2, 4, 6,  '2026-11-30 11:00', '2026-11-30 14:00', 51000, 15000),

-- --- Décembre 2026 (moto 3 en panne jusqu'au 05/12) ---
(27, 1, 1, 4,  '2026-12-01 08:00', '2026-12-01 10:30', 40000, 12000),
(28, 2, 2, 3,  '2026-12-01 09:00', '2026-12-01 12:00', 45000, 13500),
(29, 5, 5, 10, '2026-12-01 13:00', '2026-12-01 16:00', 48000, 14000),

(30, 4, 3, 1,  '2026-12-02 08:30', '2026-12-02 10:00', 27000,  8000),
(31, 1, 4, 7,  '2026-12-02 12:00', '2026-12-02 14:00', 37000, 11000),

(32, 3, 1, 5,  '2026-12-07 08:00', '2026-12-07 10:00', 34000, 10000),
(33, 2, 2, 8,  '2026-12-07 12:00', '2026-12-07 15:00', 47000, 14000),

(34, 1, 1, 2,  '2026-12-08 08:00', '2026-12-08 10:30', 42000, 12500),
(35, 4, 3, 4,  '2026-12-08 09:00', '2026-12-08 11:30', 38000, 11000),
(36, 5, 5, 6,  '2026-12-08 13:00', '2026-12-08 16:00', 53000, 15500),
-- moto 4 en panne depuis le 10/12

(37, 1, 1, 3,  '2026-12-14 08:00', '2026-12-14 11:00', 46000, 13500),
(38, 2, 2, 5,  '2026-12-14 12:00', '2026-12-14 14:00', 33000, 10000);
