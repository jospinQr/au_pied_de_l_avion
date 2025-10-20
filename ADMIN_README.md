# Interface d'Administration - Au Pied de l'Avion

## 📋 Vue d'ensemble

L'interface d'administration permet de gérer l'ensemble du système de réservation de l'hôtel, incluant la gestion des chambres et des réservations.

## 🔐 Accès à l'Administration

### URL d'accès
```
http://localhost/AuPiedAvion/frontend/public/#/admin/login
```

Ou via le lien discret (icône cadenas) dans le footer du site public.

### Identifiants par défaut (développement)
- **Username:** admin
- **Password:** admin123

⚠️ **Important:** Changez ces identifiants en production !

## 🎯 Fonctionnalités

### 1. Tableau de Bord (`/admin/dashboard`)
- **Statistiques en temps réel:**
  - Nombre total de chambres
  - Nombre de réservations
  - Réservations en attente
  - Réservations du jour
  
- **Actions rapides:**
  - Ajouter une chambre
  - Gérer les réservations
  - Voir le site public
  - Actualiser les données
  
- **Réservations récentes:**
  - Affichage des 5 dernières réservations
  - Informations complètes (client, dates, montant, statut)

### 2. Gestion des Chambres (`/admin/chambres`)

#### Fonctionnalités CRUD complètes:

**Créer une chambre:**
- Nom de la chambre
- Numéro de chambre
- Description
- Type de lit (Simple, Double, Queen, King)
- Capacité (nombre de personnes)
- Prix par nuit
- Vue (Jardin, Mer, Ville, Montagne)
- Superficie en m²
- Statut (Disponible, Occupée, Maintenance)
- Équipements (Wi-Fi, TV, Climatisation, Minibar, Coffre-fort, Balcon)

**Modifier une chambre:**
- Cliquer sur le bouton "Modifier" (icône crayon)
- Modifier les informations souhaitées
- Enregistrer les modifications

**Supprimer une chambre:**
- Cliquer sur le bouton "Supprimer" (icône poubelle)
- Confirmer la suppression

**Recherche:**
- Recherche en temps réel par nom, numéro ou description

### 3. Gestion des Réservations (`/admin/reservations`)

#### Statistiques:
- Total des réservations
- Réservations en attente
- Réservations confirmées
- Réservations annulées

#### Filtres:
- Par type (Chambre/Salle)
- Par statut (En attente/Confirmée/Annulée)
- Recherche par nom, email, téléphone ou ID

#### Actions disponibles:
- **Voir détails:** Afficher toutes les informations de la réservation
- **Confirmer:** Passer une réservation de "en attente" à "confirmée"
- **Annuler:** Annuler une réservation
- **Supprimer:** Supprimer définitivement une réservation

## 🛡️ Sécurité

### Protection des routes
- Toutes les routes admin (sauf `/admin/login`) sont protégées par authentification
- Redirection automatique vers la page de connexion si non authentifié
- Vérification du rôle admin côté serveur pour toutes les opérations sensibles

### Sessions
- Gestion des sessions via PHP côté serveur
- Token de session sécurisé
- Déconnexion automatique après inactivité (configurable)

### Isolation
- Les pages publiques ne sont **pas affectées** par la sécurité admin
- La navigation publique reste accessible sans authentification
- Le footer et la navbar sont masqués dans les pages admin pour une expérience dédiée

## 🎨 Interface Utilisateur

### Design
- Interface moderne avec Bootstrap 5
- Cartes interactives avec effets de survol
- Tableaux responsives
- Modals pour les formulaires
- Toasts pour les notifications
- Badges colorés pour les statuts

### Navigation
- Menu déroulant utilisateur en haut à droite
- Bouton retour au dashboard
- Déconnexion accessible depuis tous les écrans

### Responsive
- Optimisé pour desktop, tablette et mobile
- Tables scrollables sur petits écrans
- Cartes adaptatives

## 🔧 Structure Technique

