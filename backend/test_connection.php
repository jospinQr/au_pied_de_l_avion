<?php
/**
 * Script de test de connexion à la base de données
 * et vérification de l'utilisateur admin
 */

echo "===========================================\n";
echo "Test de Connexion - Au Pied de l'Avion\n";
echo "===========================================\n\n";

// Test 1: Configuration
echo "[Test 1] Vérification des fichiers de configuration...\n";
if (!file_exists(__DIR__ . '/config/database.php')) {
    echo "✗ Fichier database.php introuvable!\n";
    exit(1);
}
echo "✓ Fichier database.php trouvé\n\n";

// Test 2: Connexion à la base de données
echo "[Test 2] Test de connexion à la base de données...\n";
try {
    require_once __DIR__ . '/config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    echo "✓ Connexion à la base de données réussie\n\n";
} catch (Exception $e) {
    echo "✗ Erreur de connexion: " . $e->getMessage() . "\n";
    echo "\nVérifiez:\n";
    echo "  1. MySQL est démarré dans XAMPP\n";
    echo "  2. Les identifiants dans backend/config/config.php\n";
    echo "  3. La base de données 'aupiedavion' existe\n\n";
    exit(1);
}

// Test 3: Vérification de la table users
echo "[Test 3] Vérification de la table 'users'...\n";
try {
    $stmt = $conn->query("DESCRIBE users");
    echo "✓ Table 'users' existe\n\n";
} catch (Exception $e) {
    echo "✗ Table 'users' introuvable!\n";
    echo "Exécutez: setup_database.bat\n\n";
    exit(1);
}

// Test 4: Vérification de l'utilisateur admin
echo "[Test 4] Vérification de l'utilisateur 'admin'...\n";
try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = 'admin'");
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "✓ Utilisateur 'admin' trouvé\n";
        echo "  ID: {$user['id']}\n";
        echo "  Email: {$user['email']}\n";
        echo "  Rôle: {$user['role']}\n";
        echo "  Actif: " . ($user['is_active'] ? 'Oui' : 'Non') . "\n";
        echo "  Hash password: " . substr($user['password_hash'], 0, 30) . "...\n\n";
    } else {
        echo "✗ Utilisateur 'admin' introuvable!\n";
        echo "Exécutez: fix_admin_password.bat\n\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Test 5: Vérification du mot de passe
echo "[Test 5] Test du mot de passe 'admin123'...\n";
if (password_verify('admin123', $user['password_hash'])) {
    echo "✓ Le mot de passe 'admin123' est valide!\n\n";
} else {
    echo "✗ Le mot de passe 'admin123' ne correspond pas!\n";
    echo "Exécutez: fix_admin_password.bat\n\n";
    exit(1);
}

// Test 6: Test de l'API de connexion
echo "[Test 6] Test de l'API de connexion...\n";
try {
    require_once __DIR__ . '/models/User.php';
    require_once __DIR__ . '/utils/Security.php';
    
    $userModel = new User();
    $authenticatedUser = $userModel->authenticate('admin', 'admin123');
    
    if ($authenticatedUser) {
        echo "✓ Authentification réussie!\n";
        echo "  Username: {$authenticatedUser['username']}\n";
        echo "  Role: {$authenticatedUser['role']}\n\n";
    } else {
        echo "✗ Authentification échouée!\n\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n\n";
    exit(1);
}

echo "===========================================\n";
echo "✓ TOUS LES TESTS ONT RÉUSSI!\n";
echo "===========================================\n\n";
echo "Vous pouvez vous connecter avec:\n";
echo "  Username: admin\n";
echo "  Password: admin123\n\n";
echo "URL: http://localhost/AuPiedAvion/frontend/public/#/admin/login\n\n";
?>








