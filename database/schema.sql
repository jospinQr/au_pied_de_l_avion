-- =============================================
-- Base de données pour AuPiedAvion
-- Centre d'accueil / Hôtel
-- =============================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS aupiedavion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aupiedavion;

-- =============================================
-- Table des utilisateurs (Administrateurs)
-- =============================================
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

-- =============================================
-- Table des chambres
-- =============================================
CREATE TABLE chambres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    capacite INT NOT NULL,
    prix_nuit DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    statut ENUM('disponible', 'occupee', 'maintenance') DEFAULT 'disponible',
    equipements TEXT,
    superficie INT, -- en m²
    lit_type ENUM('simple', 'double', 'twin', 'king') DEFAULT 'double',
    vue_type ENUM('jardin', 'mer', 'ville', 'montagne') DEFAULT 'jardin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- Table des salles de réunion
-- =============================================
CREATE TABLE salles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    capacite INT NOT NULL,
    prix_heure DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    equipements TEXT,
    superficie INT, -- en m²
    configuration ENUM('theatre', 'classe', 'u_shape', 'cabaret', 'reception') DEFAULT 'theatre',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- Table des réservations
-- =============================================
CREATE TABLE reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type ENUM('chambre', 'salle') NOT NULL,
    chambre_id INT NULL,
    salle_id INT NULL,
    nom_client VARCHAR(100) NOT NULL,
    email_client VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    nombre_personnes INT,
    prix_total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente', 'confirmee', 'annulee', 'terminee') DEFAULT 'en_attente',
    commentaires TEXT,
    token_confirmation VARCHAR(255) UNIQUE, -- Pour confirmation par email
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (chambre_id) REFERENCES chambres(id) ON DELETE CASCADE,
    FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE CASCADE,
    INDEX idx_type (type),
    INDEX idx_dates (date_debut, date_fin),
    INDEX idx_statut (statut)
);

-- =============================================
-- Table des disponibilités (pour gérer les créneaux)
-- =============================================
CREATE TABLE disponibilites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    chambre_id INT NULL,
    salle_id INT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    statut ENUM('disponible', 'reservee', 'bloquee', 'maintenance') DEFAULT 'disponible',
    reservation_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chambre_id) REFERENCES chambres(id) ON DELETE CASCADE,
    FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE CASCADE,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    INDEX idx_dates (date_debut, date_fin),
    INDEX idx_statut (statut)
);

-- =============================================
-- Table des messages de contact
-- =============================================
CREATE TABLE messages_contact (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    sujet VARCHAR(200),
    message TEXT NOT NULL,
    statut ENUM('nouveau', 'lu', 'repondu', 'archive') DEFAULT 'nouveau',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- Table des paramètres du site
-- =============================================
CREATE TABLE parametres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cle VARCHAR(100) UNIQUE NOT NULL,
    valeur TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- Insertion des données de base
-- =============================================

-- Utilisateur administrateur par défaut (mot de passe: admin123)
INSERT INTO users (username, email, password_hash, role) VALUES 
('admin', 'admin@aupiedavion.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- Exemples de chambres
INSERT INTO chambres (nom, description, capacite, prix_nuit, image_url, equipements, superficie, lit_type, vue_type) VALUES 
('Chambre Standard', 'Chambre confortable avec vue sur le jardin', 2, 89.00, '/assets/images/chambre-standard.jpg', '["WiFi", "TV", "Climatisation", "Salle de bain privée"]', 25, 'double', 'jardin'),
('Chambre Deluxe', 'Chambre spacieuse avec balcon privé', 2, 129.00, '/assets/images/chambre-deluxe.jpg', '["WiFi", "TV 32\\"", "Climatisation", "Salle de bain privée", "Minibar", "Balcon"]', 35, 'king', 'jardin'),
('Suite Familiale', 'Suite parfaite pour les familles', 4, 199.00, '/assets/images/suite-familiale.jpg', '["WiFi", "TV 40\\"", "Climatisation", "2 Salles de bain", "Cuisine équipée", "Terrasse"]', 60, 'double', 'jardin'),
('Chambre Vue Mer', 'Chambre avec vue panoramique sur la mer', 2, 159.00, '/assets/images/chambre-vue-mer.jpg', '["WiFi", "TV", "Climatisation", "Salle de bain privée", "Balcon"]', 30, 'king', 'mer');

-- Exemples de salles de réunion
INSERT INTO salles (nom, description, capacite, prix_heure, image_url, equipements, superficie, configuration) VALUES 
('Salle de Réunion A', 'Salle moderne pour réunions d\'équipe', 12, 45.00, '/assets/images/salle-a.jpg', '["WiFi", "Projecteur", "Tableau blanc", "Climatisation", "Café et thé"]', 40, 'theatre'),
('Salle de Réunion B', 'Espace flexible pour formations', 20, 55.00, '/assets/images/salle-b.jpg', '["WiFi", "Écran 65\\"", "Tableau interactif", "Climatisation", "Café et thé", "Flipchart"]', 50, 'classe'),
('Salle de Conférence', 'Grande salle pour événements', 50, 85.00, '/assets/images/salle-conference.jpg', '["WiFi", "Système audio", "Écrans multiples", "Climatisation", "Service traiteur"]', 120, 'theatre'),
('Espace Coworking', 'Espace de travail collaboratif', 8, 25.00, '/assets/images/coworking.jpg', '["WiFi", "Imprimante", "Café et thé", "Climatisation"]', 30, 'reception');

-- Paramètres par défaut
INSERT INTO parametres (cle, valeur, description) VALUES 
('site_nom', 'AuPiedAvion', 'Nom du site'),
('site_email', 'contact@aupiedavion.com', 'Email de contact principal'),
('site_telephone', '+33 1 23 45 67 89', 'Téléphone de contact'),
('site_adresse', '123 Avenue de la Paix, 75000 Paris', 'Adresse du centre'),
('reservation_email', 'reservations@aupiedavion.com', 'Email pour les réservations'),
('admin_email', 'admin@aupiedavion.com', 'Email de l\'administrateur');

-- =============================================
-- Index pour optimiser les performances
-- =============================================
CREATE INDEX idx_chambres_statut ON chambres(statut);
CREATE INDEX idx_salles_capacite ON salles(capacite);
CREATE INDEX idx_reservations_client ON reservations(nom_client, email_client);
CREATE INDEX idx_messages_statut ON messages_contact(statut);
CREATE INDEX idx_disponibilites_chambre ON disponibilites(chambre_id, date_debut, date_fin);
CREATE INDEX idx_disponibilites_salle ON disponibilites(salle_id, date_debut, date_fin);
