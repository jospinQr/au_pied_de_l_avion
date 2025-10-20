# Migration : Ajout du champ numero_chambre

## Problème résolu

Le frontend demandait un champ `numero_chambre` qui n'existait pas dans la base de données, ce qui causait l'échec de l'ajout de chambres.

## Instructions pour appliquer la migration

### Option 1 : Via phpMyAdmin (Recommandé)

1. Ouvrez **phpMyAdmin** : http://localhost/phpmyadmin
2. Sélectionnez la base de données **aupiedavion**
3. Cliquez sur l'onglet **SQL**
4. Copiez et collez le contenu du fichier `database/add_numero_chambre.sql` :

```sql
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
```

5. Cliquez sur **Exécuter**

### Option 2 : Via la ligne de commande MySQL

1. Ouvrez un terminal dans le dossier du projet
2. Exécutez :
```bash
mysql -u root -p aupiedavion < database/add_numero_chambre.sql
```
3. Entrez votre mot de passe MySQL quand demandé

## Vérification

Après la migration, vérifiez que le champ a été ajouté :

```sql
DESCRIBE chambres;
```

Vous devriez voir le champ `numero_chambre` dans la liste.

## Corrections apportées au code

En plus de la migration, j'ai corrigé :

1. **backend/models/Chambre.php** : 
   - La méthode `create()` retourne maintenant l'ID de la chambre créée
   - Le champ `numero_chambre` est inclus dans l'INSERT

2. **backend/controllers/ChambreController.php** :
   - Retourne maintenant la chambre complète avec l'ID après création

3. **frontend/src/api/authApi.js** :
   - Correction de l'extraction des données de réponse (`response.data.user` au lieu de `response.user`)

## Test

Après avoir appliqué la migration, essayez d'ajouter une nouvelle chambre depuis l'interface admin. Vous devriez maintenant pouvoir :
1. ✅ Ajouter une chambre avec succès
2. ✅ Recevoir l'ID de la chambre créée
3. ✅ Ajouter des images à cette chambre







