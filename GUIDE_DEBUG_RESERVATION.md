# 🔍 Guide de Debug - Conflit de Réservation

## ⚠️ Problème Actuel

Message d'erreur : **"Conflit de réservation : la ressource n'est pas disponible pour cette période"**

Mais aucune réservation n'existe dans la base de données ! 🤔

---

## 🛠️ Outils de Debug Ajoutés

### **Logs Détaillés**

Des logs ont été ajoutés dans `backend/models/Reservation.php` pour tracer :

1. ✅ Type de réservation (chambre/salle)
2. ✅ ID de la ressource (chambre_id ou salle_id)
3. ✅ Dates de début et fin
4. ✅ Résultat de la vérification de conflit
5. ✅ Nombre de conflits trouvés

---

## 🧪 Procédure de Test

### **Étape 1 : Ouvrir le Moniteur de Logs**

**Double-cliquez sur :** `voir_logs_reservation.bat`

Laissez cette fenêtre ouverte.

---

### **Étape 2 : Rafraîchir le Navigateur**

```
Ctrl + F5
```

Sur la page : `http://localhost/AuPiedAvion/frontend/public/#/reserver`

---

### **Étape 3 : Faire une Réservation de Test**

1. **Sélectionnez une chambre** (n'importe laquelle)
2. **Choisissez des dates futures** (ex: demain 14h → après-demain 12h)
3. **Remplissez les informations client**
4. **Cliquez sur "Réserver"**

---

### **Étape 4 : Observer les Logs**

Dans la fenêtre `voir_logs_reservation.bat`, vous devriez voir :

```
=== CREATE SAFE RESERVATION ===
Type: chambre
Chambre ID: 1
Salle ID: 
Date début: 2025-10-10 14:00:00
Date fin: 2025-10-11 12:00:00
Resource ID pour vérification: 1

[hasConflict] Type: chambre, ResourceID: 1
[hasConflict] Date début: 2025-10-10 14:00:00, Date fin: 2025-10-11 12:00:00
[hasConflict] SQL: SELECT COUNT(*) as cnt FROM reservations...
[hasConflict] Nombre de conflits trouvés: 0
[hasConflict] Résultat: OK

✅ Pas de conflit détecté
```

---

## 🐛 Problèmes Possibles et Solutions

### **Problème 1 : Resource ID est NULL**

**Log :**
```
Resource ID pour vérification: 
[hasConflict] ❌ Resource ID est NULL!
```

**Cause :** La chambre/salle n'est pas sélectionnée correctement

**Solution :** Vérifiez que le champ chambre_id/salle_id est bien envoyé

---

### **Problème 2 : Dates dans un mauvais format**

**Log :**
```
Date début: NULL
Date fin: NULL
```

**Cause :** Conversion des dates a échoué

**Solution :** Vérifiez le format datetime-local dans le formulaire

---

### **Problème 3 : Conflit fantôme**

**Log :**
```
[hasConflict] Nombre de conflits trouvés: 1
[hasConflict] Résultat: CONFLIT
```

**Cause :** Une réservation existe vraiment

**Solution :** Nettoyez la base de données :
```sql
DELETE FROM reservations WHERE statut = 'en_attente';
```

---

## 🔧 Corrections Possibles

### **Si chambre_id est NULL :**

**Problème potentiel dans le frontend :**

```javascript
// Vérifiez que la valeur est bien un nombre
chambre_id: type === 'chambre' ? parseInt(formData.get('chambre_id')) : null,
```

**Correction dans `frontend/src/pages/reserver.js` :**

<function_calls>
<invoke name="search_replace">
<parameter name="file_path">frontend/src/pages/reserver.js





