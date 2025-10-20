# 🗄️ Recréation Complète de la Base de Données

## 🎯 Objectif

Vous voulez repartir sur une base de données propre et fonctionnelle.

Ce script SQL **supprime et recrée** toute la base de données avec la structure actuelle du projet.

---

## ⚠️ ATTENTION - OPÉRATION DESTRUCTIVE

Cette opération va **SUPPRIMER TOUTES VOS DONNÉES** !

### Ce qui sera supprimé :
- ❌ Toutes les chambres
- ❌ Toutes les réservations
- ❌ Tous les utilisateurs (sauf admin recréé)
- ❌ Toutes les images de chambres
- ❌ Tous les messages de contact
- ❌ TOUT le contenu actuel

### Ce qui sera créé :
- ✅ 8 tables propres et fonctionnelles
- ✅ 1 utilisateur admin (admin/admin123)
- ✅ 4 chambres d'exemple
- ✅ 4 salles de réunion d'exemple
- ✅ Paramètres du site

---

## 📦 Structure de la nouvelle base

### Tables créées (8 au total) :

1. **`users`** - Utilisateurs administrateurs
   - username, email, password, role, is_active
   - 1 admin par défaut

2. **`chambres`** - Chambres de l'hôtel
   - numero_chambre (UNIQUE), nom, description, capacite, prix_nuit
   - statut, equipements (JSON), superficie, lit_type, vue_type
   - 4 chambres d'exemple

3. **`chambre_images`** - Galerie d'images des chambres
   - chambre_id, image_path, image_thumbnail
   - is_primary, ordre, alt_text

4. **`salles`** - Salles de réunion
   - nom, description, capacite, prix_heure
   - equipements (JSON), superficie, configuration
   - 4 salles d'exemple

5. **`reservations`** - Réservations
   - type (chambre/salle), chambre_id, salle_id
   - nom_client, email_client, telephone
   - date_debut, date_fin, prix_total, statut

6. **`disponibilites`** - Gestion des créneaux
   - chambre_id, salle_id, date_debut, date_fin
   - statut, reservation_id

7. **`messages_contact`** - Messages des visiteurs
   - nom, email, telephone, sujet, message, statut

8. **`parametres`** - Configuration du site
   - cle, valeur, description
   - 6 paramètres par défaut

---

## 🚀 LANCER LA RECRÉATION

### Étape 1 : Lancer le script

```
Double-cliquez sur : recreer_base_donnees.bat
```

### Étape 2 : Confirmer l'opération

Le script vous demandera de confirmer car c'est une opération destructive.

### Étape 3 : Choisir la méthode

#### Option 1 : phpMyAdmin (RECOMMANDÉ) ⭐

**Avantages** :
- ✅ Interface graphique
- ✅ Messages d'erreur clairs
- ✅ Possibilité de vérifier avant exécution

**Étapes** :
1. phpMyAdmin s'ouvre dans le navigateur
2. Le script SQL s'ouvre dans Notepad
3. Copiez **TOUT** le script (Ctrl+A, Ctrl+C)
4. Dans phpMyAdmin > Onglet "SQL"
5. Collez le script
6. Cliquez "Exécuter"
7. Vérifiez les messages de succès

#### Option 2 : Ligne de commande MySQL (Avancé)

**Avantages** :
- ✅ Plus rapide
- ✅ Automatique

**Inconvénients** :
- ❌ Nécessite MySQL dans le PATH
- ❌ Moins de retour visuel

---

## ✅ Vérification après exécution

### Dans phpMyAdmin, vous devriez voir :

```
✅ Base de données créée
✅ Table users créée
✅ Table chambres créée
✅ Table chambre_images créée
✅ Table salles créée
✅ Table reservations créée
✅ Table disponibilites créée
✅ Table messages_contact créée
✅ Table parametres créée
✅ Utilisateur admin créé (admin/admin123)
✅ Chambres d'exemple créées
✅ Salles de réunion créées
✅ Paramètres du site créés

════════════════════════════════════════
📊 RÉSUMÉ DE LA BASE DE DONNÉES
════════════════════════════════════════
Tables créées : 8

Détails des tables :
• users : 1
• chambres : 4
• chambre_images : 0
• salles : 4
• reservations : 0
• disponibilites : 0
• messages_contact : 0
• parametres : 6

✅ BASE DE DONNÉES CRÉÉE AVEC SUCCÈS !
Username: admin
Password: admin123
```

---

## 📋 Après la recréation

### 1. Redémarrer Apache (recommandé)

- Ouvrez le panneau de contrôle XAMPP
- Cliquez sur "Stop" pour Apache
- Attendez 2-3 secondes
- Cliquez sur "Start" pour Apache

### 2. Vider le cache du navigateur

