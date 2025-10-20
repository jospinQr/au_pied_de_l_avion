<?php
/**
 * Script pour créer un nouvel utilisateur SUPER ADMIN
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

require_once __DIR__ . '/config/database.php';

echo "===========================================\n";
echo "   CRÉATION D'UN SUPER ADMINISTRATEUR\n";
echo "===========================================\n\n";

// Configuration du super admin à créer
$superAdmin = [
    'username' => 'superadmin',
    'email' => 'superadmin@aupiedavion.com',
    'password' => 'SuperAdmin2024!',
    'role' => 'super_admin',
    'is_active' => 1
];

echo "Informations du compte:\n";
echo "  Username: {$superAdmin['username']}\n";
echo "  Email: {$superAdmin['email']}\n";
echo "  Password: {$superAdmin['password']}\n";
echo "  Rôle: {$superAdmin['role']}\n\n";

// Créer la connexion
try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Vérifier si l'utilisateur existe déjà
    $checkStmt = $conn->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
    $checkStmt->bindParam(':username', $superAdmin['username']);
    $checkStmt->bindParam(':email', $superAdmin['email']);
    $checkStmt->execute();
    $existingUser = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existingUser) {
        echo "⚠️  Un utilisateur avec ce username ou email existe déjà!\n";
        echo "  ID: {$existingUser['id']}\n";
        echo "  Username: {$existingUser['username']}\n";
        echo "  Email: {$existingUser['email']}\n";
        echo "  Rôle actuel: {$existingUser['role']}\n\n";
        
        echo "Mise à jour vers Super Admin...\n";
        
        // Mettre à jour l'utilisateur existant
        $passwordHash = password_hash($superAdmin['password'], PASSWORD_BCRYPT);
        $updateStmt = $conn->prepare(
            "UPDATE users 
             SET password_hash = :password_hash, 
                 role = :role, 
                 is_active = :is_active,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id"
        );
        $updateStmt->bindParam(':password_hash', $passwordHash);
        $updateStmt->bindParam(':role', $superAdmin['role']);
        $updateStmt->bindParam(':is_active', $superAdmin['is_active']);
        $updateStmt->bindParam(':id', $existingUser['id']);
        
        if ($updateStmt->execute()) {
            echo "✅ Utilisateur mis à jour avec succès!\n\n";
        } else {
            echo "❌ Erreur lors de la mise à jour\n";
            exit(1);
        }
    } else {
        echo "Création du nouveau Super Admin...\n";
        
        // Créer le hash du mot de passe
        $passwordHash = password_hash($superAdmin['password'], PASSWORD_BCRYPT);
        
        // Insérer l'utilisateur
        $insertStmt = $conn->prepare(
            "INSERT INTO users (username, email, password_hash, role, is_active) 
             VALUES (:username, :email, :password_hash, :role, :is_active)"
        );
        
        $insertStmt->bindParam(':username', $superAdmin['username']);
        $insertStmt->bindParam(':email', $superAdmin['email']);
        $insertStmt->bindParam(':password_hash', $passwordHash);
        $insertStmt->bindParam(':role', $superAdmin['role']);
        $insertStmt->bindParam(':is_active', $superAdmin['is_active']);
        
        if ($insertStmt->execute()) {
            echo "✅ Super Admin créé avec succès!\n";
            echo "  ID: " . $conn->lastInsertId() . "\n\n";
        } else {
            echo "❌ Erreur lors de la création\n";
            exit(1);
        }
    }
    
    // Vérifier que le mot de passe fonctionne
    echo "Vérification du mot de passe...\n";
    $verifyStmt = $conn->prepare("SELECT password_hash FROM users WHERE username = :username");
    $verifyStmt->bindParam(':username', $superAdmin['username']);
    $verifyStmt->execute();
    $user = $verifyStmt->fetch(PDO::FETCH_ASSOC);
    
    if (password_verify($superAdmin['password'], $user['password_hash'])) {
        echo "✅ Mot de passe vérifié avec succès!\n\n";
    } else {
        echo "❌ ATTENTION: Le mot de passe ne fonctionne pas!\n\n";
        exit(1);
    }
    
    echo "===========================================\n";
    echo "   LISTE DES UTILISATEURS\n";
    echo "===========================================\n\n";
    
    // Afficher tous les utilisateurs
    $stmt = $conn->query("SELECT id, username, email, role, is_active FROM users ORDER BY id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($users as $user) {
        $status = $user['is_active'] ? '✅ Actif' : '❌ Inactif';
        $roleIcon = $user['role'] === 'super_admin' ? '👑' : '👤';
        echo "{$roleIcon} {$user['id']}. {$user['username']} ({$user['email']})\n";
        echo "   Rôle: {$user['role']} - {$status}\n\n";
    }
    
    echo "===========================================\n";
    echo "   IDENTIFIANTS DE CONNEXION\n";
    echo "===========================================\n\n";
    echo "Username: {$superAdmin['username']}\n";
    echo "Password: {$superAdmin['password']}\n\n";
    echo "URL Admin: http://localhost/AuPiedAvion/frontend/public/#/admin/login\n\n";
    echo "✅ Configuration terminée avec succès!\n";
    echo "===========================================\n\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    exit(1);
}
?>






