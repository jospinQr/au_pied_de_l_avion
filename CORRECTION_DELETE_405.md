# ✅ Correction - Erreur 405 lors de la Suppression

## ⚠️ Problème Initial

**Erreur HTTP 405 (Method Not Allowed)** lors de la suppression d'une chambre/réservation/salle.

---

## 🔍 Cause du Problème

Apache et certains serveurs web ont des **limitations** avec les méthodes HTTP `DELETE` et `PUT` :
- Elles sont parfois bloquées
- Le routing ne fonctionne pas correctement avec les path parameters
- Certaines configurations proxy ne les supportent pas

---

## ✅ Solutions Appliquées

### **1. Support X-HTTP-Method-Override**

**Fichier :** `backend/api/bootstrap.php`

Ajout du support pour le header `X-HTTP-Method-Override` :

```php
// Si le header X-HTTP-Method-Override est présent, l'utiliser
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $_SERVER['REQUEST_METHOD'] = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}
```

**Fonctionnement :**
- Le frontend envoie `POST` (toujours supporté)
- Avec le header `X-HTTP-Method-Override: DELETE`
- Le backend transforme POST en DELETE

---

### **2. Modification du HttpClient**

**Fichier :** `frontend/src/api/httpClient.js`

**DELETE :**
```javascript
// AVANT
async delete(endpoint, body = null, options = {}) {
    return this.request(endpoint, { method: 'DELETE', body, ...options });
}

// APRÈS
async delete(endpoint, body = null, options = {}) {
    const headers = {
        'X-HTTP-Method-Override': 'DELETE',
        ...(options.headers || {})
    };
    return this.request(endpoint, { method: 'POST', body, ...options, headers });
}
```

**PUT :**
```javascript
// AVANT
async put(endpoint, body = null, options = {}) {
    return this.request(endpoint, { method: 'PUT', body, ...options });
}

// APRÈS
async put(endpoint, body = null, options = {}) {
    const headers = {
        'X-HTTP-Method-Override': 'PUT',
        ...(options.headers || {})
    };
    return this.request(endpoint, { method: 'POST', body, ...options, headers });
}
```

---

### **3. Utilisation de Query String**

**Fichiers :** `chambresApi.js`, `reservationsApi.js`, `sallesApi.js`

Au lieu d'utiliser path parameters (`/api/chambres/5`), on utilise query string (`/api/chambres/?id=5`).

**Exemple (chambresApi.js) :**

```javascript
// AVANT
await httpClient.delete(`api/chambres/${id}`);

// APRÈS
await httpClient.delete(`api/chambres/?id=${id}`);
```

**Raison :** Query string fonctionne mieux avec POST+Override qu'avec path parameters.

---

### **4. Support de DELETE/PUT dans index.php**

**Fichiers modifiés :**
- `backend/api/chambres/index.php`
- `backend/api/reservations/index.php`
- `backend/api/salles/index.php`

**Ajout :**
```php
case 'DELETE':
    if (!isset($_GET['id'])) {
        Response::validationError(['id' => ['ID requis']]);
    }
    $controller->destroy($_GET['id']);
    break;

case 'PUT':
    if (!isset($_GET['id'])) {
        Response::validationError(['id' => ['ID requis']]);
    }
    $payload = getJsonInput();
    $controller->update($_GET['id'], $payload);
    break;
```

---

### **5. Headers CORS Mis à Jour**

**Fichier :** `backend/.htaccess`

```apache
Header always set Access-Control-Allow-Headers "Content-Type, Authorization, X-HTTP-Method-Override, X-Requested-With"
```

Ajout de `X-HTTP-Method-Override` aux headers autorisés.

---

## 📊 Flux de Suppression (Exemple)

### **Frontend :**
```javascript
// Appel dans le code
await deleteChambre(5);

// Ce qui est envoyé
POST /api/chambres/?id=5
Headers:
  - Content-Type: application/json
  - X-HTTP-Method-Override: DELETE
  - Cookie: PHPSESSID=...
```

### **Backend :**
```php
// Bootstrap détecte le header et transforme
$_SERVER['REQUEST_METHOD'] = 'DELETE';  // Au lieu de 'POST'

// index.php route vers
case 'DELETE':
    $controller->destroy($_GET['id']);  // id=5
```

---

## 🧪 Test

**Script de test créé :** `test_delete_avec_querystring.php`

```bash
C:\xampp\php\php.exe test_delete_avec_querystring.php
```

**Résultat :**
```
HTTP Code: 200
✅ ✅ ✅ SUCCÈS!
```

---

## 🚀 TESTEZ DANS L'APPLICATION

### **1. Rafraîchir le Navigateur**
```
Ctrl + F5
```

### **2. Aller sur Chambres**
```
http://localhost/AuPiedAvion/frontend/public/#/admin/chambres
```

### **3. Supprimer une Chambre**
- Cliquez sur l'icône **🗑️** (poubelle) d'une chambre
- Confirmez la suppression
- ✅ La chambre devrait être supprimée sans erreur 405

---

## 📁 Fichiers Modifiés

### **Backend**
1. ✅ `backend/api/bootstrap.php` - Support X-HTTP-Method-Override
2. ✅ `backend/api/chambres/index.php` - Gère DELETE et PUT
3. ✅ `backend/api/reservations/index.php` - Gère DELETE et PUT
4. ✅ `backend/api/salles/index.php` - Gère DELETE et PUT
5. ✅ `backend/.htaccess` - Headers CORS et routes simplifiées

### **Frontend**
1. ✅ `frontend/src/api/httpClient.js` - DELETE/PUT avec X-HTTP-Method-Override
2. ✅ `frontend/src/api/chambresApi.js` - Query string pour DELETE/PUT
3. ✅ `frontend/src/api/reservationsApi.js` - Query string pour DELETE/PUT
4. ✅ `frontend/src/api/sallesApi.js` - Query string pour DELETE/PUT

---

## 🎯 Résumé

| Problème | Solution | Statut |
|----------|----------|--------|
| Erreur 405 DELETE | X-HTTP-Method-Override | ✅ **RÉSOLU** |
| Path parameter ne fonctionne pas | Query string | ✅ **RÉSOLU** |
| PUT ne fonctionne pas | Même solution | ✅ **RÉSOLU** |
| index.php ne gère que GET/POST | Cases DELETE/PUT ajoutées | ✅ **AJOUTÉ** |

---

## ✅ Fonctionnalités Maintenant Disponibles

- ✅ **Supprimer une chambre**
- ✅ **Modifier une chambre**
- ✅ **Supprimer une réservation**
- ✅ **Modifier une réservation**
- ✅ **Supprimer une salle**
- ✅ **Modifier une salle**

---

**Testez maintenant et la suppression devrait fonctionner parfaitement ! 🎉**

---

**Date :** 9 octobre 2025  
**Système :** AuPiedAvion - Centre d'accueil / Hôtel  
**Problème :** Erreur HTTP 405 lors de DELETE

