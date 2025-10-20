-- ============================================
-- CORRECTION TABLE CHAMBRES
-- Script de correction pour la création de chambres
-- ============================================

USE aupiedavion;

-- 1. Sauvegarder les données existantes
DROP TABLE IF EXISTS chambres_backup;
CREATE TABLE chambres_backup AS SELECT * FROM chambres;

SELECT 'Sauvegarde créée' AS Info, COUNT(*) AS nb_chambres FROM chambres_backup;

-- 2. Supprimer les triggers s'ils existent (ils pourraient causer des problèmes)
DROP TRIGGER IF EXISTS before_insert_chambres;
DROP TRIGGER IF EXISTS after_insert_chambres;
DROP TRIGGER IF EXISTS before_update_chambres;
DROP TRIGGER IF EXISTS after_update_chambres;

SELECT 'Triggers supprimés' AS Info;

-- 3. Recréer la table avec la bonne structure
DROP TABLE IF EXISTS chambres;

CREATE TABLE chambres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_chambre VARCHAR(50) NOT NULL UNIQUE,
    nom VARCHAR(255) NOT NULL,
    description TEXT,
    capacite INT NOT NULL DEFAULT 1,
    prix_nuit DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(500),
    statut ENUM('disponible', 'occupee', 'maintenance') NOT NULL DEFAULT 'disponible',
    equipements JSON,
    superficie INT,
    lit_type ENUM('simple', 'double', 'queen', 'king'),
    vue_type ENUM('jardin', 'mer', 'ville', 'montagne', 'aucune'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_statut (statut),
    INDEX idx_capacite (capacite),
    INDEX idx_prix (prix_nuit),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SELECT 'Table chambres recréée' AS Info;

-- 4. Restaurer les données depuis la sauvegarde
INSERT INTO chambres (
    id, numero_chambre, nom, description, capacite, prix_nuit, 
    image_url, statut, equipements, superficie, lit_type, vue_type,
    created_at, updated_at
)
SELECT 
    id, numero_chambre, nom, description, capacite, prix_nuit,
    image_url, statut, equipements, superficie, lit_type, vue_type,
    created_at, updated_at
FROM chambres_backup;

SELECT 'Données restaurées' AS Info, COUNT(*) AS nb_chambres FROM chambres;

-- 5. Réinitialiser l'AUTO_INCREMENT à la bonne valeur
SET @max_id = (SELECT IFNULL(MAX(id), 0) FROM chambres);
SET @sql = CONCAT('ALTER TABLE chambres AUTO_INCREMENT = ', @max_id + 1);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT 'AUTO_INCREMENT réinitialisé' AS Info, @max_id + 1 AS next_id;

-- 6. Vérifier la structure finale
DESCRIBE chambres;

-- 7. Test d'insertion
INSERT INTO chambres (
    numero_chambre, nom, description, capacite, prix_nuit, 
    statut, equipements, lit_type
) VALUES (
    'TEST-999',
    'Chambre Test SQL',
    'Test depuis le script SQL',
    2,
    99.99,
    'disponible',
    JSON_ARRAY('WiFi', 'TV'),
    'double'
);

-- Récupérer l'ID de la chambre insérée
SET @last_id = LAST_INSERT_ID();
SELECT 'Chambre test créée' AS Info, @last_id AS id_cree;

-- Vérifier que la chambre existe bien
SELECT * FROM chambres WHERE id = @last_id;

-- Supprimer la chambre de test
DELETE FROM chambres WHERE id = @last_id;
SELECT 'Chambre test supprimée' AS Info;

-- 8. Afficher le résultat final
SELECT 
    'CORRECTION TERMINÉE' AS Statut,
    COUNT(*) AS nombre_chambres,
    MAX(id) AS dernier_id
FROM chambres;

-- Supprimer la sauvegarde (optionnel - décommentez si vous voulez la garder)
-- DROP TABLE IF EXISTS chambres_backup;

SELECT '✅ Script de correction terminé avec succès !' AS Message;
SELECT '⚠️ La table chambres_backup contient une sauvegarde de vos données' AS Note;

