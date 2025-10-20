-- =============================================
-- Migration Complète - Au Pied de l'Avion
-- Ajoute numero_chambre et table chambre_images
-- =============================================

-- 1. Ajouter le champ numero_chambre s'il n'existe pas
ALTER TABLE chambres 
ADD COLUMN IF NOT EXISTS numero_chambre VARCHAR(20) UNIQUE AFTER id;

-- 2. Mettre à jour les chambres existantes avec un numéro généré
UPDATE chambres 
SET numero_chambre = CONCAT('CH-', LPAD(id, 3, '0'))
WHERE numero_chambre IS NULL OR numero_chambre = '';

-- 3. Créer la table chambre_images si elle n'existe pas
CREATE TABLE IF NOT EXISTS chambre_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    chambre_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    image_thumbnail VARCHAR(255),
    is_primary BOOLEAN DEFAULT FALSE,
    ordre INT DEFAULT 0,
    alt_text VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chambre_id) REFERENCES chambres(id) ON DELETE CASCADE,
    INDEX idx_chambre_id (chambre_id),
    INDEX idx_is_primary (is_primary)
);

-- 4. Créer un index pour numero_chambre
CREATE INDEX IF NOT EXISTS idx_chambre_numero ON chambres(numero_chambre);

-- 5. Vérifier la structure
SELECT 'Migration terminée avec succès!' as status;