- **Ctrl+Shift+Delete** OU
- **F12** > Clic droit sur Actualiser > "Vider le cache et actualiser de force"

### 3. Se connecter à l'admin

URL : http://localhost/AuPiedAvion/frontend/public/#/admin/login

Identifiants :
- **Username** : `admin`
- **Password** : `admin123`

### 4. Tester la création de chambre

1. Allez dans "Gestion des Chambres"
2. Cliquez sur "Ajouter une Chambre"
3. Remplissez le formulaire
4. Créez la chambre
5. **Vérifiez dans la console (F12)** :
   ```javascript
   === RÉSULTAT CRÉATION CHAMBRE ===
   result.id: 5  (ou un autre numéro)
   ✅ Chambre créée avec ID: 5
   ```
6. Uploadez des images
7. Ça devrait fonctionner ! 🎉

---

## 🔧 Contenu des données de test

### Utilisateur admin

| Username | Email | Password | Role |
|----------|-------|----------|------|
| admin | admin@aupiedavion.com | admin123 | super_admin |

### Chambres d'exemple

| N° | Nom | Capacité | Prix/nuit | Type de lit | Vue |
|----|-----|----------|-----------|-------------|-----|
| CH-001 | Chambre Standard | 2 | 89.00 € | Double | Jardin |
| CH-002 | Chambre Deluxe | 2 | 129.00 € | King | Jardin |
| CH-003 | Suite Familiale | 4 | 199.00 € | Double | Jardin |
| CH-004 | Chambre Vue Mer | 2 | 159.00 € | King | Mer |

### Salles de réunion

| Nom | Capacité | Prix/heure | Configuration |
|-----|----------|------------|---------------|
| Salle de Réunion A | 12 | 45.00 € | Théâtre |
| Salle de Réunion B | 20 | 55.00 € | Classe |
| Salle de Conférence | 50 | 85.00 € | Théâtre |
| Espace Coworking | 8 | 25.00 € | Réception |

### Paramètres du site

- site_nom : AuPiedAvion
- site_email : contact@aupiedavion.com
- site_telephone : +33 1 23 45 67 89
- site_adresse : 123 Avenue de la Paix, 75000 Paris
- reservation_email : reservations@aupiedavion.com
- admin_email : admin@aupiedavion.com

---

## 🎯 Pourquoi recréer la base ?

### Avantages :

1. ✅ **Base propre** - Pas de données corrompues
2. ✅ **Structure à jour** - Toutes les colonnes nécessaires
3. ✅ **Pas de triggers** - Qui pourraient causer des problèmes
4. ✅ **Index optimisés** - Performances améliorées
5. ✅ **AUTO_INCREMENT correct** - Génération d'ID fiable

### Inconvénients :

1. ❌ **Perte des données** - Toutes vos données actuelles
2. ❌ **Images perdues** - Les références d'images seront perdues
3. ❌ **Réservations perdues** - Historique effacé

---

## 🛡️ Sauvegarde (optionnel)

Si vous voulez sauvegarder vos données avant :

### Via phpMyAdmin :
1. Sélectionnez la base `aupiedavion`
2. Onglet "Exporter"
3. Méthode "Rapide"
4. Format "SQL"
5. Cliquez "Exporter"
6. Sauvegardez le fichier `.sql`

### Via ligne de commande :
```bash
mysqldump -u root -p aupiedavion > backup_aupiedavion.sql
```

---

## 📁 Fichiers créés

| Fichier | Description |
|---------|-------------|
| **`recreer_base_donnees.bat`** | Script à lancer |
| **`database/recreer_base_complete.sql`** | Script SQL complet |
| **`RECREATION_BASE_DONNEES.md`** | Ce document |

---

## 🆘 En cas de problème

### Problème 1 : Erreur "Access denied"

**Solution** : Vérifiez que MySQL est bien démarré dans XAMPP

### Problème 2 : Tables déjà existantes

**Solution** : Le script DROP DATABASE supprime tout, donc ça ne devrait pas arriver

### Problème 3 : Erreur de syntaxe

**Solution** : Assurez-vous de copier **TOUT** le script SQL, y compris la première ligne

### Problème 4 : Après recréation, toujours le même problème

**Causes possibles** :
- Le cache du navigateur n'a pas été vidé
- Apache n'a pas été redémarré
- Le problème ne venait pas de la BD

**Actions** :
1. Videz le cache (Ctrl+Shift+Delete)
2. Redémarrez Apache
3. Lancez `test_base_donnees.bat` > Option 1 (Test PHP)
4. Vérifiez si la création fonctionne maintenant

---

## 🚀 ACTION IMMÉDIATE

**Lancez maintenant :**

```
recreer_base_donnees.bat
```

**Suivez les instructions à l'écran !**

Après la recréation, testez la création de chambre et dites-moi si ça fonctionne ! 🎯

