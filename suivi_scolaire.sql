-- ========================================
-- SCHEMA DE BASE DE DONNEES - Suivi Scolaire
-- Tables et donnees initiales
-- ======================================== 

-- Creation de la base de donnees
CREATE DATABASE IF NOT EXISTS suivi_scolaire;
USE suivi_scolaire;

-- Tableau des utilisateurs (admin, enseignant, parent, eleve)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('ADMIN', 'ENSEIGNANT', 'PARENT', 'ELEVE') NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    actif BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Tableau des classes (6eme, 5eme, etc.)
CREATE TABLE IF NOT EXISTS classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_classe VARCHAR(50) NOT NULL,
    niveau VARCHAR(20) NOT NULL,
    enseignant_id INT,
    annee_scolaire VARCHAR(10) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actif BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (enseignant_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_annee_scolaire (annee_scolaire)
);

-- Tableau d'inscription des eleves dans les classes
CREATE TABLE IF NOT EXISTS eleves_classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    eleve_id INT NOT NULL,
    classe_id INT NOT NULL,
    annee_scolaire VARCHAR(10) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (eleve_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_eleve_classe (eleve_id, classe_id, annee_scolaire),
    INDEX idx_classe (classe_id)
);

-- Table matieres
CREATE TABLE IF NOT EXISTS matieres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    description TEXT,
    enseignant_id INT,
    classe_id INT,
    annee_scolaire VARCHAR(10) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enseignant_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE CASCADE,
    INDEX idx_classe (classe_id),
    INDEX idx_annee_scolaire (annee_scolaire)
);

-- Table notes
CREATE TABLE IF NOT EXISTS notes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    eleve_id INT NOT NULL,
    matiere_id INT NOT NULL,
    valeur DECIMAL(5,2),
    coefficient INT DEFAULT 1,
    date_notation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    observation TEXT,
    FOREIGN KEY (eleve_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (matiere_id) REFERENCES matieres(id) ON DELETE CASCADE,
    INDEX idx_eleve (eleve_id),
    INDEX idx_matiere (matiere_id)
);

-- Table absences
CREATE TABLE IF NOT EXISTS absences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    eleve_id INT NOT NULL,
    classe_id INT NOT NULL,
    date_absence DATE NOT NULL,
    justifiee BOOLEAN DEFAULT FALSE,
    justification TEXT,
    enseignant_id INT,
    date_saisie TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (eleve_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (enseignant_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_eleve (eleve_id),
    INDEX idx_date (date_absence)
);

-- Table communications
CREATE TABLE IF NOT EXISTS communications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    auteur_id INT NOT NULL,
    classe_id INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    type ENUM('INFO', 'DEVOIR', 'REUNION') DEFAULT 'INFO',
    FOREIGN KEY (auteur_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE SET NULL,
    INDEX idx_auteur (auteur_id),
    INDEX idx_date (date_creation)
);

-- Table utilisateurs_parents (Lien parent-élève)
CREATE TABLE IF NOT EXISTS utilisateurs_parents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    parent_id INT NOT NULL,
    eleve_id INT NOT NULL,
    lien VARCHAR(50),
    date_association TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (eleve_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_parent_eleve (parent_id, eleve_id)
);

-- Insérer des utilisateurs de test
INSERT INTO users (nom, prenom, email, password, role) VALUES
('Admin', 'System', 'admin@suivi.local', '$2y$10$YTt1A2Bv3Cx4Dz5Ew6Fz7hNjKlM8NpQrS9tUvWxYzAbBcCdDeFfG', 'ADMIN'),
('Dupont', 'Jean', 'jean.dupont@suivi.local', '$2y$10$YTt1A2Bv3Cx4Dz5Ew6Fz7hNjKlM8NpQrS9tUvWxYzAbBcCdDeFfG', 'ENSEIGNANT'),
('Martin', 'Sophie', 'sophie.martin@suivi.local', '$2y$10$YTt1A2Bv3Cx4Dz5Ew6Fz7hNjKlM8NpQrS9tUvWxYzAbBcCdDeFfG', 'PARENT'),
('Moreau', 'Lucas', 'lucas.moreau@suivi.local', '$2y$10$YTt1A2Bv3Cx4Dz5Ew6Fz7hNjKlM8NpQrS9tUvWxYzAbBcCdDeFfG', 'ELEVE');

-- Insérer une classe
INSERT INTO classes (nom_classe, niveau, enseignant_id, annee_scolaire) VALUES
('6A', '6ème', 2, '2025-2026'),
('5B', '5ème', 2, '2025-2026'),
('4C', '4ème', 2, '2025-2026');

-- Insérer une matière
INSERT INTO matieres (nom, code, enseignant_id, classe_id, annee_scolaire) VALUES
('Mathématiques', 'MATH', 2, 1, '2025-2026'),
('Français', 'FR', 2, 1, '2025-2026'),
('Histoire-Géographie', 'HG', 2, 1, '2025-2026'),
('Anglais', 'ANG', 2, 1, '2025-2026');

-- Insérer élève dans classe
INSERT INTO eleves_classes (eleve_id, classe_id, annee_scolaire) VALUES (4, 1, '2025-2026');

-- Insérer notes
INSERT INTO notes (eleve_id, matiere_id, valeur, coefficient, observation) VALUES
(4, 1, 16.5, 3, 'Très bon travail'),
(4, 2, 14.0, 2, 'Bon effort'),
(4, 3, 15.5, 2, 'Excellent');

-- Insérer lien parent-élève
INSERT INTO utilisateurs_parents (parent_id, eleve_id, lien) VALUES (3, 4, 'Mère');
