-- ============================================
--  APPLICATION DE GESTION DES RDV MÉDICAUX
--  Script SQL complet — MySQL
-- ============================================

CREATE DATABASE IF NOT EXISTS rdv_medical CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rdv_medical;

-- Table des utilisateurs (patients + médecins + admin)
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100)  NOT NULL,
    prenom      VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role        ENUM('patient','medecin','admin') NOT NULL DEFAULT 'patient',
    actif       TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des médecins (infos complémentaires)
CREATE TABLE medecins (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT          NOT NULL UNIQUE,
    specialite   VARCHAR(100) NOT NULL,
    telephone    VARCHAR(20),
    adresse      VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des créneaux de disponibilité
CREATE TABLE creneaux (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    medecin_id  INT          NOT NULL,
    date_creneau DATE        NOT NULL,
    heure_debut  TIME        NOT NULL,
    heure_fin    TIME        NOT NULL,
    disponible   TINYINT(1)  NOT NULL DEFAULT 1,
    FOREIGN KEY (medecin_id) REFERENCES medecins(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des rendez-vous
CREATE TABLE rdv (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    patient_id  INT          NOT NULL,
    creneau_id  INT          NOT NULL,
    statut      ENUM('en_attente','confirme','annule') NOT NULL DEFAULT 'en_attente',
    motif       TEXT,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (creneau_id) REFERENCES creneaux(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
--  DONNÉES DE TEST
-- ============================================

-- Admin (mot de passe : admin123)
INSERT INTO users (nom, prenom, email, mot_de_passe, role) VALUES
('Admin', 'System', 'admin@rdvmedical.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Médecins (mot de passe : medecin123)
INSERT INTO users (nom, prenom, email, mot_de_passe, role) VALUES
('Ben Ali', 'Sami', 'sami.benali@rdvmedical.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'medecin'),
('Trabelsi', 'Leila', 'leila.trabelsi@rdvmedical.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'medecin');

INSERT INTO medecins (user_id, specialite, telephone, adresse) VALUES
(2, 'Cardiologie', '+216 71 000 001', 'Av. Habib Bourguiba, Tunis'),
(3, 'Pédiatrie',   '+216 71 000 002', 'Rue de la Liberté, Sousse');

-- Patients (mot de passe : patient123)
INSERT INTO users (nom, prenom, email, mot_de_passe, role) VALUES
('Marzouki', 'Zakaria', 'zakaria@example.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient'),
('Dridi', 'Adem',       'adem@example.tn',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient');

-- Créneaux
INSERT INTO creneaux (medecin_id, date_creneau, heure_debut, heure_fin) VALUES
(1, '2026-04-21', '09:00', '09:30'),
(1, '2026-04-21', '09:30', '10:00'),
(1, '2026-04-22', '10:00', '10:30'),
(2, '2026-04-21', '14:00', '14:30'),
(2, '2026-04-23', '15:00', '15:30');
