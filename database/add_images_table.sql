-- =============================================
-- Table pour la galerie d'images des chambres
-- =============================================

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

-- Modifier la table chambres pour ajouter un champ numero_chambre si nécessaire
ALTER TABLE chambres 
ADD COLUMN IF NOT EXISTS numero_chambre VARCHAR(20) UNIQUE AFTER nom;

-- Index pour améliorer les performances
CREATE INDEX idx_chambre_numero ON chambres(numero_chambre);

