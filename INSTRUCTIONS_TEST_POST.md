# 🔍 Instructions de Test - Problème POST → GET

## 📊 Problème confirmé

Les logs backend montrent que la requête arrive en **GET** au lieu de **POST** :

```
Méthode HTTP: GET          ← ❌ DEVRAIT ÊTRE POST
→ Appel GET index()        ← ❌ Appelle index() au lieu de store()
```

**Résultat** : La liste complète des chambres est renvoyée au lieu de la chambre créée.

## ✅ Corrections appliquées

1. **`.htaccess`** - Ajout de flags pour préserver la méthode HTTP
2. **`httpClient.js`** - Ajout de logs détaillés pour tracer les requêtes

## 🚀 LANCER LE TEST MAINTENANT

### **Étape 1 : Lancer le script**

```
Double-cliquez sur : fix_post_method.bat
```

Ce script va :
- ✅ Redémarrer Apache avec la nouvelle configuration
- ✅ Vous guider étape par étape
- ✅ Ouvrir l'interface admin

### **Étape 2 : Préparer la console**

1. **Ouvrez la Console** (F12) **AVANT** de créer la chambre
2. **Videz le cache** :
   - **Ctrl+Shift+Delete** OU
   - **F12** > Clic droit sur Actualiser > "Vider le cache et actualiser de force"

### **Étape 3 : Créer une chambre**

1. Connectez-vous à l'admin
2. Allez dans "Gestion des Chambres"
3. Cliquez sur "Ajouter une Chambre"
4. Remplissez le formulaire
5. Cliquez sur "Ajouter"
6. **Observez attentivement la console**

## 📋 Ce que vous devez voir dans la console

### ✅ SI LE CORRECTIF FONCTIONNE :

```javascript
🔵 HTTP POST: api/chambres
📦 Body: {nom: "...", numero_chambre: "...", ...}
🌐 Requête HTTP: {
  method: "POST",              ← POST envoyé
  url: "http://localhost/AuPiedAvion/backend/api/chambres",
  hasBody: true
}
📥 Réponse reçue: {
  status: 201,                 ← Code 201 (Created)
  statusText: "Created",
  url: "..."
}

=== RÉSULTAT CRÉATION CHAMBRE ===
result.id: 8                   ← ID trouvé !
✅ Chambre créée avec ID: 8
```

### ❌ SI LE PROBLÈME PERSISTE :

```javascript
🔵 HTTP POST: api/chambres
📦 Body: {nom: "...", ...}
🌐 Requête HTTP: {
  method: "POST",              ← POST envoyé côté client
  url: "http://localhost/AuPiedAvion/backend/api/chambres",
  hasBody: true
}
📥 Réponse reçue: {
  status: 200,                 ← 200 au lieu de 201 (liste GET)
  ...
}

=== RÉSULTAT CRÉATION CHAMBRE ===
result.id: undefined
result.data: undefined
Contenu: [array de toutes les chambres]  ← Liste complète
❌ ID NON TROUVÉ
```

## 🔍 Vérification dans les logs Apache

Ouvrez : `C:\xampp\apache\logs\error.log`

Cherchez les dernières lignes avec :

### ✅ SI LE CORRECTIF FONCTIONNE :

```
=== CHAMBRES INDEX.PHP ===
Méthode HTTP: POST           ← POST reçu
→ Appel POST store()         ← Appelle store()
Payload reçu: {...}
=== CRÉATION CHAMBRE ===
ID créé: 8
Chambre récupérée: {...}
ID dans l'objet: 8
```

### ❌ SI LE PROBLÈME PERSISTE :

```
=== CHAMBRES INDEX.PHP ===
Méthode HTTP: GET            ← Toujours GET
→ Appel GET index()          ← Appelle index()
```

## 🎯 Scénarios possibles

### Scénario A : POST envoyé mais GET reçu

**Symptôme** :
- Console : `method: "POST"` ✅
- Logs Apache : `Méthode HTTP: GET` ❌

**Cause** : Une redirection HTTP (301/302) entre le client et le serveur convertit le POST en GET.

**Solutions possibles** :
1. Vérifier s'il y a un trailing slash manquant/en trop dans l'URL
2. Vérifier la configuration Apache (mod_rewrite)
3. Vérifier si CORS fait une redirection

### Scénario B : GET envoyé depuis le client

**Symptôme** :
- Console : `method: "GET"` ❌
- Logs Apache : `Méthode HTTP: GET` ❌

**Cause** : Le `httpClient` n'envoie pas correctement le POST.

**Solution** : Vérifier pourquoi `post()` n'utilise pas la méthode POST.

### Scénario C : Tout fonctionne !

**Symptôme** :
- Console : `method: "POST"`, `status: 201`, `result.id: 8` ✅
- Logs Apache : `Méthode HTTP: POST`, `ID créé: 8` ✅

**Résultat** : Vous pouvez maintenant uploader des images immédiatement ! 🎉

## 📤 Informations à m'envoyer

Si le problème persiste, copiez et envoyez :

### 1. De la console du navigateur :

```
🔵 HTTP POST: ...
📦 Body: ...
🌐 Requête HTTP: {...}
📥 Réponse reçue: {...}
=== RÉSULTAT CRÉATION CHAMBRE ===
...
```

### 2. Des logs Apache (dernières lignes) :

```
=== CHAMBRES INDEX.PHP ===
Méthode HTTP: ...
REQUEST_URI: ...
→ Appel ... 
```

### 3. Capture d'écran (optionnel)

## 🔧 Actions selon les résultats

### Si POST → GET (Scénario A)

Je devrai vérifier :
- La configuration Apache (AllowOverride)
- Les règles .htaccess (redirection)
- Le trailing slash dans l'URL

### Si GET envoyé (Scénario B)

Je devrai vérifier :
- Le httpClient.js
- La fonction createChambre()
- Le buildURL()

### Si tout fonctionne (Scénario C)

🎉 **SUCCÈS !** Le correctif a fonctionné !

Vous pouvez :
- ✅ Créer des chambres
- ✅ Uploader des images immédiatement
- ✅ Gérer vos chambres normalement

---

## 🚀 LANCEZ fix_post_method.bat MAINTENANT !

Et envoyez-moi les résultats (console + logs) !

