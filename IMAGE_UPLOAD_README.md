# 📸 Système d'Upload d'Images pour les Chambres

## 🎯 Fonctionnalités

### Administration
- ✅ Upload multiple d'images (jusqu'à 10 images par chambre)
- ✅ Drag & Drop ou sélection de fichiers
- ✅ Formats supportés: JPG, PNG, GIF, WEBP
- ✅ Taille maximale: 5MB par image
- ✅ Génération automatique de miniatures (thumbnails)
- ✅ Définir une image principale
- ✅ Suppression d'images
- ✅ Prévisualisation en temps réel

### Frontend (à venir)
- 🔄 Galerie d'images sur les pages publiques
- 🔄 Carrousel/Slider d'images
- 🔄 Zoom d'images

## 🚀 Installation

### 1. Exécuter le script de configuration

**Windows:**
```bash
setup_image_upload.bat
```

Ce script va :
- Créer la table `chambre_images` dans la base de données
- Créer le dossier `assets/uploads/chambres/`
- Vérifier les permissions

### 2. Vérifier les permissions

Assurez-vous que PHP/Apache a les droits d'écriture sur le dossier:
```
assets/uploads/chambres/
```

Sur Windows avec XAMPP, c'est généralement automatique.

## 📝 Structure de la Base de Données

### Table: `chambre_images`

```sql
CREATE TABLE chambre_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    chambre_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    image_thumbnail VARCHAR(255),
    is_primary BOOLEAN DEFAULT FALSE,
    ordre INT DEFAULT 0,
    alt_text VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chambre_id) REFERENCES chambres(id) ON DELETE CASCADE
);
```

**Colonnes:**
- `id`: Identifiant unique de l'image
- `chambre_id`: ID de la chambre associée
- `image_path`: Chemin vers l'image originale
- `image_thumbnail`: Chemin vers la miniature (400x300px)
- `is_primary`: Indique si c'est l'image principale
- `ordre`: Ordre d'affichage des images
- `alt_text`: Texte alternatif pour l'accessibilité
- `created_at`: Date de création

## 🎨 Utilisation

### Dans l'Admin

1. **Créer une nouvelle chambre:**
   - Aller dans "Gestion des Chambres"
   - Cliquer sur "Ajouter une Chambre"
   - Remplir le formulaire dans l'onglet "Informations"
   - Cliquer sur "Ajouter"
   - Le système bascule automatiquement sur l'onglet "Images"
   - Uploader les images

2. **Modifier une chambre existante:**
   - Cliquer sur le bouton "Modifier" (crayon)
   - Aller dans l'onglet "Images"
   - Uploader, définir comme principale, ou supprimer des images

3. **Upload d'images:**
   - **Méthode 1:** Cliquer sur "Parcourir les fichiers" et sélectionner
   - **Méthode 2:** Glisser-déposer les images directement

4. **Définir une image principale:**
   - Survoler une image
   - Cliquer sur le bouton étoile (⭐)
   - L'image principale s'affiche en premier et est mise en avant

5. **Supprimer une image:**
   - Survoler une image
   - Cliquer sur le bouton poubelle (🗑️)
   - Confirmer la suppression

## 🔧 Structure Technique

### Backend

```
backend/
├── api/chambres/
│   ├── images.php           # CRUD images (GET, POST, PUT, DELETE)
│   ├── upload_image.php     # Upload simple (optionnel)
│   └── delete_image.php     # Suppression (optionnel)
├── models/
│   └── ChambreImage.php     # Modèle pour la gestion des images
```

### Frontend

```
frontend/
├── src/
│   ├── components/
│   │   └── imageUploader.js # Composant d'upload réutilisable
│   └── pages/Admin/
│       └── chambres.js      # Page de gestion (modifiée)
├── public/assets/
    ├── image-uploader.css   # Styles pour le composant
    └── uploads/chambres/    # Dossier de stockage des images
```

### Assets

```
assets/uploads/chambres/
├── chambre_1_abc123.jpg            # Image originale
├── thumb_chambre_1_abc123.jpg      # Miniature
├── chambre_1_def456.png
├── thumb_chambre_1_def456.png
└── ...
```

## 📡 API Endpoints

### GET `/api/chambres/images.php?chambre_id={id}`
Récupérer toutes les images d'une chambre