### Frontend
```
frontend/src/
├── api/
│   ├── authApi.js          # API d'authentification
│   ├── chambresApi.js      # API chambres (existant)
│   └── reservationsApi.js  # API réservations (existant)
├── services/
│   └── authService.js      # Service d'authentification
├── pages/
│   └── Admin/
│       ├── login.js        # Page de connexion
│       ├── dashboard.js    # Tableau de bord
│       ├── chambres.js     # Gestion chambres
│       └── reservations.js # Gestion réservations
└── main.js                 # Routeur mis à jour
```

### Backend
```
backend/
├── api/auth/
│   ├── login.php           # Endpoint de connexion
│   ├── logout.php          # Endpoint de déconnexion
│   └── me.php              # Endpoint utilisateur connecté
├── controllers/
│   └── AuthController.php  # Contrôleur auth
└── utils/
    └── Security.php        # Utilitaires de sécurité
```

## 🚀 Utilisation

### 1. Se connecter
1. Accéder à `/admin/login`
2. Entrer les identifiants
3. Cliquer sur "Se connecter"

### 2. Gérer les chambres
1. Aller dans "Chambres" depuis le menu
2. Cliquer sur "Ajouter une Chambre"
3. Remplir le formulaire
4. Enregistrer

### 3. Gérer les réservations
1. Aller dans "Réservations" depuis le menu
2. Utiliser les filtres pour trouver une réservation
3. Utiliser les actions (Confirmer/Annuler/Supprimer)

### 4. Se déconnecter
1. Cliquer sur le menu utilisateur (en haut à droite)
2. Sélectionner "Déconnexion"

## 📝 Notes de développement

### Validation
- Validation frontend avant soumission
- Validation backend pour sécurité
- Messages d'erreur clairs en français

### État de l'application
- Utilisation de localStorage pour la persistance (temporaire)
- Sessions PHP côté serveur pour la sécurité
- Rechargement automatique des données après modifications

### Gestion d'erreurs
- Try/catch sur toutes les opérations async
- Messages d'erreur utilisateur-friendly
- Logs console pour le debug

## 🔄 Améliorations futures possibles

- [ ] Gestion des utilisateurs admin (CRUD)
- [ ] Historique des modifications
- [ ] Export des données (CSV, PDF)
- [ ] Statistiques avancées avec graphiques
- [ ] Notifications en temps réel
- [ ] Upload d'images pour les chambres
- [ ] Calendrier de disponibilité
- [ ] Gestion des tarifs saisonniers
- [ ] Multi-langue
- [ ] Thème dark/light

## ⚙️ Configuration

### Variables d'environnement
Dans `frontend/public/index.html`:
```javascript
window.__CONFIG__ = {
    API_BASE_URL: 'http://localhost/AuPiedAvion/backend/',
    API_TIMEOUT: 30000,
    DEBUG: true  // Affiche les identifiants de test
};
```

### Backend
Assurez-vous que les endpoints suivants sont accessibles:
- `/api/auth/login.php`
- `/api/auth/logout.php`
- `/api/auth/me.php`
- `/api/chambres/*`
- `/api/reservations/*`

## 🐛 Débogage

### Problèmes courants

**Impossible de se connecter:**
- Vérifier que le backend est démarré (XAMPP/Apache)
- Vérifier l'URL de l'API dans `__CONFIG__`
- Vérifier les identifiants dans la base de données

**Pages admin ne se chargent pas:**
- Ouvrir la console du navigateur (F12)
- Vérifier les erreurs JavaScript
- Vérifier que les fichiers existent dans `frontend/src/pages/Admin/`

**Routes admin non protégées:**
- Vérifier que `authService.init()` est appelé au démarrage
- Vérifier les sessions PHP

## 📞 Support

Pour toute question ou problème, consultez:
- Les logs de la console navigateur (F12)
- Les logs Apache/PHP
- Le fichier `INSTRUCTIONS_TEST.md` pour les tests API

---

**Dernière mise à jour:** Octobre 2025  
**Version:** 1.0.0
