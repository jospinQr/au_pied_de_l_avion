# Correctif : Erreur d'upload d'images après création de chambre

## Problème identifié

Lors de l'ajout d'une nouvelle chambre :
1. La chambre est créée avec succès
2. L'utilisateur est automatiquement redirigé vers l'onglet "Images"
3. Mais lors de la sélection d'images, une erreur apparaît : "Veuillez d'abord enregistrer la chambre avant d'ajouter des images"

### Cause racine

Le problème était lié à la gestion de l'ID de la chambre (`chambreId`) dans le composant `ImageUploader`. Dans certains cas, le `chambreId` n'était pas correctement transmis ou conservé après la création de la chambre.

## Corrections apportées

### 1. Amélioration de `chambres.js`

#### a) Meilleure gestion de la récupération de l'ID après création
```javascript
// Avant : Simple affectation
chambreId = result.id;

// Après : Gestion de différentes structures de réponse avec logs
chambreId = result.id || result.data?.id;
console.log('Chambre créée avec ID:', chambreId);

if (!chambreId) {
    console.error('Impossible de récupérer l\'ID de la chambre créée', result);
    throw new Error('Erreur: ID de chambre non récupéré');
}
```

#### b) Sauvegarde de l'ID dans le formulaire
```javascript
// Sauvegarder l'ID de la chambre dans le formulaire pour référence
form.dataset.chambreId = chambreId;
```

#### c) Amélioration de `initImageUploader()`
- Ajout de validations avant initialisation
- Vérification de l'existence du container
- Destruction propre de l'ancien uploader
- Meilleure gestion des erreurs avec try/catch
- Logs de débogage détaillés

#### d) Gestion intelligente du clic sur l'onglet Images
```javascript
// Vérifier si l'uploader existe et a le bon chambreId
const currentChambreId = imageUploader?.getChambreId();

if (!imageUploader || currentChambreId !== editingChambre.id) {
    // Réinitialiser l'uploader avec le bon ID
    await initImageUploader(editingChambre.id);
}
```

### 2. Amélioration de `imageUploader.js`

#### a) Logs de débogage dans le constructeur
```javascript
console.log('ImageUploader créé avec chambreId:', this.chambreId);

if (!this.chambreId) {
    console.warn('⚠️ ImageUploader créé sans chambreId - l\'upload sera désactivé');
}
```

#### b) Logs détaillés dans `handleFiles()`
```javascript
console.log('handleFiles appelé, chambreId:', this.chambreId, 'nombre de fichiers:', files.length);

if (!this.chambreId) {
    console.error('❌ Pas de chambreId défini dans l\'uploader');
    showError('Veuillez d\'abord enregistrer la chambre avant d\'ajouter des images');
    return;
}
```

#### c) Nouvelles méthodes utilitaires
```javascript
/**
 * Mettre à jour le chambreId
 */
setChambreId(chambreId) {
    console.log('setChambreId appelé:', chambreId);
    this.chambreId = chambreId;
}

/**
 * Récupérer le chambreId
 */
getChambreId() {
    return this.chambreId;
}
```

#### d) Amélioration de `loadImages()`
```javascript
async loadImages(chambreId) {
    if (chambreId) {
        this.chambreId = chambreId;
        console.log('loadImages: chambreId mis à jour:', this.chambreId);
    }
    
    if (!this.chambreId) {
        console.warn('loadImages: Pas de chambreId disponible');
        return;
    }
    // ...
}
```

## Comment tester la correction

### Test 1 : Création d'une nouvelle chambre avec images

1. **Ouvrez la console du navigateur** (F12)
2. Connectez-vous à l'admin : http://localhost/AuPiedAvion/frontend/public/#/admin/login
3. Allez dans "Gestion des Chambres"
4. Cliquez sur "Ajouter une Chambre"
5. Remplissez tous les champs obligatoires :
   - Nom : "Test Upload Chambre"
   - Numéro : "999"
   - Type de lit : "Double"
   - Capacité : "2"
   - Prix/Nuit : "100"
