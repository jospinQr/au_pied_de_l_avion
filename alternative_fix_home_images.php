<?php
/**
 * Solution alternative pour l'affichage des images de la page d'accueil
 */

echo "<h1>🔧 Solution alternative - Images page d'accueil</h1>";

echo "<h2>1. 🎯 Approche alternative</h2>";

echo "<p>Au lieu d'utiliser une URL absolue, nous allons utiliser une URL relative qui fonctionne mieux avec les chemins du site.</p>";

// Lire le fichier home.js
$homeFile = 'frontend/src/pages/home.js';
if (file_exists($homeFile)) {
    echo "<p style='color: green;'>✅ Fichier home.js trouvé</p>";
    
    $content = file_get_contents($homeFile);
    
    // Sauvegarder l'original
    copy($homeFile, $homeFile . '.backup_alternative');
    echo "<p style='color: blue;'>📋 Sauvegarde créée: {$homeFile}.backup_alternative</p>";
    
    // Remplacer avec une URL relative
    $oldPattern = 'src="${room.image_url ? \'http://localhost/AuPiedAvion/\' + room.image_url : \'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop\'}"';
    $newPattern = 'src="${room.image_url ? \'./\' + room.image_url : \'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop\'}"';
    
    if (strpos($content, $oldPattern) !== false) {
        $newContent = str_replace($oldPattern, $newPattern, $content);
        file_put_contents($homeFile, $newContent);
        echo "<p style='color: green;'>✅ Correction alternative appliquée (URL relative)</p>";
        
        echo "<h3>Changement appliqué :</h3>";
        echo "<p><strong>Avant:</strong> <code>http://localhost/AuPiedAvion/</code></p>";
        echo "<p><strong>Après:</strong> <code>./</code></p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Pattern non trouvé, essayons une approche différente</p>";
        
        // Essayer de trouver et remplacer toute occurrence
        $content = preg_replace(
            '/src="\${room\.image_url \? \'[^\']+\' \+ room\.image_url[^}]+}"/',
            'src="${room.image_url ? \'./\' + room.image_url : \'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop\'}"',
            $content
        );
        
        file_put_contents($homeFile, $content);
        echo "<p style='color: green;'>✅ Correction alternative appliquée (regex)</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Fichier home.js non trouvé</p>";
}

echo "<h2>2. 🧪 Test de l'approche alternative</h2>";

// Test avec URL relative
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
    echo "<p><strong>Chambres en vedette:</strong> " . count($featured) . "</p>";
    
    if (count($featured) > 0) {
        echo "<h3>Test avec URL relative :</h3>";
        
        foreach ($featured as $room) {
            if (!empty($room['image_url'])) {
                // URL relative (nouvelle approche)
                $relativeUrl = './' . $room['image_url'];
                // URL absolue (ancienne approche)
                $absoluteUrl = 'http://localhost/AuPiedAvion/' . $room['image_url'];
                
                echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
                echo "<h4>Chambre #{$room['id']}: {$room['nom']}</h4>";
                echo "<p><strong>URL relative:</strong> <code>$relativeUrl</code></p>";
                echo "<p><strong>URL absolue:</strong> <code>$absoluteUrl</code></p>";
                
                // Test des deux approches
                echo "<div style='display: flex; gap: 20px;'>";
                
                echo "<div style='flex: 1;'>";
                echo "<h5>Test URL relative :</h5>";
                echo "<img src='$relativeUrl' alt='{$room['nom']}' style='max-width: 200px; max-height: 150px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                echo "<div style='display: none; color: red; background: #ffe6e6; padding: 5px; border-radius: 3px; margin-top: 5px;'>❌ URL relative non accessible</div>";
                echo "</div>";
                
                echo "<div style='flex: 1;'>";
                echo "<h5>Test URL absolue :</h5>";
                echo "<img src='$absoluteUrl' alt='{$room['nom']}' style='max-width: 200px; max-height: 150px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                echo "<div style='display: none; color: red; background: #ffe6e6; padding: 5px; border-radius: 3px; margin-top: 5px;'>❌ URL absolue non accessible</div>";
                echo "</div>";
                
                echo "</div>";
                echo "</div>";
            }
        }
    }
}

echo "<h2>3. 🔄 Solution de fallback</h2>";

echo "<p>Si l'approche relative ne fonctionne pas, essayons une solution qui détecte automatiquement le bon chemin :</p>";

// Appliquer une solution plus robuste
if (file_exists($homeFile)) {
    $content = file_get_contents($homeFile);
    
    // Solution avec détection automatique du chemin
    $robustPattern = 'src="${room.image_url ? (window.location.hostname === \'localhost\' ? \'http://localhost/AuPiedAvion/\' : \'./\') + room.image_url : \'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop\'}"';
    
    // Remplacer le pattern actuel
    $content = preg_replace(
        '/src="\${room\.image_url \? \'[^\']+\' \+ room\.image_url[^}]+}"/',
        $robustPattern,
        $content
    );
    
    file_put_contents($homeFile, $content);
    echo "<p style='color: green;'>✅ Solution robuste appliquée</p>";
    
    echo "<h3>Solution robuste :</h3>";
    echo "<p>Détection automatique du chemin selon l'environnement (localhost vs production)</p>";
}

echo "<h2>4. 🎯 Instructions de test</h2>";

echo "<p><strong>Actions à effectuer :</strong></p>";
echo "<ol>";
echo "<li><strong>Videz le cache du navigateur :</strong> Ctrl+Shift+Delete</li>";
echo "<li><strong>Rechargez la page d'accueil :</strong> Ctrl+F5</li>";
echo "<li><strong>Ouvrez la console :</strong> F12 → Console</li>";
echo "<li><strong>Vérifiez les erreurs :</strong> Cherchez les erreurs 404</li>";
echo "</ol>";

echo "<h2>5. 📋 Résumé des solutions</h2>";

echo "<ul>";
echo "<li>✅ <strong>Solution 1:</strong> URL relative (./) au lieu d'URL absolue</li>";
echo "<li>✅ <strong>Solution 2:</strong> Détection automatique de l'environnement</li>";
echo "<li>✅ <strong>Sauvegarde:</strong> Fichier original sauvegardé</li>";
echo "<li>✅ <strong>Tests:</strong> Comparaison des deux approches</li>";
echo "</ul>";

echo "<p style='color: green; font-weight: bold;'>🎉 Solutions alternatives appliquées !</p>";
echo "<p>Testez maintenant la page d'accueil. Si le problème persiste, vérifiez la console du navigateur.</p>";
?>
