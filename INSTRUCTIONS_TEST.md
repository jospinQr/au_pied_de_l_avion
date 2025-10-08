# 🧪 Instructions de test de l'API AuPiedAvion

## Prérequis
- Serveur web (Apache/Nginx) avec PHP 7.4+
- MySQL 5.7+ ou MariaDB
- cURL (optionnel)
- Postman (optionnel)

## 1. Configuration de la base de données

### Option A : Script automatique
```bash
# Exécutez le script de configuration
setup_database.bat
```

### Option B : Manuel
1. Ouvrez phpMyAdmin ou votre client MySQL
2. Créez une base de données nommée `aupiedavion`
3. Importez le fichier `database/schema.sql`

## 2. Configuration du serveur web

### XAMPP/WAMP
1. Copiez le dossier `AuPiedAvion` dans `htdocs` (XAMPP) ou `www` (WAMP)
2. Démarrez Apache et MySQL
3. Accédez à `http://localhost/AuPiedAvion/backend/test_api.php`

### Serveur local
1. Placez le projet dans votre répertoire web
2. Configurez un virtual host pointant vers le dossier `backend`
3. Assurez-vous que mod_rewrite est activé

## 3. Tests disponibles

### A. Test via navigateur
- **URL** : `http://localhost/AuPiedAvion/backend/test_api.php`
- **Description** : Page de test qui vérifie la connexion DB et les modèles

### B. Test via cURL
```bash
# Exécutez le script de test
test_curl.bat

# Ou manuellement :
curl -X GET "http://localhost/AuPiedAvion/backend/api/chambres"
```

### C. Test via Postman
1. Ouvrez Postman
2. Importez le fichier `postman_collection.json`
3. Exécutez les requêtes de la collection "AuPiedAvion API"

## 4. Tests spécifiques

### Test de connexion admin
```bash
curl -X POST "http://localhost/AuPiedAvion/backend/api/auth/login" \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

### Test de récupération des chambres
```bash
curl -X GET "http://localhost/AuPiedAvion/backend/api/chambres"
```

### Test de disponibilité
```bash
curl -X GET "http://localhost/AuPiedAvion/backend/api/chambres/available?date_debut=2024-01-01&date_fin=2024-01-02"
```

### Test de création de réservation
```bash
curl -X POST "http://localhost/AuPiedAvion/backend/api/reservations/create" \
  -H "Content-Type: application/json" \
  -d '{
    "type":"chambre",
    "chambre_id":1,
    "nom_client":"Test Client",
    "email_client":"test@example.com",
    "telephone":"0123456789",
    "date_debut":"2024-01-01 14:00:00",
    "date_fin":"2024-01-03 11:00:00",
    "nombre_personnes":2
  }'
```

## 5. Réponses attendues

### Succès (200)
```json
{
  "success": true,
  "status": 200,
  "data": [...],
  "message": "Opération réussie"
}
```

### Erreur de validation (422)
```json
{
  "success": false,
  "status": 422,
  "data": {
    "errors": {
      "nom": ["Le champ nom est obligatoire"]
    }
  },
  "message": "Erreurs de validation"
}
```

### Non autorisé (401)
```json
{
  "success": false,
  "status": 401,
  "data": null,
  "message": "Non autorisé"
}
```

## 6. Dépannage

### Erreur de connexion à la base de données
- Vérifiez que MySQL est démarré
- Vérifiez les identifiants dans `backend/config/database.php`
- Vérifiez que la base `aupiedavion` existe

### Erreur 500
- Activez l'affichage des erreurs PHP
- Vérifiez les logs d'erreur du serveur web
- Vérifiez les permissions des fichiers

### Erreur 404
- Vérifiez que mod_rewrite est activé
- Vérifiez la configuration du .htaccess
- Vérifiez l'URL de base

### CORS
- L'API est configurée pour accepter les requêtes depuis `localhost:3000`
- Modifiez `CORS_ALLOWED_ORIGINS` dans `backend/config/config.php` si nécessaire

## 7. Données de test

Après l'import du schema.sql, vous aurez :
- **Utilisateur admin** : `admin` / `admin123`
- **4 chambres** d'exemple avec différents prix et équipements
- **4 salles** d'exemple avec différentes configurations
- **Paramètres** du site pré-configurés

## 8. Prochaines étapes

Une fois les tests validés :
1. L'API est prête pour le front-end React
2. Vous pouvez commencer le développement de l'interface utilisateur
3. Les endpoints sont documentés et fonctionnels
