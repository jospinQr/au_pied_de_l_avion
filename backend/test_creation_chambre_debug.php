<?php
/**
 * Script de test pour déboguer la création de chambres
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Chambre.php';

echo "===========================================\n";
echo "   TEST CRÉATION CHAMBRE - DEBUG\n";
echo "===========================================\n\n";

try {
    // Créer la connexion
    $database = new Database();
    $db = $database->getConnection();
    
    // Vérifier la structure de la table
    echo "1. Vérification de la structure de la table 'chambres':\n";
    $stmt = $db->query("DESCRIBE chambres");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $col) {
        echo "   - {$col['Field']} ({$col['Type']}) {$col['Key']}\n";
    }
    echo "\n";
    
    // Créer un modèle Chambre
    $chambreModel = new Chambre();
    
    // Données de test
    $testData = [
        'numero_chambre' => 'TEST-' . time(),
        'nom' => 'Chambre Test Debug',
        'description' => 'Chambre créée pour tester le debug',
        'capacite' => 2,
        'prix_nuit' => 100.00,
        'image_url' => null,
        'statut' => 'disponible',
        'equipements' => json_encode(['wifi', 'tv']),
        'superficie' => 25.0,
        'lit_type' => 'double',
        'vue_type' => 'jardin'
    ];
    
    echo "2. Tentative de création de chambre:\n";
    echo "   Données: " . json_encode($testData, JSON_PRETTY_PRINT) . "\n\n";
    
    // Créer la chambre
    $chambreId = $chambreModel->create($testData);
    
    echo "3. Résultat de la création:\n";
    echo "   ID retourné: " . ($chambreId ? $chambreId : 'FALSE/NULL') . "\n";
    echo "   Type: " . gettype($chambreId) . "\n\n";
    
    if ($chambreId) {
        echo "✅ Chambre créée avec ID: $chambreId\n\n";
        
        // Récupérer la chambre créée
        echo "4. Récupération de la chambre créée:\n";
        $created = $chambreModel->findById($chambreId);
        
        if ($created) {
            echo "✅ Chambre récupérée avec succès:\n";
            echo json_encode($created, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
            
            // Vérifier la présence de l'ID
            if (isset($created['id'])) {
                echo "✅ L'ID est présent dans l'objet: {$created['id']}\n";
            } else {
                echo "❌ L'ID N'EST PAS présent dans l'objet!\n";
                echo "   Clés disponibles: " . implode(', ', array_keys($created)) . "\n";
            }
            
            // Simuler la réponse API
            echo "\n5. Simulation de la réponse API:\n";
            $apiResponse = [
                'success' => true,
                'status' => 201,
                'data' => $created,
                'message' => 'Ressource créée avec succès'
            ];
            echo json_encode($apiResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
            
            // Test d'accès à l'ID comme dans le frontend
            echo "6. Test d'accès à l'ID (comme dans le frontend):\n";
            echo "   apiResponse['id']: " . ($apiResponse['id'] ?? 'UNDEFINED') . "\n";
            echo "   apiResponse['data']['id']: " . ($apiResponse['data']['id'] ?? 'UNDEFINED') . "\n\n";
            
            // Nettoyage
            echo "7. Nettoyage - Suppression de la chambre test:\n";
            if ($chambreModel->delete($chambreId)) {
                echo "✅ Chambre test supprimée\n";
            } else {
                echo "⚠️  Erreur lors de la suppression (ID: $chambreId)\n";
            }
        } else {
            echo "❌ ERREUR: Impossible de récupérer la chambre créée!\n";
        }
    } else {
        echo "❌ ERREUR: La création a échoué!\n";
        
        // Vérifier la dernière erreur SQL
        $errorInfo = $db->errorInfo();
        if ($errorInfo[0] !== '00000') {
            echo "   Erreur SQL: " . implode(' - ', $errorInfo) . "\n";
        }
    }
    
    echo "\n===========================================\n";
    echo "   FIN DU TEST\n";
    echo "===========================================\n";
    
} catch (Exception $e) {
    echo "❌ EXCEPTION: " . $e->getMessage() . "\n";
    echo "   Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "   Trace:\n" . $e->getTraceAsString() . "\n";
}
?>






