# 👥 Gestion des Utilisateurs Admin

## 🚀 Création Rapide d'Utilisateurs

### Méthode 1: Utilisateurs Pré-configurés (Rapide)

Exécutez ce script pour créer automatiquement 2 utilisateurs de test :

```bash
create_users.bat
```

**Utilisateurs créés:**
- Username: `admin2` | Password: `admin2023`
- Username: `test` | Password: `test123`

### Méthode 2: Utilisateur Personnalisé (Interactif)

Pour créer un utilisateur avec vos propres paramètres :

```bash
cd C:\xampp\htdocs\AuPiedAvion
C:\xampp\php\php.exe backend\create_custom_user.php
```

Le script vous demandera :
- Nom d'utilisateur
- Email
- Mot de passe
- Rôle (admin ou super_admin)

### Méthode 3: Modifier le Script (Manuel)

Modifiez le fichier `backend/create_user.php` et ajoutez vos utilisateurs :

```php
$newUsers = [
    [
        'username' => 'votre_username',
        'email' => 'votre@email.com',
        'password' => 'votre_mot_de_passe',
        'role' => 'admin',  // ou 'super_admin'
        'is_active' => 1
    ]
];
```

Puis exécutez :
```bash
create_users.bat
```

## 🔐 Utilisateurs Par Défaut

Après installation, ces utilisateurs sont disponibles :

| Username | Password | Rôle | Description |
|----------|----------|------|-------------|
| `admin` | `admin123` | super_admin | Utilisateur principal |
| `admin2` | `admin2023` | admin | Utilisateur test |
| `test` | `test123` | admin | Utilisateur de test |

## 🎭 Différence entre les Rôles

### Super Admin (`super_admin`)
- ✅ Accès complet à l'administration
- ✅ Gestion des chambres (CRUD)
- ✅ Gestion des réservations (CRUD)
- ✅ Gestion des salles (CRUD)
- ✅ Accès au tableau de bord
- ✅ Upload d'images
- 🔮 (Futur) Gestion des autres utilisateurs
- 🔮 (Futur) Paramètres système

### Admin (`admin`)
- ✅ Accès à l'administration
- ✅ Gestion des chambres (CRUD)
- ✅ Gestion des réservations (CRUD)
- ✅ Gestion des salles (CRUD)
- ✅ Accès au tableau de bord
- ✅ Upload d'images

> **Note:** Actuellement, les deux rôles ont les mêmes permissions. La différence sera implémentée dans les futures versions.

## 📝 Scripts Disponibles

### `create_users.bat`
Crée automatiquement les utilisateurs pré-configurés dans `backend/create_user.php`

### `fix_admin_password.bat`
Réinitialise le mot de passe de l'utilisateur `admin` à `admin123`

### `test_login.bat`
Teste la connexion et vérifie que tout fonctionne

### `backend/create_custom_user.php`
Script interactif pour créer un utilisateur personnalisé

## 🔧 Gestion Manuelle (SQL)

### Créer un utilisateur via SQL

```sql
-- 1. Générer le hash du mot de passe
-- Utilisez: php -r "echo password_hash('mon_mot_de_passe', PASSWORD_BCRYPT);"

-- 2. Insérer l'utilisateur
INSERT INTO users (username, email, password_hash, role, is_active) 
VALUES ('nouveau_user', 'nouveau@email.com', '$2y$10$...hash...', 'admin', 1);
```

### Lister tous les utilisateurs

```sql
SELECT id, username, email, role, is_active, created_at 
FROM users 
ORDER BY created_at DESC;
```

### Désactiver un utilisateur

```sql
UPDATE users SET is_active = 0 WHERE username = 'username_a_desactiver';
```

### Réactiver un utilisateur

```sql
UPDATE users SET is_active = 1 WHERE username = 'username_a_reactiver';
```

### Changer le rôle

```sql
UPDATE users SET role = 'super_admin' WHERE username = 'username';
```

### Supprimer un utilisateur

```sql
DELETE FROM users WHERE username = 'username_a_supprimer';
```

## 🐛 Résolution de Problèmes

### "Utilisateur déjà existant"
Si vous exécutez `create_users.bat` plusieurs fois, le script met à jour le mot de passe au lieu de créer un doublon.

### "Impossible de se connecter"
1. Vérifiez que l'utilisateur est actif : `is_active = 1`
2. Exécutez `test_login.bat` pour diagnostiquer
3. Réinitialisez le mot de passe avec `fix_admin_password.bat`

### "Access Denied" ou "Permission Denied"
Vérifiez que le rôle est bien `admin` ou `super_admin`

## 📊 Voir tous les Utilisateurs

Pour voir la liste complète des utilisateurs :

```bash
# Via MySQL dans XAMPP
mysql -u root aupiedavion -e "SELECT id, username, email, role, is_active FROM users;"
```

Ou via PhpMyAdmin :
1. Ouvrir `http://localhost/phpmyadmin`
2. Sélectionner la base `aupiedavion`
3. Cliquer sur la table `users`

## 🔄 Mise à Jour d'un Mot de Passe

Pour changer le mot de passe d'un utilisateur spécifique :

1. Modifier `backend/create_user.php`
2. Mettre l'username existant avec le nouveau mot de passe
3. Exécuter `create_users.bat`
4. Le script détecte l'utilisateur existant et met à jour seulement le mot de passe

Ou via le script interactif :
```bash
C:\xampp\php\php.exe backend\create_custom_user.php
# Entrer le username existant
# Le script proposera de mettre à jour le mot de passe
```

## 🎯 Best Practices

1. **Mots de passe forts** : Utilisez des mots de passe complexes en production
2. **Rôles appropriés** : Donnez seulement les permissions nécessaires
3. **Désactivation** : Désactivez les comptes au lieu de les supprimer (traçabilité)
4. **Backup** : Faites une sauvegarde de la table `users` avant des modifications importantes

## 📞 Support

En cas de problème :
1. Exécuter `test_login.bat` pour diagnostiquer
2. Consulter les logs : `C:\xampp\apache\logs\error.log`
3. Vérifier la console du navigateur (F12)

---

**Version:** 1.0.0  
**Dernière mise à jour:** Octobre 2025








