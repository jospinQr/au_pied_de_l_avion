# 🖼️ Guide de Test - Upload d'Images des Chambres

## 🔍 Problème identifié et résolu

**Problème :** Les chambres étaient créées sans `image_url`, même après l'upload d'images.

**Cause :** Le champ `image_url` de la table `chambres` n'était pas mis à jour automatiquement lors de l'upload d'images.

**Solution appliquée :** 
- ✅ Modification de l'API `images.php` pour mettre à jour automatiquement `image_url`
- ✅ Script de correction pour les chambres existantes
- ✅ Amélioration du flux frontend

## 🧪 Tests à effectuer

### 1. Test de création d'une nouvelle chambre avec images

1. **Accéder à l'interface admin**
   - URL: `http://localhost/AuPiedAvion/frontend/`
   - Se connecter avec les identifiants admin

2. **Créer une nouvelle chambre**
   - Cliquer sur "Ajouter une chambre"
   - Remplir les informations de base
   - Cliquer sur "Ajouter"

3. **Vérifier l'onglet Images**
   - L'onglet "Images" doit être activé automatiquement
   - L'interface d'upload doit apparaître
   - Un message d'aide doit s'afficher

4. **Uploader des images**
   - Glisser-déposer des images ou cliquer "Parcourir"
   - Vérifier que les images s'affichent dans la galerie
   - Vérifier que le compteur d'images se met à jour

5. **Vérifier en base de données**
   - La chambre doit avoir un `image_url` non vide
   - Les images doivent être dans la table `chambre_images`

### 2. Test de modification d'une chambre existante

1. **Modifier une chambre existante**
   - Cliquer sur l'icône "Modifier" d'une chambre
   - Aller dans l'onglet "Images"
   - Ajouter ou supprimer des images

2. **Vérifier la cohérence**
   - L'`image_url` doit être mis à jour
   - Les images doivent être correctement liées

### 3. Test de l'API directement

```bash
# Test d'upload d'image via API
curl -X POST http://localhost/AuPiedAvion/backend/api/chambres/images.php \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "image=@test-image.jpg" \
  -F "chambre_id=1" \
  -F "is_primary=1"
```

## 📊 État actuel du système

- ✅ **Table `chambre_images`** : Existe et fonctionnelle
- ✅ **API d'upload** : Corrigée pour mettre à jour `image_url`
- ✅ **Frontend** : Interface d'upload fonctionnelle
- ✅ **Scripts de correction** : Appliqués aux chambres existantes

## 🔧 Scripts de maintenance

### Vérifier l'état du système
```bash
php test_upload_images.php
```

### Corriger les chambres sans image_url
```bash
php fix_all_chambres_images.php
```

### Vérifier la base de données
```bash
php check_database.php
```

## 🎯 Résultats attendus

Après les corrections :
- ✅ Toutes les nouvelles chambres auront un `image_url` automatiquement
- ✅ Les images uploadées seront visibles dans la galerie des chambres
- ✅ Le système sera cohérent entre les tables `chambres` et `chambre_images`

## 🚨 Points d'attention

1. **Permissions** : Vérifier que le dossier `assets/uploads/chambres/` a les bonnes permissions (0777)
2. **Taille des fichiers** : Limite de 5MB par image
3. **Formats supportés** : JPG, PNG, GIF, WEBP
4. **Authentification** : L'upload nécessite une authentification admin

## 📈 Métriques de succès

- **Taux de couverture** : 100% des chambres avec images doivent avoir un `image_url`
- **Cohérence** : Aucune chambre ne doit avoir d'images sans `image_url`
- **Fonctionnalité** : L'upload doit fonctionner sans erreur