6. Cliquez sur "Ajouter"
7. **Observez la console** - vous devriez voir :
   ```
   Résultat création chambre: {...}
   Chambre créée avec ID: [UN_NUMERO]
   Initialisation de l'uploader avec chambreId: [UN_NUMERO]
   Initialisation de l'ImageUploader avec chambreId: [UN_NUMERO]
   ImageUploader créé avec chambreId: [UN_NUMERO]
   ```
8. Vous serez automatiquement basculé sur l'onglet "Images"
9. **Sélectionnez une ou plusieurs images**
10. **Observez la console** - vous devriez voir :
    ```
    handleFiles appelé, chambreId: [UN_NUMERO], nombre de fichiers: 1
    Fichiers à uploader: ["nom_du_fichier.jpg"]
    ```
11. L'image devrait être uploadée avec succès ✅

### Test 2 : Modification d'une chambre existante

1. Dans la liste des chambres, cliquez sur "Modifier" pour une chambre existante
2. **Observez la console** :
   ```
   Initialisation de l'ImageUploader avec chambreId: [ID_CHAMBRE]
   ```
3. Cliquez sur l'onglet "Images"
4. **Observez la console** :
   ```
   Clic sur onglet images, chambre en cours: [ID_CHAMBRE]
   ChambreId actuel de l'uploader: [ID_CHAMBRE]
   Uploader déjà initialisé avec le bon chambreId
   ```
5. Ajoutez une nouvelle image
6. L'upload devrait fonctionner correctement ✅

### Test 3 : Basculement entre onglets après création

1. Créez une nouvelle chambre (comme dans Test 1)
2. Une fois sur l'onglet "Images", revenez sur l'onglet "Informations"
3. Modifiez un champ (par exemple le prix)
4. Cliquez sur "Enregistrer"
5. Cliquez à nouveau sur l'onglet "Images"
6. **Observez la console** - l'uploader devrait vérifier le chambreId
7. Ajoutez une image
8. L'upload devrait fonctionner ✅

## Débogage en cas de problème

Si le problème persiste, vérifiez dans la console :

1. **Après création de la chambre :**
   - Vérifiez que "Chambre créée avec ID: X" s'affiche
   - Vérifiez que X est un nombre valide (pas undefined ou null)

2. **Lors de l'initialisation de l'uploader :**
   - Vérifiez que "ImageUploader créé avec chambreId: X" s'affiche
   - Si vous voyez "⚠️ ImageUploader créé sans chambreId", c'est qu'il y a un problème

3. **Lors de la sélection d'images :**
   - Vérifiez que "handleFiles appelé, chambreId: X" s'affiche
   - Si vous voyez "❌ Pas de chambreId défini dans l'uploader", c'est là le problème

4. **Structure de la réponse API :**
   - Vérifiez dans "Résultat création chambre" que l'objet contient bien un `id`
   - Si l'ID est dans `data.id` au lieu de directement `id`, le code gère maintenant les deux cas

## Fichiers modifiés

- `frontend/src/pages/Admin/chambres.js` - Gestion de la page des chambres
- `frontend/src/components/imageUploader.js` - Composant d'upload d'images

## Prochaines étapes recommandées

1. **Tester avec différents navigateurs** (Chrome, Firefox, Edge)
2. **Vider le cache du navigateur** avant de tester
3. **Vérifier les logs du backend** si l'upload échoue côté serveur
4. **Tester avec différents types/tailles d'images**

## Notes importantes

- Les logs de console ont été ajoutés pour faciliter le débogage
- Ils peuvent être retirés en production si souhaité
- Le système est maintenant plus robuste avec de meilleures vérifications
- L'uploader se réinitialise automatiquement si nécessaire lors du basculement d'onglets

---

**Date de correction :** {{ DATE }}
**Fichiers impactés :** 2
**Temps estimé de test :** 10 minutes

