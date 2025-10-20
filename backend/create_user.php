<?php
/**
 * Script pour créer un nouvel utilisateur
 */

require_once __DIR__ . '/config/database.php';

// Configuration de l'utilisateur à créer
$newUsers = [
    [
        'username' => 'admin2',
        'email' => 'admin2@aupiedavion.com',
        'password' => 'admin2023',
        'role' => 'admin',
        'is_active' => 1
    ],
    [
        'username' => 'test',
        'email' => 'test@aupiedavion.com',
        'password' => 'test123',
        'role' => 'admin',
        'is_active' => 1
    ]
];

// Créer la connexion
$database = new Database();
$conn = $database->getConnection();

echo "===========================================\n";
echo "Création de Nouveaux Utilisateurs\n";
echo "===========================================\n\n";

foreach ($newUsers as $userData) {
    echo "Création de l'utilisateur '{$userData['username']}'...\n";
    
    // Vérifier si l'utilisateur existe déjà
    $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE username = :username");
    $checkStmt->bindParam(':username', $userData['username']);
    $checkStmt->execute();
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] > 0) {
        echo "  ⚠️  L'utilisateur '{$userData['username']}' existe déjà. Mise à jour du mot de passe...\n";
        
        $passwordHash = password_hash($userData['password'], PASSWORD_BCRYPT);
        $updateStmt = $conn->prepare("UPDATE users SET password_hash = :password_hash WHERE username = :username");
        $updateStmt->bindParam(':password_hash', $passwordHash);
        $updateStmt->bindParam(':username', $userData['username']);
        
        if ($updateStmt->execute()) {
            echo "  ✓ Mot de passe mis à jour!\n";
        } else {
            echo "  ✗ Erreur lors de la mise à jour\n";
        }
    } else {
        // Créer le hash du mot de passe
        $passwordHash = password_hash($userData['password'], PASSWORD_BCRYPT);
        
        // Insérer l'utilisateur
        $insertStmt = $conn->prepare(
            "INSERT INTO users (username, email, password_hash, role, is_active) 
             VALUES (:username, :email, :password_hash, :role, :is_active)"
        );
        
        $insertStmt->bindParam(':username', $userData['username']);
        $insertStmt->bindParam(':email', $userData['email']);
        $insertStmt->bindParam(':password_hash', $passwordHash);
        $insertStmt->bindParam(':role', $userData['role']);
        $insertStmt->bindParam(':is_active', $userData['is_active']);
        
        if ($insertStmt->execute()) {
            echo "  ✓ Utilisateur créé avec succès!\n";
            echo "    Email: {$userData['email']}\n";
            echo "    Rôle: {$userData['role']}\n";
        } else {
            echo "  ✗ Erreur lors de la création\n";
        }
    }
    
    // Vérifier que le mot de passe fonctionne
    $verifyStmt = $conn->prepare("SELECT password_hash FROM users WHERE username = :username");
    $verifyStmt->bindParam(':username', $userData['username']);
    $verifyStmt->execute();
    $user = $verifyStmt->fetch(PDO::FETCH_ASSOC);
    
    if (password_verify($userData['password'], $user['password_hash'])) {
        echo "  ✓ Mot de passe vérifié: '{$userData['password']}' fonctionne!\n";
    } else {
        echo "  ✗ ATTENTION: Le mot de passe ne fonctionne pas!\n";
    }
    
    echo "\n";
}

echo "===========================================\n";
echo "Utilisateurs Disponibles\n";
echo "===========================================\n\n";

// Afficher tous les utilisateurs
$stmt = $conn->query("SELECT id, username, email, role, is_active FROM users ORDER BY id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    $status = $user['is_active'] ? '✓ Actif' : '✗ Inactif';
    echo "{$user['id']}. {$user['username']} ({$user['email']}) - Rôle: {$user['role']} - {$status}\n";
}

echo "\n===========================================\n";
echo "Identifiants de Connexion\n";
echo "===========================================\n\n";

foreach ($newUsers as $userData) {
    echo "Username: {$userData['username']}\n";
    echo "Password: {$userData['password']}\n";
    echo "---\n";
}

echo "\nURL: http://localhost/AuPiedAvion/frontend/public/#/admin/login\n\n";
?>








