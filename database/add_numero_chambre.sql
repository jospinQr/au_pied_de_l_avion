-- Ajouter le champ numero_chambre à la table chambres
ALTER TABLE chambres 
ADD COLUMN numero_chambre VARCHAR(20) UNIQUE AFTER id;

-- Mettre à jour les chambres existantes avec un numéro généré
UPDATE chambres 
SET numero_chambre = CONCAT('CH-', LPAD(id, 3, '0'))
WHERE numero_chambre IS NULL;

-- Rendre le champ obligatoire
ALTER TABLE chambres 
MODIFY COLUMN numero_chambre VARCHAR(20) NOT NULL;







