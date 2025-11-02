-- =====================================================
-- DATABASE SCHEMA : bdd_inscription
-- =====================================================
CREATE DATABASE IF NOT EXISTS bdd_inscription
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE bdd_inscription;

-- =====================================================
-- TABLE 1 : ETUDIANT
-- =====================================================
CREATE TABLE etudiant (
  id_etudiant INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL,
  prenom VARCHAR(80) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  telephone VARCHAR(30),
  numero_etudiant VARCHAR(50),
  universite VARCHAR(150),
  pays_origine VARCHAR(80),
  date_naissance DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE 2 : EVENEMENT
-- =====================================================
CREATE TABLE evenement (
  id_event INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(200) NOT NULL,
  description TEXT,
  date_debut DATETIME,
  date_fin DATETIME,
  lieu VARCHAR(200),
  capacite INT DEFAULT NULL,
  prix DECIMAL(8,2) DEFAULT 0.00,
  statut ENUM('ouvert','complet','annulé','termine') DEFAULT 'ouvert',
  created_by VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- TABLE 3 : INSCRIPTION
-- =====================================================
CREATE TABLE inscription (
  id_inscription INT AUTO_INCREMENT PRIMARY KEY,
  id_etudiant INT NOT NULL,
  id_event INT NOT NULL,
  date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  statut ENUM('confirmé','en_attente','annulé') DEFAULT 'en_attente',
  payment_status ENUM('paid','unpaid','refunded') DEFAULT 'unpaid',
  nombre_places INT DEFAULT 1,
  ticket_code VARCHAR(100) DEFAULT NULL,
  remarque TEXT,
  source VARCHAR(80) DEFAULT 'web',
  ip_submit VARCHAR(45) DEFAULT NULL,
  CONSTRAINT fk_inscrit_etudiant FOREIGN KEY (id_etudiant)
    REFERENCES etudiant(id_etudiant)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_inscrit_event FOREIGN KEY (id_event)
    REFERENCES evenement(id_event)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  INDEX idx_event_stat (id_event, statut),
  INDEX idx_etud_email (id_etudiant, date_inscription),
  CONSTRAINT uq_inscription UNIQUE (id_etudiant, id_event)  -- 联合唯一索引
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- EXAMPLE DATA
-- =====================================================
INSERT INTO etudiant (nom, prenom, email, telephone, universite, pays_origine)
VALUES
('Zhang', 'Fang', 'fang.zhang@example.com', '+33 6 12 34 56 78', 'Université Paris 8', 'Chine');

INSERT INTO evenement (titre, description, date_debut, date_fin, lieu, capacite)
VALUES
('Soirée du Nouvel An Chinois', 'Célébration multiculturelle organisée par UCEC-Paris8.', '2025-02-05 18:00:00', '2025-02-05 22:00:00', 'Campus Saint-Denis', 120),
('Tournoi de Basketball', 'Tournoi annuel pour les étudiants.', '2025-03-10 10:00:00', '2025-03-10 18:00:00', 'Gymnase Paris 8', 50),
('Exposition artistique', 'Exposition des œuvres des étudiants.', '2025-04-15 09:00:00', '2025-04-20 18:00:00', 'Galerie Université', 200);
