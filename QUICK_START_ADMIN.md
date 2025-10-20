# 🚀 Guide de Démarrage Rapide - Administration

## Démarrage en 3 étapes

### Étape 1: Démarrer les serveurs
```bash
# Démarrer XAMPP (Apache + MySQL)
# Ou démarrer Apache et MySQL manuellement
```

### Étape 2: Accéder à l'administration
Ouvrez votre navigateur et allez à:
```
http://localhost/AuPiedAvion/frontend/public/#/admin/login
```

### Étape 3: Se connecter
```
Username: admin
Password: admin123
```

## 🎯 URLs Principales

| Page | URL |
|------|-----|
| **Login Admin** | `#/admin/login` |
| **Dashboard** | `#/admin/dashboard` |
| **Gestion Chambres** | `#/admin/chambres` |
| **Gestion Réservations** | `#/admin/reservations` |
| **Site Public** | `#/` |

## 📱 Accès rapide depuis le site public

1. Aller sur le site public (`http://localhost/AuPiedAvion/frontend/public/`)
2. Descendre tout en bas de la page (footer)
3. Cliquer sur l'icône cadenas (🔒) en bas à droite

## ✅ Tests Rapides

### Test 1: Connexion
- [ ] Ouvrir `/admin/login`
- [ ] Entrer: admin / admin123
- [ ] Vérifier redirection vers dashboard

### Test 2: Chambres
- [ ] Cliquer sur "Ajouter une Chambre"
- [ ] Remplir le formulaire
- [ ] Enregistrer
- [ ] Vérifier que la chambre apparaît dans la liste

### Test 3: Réservations
- [ ] Aller dans "Gestion des Réservations"
- [ ] Voir la liste des réservations
- [ ] Filtrer par statut "En attente"
- [ ] Confirmer une réservation

### Test 4: Sécurité
- [ ] Se déconnecter
- [ ] Essayer d'accéder à `/admin/dashboard` directement
- [ ] Vérifier redirection vers login

## 🎨 Fonctionnalités Principales

### Dashboard
- ✅ Statistiques en temps réel
- ✅ Actions rapides
- ✅ Réservations récentes
- ✅ Navigation rapide

### Gestion Chambres
- ✅ Créer une chambre
- ✅ Modifier une chambre
- ✅ Supprimer une chambre
- ✅ Recherche en temps réel
- ✅ Gestion des équipements

### Gestion Réservations
- ✅ Voir toutes les réservations
- ✅ Filtrer par type/statut
- ✅ Confirmer des réservations
- ✅ Annuler des réservations
- ✅ Voir les détails complets
- ✅ Recherche multicritères

## 🔒 Sécurité

- ✅ Routes protégées par authentification
- ✅ Vérification côté serveur (PHP)
- ✅ Sessions sécurisées
- ✅ Pages publiques non impactées
- ✅ Navigation et footer masqués en mode admin

## 🐛 Problèmes Courants

### "Impossible de se connecter"
➡️ Vérifiez que XAMPP/Apache est démarré

### "Erreur 404 sur les API"
➡️ Vérifiez que `API_BASE_URL` dans `index.html` est correct

### "Page blanche après connexion"
➡️ Ouvrez la console (F12) et vérifiez les erreurs JavaScript

## 📚 Documentation Complète

Pour plus de détails, consultez `ADMIN_README.md`

---

**Bon développement ! 🎉**
