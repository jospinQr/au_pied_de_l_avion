-- Test de compatibilité MySQL
-- Ce script teste la création des tables sans les contraintes JSON

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS aupiedavion_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aupiedavion_test;

-- Table des utilisateurs (sans JSON)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'super_admin') DEFAULT 'admin',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des chambres (sans JSON)
CREATE TABLE chambres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    capacite INT NOT NULL,
    prix_nuit DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    statut ENUM('disponible', 'occupee', 'maintenance') DEFAULT 'disponible',
    equipements TEXT,
    superficie INT,
    lit_type ENUM('simple', 'double', 'twin', 'king') DEFAULT 'double',
    vue_type ENUM('jardin', 'mer', 'ville', 'montagne') DEFAULT 'jardin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Test d'insertion
INSERT INTO users (username, email, password_hash, role) VALUES 
('admin', 'admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

INSERT INTO chambres (nom, description, capacite, prix_nuit, equipements, superficie, lit_type, vue_type) VALUES 
('Chambre Test', 'Chambre de test', 2, 89.00, '["WiFi", "TV"]', 25, 'double', 'jardin');

-- Vérifier les données
SELECT * FROM users;
SELECT * FROM chambres;

-- Nettoyer
DROP DATABASE aupiedavion_test;
