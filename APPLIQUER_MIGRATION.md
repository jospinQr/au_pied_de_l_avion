# 🚀 Guide d'Application de la Migration

## ⚠️ IMPORTANT - À FAIRE EN PREMIER

Vous devez appliquer la migration SQL pour que l'ajout de chambres et l'upload d'images fonctionnent.

---

## 📋 Méthode 1 : Via phpMyAdmin (RECOMMANDÉ - Plus simple)

### Étapes :

1. **Ouvrez phpMyAdmin** dans votre navigateur :
   ```
   http://localhost/phpmyadmin
   ```

2. **Sélectionnez la base de données** `aupiedavion` dans le panneau de gauche

3. **Cliquez sur l'onglet "SQL"** en haut

4. **Copiez-collez** tout le contenu ci-dessous dans la zone de texte :

```sql
-- =============================================
-- Migration Complète - Au Pied de l'Avion
-- =============================================

-- 1. Ajouter le champ numero_chambre
ALTER TABLE chambres 
ADD COLUMN IF NOT EXISTS numero_chambre VARCHAR(20) UNIQUE AFTER id;

-- 2. Générer des numéros pour les chambres existantes
UPDATE chambres 
SET numero_chambre = CONCAT('CH-', LPAD(id, 3, '0'))
WHERE numero_chambre IS NULL OR numero_chambre = '';

-- 3. Créer la table chambre_images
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

-- 4. Créer l'index
CREATE INDEX IF NOT EXISTS idx_chambre_numero ON chambres(numero_chambre);

-- 5. Confirmer le succès
SELECT 'Migration terminée avec succès!' as status;
```

5. **Cliquez sur "Exécuter"** (bouton en bas à droite)

6. **Vérifiez le résultat** : Vous devriez voir "Migration terminée avec succès!"

---

## 📋 Méthode 2 : Via la ligne de commande

Si vous préférez la ligne de commande :

### Étapes :

1. **Ouvrez un terminal/invite de commandes** dans le dossier du projet

2. **Exécutez la commande suivante** :

   **Si vous N'avez PAS de mot de passe MySQL** (XAMPP par défaut) :
   ```bash
   "C:\xampp\mysql\bin\mysql.exe" -u root aupiedavion < database/migration_complete.sql
   ```

   **Si vous AVEZ un mot de passe MySQL** :
   ```bash
   "C:\xampp\mysql\bin\mysql.exe" -u root -p aupiedavion < database/migration_complete.sql
   ```
   (Il vous demandera le mot de passe)

3. Si tout se passe bien, la commande se termine sans erreur

---

## ✅ Vérification

Pour vérifier que la migration a fonctionné :

1. Retournez dans **phpMyAdmin**
2. Sélectionnez la base `aupiedavion`
3. Cliquez sur la table **`chambres`**
4. Vérifiez que la colonne **`numero_chambre`** existe
5. Vérifiez que la table **`chambre_images`** existe dans la liste des tables

---

## 🎯 Après la migration

Une fois la migration appliquée, vous pourrez :

✅ **Ajouter des chambres** sans erreur
✅ **Uploader des images** pour chaque chambre
✅ **Parcourir la galerie** de photos sans problème

---

## 🐛 En cas de problème

### Erreur "Table 'chambres' doesn't exist"
- Vérifiez que vous avez bien créé la base de données et les tables de base
- Exécutez d'abord `database/schema.sql`

### Erreur "Access denied"
- Vérifiez vos identifiants MySQL
- Par défaut dans XAMPP : user=`root`, password=`(vide)`

### Erreur "Duplicate column name 'numero_chambre'"
- C'est normal ! Cela signifie que la colonne existe déjà
- La migration continue et ignore cette erreur grâce à `IF NOT EXISTS`

---

## 📞 Besoin d'aide ?

Si vous rencontrez un problème, faites-moi savoir :
1. Le message d'erreur exact
2. La méthode utilisée (phpMyAdmin ou ligne de commande)
3. Une capture d'écran si possible

---

## 🎉 Prêt à tester !

Une fois la migration appliquée, testez :
1. Connexion admin : http://localhost/AuPiedAvion/frontend/public/#/admin/login
2. Ajoutez une nouvelle chambre
3. Uploadez des images

Tout devrait fonctionner parfaitement ! 🚀







