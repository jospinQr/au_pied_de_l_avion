<?php
/**
 * Script interactif pour créer un utilisateur personnalisé
 * Usage: php backend/create_custom_user.php
 */

require_once __DIR__ . '/config/database.php';

// Fonction pour lire l'entrée utilisateur
function prompt($message, $default = '') {
    echo $message;
    if ($default) {
        echo " [{$default}]";
    }
    echo ": ";
    $input = trim(fgets(STDIN));
    return $input ?: $default;
}

// Créer la connexion
$database = new Database();
$conn = $database->getConnection();

echo "\n===========================================\n";
echo "Création d'un Utilisateur Personnalisé\n";
echo "===========================================\n\n";

// Collecter les informations
$username = prompt("Nom d'utilisateur");
while (empty($username)) {
    echo "❌ Le nom d'utilisateur est requis!\n";
    $username = prompt("Nom d'utilisateur");
}

// Vérifier si l'utilisateur existe
$checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE username = :username");
$checkStmt->bindParam(':username', $username);
$checkStmt->execute();
$result = $checkStmt->fetch(PDO::FETCH_ASSOC);

if ($result['count'] > 0) {
    echo "\n⚠️  L'utilisateur '{$username}' existe déjà!\n";
    $update = prompt("Voulez-vous mettre à jour le mot de passe? (o/n)", "n");
    
    if (strtolower($update) !== 'o') {
        echo "\nOpération annulée.\n\n";
        exit(0);
    }
    
    $password = prompt("Nouveau mot de passe");
    while (empty($password)) {
        echo "❌ Le mot de passe est requis!\n";
        $password = prompt("Nouveau mot de passe");
    }
    
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $updateStmt = $conn->prepare("UPDATE users SET password_hash = :password_hash WHERE username = :username");
    $updateStmt->bindParam(':password_hash', $passwordHash);
    $updateStmt->bindParam(':username', $username);
    
    if ($updateStmt->execute()) {
        echo "\n✅ Mot de passe mis à jour avec succès!\n";
        echo "\n===========================================\n";
        echo "Identifiants de Connexion\n";
        echo "===========================================\n";
        echo "Username: {$username}\n";
        echo "Password: {$password}\n";
        echo "\nURL: http://localhost/AuPiedAvion/frontend/public/#/admin/login\n\n";
    } else {
        echo "\n❌ Erreur lors de la mise à jour\n\n";
        exit(1);
    }
    exit(0);
}

$email = prompt("Email", "{$username}@aupiedavion.com");
while (empty($email)) {
    echo "❌ L'email est requis!\n";
    $email = prompt("Email");
}

$password = prompt("Mot de passe");
while (empty($password)) {
    echo "❌ Le mot de passe est requis!\n";
    $password = prompt("Mot de passe");
}

echo "\nRôles disponibles:\n";
echo "  1. admin (Administrateur)\n";
echo "  2. super_admin (Super Administrateur)\n";
$roleChoice = prompt("Choisir le rôle (1 ou 2)", "1");
$role = ($roleChoice === '2') ? 'super_admin' : 'admin';

$isActive = 1;

echo "\n-------------------------------------------\n";
echo "Récapitulatif:\n";
echo "-------------------------------------------\n";
echo "Username: {$username}\n";
echo "Email: {$email}\n";
echo "Password: {$password}\n";
echo "Rôle: {$role}\n";
echo "Actif: Oui\n";
echo "-------------------------------------------\n";

$confirm = prompt("\nConfirmer la création? (o/n)", "o");

if (strtolower($confirm) !== 'o') {
    echo "\nOpération annulée.\n\n";
    exit(0);
}

// Créer le hash du mot de passe
$passwordHash = password_hash($password, PASSWORD_BCRYPT);

// Insérer l'utilisateur
$insertStmt = $conn->prepare(
    "INSERT INTO users (username, email, password_hash, role, is_active) 
     VALUES (:username, :email, :password_hash, :role, :is_active)"
);

$insertStmt->bindParam(':username', $username);
$insertStmt->bindParam(':email', $email);
$insertStmt->bindParam(':password_hash', $passwordHash);
$insertStmt->bindParam(':role', $role);
$insertStmt->bindParam(':is_active', $isActive);

if ($insertStmt->execute()) {
    echo "\n✅ Utilisateur créé avec succès!\n";
    
    // Vérifier le mot de passe
    $verifyStmt = $conn->prepare("SELECT password_hash FROM users WHERE username = :username");
    $verifyStmt->bindParam(':username', $username);
    $verifyStmt->execute();
    $user = $verifyStmt->fetch(PDO::FETCH_ASSOC);
    
    if (password_verify($password, $user['password_hash'])) {
        echo "✅ Mot de passe vérifié!\n";
    }
    
    echo "\n===========================================\n";
    echo "Identifiants de Connexion\n";
    echo "===========================================\n";
    echo "Username: {$username}\n";
    echo "Password: {$password}\n";
    echo "Role: {$role}\n";
    echo "\nURL: http://localhost/AuPiedAvion/frontend/public/#/admin/login\n\n";
    
} else {
    echo "\n❌ Erreur lors de la création de l'utilisateur\n\n";
    exit(1);
}
?>








