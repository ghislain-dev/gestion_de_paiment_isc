CREATE DATABASE IF NOT EXISTS gestion_paiement_frais CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_paiement_frais;

CREATE TABLE IF NOT EXISTS utilisateur (
    idUtilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    username VARCHAR(80) NOT NULL UNIQUE,
    motDePasse VARCHAR(255) NOT NULL,
    role ENUM('Administrateur','Appariteur','Comptable') NOT NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'actif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS domaine (
    idDomaine INT AUTO_INCREMENT PRIMARY KEY,
    noms VARCHAR(150) NOT NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'actif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS filiere (
    idFiliere INT AUTO_INCREMENT PRIMARY KEY,
    noms VARCHAR(150) NOT NULL,
    idDomaine INT NOT NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'actif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_filiere_domaine FOREIGN KEY (idDomaine) REFERENCES domaine(idDomaine)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS promotion (
    idPromotion INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    idFiliere INT NOT NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'actif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_promotion_filiere FOREIGN KEY (idFiliere) REFERENCES filiere(idFiliere)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS etudiant (
    idEtudiant INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(80) NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    postnom VARCHAR(100) NULL,
    sexe VARCHAR(10) NULL,
    dateNaissance DATE NULL,
    lieuNaissance VARCHAR(150) NULL,
    adresse VARCHAR(255) NULL,
    telephone VARCHAR(40) NULL,
    email VARCHAR(150) NULL,
    nomPere VARCHAR(150) NULL,
    nomMere VARCHAR(150) NULL,
    nationalite VARCHAR(100) NULL,
    universite_provenance VARCHAR(180) NULL,
    pourcentage_diplome_etat DECIMAL(5,2) NULL,
    photo VARCHAR(255) NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'actif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_etudiant_statut (statut),
    KEY idx_etudiant_nom (nom, postnom, prenom)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inscription (
    idInscription INT AUTO_INCREMENT PRIMARY KEY,
    idEtudiant INT NOT NULL,
    idPromotion INT NOT NULL,
    dateInscription DATE NOT NULL,
    anneeAcademique VARCHAR(20) NOT NULL,
    statutInscription VARCHAR(30) NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_inscription_etudiant FOREIGN KEY (idEtudiant) REFERENCES etudiant(idEtudiant),
    CONSTRAINT fk_inscription_promotion FOREIGN KEY (idPromotion) REFERENCES promotion(idPromotion),
    UNIQUE KEY uq_inscription_annee (idEtudiant, anneeAcademique),
    KEY idx_inscription_promotion_annee (idPromotion, anneeAcademique, statutInscription),
    KEY idx_inscription_annee (anneeAcademique, statutInscription)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fraisAcademique (
    idFrais INT AUTO_INCREMENT PRIMARY KEY,
    idPromotion INT NOT NULL,
    libelle VARCHAR(150) NOT NULL,
    montant DECIMAL(12,2) NOT NULL,
    devise ENUM('FC','USD') NOT NULL DEFAULT 'FC',
    anneeAcademique VARCHAR(20) NOT NULL,
    statut VARCHAR(30) NOT NULL DEFAULT 'actif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_frais_promotion FOREIGN KEY (idPromotion) REFERENCES promotion(idPromotion),
    KEY idx_frais_promotion_annee (idPromotion, anneeAcademique, statut)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS paiement (
    idPaiement INT AUTO_INCREMENT PRIMARY KEY,
    idInscription INT NOT NULL,
    idFrais INT NOT NULL,
    montantPaye DECIMAL(12,2) NOT NULL,
    devisePaiement ENUM('USD','CDF') NOT NULL DEFAULT 'USD',
    tauxChange DECIMAL(12,4) NOT NULL DEFAULT 1,
    montantEquivalentUsd DECIMAL(12,2) NOT NULL DEFAULT 0,
    datePaiement DATE NOT NULL,
    referencePaiement VARCHAR(120) NULL,
    created_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_paiement_inscription FOREIGN KEY (idInscription) REFERENCES inscription(idInscription),
    CONSTRAINT fk_paiement_frais FOREIGN KEY (idFrais) REFERENCES fraisAcademique(idFrais),
    CONSTRAINT fk_paiement_user FOREIGN KEY (created_by) REFERENCES utilisateur(idUtilisateur),
    KEY idx_paiement_date (datePaiement),
    KEY idx_paiement_inscription (idInscription),
    KEY idx_paiement_frais_devise (idFrais, devisePaiement)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS recu (
    idRecu INT AUTO_INCREMENT PRIMARY KEY,
    idPaiement INT NOT NULL UNIQUE,
    numeroRecu VARCHAR(80) NOT NULL UNIQUE,
    qrCode VARCHAR(255) NOT NULL UNIQUE,
    dateRecu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(30) NOT NULL DEFAULT 'valide',
    CONSTRAINT fk_recu_paiement FOREIGN KEY (idPaiement) REFERENCES paiement(idPaiement)
) ENGINE=InnoDB;

INSERT INTO utilisateur(nom, prenom, username, motDePasse, role, statut)
VALUES
('Admin', 'Systeme', 'admin', '$2y$12$JhjLlrfmiILrp1FdivRlYOTp8mge/s8ISt20..S7AACsAhdoQkppi', 'Administrateur', 'actif'),
('Appariteur', 'Test', 'appariteur', '$2y$12$hPQDw2aa3LNwxbkQTsQ0yegN/nFgTvPpJ4Ph.x6oYU9NgBR7hCGLW', 'Appariteur', 'actif'),
('Comptable', 'Test', 'comptable', '$2y$12$hPQDw2aa3LNwxbkQTsQ0yegN/nFgTvPpJ4Ph.x6oYU9NgBR7hCGLW', 'Comptable', 'actif')
ON DUPLICATE KEY UPDATE username = username;
