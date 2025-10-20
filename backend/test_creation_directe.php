<?php
/**
 * Test de création directe de chambre
 * Pour identifier le problème au niveau de la base de données
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Test de Création Directe de Chambre</h1>";
echo "<hr>";

// Inclure la connexion
require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<h2>✅ Connexion à la base de données réussie</h2>";
    
    // Préparer les données de test
    $data = [
        'numero_chambre' => 'TEST-' . time(),
        'nom' => 'Chambre Test Direct PHP',
        'description' => 'Test création directe - ' . date('Y-m-d H:i:s'),
        'capacite' => 2,
        'prix_nuit' => 88.88,
        'image_url' => '/test.jpg',
        'statut' => 'disponible',
        'equipements' => json_encode(['WiFi', 'TV', 'Test']),
        'superficie' => 25,
        'lit_type' => 'double',
        'vue_type' => 'jardin'
    ];
    
    echo "<h2>📦 Données à insérer :</h2>";
    echo "<pre>" . print_r($data, true) . "</pre>";
    echo "<hr>";
    
    // Insertion
    $sql = "INSERT INTO chambres 
            (numero_chambre, nom, description, capacite, prix_nuit, image_url, statut, equipements, superficie, lit_type, vue_type) 
            VALUES (:numero_chambre, :nom, :description, :capacite, :prix_nuit, :image_url, :statut, :equipements, :superficie, :lit_type, :vue_type)";
    
    echo "<h2>📝 Requête SQL :</h2>";
    echo "<pre>$sql</pre>";
    echo "<hr>";
    
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':numero_chambre', $data['numero_chambre']);
    $stmt->bindParam(':nom', $data['nom']);
    $stmt->bindParam(':description', $data['description']);
    $stmt->bindParam(':capacite', $data['capacite']);
    $stmt->bindParam(':prix_nuit', $data['prix_nuit']);
    $stmt->bindParam(':image_url', $data['image_url']);
    $stmt->bindParam(':statut', $data['statut']);
    $stmt->bindParam(':equipements', $data['equipements']);
    $stmt->bindParam(':superficie', $data['superficie']);
    $stmt->bindParam(':lit_type', $data['lit_type']);
    $stmt->bindParam(':vue_type', $data['vue_type']);
    
    echo "<h2>🚀 Exécution de l'insertion...</h2>";
    
    $success = $stmt->execute();
    
    if ($success) {
        $lastInsertId = $db->lastInsertId();
        
        echo "<h2>✅ INSERTION RÉUSSIE !</h2>";
        echo "<p><strong>ID de la chambre créée :</strong> <span style='color: green; font-size: 24px;'>$lastInsertId</span></p>";
        echo "<hr>";
        
        // Récupérer la chambre créée
        echo "<h2>🔍 Récupération de la chambre créée...</h2>";
        
        $sql2 = "SELECT * FROM chambres WHERE id = :id";
        $stmt2 = $db->prepare($sql2);
        $stmt2->bindParam(':id', $lastInsertId);
        $stmt2->execute();
        
        $chambre = $stmt2->fetch(PDO::FETCH_ASSOC);
        
        if ($chambre) {
            echo "<h3>✅ Chambre récupérée avec succès :</h3>";
            echo "<pre>" . print_r($chambre, true) . "</pre>";
            
            // Vérifier que l'ID est bien présent
            if (isset($chambre['id']) && $chambre['id'] == $lastInsertId) {
                echo "<p style='color: green; font-weight: bold; font-size: 18px;'>✅ L'ID est bien présent dans l'objet : " . $chambre['id'] . "</p>";
            } else {
                echo "<p style='color: red; font-weight: bold; font-size: 18px;'>❌ PROBLÈME : L'ID n'est pas présent ou ne correspond pas !</p>";
            }
            
            echo "<hr>";
            
            // Simuler ce que fait le contrôleur
            echo "<h2>🎭 Simulation de la réponse du contrôleur</h2>";
            
            $response = [
                'success' => true,
                'status' => 201,
                'data' => $chambre,
                'message' => 'Ressource créée avec succès'
            ];
            
            echo "<h3>Structure de la réponse :</h3>";
            echo "<pre>" . json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
            
            echo "<h3>Vérifications :</h3>";
            echo "<ul>";
            echo "<li>response.data est un : <strong>" . gettype($response['data']) . "</strong> " . (is_array($response['data']) ? '✅ (correct)' : '❌ (devrait être un objet/array)') . "</li>";
            echo "<li>response.data.id existe : <strong>" . (isset($response['data']['id']) ? '✅ OUI - Valeur: ' . $response['data']['id'] : '❌ NON') . "</strong></li>";
            echo "</ul>";
            
        } else {
            echo "<p style='color: red; font-weight: bold;'>❌ ERREUR : Impossible de récupérer la chambre avec findById()</p>";
        }
        
        echo "<hr>";
        
        // Nettoyer : supprimer la chambre de test
        echo "<h2>🧹 Nettoyage : Suppression de la chambre de test...</h2>";
        $sql3 = "DELETE FROM chambres WHERE id = :id";
        $stmt3 = $db->prepare($sql3);
        $stmt3->bindParam(':id', $lastInsertId);
        $stmt3->execute();
        echo "<p>✅ Chambre de test supprimée</p>";
        
    } else {
        echo "<h2 style='color: red;'>❌ ÉCHEC DE L'INSERTION</h2>";
        echo "<pre>" . print_r($stmt->errorInfo(), true) . "</pre>";
    }
    
    echo "<hr>";
    echo "<h2>📊 Statistiques de la table chambres</h2>";
    
    $sql4 = "SELECT COUNT(*) as total, MAX(id) as max_id FROM chambres";
    $stmt4 = $db->query($sql4);
    $stats = $stmt4->fetch(PDO::FETCH_ASSOC);
    
    echo "<ul>";
    echo "<li>Nombre total de chambres : <strong>" . $stats['total'] . "</strong></li>";
    echo "<li>ID maximum : <strong>" . $stats['max_id'] . "</strong></li>";
    echo "<li>Prochain ID : <strong>" . ($stats['max_id'] + 1) . "</strong></li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ ERREUR</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<h2>🎯 Conclusion</h2>";
echo "<p>Ce test montre exactement comment la création de chambre fonctionne au niveau de la base de données.</p>";
echo "<p>Si l'ID est bien récupéré ici mais pas dans l'API, le problème vient du contrôleur ou du routage.</p>";
?>

