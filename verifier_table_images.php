<?php
require_once 'backend/config/database.php';

echo "==========================================\n";
echo "   VÉRIFICATION TABLE chambre_images\n";
echo "==========================================\n\n";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Vérifier si la table existe
    $stmt = $conn->query("SHOW TABLES LIKE 'chambre_images'");
    $exists = $stmt->rowCount() > 0;
    
    if ($exists) {
        echo "✅ La table 'chambre_images' existe\n\n";
        
        // Afficher la structure
        echo "Structure de la table:\n";
        $stmt = $conn->query("DESCRIBE chambre_images");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($columns as $col) {
            echo "  - {$col['Field']} ({$col['Type']}) {$col['Key']} {$col['Null']}\n";
        }
    } else {
        echo "❌ ❌ ❌ La table 'chambre_images' N'EXISTE PAS!\n\n";
        echo "Il faut créer la table avec le script SQL.\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}
?>






