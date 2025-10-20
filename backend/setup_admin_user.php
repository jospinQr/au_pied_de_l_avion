<?php
/**
 * Script pour créer ou mettre à jour l'utilisateur admin
 * avec le bon hash de mot de passe pour "admin123"
 */

require_once __DIR__ . '/config/database.php';

// Créer la connexion
$database = new Database();
$conn = $database->getConnection();

// Le mot de passe que nous voulons
$plainPassword = 'admin123';
$passwordHash = password_hash($plainPassword, PASSWORD_BCRYPT);

echo "===========================================\n";
echo "Configuration de l'utilisateur Admin\n";
echo "===========================================\n\n";

// Vérifier si l'utilisateur admin existe
$stmt = $conn->prepare("SELECT * FROM users WHERE username = 'admin'");
$stmt->execute();
$existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existingUser) {
    echo "✓ Utilisateur 'admin' trouvé (ID: {$existingUser['id']})\n";
    echo "  Email: {$existingUser['email']}\n";
    echo "  Rôle: {$existingUser['role']}\n";
    echo "  Actif: " . ($existingUser['is_active'] ? 'Oui' : 'Non') . "\n\n";
    
    // Mettre à jour le mot de passe
    echo "Mise à jour du mot de passe...\n";
    $updateStmt = $conn->prepare("UPDATE users SET password_hash = :password_hash WHERE username = 'admin'");
    $updateStmt->bindParam(':password_hash', $passwordHash);
    
    if ($updateStmt->execute()) {
        echo "✓ Mot de passe mis à jour avec succès!\n\n";
    } else {
        echo "✗ Erreur lors de la mise à jour du mot de passe\n\n";
        exit(1);
    }
} else {
    echo "Utilisateur 'admin' non trouvé. Création en cours...\n";
    
    $insertStmt = $conn->prepare(
        "INSERT INTO users (username, email, password_hash, role, is_active) 
         VALUES ('admin', 'admin@aupiedavion.com', :password_hash, 'super_admin', 1)"
    );
    $insertStmt->bindParam(':password_hash', $passwordHash);
    
    if ($insertStmt->execute()) {
        echo "✓ Utilisateur admin créé avec succès!\n\n";
    } else {
        echo "✗ Erreur lors de la création de l'utilisateur\n\n";
        exit(1);
    }
}

// Vérifier que le mot de passe fonctionne
echo "Vérification du mot de passe...\n";
$stmt = $conn->prepare("SELECT password_hash FROM users WHERE username = 'admin'");
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (password_verify($plainPassword, $user['password_hash'])) {
    echo "✓ Le mot de passe 'admin123' est correct!\n\n";
} else {
    echo "✗ ERREUR: Le mot de passe ne correspond pas!\n\n";
    exit(1);
}

echo "===========================================\n";
echo "Configuration terminée avec succès!\n";
echo "===========================================\n\n";
echo "Vous pouvez maintenant vous connecter avec:\n";
echo "  Username: admin\n";
echo "  Password: admin123\n\n";
echo "URL Admin: http://localhost/AuPiedAvion/frontend/public/#/admin/login\n\n";
?>








