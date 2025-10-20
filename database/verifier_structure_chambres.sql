-- ============================================
-- VÉRIFICATION STRUCTURE TABLE CHAMBRES
-- ============================================

-- Afficher la structure de la table
DESCRIBE chambres;

-- Afficher les indexes
SHOW INDEX FROM chambres;

-- Afficher les triggers (qui pourraient intercepter les INSERT)
SHOW TRIGGERS LIKE 'chambres';

-- Afficher les procédures stockées
SHOW PROCEDURE STATUS WHERE Db = 'aupiedavion';

-- Compter le nombre de chambres
SELECT COUNT(*) as nombre_chambres FROM chambres;

-- Afficher toutes les chambres
SELECT * FROM chambres ORDER BY id DESC;

