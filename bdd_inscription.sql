-- DATABASE
CREATE DATABASE IF NOT EXISTS bdd_inscription
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE bdd_inscription;

-- ADMIN
CREATE TABLE IF NOT EXISTS admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL, -- 用 password_hash 存密码
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ETUDIANT
CREATE TABLE IF NOT EXISTS etudiant (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- EVENEMENT
CREATE TABLE IF NOT EXISTS evenement (
  id_event INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(200) NOT NULL,
  description TEXT,
  date_debut DATETIME,
  date_fin DATETIME,
  lieu VARCHAR(200),
  capacite INT DEFAULT NULL,
  statut ENUM('ouvert','complet','annulé','termine') DEFAULT 'ouvert',
  created_by VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- INSCRIPTION
CREATE TABLE IF NOT EXISTS inscription (
  id_inscription INT AUTO_INCREMENT PRIMARY KEY,
  id_etudiant INT NOT NULL,
  id_event INT NOT NULL,
  date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  statut ENUM('confirmé','en_attente','annulé') DEFAULT 'en_attente',
  CONSTRAINT inscription_etudiant FOREIGN KEY (id_etudiant)
    REFERENCES etudiant(id_etudiant)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT inscription_event FOREIGN KEY (id_event)
    REFERENCES evenement(id_event)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT oneinscription UNIQUE (id_etudiant, id_event),
  INDEX filtrageid (id_event, statut),
  INDEX filtragetime (id_etudiant, date_inscription)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;