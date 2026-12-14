-- ============================================================
-- Coopérative de livraison à moto — create_tables.sql (MySQL)
-- SGBD : MySQL 8 (InnoDB, utf8mb4)
-- Dates : 'AAAA-MM-JJ' ; date-heures : 'AAAA-MM-JJ HH:MM' ; montants en Ariary.
-- ============================================================

CREATE DATABASE IF NOT EXISTS livraison_moto
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE livraison_moto;

DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS versement_minimum;
DROP TABLE IF EXISTS parametre_salaire;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;

-- ---------- Tables de référence ----------

CREATE TABLE moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    modele VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE livreur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE depot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE zone (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Distance connue à l'avance (aller + retour) selon le dépôt et la zone
CREATE TABLE trajet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    distance_km DECIMAL(6,1) NOT NULL,
    UNIQUE KEY uk_trajet (depot_id, zone_id),
    CONSTRAINT fk_trajet_depot FOREIGN KEY (depot_id) REFERENCES depot(id),
    CONSTRAINT fk_trajet_zone  FOREIGN KEY (zone_id)  REFERENCES zone(id)
) ENGINE=InnoDB;

-- ---------- Tournées ----------

CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    trajet_id INT NOT NULL,
    debut DATETIME NOT NULL,
    fin DATETIME NOT NULL,
    recette INT NOT NULL,
    carburant INT NOT NULL,
    CONSTRAINT fk_tournee_moto    FOREIGN KEY (moto_id)    REFERENCES moto(id),
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    CONSTRAINT fk_tournee_trajet  FOREIGN KEY (trajet_id)  REFERENCES trajet(id),
    CONSTRAINT ck_tournee_dates CHECK (fin > debut),
    CONSTRAINT ck_tournee_recette CHECK (recette >= 0),
    CONSTRAINT ck_tournee_carburant CHECK (carburant >= 0)
) ENGINE=InnoDB;

-- ---------- Pannes ----------

CREATE TABLE panne (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NULL,          -- NULL = panne en cours
    motif VARCHAR(200) NOT NULL DEFAULT '',
    CONSTRAINT fk_panne_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT ck_panne_dates CHECK (date_fin IS NULL OR date_fin >= date_debut)
) ENGINE=InnoDB;

-- ---------- Paramètres du salaire (historisés) ----------
-- Une ligne s'applique à partir de date_effet : les anciens salaires
-- calculés avec d'anciens taux ne sont jamais modifiés.

CREATE TABLE parametre_salaire (
    date_effet DATE PRIMARY KEY,
    taux_atteint DECIMAL(5,2) NOT NULL,      -- ex : 25.00 pour 25 %
    taux_non_atteint DECIMAL(5,2) NOT NULL,  -- ex : 8.00 pour 8 %
    CONSTRAINT ck_taux_atteint CHECK (taux_atteint BETWEEN 0 AND 100),
    CONSTRAINT ck_taux_non_atteint CHECK (taux_non_atteint BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE versement_minimum (
    moto_id INT NOT NULL,
    date_effet DATE NOT NULL,
    montant INT NOT NULL,
    PRIMARY KEY (moto_id, date_effet),
    CONSTRAINT fk_minimum_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
    CONSTRAINT ck_minimum_montant CHECK (montant >= 0)
) ENGINE=InnoDB;
