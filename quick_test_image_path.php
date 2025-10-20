<?php
/**
 * Test rapide du chemin des images
 */

echo "<h1>⚡ Test rapide - Chemin des images</h1>";

echo "<h2>🧪 Test direct des chemins</h2>";

// Récupérer une chambre avec image
$baseUrl = 'http://localhost/AuPiedAvion/backend';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "$baseUrl/api/chambres/?statut=disponible");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $data = json_decode($response, true);
    $chambres = $data['data'] ?? [];
    
    // Trouver une chambre avec image
    $chambreWithImage = null;
    foreach ($chambres as $chambre) {
        if (!empty($chambre['image_url'])) {
            $chambreWithImage = $chambre;
            break;
        }
    }
    
    if ($chambreWithImage) {
        echo "<p style='color: green;'>✅ Chambre avec image trouvée : {$chambreWithImage['nom']}</p>";
        
        $imageUrl = $chambreWithImage['image_url'];
        echo "<p><strong>Image URL (base de données):</strong> <code>$imageUrl</code></p>";
        
        // Test des différents chemins
        $paths = [
            'Chemin incorrect (./)' => './' . $imageUrl,
            'Chemin correct (../)' => '../' . $imageUrl,
            'URL absolue' => 'http://localhost/AuPiedAvion/' . $imageUrl
        ];
        
        echo "<h3>Test des chemins :</h3>";
        
        foreach ($paths as $label => $path) {
            echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
            echo "<h4>$label</h4>";
            echo "<p><strong>URL:</strong> <code>$path</code></p>";
            
            // Test d'affichage
            echo "<div style='margin: 10px 0;'>";
            echo "<img src='$path' alt='Test image' style='max-width: 300px; max-height: 200px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
            echo "<div style='display: none; color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;'>❌ Image non accessible avec ce chemin</div>";
            echo "</div>";
            
            echo "</div>";
        }
        
        // Vérifier que le fichier existe
        $filePath = __DIR__ . '/' . $imageUrl;
        if (file_exists($filePath)) {
            echo "<p style='color: green;'>✅ Fichier existe sur le serveur: $filePath</p>";
        } else {
            echo "<p style='color: red;'>❌ Fichier non trouvé: $filePath</p>";
        }
        
    } else {
        echo "<p style='color: orange;'>⚠️ Aucune chambre avec image trouvée</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Erreur API (Code: $httpCode)</p>";
}

echo "<h2>🎯 Résultat attendu</h2>";

echo "<p><strong>Après la correction :</strong></p>";
echo "<ul>";
echo "<li>✅ <strong>Chemin incorrect (./) :</strong> Erreur 404</li>";
echo "<li>✅ <strong>Chemin correct (../) :</strong> Image s'affiche</li>";
echo "<li>✅ <strong>URL absolue :</strong> Image s'affiche</li>";
echo "</ul>";

echo "<h2>🔧 Actions à effectuer</h2>";

echo "<ol>";
echo "<li><strong>Videz le cache du navigateur :</strong> Ctrl+Shift+Delete</li>";
echo "<li><strong>Rechargez la page d'accueil :</strong> <a href='http://localhost/AuPiedAvion/frontend/' target='_blank'>http://localhost/AuPiedAvion/frontend/</a></li>";
echo "<li><strong>Rechargez sans cache :</strong> Ctrl+F5</li>";
echo "<li><strong>Vérifiez la console :</strong> F12 → Console (plus d'erreur 404)</li>";
echo "</ol>";

echo "<p style='color: green; font-weight: bold;'>🎉 Le chemin correct (../) devrait maintenant fonctionner !</p>";
?>
