# 🚨 À LIRE EN PREMIER - IMPORTANT

## ⚠️ Problème actuel

Vous ne pouvez pas ajouter de chambres ni uploader d'images car **la migration SQL n'a pas encore été appliquée**.

---

## ✅ Solution en 3 étapes (5 minutes)

### Étape 1 : Vérifier l'état actuel

Ouvrez dans votre navigateur :
```
http://localhost/AuPiedAvion/backend/verifier_migration.php
```

Cette page vous montrera exactement ce qui manque.

---

### Étape 2 : Appliquer la migration SQL

**Méthode la plus simple - Via phpMyAdmin :**

1. Ouvrez http://localhost/phpmyadmin

2. Cliquez sur la base `aupiedavion` à gauche

3. Cliquez sur l'onglet **"SQL"** en haut

4. **Copiez-collez** ce code SQL :

```sql
-- Ajouter le champ numero_chambre
ALTER TABLE chambres 
ADD COLUMN IF NOT EXISTS numero_chambre VARCHAR(20) UNIQUE AFTER id;

-- Générer des numéros automatiques
UPDATE chambres 
SET numero_chambre = CONCAT('CH-', LPAD(id, 3, '0'))
WHERE numero_chambre IS NULL OR numero_chambre = '';

-- Créer la table pour les images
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

-- Créer un index
CREATE INDEX IF NOT EXISTS idx_chambre_numero ON chambres(numero_chambre);
```

5. Cliquez sur **"Exécuter"** (bouton en bas)

6. Vous devriez voir : **"Migration terminée avec succès!"**

---

### Étape 3 : Vérifier que ça fonctionne

1. **Retournez sur** :
   ```
   http://localhost/AuPiedAvion/backend/verifier_migration.php
   ```

2. Toutes les vérifications devraient être **✅ vertes**

3. **Connectez-vous** à l'admin :
   ```
   http://localhost/AuPiedAvion/frontend/public/#/admin/login
   ```
   - Login : `admin`
   - Password : `admin123`

4. **Testez l'ajout d'une chambre** :
   - Allez dans "Gestion des Chambres"
   - Cliquez sur "Ajouter une Chambre"
   - Remplissez le formulaire
   - Ajoutez des images
   - Ça devrait fonctionner ! 🎉

---

## 📚 Documentation complète

Si vous voulez plus de détails :

- **`SOLUTION_PROBLEME_CHAMBRES.md`** - Explication complète du problème et de la solution
- **`APPLIQUER_MIGRATION.md`** - Guide détaillé pour appliquer la migration
- **`CORRECTIFS_CHAMBRES_RESUME.md`** - Résumé technique des corrections

---

## 🐛 Ça ne fonctionne toujours pas ?

### Vérifiez que :
- ✅ XAMPP est démarré (Apache + MySQL)
- ✅ Vous avez bien exécuté le code SQL dans phpMyAdmin
- ✅ La page de vérification affiche tout en vert

### En cas d'erreur dans phpMyAdmin :

**"Table 'chambres' doesn't exist"**
→ Exécutez d'abord `database/schema.sql` pour créer les tables de base

**"Duplicate column name 'numero_chambre'"**
→ C'est normal ! La colonne existe déjà, continuez

**"Access denied"**
→ Vérifiez vos identifiants MySQL (par défaut : root sans mot de passe)

---

## 🎯 Après la migration, vous pourrez :

✅ Ajouter des chambres sans erreur
✅ Uploader jusqu'à 10 images par chambre
✅ Gérer la galerie d'images (définir image principale, supprimer, etc.)
✅ Modifier et supprimer des chambres
✅ Tout le système d'administration fonctionne

---

## 📞 Besoin d'aide ?

Faites-moi savoir :
1. À quelle étape vous êtes bloqué
2. Le message d'erreur exact (si erreur)
3. Une capture d'écran de la page de vérification

---

## ⏱️ Temps estimé : 5 minutes

C'est vraiment rapide et simple ! Une fois la migration appliquée, **tout fonctionne parfaitement**.







