<?php
echo "API AuPiedAvion - Test simple";
echo "<br>";
echo "PHP Version: " . phpversion();
echo "<br>";
echo "Date: " . date('Y-m-d H:i:s');
echo "<br>";

// Test de connexion à la base de données
try {
    require_once 'config/database.php';
    $db = new Database();
    $pdo = $db->getConnection();
    echo "✅ Base de données : OK";
} catch (Exception $e) {
    echo "❌ Base de données : " . $e->getMessage();
}
?>
