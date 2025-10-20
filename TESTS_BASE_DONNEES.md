# 🗄️ Tests de la Base de Données

## 🎯 Objectif

Vous soupçonnez que le problème vient de la base de données. Excellente intuition !

Ces scripts vont tester directement la BD pour identifier le problème.

---

## 🚀 LANCER LES TESTS

```
Double-cliquez sur : test_base_donnees.bat
```

**Menu proposé :**
1. Test PHP direct (RECOMMANDÉ - commencez par celui-ci)
2. Vérifier la structure SQL
3. Corriger la table chambres
4. Annuler

---

## 📋 Test 1 : PHP Direct (RECOMMANDÉ)

### Ce que ça fait :
- Se connecte à la BD
- Crée une chambre de test
- Récupère son ID
- Affiche toute la structure
- Supprime la chambre de test

### Comment interpréter les résultats :

#### ✅ SI VOUS VOYEZ :
```
✅ INSERTION RÉUSSIE !
ID de la chambre créée : 8
✅ L'ID est bien présent dans l'objet : 8
response.data.id existe : ✅ OUI - Valeur: 8
```

**→ La BD fonctionne correctement !**  
**→ Le problème vient du contrôleur ou du routage**

#### ❌ SI VOUS VOYEZ :
```
❌ PROBLÈME : L'ID n'est pas présent ou ne correspond pas !
OU
response.data.id existe : ❌ NON
```

**→ Le problème vient de la BD !**  
**→ Lancez le Test 3 (Correction de la table)**

---

## 📋 Test 2 : Vérifier la structure SQL

### Ce que ça fait :
- Affiche la structure de la table
- Liste les indexes
- Liste les triggers (qui pourraient intercepter les INSERT)
- Compte les chambres

### Comment le faire :
1. Le script ouvre phpMyAdmin
2. Sélectionnez la base `aupiedavion`
3. Onglet "SQL"
4. Copiez le contenu de `database/verifier_structure_chambres.sql`
5. Exécutez

### Que chercher :
- **Triggers** : S'il y en a, ils pourraient modifier le comportement
- **Structure** : Vérifier que tous les champs sont corrects
- **AUTO_INCREMENT** : Vérifier qu'il fonctionne

---

## 📋 Test 3 : Corriger la table (SI NÉCESSAIRE)

⚠️ **ATTENTION** : Ce script modifie la table !

### Ce qu'il fait :
1. ✅ **Crée une sauvegarde** `chambres_backup` (vos données sont en sécurité)
2. Supprime les triggers s'il y en a
3. Recrée la table avec la bonne structure
4. Restaure toutes vos données
5. Réinitialise l'AUTO_INCREMENT
6. Teste une insertion

### Comment le faire :
1. Le script ouvre phpMyAdmin
2. Sélectionnez la base `aupiedavion`
3. Onglet "SQL"
4. Copiez **TOUT** le contenu de `database/corriger_table_chambres.sql`
5. Exécutez
6. Vérifiez les messages de succès

### Messages attendus :
```
✅ Sauvegarde créée (X chambres)
✅ Triggers supprimés
✅ Table chambres recréée
✅ Données restaurées (X chambres)
✅ AUTO_INCREMENT réinitialisé
✅ Chambre test créée (ID: X)
✅ Chambre test supprimée
✅ Script de correction terminé avec succès !
```

### Après la correction :
1. Retournez dans l'application
2. Essayez de créer une chambre
3. Vérifiez si l'ID est maintenant récupéré

---

## 🔍 Diagnostic selon les résultats

### Cas A : Test PHP OK, mais API KO

**Symptôme** :
- Test PHP : ✅ ID récupéré correctement
- API : ❌ Liste de toutes les chambres au lieu de la chambre créée

**Problème** : Le contrôleur ou le routage

**Solution** : Le problème vient du fait que la méthode POST est convertie en GET

**Actions** :
1. Vérifiez les logs Apache : `C:\xampp\apache\logs\error.log`
2. Cherchez : "Méthode HTTP: GET" (devrait être POST)
3. Relancez `fix_post_method.bat`

---

### Cas B : Test PHP KO, BD problématique

**Symptôme** :
- Test PHP : ❌ ID non récupéré ou problème d'insertion
- Erreurs SQL

**Problème** : La structure de la table ou un trigger

**Solution** : Corriger la table

**Actions** :
1. Lancez le Test 3 (Correction de la table)
2. Vérifiez que tout se passe bien
3. Refaites le Test 1 pour confirmer
4. Testez dans l'application

---

### Cas C : Tout fonctionne en test mais pas dans l'app

**Symptôme** :
- Test PHP : ✅ OK
- Logs Apache : "Méthode HTTP: POST" ✅
- API : ❌ Toujours pas d'ID

**Problème** : Le frontend ou la gestion de la réponse

**Solution** : Vérifier comment la réponse est traitée

**Actions** :
1. Ouvrez la console (F12)
2. Regardez les logs détaillés
3. Vérifiez la structure de `result`
4. Envoyez-moi les logs exacts

---

## 📁 Fichiers créés

| Fichier | Description |
|---------|-------------|
| **test_base_donnees.bat** | Menu principal |
| **test_creation_directe.php** | Test PHP direct |
| **verifier_structure_chambres.sql** | Vérification SQL |
| **corriger_table_chambres.sql** | Correction SQL |
| **TESTS_BASE_DONNEES.md** | Ce document |

---

## 🎯 Ordre recommandé

```
1. test_base_donnees.bat
   ↓
2. Choisir option 1 (Test PHP)
   ↓
3. Analyser les résultats
   ↓
4. Si BD OK → Problème de routage (fix_post_method.bat)
   Si BD KO → Option 3 (Corriger la table)
   ↓
5. Retester dans l'application
```

---

## 💬 Résultats à m'envoyer

Si après tous ces tests le problème persiste, envoyez-moi :

### 1. Résultat du Test PHP :
```
Copiez toute la page affichée par test_creation_directe.php
```

### 2. Résultat de la vérification SQL :
```
Copiez les résultats de verifier_structure_chambres.sql
```

### 3. Logs de la console (F12) :
```
Les lignes avec 🔵 🌐 📥 et === RÉSULTAT
```

### 4. Logs Apache :
```
Dernières lignes de C:\xampp\apache\logs\error.log
```

---

## 🚀 ACTION IMMÉDIATE

**Lancez maintenant :**

```
test_base_donnees.bat
```

**Choisissez l'option 1** et envoyez-moi les résultats ! 🎯

