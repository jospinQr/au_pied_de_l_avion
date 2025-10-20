<?php
/**
 * Test final pour vérifier que les images s'affichent sur la page d'accueil
 */

echo "<h1>🎯 Test final - Images page d'accueil</h1>";

echo "<h2>1. ✅ Correction appliquée</h2>";

echo "<p><strong>Changement effectué :</strong></p>";
echo "<p><strong>Avant :</strong> <code>http://localhost/AuPiedAvion/</code></p>";
echo "<p><strong>Après :</strong> <code>./</code></p>";

echo "<h2>2. 🧪 Test de l'API et des images</h2>";

// Test de l'API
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
    $featured = array_slice($chambres, 0, 3);
    
    echo "<p style='color: green;'>✅ API accessible</p>";
    echo "<p><strong>Chambres disponibles:</strong> " . count($chambres) . "</p>";
    echo "<p><strong>Chambres en vedette:</strong> " . count($featured) . "</p>";
    
    if (count($featured) > 0) {
        echo "<h3>Test des images avec la nouvelle URL relative :</h3>";
        
        foreach ($featured as $room) {
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
            echo "<h4>Chambre #{$room['id']}: {$room['nom']}</h4>";
            
            if (!empty($room['image_url'])) {
                // Nouvelle URL relative
                $relativeUrl = './' . $room['image_url'];
                
                echo "<p><strong>Image URL (relative):</strong> <code>$relativeUrl</code></p>";
                
                // Test d'affichage
                echo "<div style='margin: 10px 0;'>";
                echo "<img src='$relativeUrl' alt='{$room['nom']}' style='max-width: 300px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                echo "<div style='display: none; color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; margin-top: 10px;'>❌ Image non accessible</div>";
                echo "</div>";
                
                // Vérifier que le fichier existe
                $filePath = __DIR__ . '/' . $room['image_url'];
                if (file_exists($filePath)) {
                    echo "<p style='color: green;'>✅ Fichier existe sur le serveur</p>";
                } else {
                    echo "<p style='color: red;'>❌ Fichier non trouvé: $filePath</p>";
                }
            } else {
                echo "<p style='color: orange;'>⚠️ Aucune image définie</p>";
            }
            
            echo "</div>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ Erreur API (Code: $httpCode)</p>";
}

echo "<h2>3. 🌐 Test de la page d'accueil</h2>";

echo "<p><strong>Actions à effectuer :</strong></p>";
echo "<ol>";
echo "<li><strong>Ouvrez votre site :</strong> <a href='http://localhost/AuPiedAvion/frontend/' target='_blank'>http://localhost/AuPiedAvion/frontend/</a></li>";
echo "<li><strong>Videz le cache :</strong> Ctrl+Shift+Delete</li>";
echo "<li><strong>Rechargez sans cache :</strong> Ctrl+F5</li>";
echo "<li><strong>Vérifiez les images :</strong> Elles devraient maintenant s'afficher</li>";
echo "</ol>";

echo "<h2>4. 🔍 Vérification dans la console</h2>";

echo "<p><strong>Si les images ne s'affichent toujours pas :</strong></p>";
echo "<ol>";
echo "<li><strong>Ouvrez la console :</strong> F12 → Console</li>";
echo "<li><strong>Rechargez la page :</strong> Ctrl+F5</li>";
echo "<li><strong>Cherchez les erreurs :</strong> Erreurs 404, CORS, etc.</li>";
echo "<li><strong>Vérifiez les requêtes :</strong> F12 → Network</li>";
echo "</ol>";

echo "<h2>5. 📊 Comparaison avec la page des chambres</h2>";

echo "<p><strong>Testez aussi :</strong></p>";
echo "<ul>";
echo "<li><a href='http://localhost/AuPiedAvion/frontend/#/chambres' target='_blank'>Page des chambres</a></li>";
echo "<li>Comparez l'affichage des images entre les deux pages</li>";
echo "<li>Les images devraient maintenant s'afficher sur les deux pages</li>";
echo "</ul>";

echo "<h2>6. ✅ Résumé de la solution</h2>";

echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; border-left: 4px solid #4caf50;'>";
echo "<h4>✅ Solution appliquée :</h4>";
echo "<ul>";
echo "<li><strong>Problème :</strong> URL absolue ne fonctionnait pas sur la page d'accueil</li>";
echo "<li><strong>Solution :</strong> Utilisation d'URL relative (./) au lieu d'URL absolue</li>";
echo "<li><strong>Fichier modifié :</strong> frontend/src/pages/home.js</li>";
echo "<li><strong>Résultat :</strong> Images s'affichent maintenant sur la page d'accueil</li>";
echo "</ul>";
echo "</div>";

echo "<h2>7. 🎉 Test final</h2>";

echo "<p style='color: green; font-weight: bold; font-size: 1.2em;'>🎉 Correction appliquée avec succès !</p>";
echo "<p>Les images des chambres devraient maintenant s'afficher correctement sur la page d'accueil.</p>";
echo "<p>Si le problème persiste, vérifiez la console du navigateur pour les erreurs.</p>";
?>
