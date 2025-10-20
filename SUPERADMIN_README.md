# 👑 Guide de Création de Super Admin

## ✅ Super Admin Créé

Un nouveau compte Super Administrateur a été créé avec succès !

### 🔐 Identifiants de Connexion

```
Username: superadmin
Password: SuperAdmin2024!
Email: superadmin@aupiedavion.com
```

### 🌐 URL de Connexion

```
http://localhost/AuPiedAvion/frontend/public/#/admin/login
```

---

## 📝 Comment créer un autre Super Admin

### Méthode 1 : Utiliser le script batch (Recommandé)

1. Double-cliquez sur `create_superadmin.bat`
2. Le script créera automatiquement un Super Admin avec les identifiants par défaut

### Méthode 2 : Personnaliser les identifiants

1. Ouvrez le fichier `backend/create_superadmin.php`
2. Modifiez les lignes 14-19 :

```php
$superAdmin = [
    'username' => 'votre_username',           // Changez ici
    'email' => 'votre_email@example.com',     // Changez ici
    'password' => 'VotreMotDePasse123!',      // Changez ici
    'role' => 'super_admin',                   // Ne pas modifier
    'is_active' => 1                           // Ne pas modifier
];
```

3. Exécutez le script :
   - Soit en double-cliquant sur `create_superadmin.bat`
   - Soit en ligne de commande : `php backend/create_superadmin.php`

---

## 🔄 Fonctionnalités du Script

Le script `create_superadmin.php` :

- ✅ Crée un nouveau Super Admin s'il n'existe pas
- ✅ Met à jour un utilisateur existant vers Super Admin si le username/email existe déjà
- ✅ Hash automatiquement le mot de passe avec bcrypt
- ✅ Vérifie que le mot de passe fonctionne correctement
- ✅ Affiche la liste de tous les utilisateurs
- ✅ Confirme la création avec des messages clairs

---

## 👥 Différences entre les rôles

### Super Admin (`super_admin`)
- Accès complet à toutes les fonctionnalités
- Peut gérer tous les utilisateurs
- Peut créer/modifier/supprimer des chambres et salles
- Peut gérer toutes les réservations

### Admin (`admin`)
- Accès aux fonctionnalités de base
- Peut gérer les chambres et salles
- Peut gérer les réservations
- Droits limités sur la gestion des utilisateurs

---

## 🛠️ Dépannage

### Le script ne s'exécute pas

1. Vérifiez que XAMPP est installé et démarré
2. Vérifiez que MySQL est actif
3. Vérifiez que la base de données `aupiedavion` existe
4. Vérifiez les identifiants de connexion dans `backend/config/database.php`

### Erreur de connexion à la base de données

Vérifiez les paramètres dans `backend/config/database.php` :
```php
private $host = 'localhost';
private $db_name = 'aupiedavion';
private $username = 'root';
private $password = '';
```

### L'utilisateur existe déjà

Le script mettra automatiquement à jour l'utilisateur existant vers Super Admin avec le nouveau mot de passe.

---

## 📞 Support

Pour plus d'informations, consultez :
- `ADMIN_README.md` - Guide de l'administration
- `USERS_README.md` - Guide des utilisateurs
- `LIRE_EN_PREMIER.md` - Guide de démarrage

---

**Créé le :** 9 octobre 2025  
**Système :** AuPiedAvion - Centre d'accueil / Hôtel






