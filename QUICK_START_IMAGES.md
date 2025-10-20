# 🚀 Guide Rapide - Upload d'Images

## En 3 étapes

### Étape 1: Configuration (1 minute)
```bash
# Exécutez ce script:
setup_image_upload.bat
```

### Étape 2: Démarrer XAMPP
- Démarrer Apache
- Démarrer MySQL

### Étape 3: Tester
1. Aller sur: `http://localhost/AuPiedAvion/frontend/public/#/admin/login`
2. Se connecter: **admin** / **admin123**
3. Aller dans "Gestion des Chambres"
4. Créer ou modifier une chambre
5. Cliquer sur l'onglet **"Images"** 📸
6. **Uploader des images !**

## ✨ Fonctionnalités

### Upload
- ✅ Glisser-déposer des images
- ✅ Ou cliquer sur "Parcourir les fichiers"
- ✅ Jusqu'à 10 images par chambre
- ✅ Max 5MB par image
- ✅ Formats: JPG, PNG, GIF, WEBP

### Gestion
- ✅ Définir une image principale (⭐)
- ✅ Supprimer des images (🗑️)
- ✅ Prévisualisation en temps réel
- ✅ Génération automatique de miniatures

## 📁 Structure Créée

```
assets/uploads/chambres/           # Nouvelles images uploadées
backend/api/chambres/images.php    # API pour gérer les images
backend/models/ChambreImage.php    # Modèle base de données
frontend/src/components/imageUploader.js  # Composant d'upload
frontend/public/assets/image-uploader.css # Styles
database/add_images_table.sql      # Table chambre_images
```

## 🎯 Tests Rapides

### Test 1: Upload simple
- [ ] Ouvrir une chambre
- [ ] Onglet "Images"
- [ ] Uploader 1 image
- [ ] Vérifier qu'elle apparaît

### Test 2: Image principale
- [ ] Uploader 3 images
- [ ] Survoler la 2ème image
- [ ] Cliquer sur l'étoile (⭐)
- [ ] Vérifier le badge "Principale"

### Test 3: Suppression
- [ ] Survoler une image
- [ ] Cliquer sur la poubelle (🗑️)
- [ ] Confirmer
- [ ] Vérifier qu'elle disparaît

### Test 4: Drag & Drop
- [ ] Glisser 2-3 images depuis l'explorateur
- [ ] Déposer dans la zone bleue
- [ ] Vérifier l'upload

## 🐛 Problèmes Courants

### "Veuillez d'abord enregistrer la chambre"
➡️ Normal ! Cliquez d'abord sur "Ajouter" dans l'onglet Informations

### Images ne s'uploadent pas
➡️ Vérifiez que le dossier `assets/uploads/chambres/` existe

### Erreur 413 (Payload Too Large)
➡️ Image trop volumineuse (max 5MB)

## 📚 Documentation Complète

- `IMAGE_UPLOAD_README.md` - Documentation technique complète
- `ADMIN_README.md` - Guide administration
- `QUICK_START_ADMIN.md` - Guide admin général

## 🎉 Prochaines étapes

- Ajouter les images uploadées dans les pages publiques
- Créer un carrousel/slider pour la galerie
- Optimiser les images automatiquement

---

**Bon upload ! 📸**








