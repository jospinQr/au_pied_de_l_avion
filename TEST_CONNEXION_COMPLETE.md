# 🔍 Guide de Test de Connexion Complet

## ✅ Corrections Apportées

1. **Sessions PHP activées** dans `backend/api/bootstrap.php`
2. **Credentials inclus** dans les requêtes (`credentials: 'include'`)
3. **CORS configuré** pour accepter les cookies cross-origin
4. **Headers CORS** avec `Access-Control-Allow-Credentials: true`

## 🧪 Tests à Effectuer

### Test 1: Vider le Cache du Navigateur

**Important !** Avant de tester, videz le cache :
1. Ouvrez Chrome/Firefox
2. Appuyez sur `Ctrl + Shift + Delete`
3. Cochez "Cookies et données de site" et "Images et fichiers en cache"
4. Cliquez sur "Effacer les données"

### Test 2: Tester avec la Console du Navigateur

1. **Ouvrir la page de connexion :**
   ```
   http://localhost/AuPiedAvion/frontend/public/#/admin/login
   ```

2. **Ouvrir la Console (F12)**
   - Aller dans l'onglet "Network" ou "Réseau"
   - Cocher "Preserve log" pour garder les logs

3. **Se connecter :**
   - Username: `admin`
   - Password: `admin123`
   - Cliquer sur "Se connecter"

4. **Vérifier dans Network :**
   - Chercher la requête `login.php`
   - Cliquer dessus
   - Vérifier l'onglet "Response" :
     ```json
     {
       "success": true,
       "status": 200,
       "data": {
         "user": {
           "username": "admin",
           "role": "super_admin"
         }
       },
       "message": "Connexion réussie"
     }
     ```
   - Vérifier l'onglet "Headers" :
     - Request Headers doit contenir `Cookie: PHPSESSID=...`
     - Response Headers doit contenir `Set-Cookie: PHPSESSID=...`

### Test 3: Vérifier les Cookies

1. **Dans la Console (F12) :**
   - Aller dans l'onglet "Application" (Chrome) ou "Stockage" (Firefox)
   - Regarder "Cookies" → `http://localhost`
   - Vous devriez voir : `PHPSESSID` avec une valeur

2. **Si le cookie n'est pas là :**
   - Le problème vient du navigateur qui bloque les cookies
   - Solution : Voir section "Problèmes Courants"

### Test 4: Vérifier la Redirection

Après connexion réussie :
- ✅ Vous devriez voir "Connexion réussie !"
- ✅ Redirection automatique vers `/admin/dashboard`
- ✅ Le tableau de bord s'affiche

## 🐛 Problèmes Courants et Solutions

### Problème 1: "Erreur de connexion"

**Symptômes :** Message d'erreur générique après connexion

**Solutions :**
```bash
# 1. Videz le cache navigateur (Ctrl + Shift + Delete)

# 2. Redémarrez Apache dans XAMPP

# 3. Testez l'API directement
C:\xampp\php\php.exe test_api_login.php

# 4. Vérifiez les logs Apache
type C:\xampp\apache\logs\error.log | findstr /i "error"
```

### Problème 2: "Identifiants invalides" (alors qu'ils sont corrects)

**Symptômes :** Code 401 même avec les bons identifiants

**Solutions :**
```bash
# Réinitialisez le mot de passe
.\fix_admin_password.bat

# Testez les identifiants
.\test_login.bat
```

### Problème 3: Page se recharge sans message

**Symptômes :** La page se recharge mais rien ne se passe

**Cause :** Problème de session/cookie

**Solutions :**

1. **Vérifiez la configuration PHP :**
   ```bash
   C:\xampp\php\php.exe -i | findstr session.cookie
   ```

2. **Modifiez `php.ini` si nécessaire :**
   ```ini
   session.cookie_samesite = "Lax"
   session.cookie_secure = 0
   session.cookie_httponly = 1
   ```

3. **Redémarrez Apache après modification**

### Problème 4: Cookies bloqués par le navigateur

**Chrome/Edge :**
1. Paramètres → Confidentialité et sécurité
2. Cookies et autres données de site
3. Autoriser tous les cookies (temporairement pour test)

**Firefox :**
1. about:preferences#privacy
2. Protection renforcée contre le pistage : Désactivée (temporairement)

## 🔧 Tests Avancés

### Test de Session avec cURL

```bash
# Test 1: Login et récupérer le cookie
curl -c cookies.txt -X POST http://localhost/AuPiedAvion/backend/api/auth/login.php -H "Content-Type: application/json" -d "{\"username\":\"admin\",\"password\":\"admin123\"}"

# Test 2: Vérifier l'auth avec le cookie
curl -b cookies.txt http://localhost/AuPiedAvion/backend/api/auth/me.php

# Le Test 2 devrait retourner les infos de l'utilisateur si la session fonctionne
```

### Test JavaScript Console

Ouvrez la console (F12) et collez :

```javascript
// Test de connexion
fetch('http://localhost/AuPiedAvion/backend/api/auth/login.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    credentials: 'include',
    body: JSON.stringify({
        username: 'admin',
        password: 'admin123'
    })
})
.then(res => res.json())
.then(data => console.log('Réponse:', data))
.catch(err => console.error('Erreur:', err));

// Attendre 2 secondes puis tester si on est connecté
setTimeout(() => {
    fetch('http://localhost/AuPiedAvion/backend/api/auth/me.php', {
        credentials: 'include'
    })
    .then(res => res.json())
    .then(data => console.log('User connecté:', data))
    .catch(err => console.error('Erreur:', err));
}, 2000);
```

**Résultat attendu :**
```
Réponse: {success: true, status: 200, data: {user: {...}}, message: "Connexion réussie"}
User connecté: {success: true, status: 200, data: {user: {...}}}
```

## 📊 Checklist Complète

Avant de dire "ça ne marche pas", vérifiez :

- [ ] XAMPP est démarré (Apache + MySQL verts)
- [ ] La base de données `aupiedavion` existe
- [ ] L'utilisateur `admin` existe (test_login.bat ✓)
- [ ] Le cache navigateur est vidé
- [ ] Les cookies sont autorisés
- [ ] La console ne montre pas d'erreurs 404 ou 500
- [ ] L'URL est bien `http://localhost` (pas `127.0.0.1`)
- [ ] Le fichier `backend/api/bootstrap.php` contient `session_start()`
- [ ] Les identifiants sont en minuscules : `admin` / `admin123`

## 🎯 Test Final Simple

**Commande rapide pour tout tester :**

```bash
# Depuis le dossier du projet
test_login.bat
```

Si tous les tests passent (✓), alors l'API fonctionne. Le problème vient du frontend/navigateur.

## 📞 Aide Supplémentaire

Si le problème persiste après tous ces tests :

1. **Prenez une capture d'écran** de la console (F12 → Network → login.php)
2. **Copiez le message d'erreur exact**
3. **Vérifiez les logs** : `C:\xampp\apache\logs\error.log`

---

**Dernière mise à jour:** Après correction des sessions  
**Version:** 2.0.0