**Réponse:**
```json
[
  {
    "id": 1,
    "chambre_id": 5,
    "image_path": "assets/uploads/chambres/chambre_5_abc123.jpg",
    "image_thumbnail": "assets/uploads/chambres/thumb_chambre_5_abc123.jpg",
    "is_primary": true,
    "ordre": 0,
    "alt_text": "",
    "created_at": "2025-10-08 10:30:00"
  },
  ...
]
```

### POST `/api/chambres/images.php`
Uploader une nouvelle image

**FormData:**
- `image`: Fichier image
- `chambre_id`: ID de la chambre
- `is_primary`: (optionnel) true/false
- `ordre`: (optionnel) Ordre d'affichage
- `alt_text`: (optionnel) Texte alternatif

**Réponse:**
```json
{
  "status": "success",
  "data": {
    "id": 15,
    "image_path": "assets/uploads/chambres/chambre_5_xyz789.jpg",
    "image_thumbnail": "assets/uploads/chambres/thumb_chambre_5_xyz789.jpg"
  }
}
```

### PUT `/api/chambres/images.php`
Mettre à jour une image (définir comme principale, changer l'ordre)

**Body JSON:**
```json
{
  "id": 15,
  "is_primary": true
}
```

### DELETE `/api/chambres/images.php`
Supprimer une image

**Body JSON:**
```json
{
  "id": 15
}
```

## 🎨 Composant ImageUploader

### Utilisation

```javascript
import { ImageUploader } from './components/imageUploader.js';

// Initialiser le composant
const uploader = new ImageUploader('container-id', {
    chambreId: 5,
    maxFiles: 10,
    maxSizeMB: 5,
    onChange: (images) => {
        console.log('Images mises à jour:', images);
    }
});

// Charger les images existantes
await uploader.loadImages(5);

// Récupérer les images
const images = uploader.getImages();
```

### Options

| Option | Type | Défaut | Description |
|--------|------|--------|-------------|
| `chambreId` | number | null | ID de la chambre |
| `maxFiles` | number | 10 | Nombre maximum d'images |
| `maxSizeMB` | number | 5 | Taille maximale par fichier (MB) |
| `onChange` | function | () => {} | Callback appelé après chaque modification |

## 🔐 Sécurité

### Validation Backend

- ✅ Vérification du type MIME (image/jpeg, image/png, etc.)
- ✅ Vérification de la taille du fichier (max 5MB)
- ✅ Génération de noms de fichiers uniques (uniqid())
- ✅ Authentification admin requise (Security::requireAdmin())
- ✅ Suppression en cascade (si une chambre est supprimée, ses images aussi)

### Validation Frontend

- ✅ Vérification du type de fichier avant upload
- ✅ Vérification de la taille avant upload
- ✅ Limitation du nombre de fichiers
- ✅ Messages d'erreur clairs

## 🐛 Résolution de Problèmes

### Images ne s'uploadent pas

1. **Vérifier les permissions:**
   ```bash
   # Windows: Vérifier que le dossier existe et est accessible
   dir assets\uploads\chambres
   ```

2. **Vérifier la configuration PHP:**
   - `upload_max_filesize` >= 5M
   - `post_max_size` >= 10M
   - `file_uploads` = On

3. **Vérifier les logs Apache/PHP:**
   - `C:\xampp\apache\logs\error.log`

### Miniatures ne se créent pas

1. **Vérifier l'extension GD de PHP:**
   ```php
   <?php
   phpinfo();
   // Chercher "GD Support"
   ?>
   ```

2. **Activer GD dans php.ini:**
   ```ini
   extension=gd
   ```

### Images n'apparaissent pas

1. **Vérifier le chemin des images:**
   - Les chemins sont relatifs à la racine du projet
   - Format: `assets/uploads/chambres/nomfichier.jpg`

2. **Vérifier la console du navigateur (F12):**
   - Erreurs 404 = chemin incorrect
   - Erreurs CORS = problème de configuration serveur

## 📊 Améliora tions Futures

- [ ] Réorganisation par drag & drop
- [ ] Redimensionnement automatique à plusieurs tailles
- [ ] Compression intelligente
- [ ] Upload depuis URL
- [ ] Édition d'images (crop, rotate)
- [ ] Galerie lightbox dans l'admin
- [ ] Statistiques d'utilisation du stockage
- [ ] Optimisation WebP automatique
- [ ] Watermark optionnel

## 📞 Support

Pour toute question ou problème:
1. Consulter les logs: `C:\xampp\apache\logs\error.log`
2. Vérifier la console navigateur (F12)
3. Consulter `ADMIN_README.md` pour l'administration générale

---

**Version:** 1.0.0  
**Date:** Octobre 2025

