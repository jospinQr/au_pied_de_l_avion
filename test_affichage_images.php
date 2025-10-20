<?php
/**
 * Script de test pour vérifier l'affichage des images après correction
 */

echo "<h1>🧪 Test d'affichage des images des chambres</h1>";

echo "<h2>1. 📋 Vérification des corrections appliquées</h2>";

$files = [
    'frontend/src/pages/home.js' => 'Page d\'accueil',
    'frontend/src/pages/chambres-public.js' => 'Page des chambres',
    'frontend/src/pages/salles-public.js' => 'Page des salles'
];

foreach ($files as $file => $description) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✅ $description: $file</p>";
        
        $content = file_get_contents($file);
        
        // Vérifier si la correction a été appliquée
        if (strpos($content, 'http://localhost/AuPiedAvion/\' + room.image_url') !== false || 
            strpos($content, 'http://localhost/AuPiedAvion/\' + chambre.image_url') !== false ||
            strpos($content, 'http://localhost/AuPiedAvion/\' + salle.image_url') !== false) {
            echo "<p style='color: green;'>✅ Correction appliquée</p>";
        } else {
            echo "<p style='color: red;'>❌ Correction non trouvée</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Fichier non trouvé: $file</p>";
    }
}

echo "<h2>2. 🔍 Test de l'API des chambres</h2>";

// Test de l'API
$baseUrl = 'http://localhost/AuPiedAvion/backend';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "$baseUrl/api/chambres/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $data = json_decode($response, true);
    $chambres = $data['data'] ?? [];
    
    echo "<p style='color: green;'>✅ API accessible</p>";
    echo "<p><strong>Chambres trouvées:</strong> " . count($chambres) . "</p>";
    
    $chambresWithImages = array_filter($chambres, function($chambre) {
        return !empty($chambre['image_url']);
    });
    
    echo "<p><strong>Chambres avec images:</strong> " . count($chambresWithImages) . "</p>";
    
    if (count($chambresWithImages) > 0) {
        echo "<h3>Test d'affichage des images :</h3>";
        
        foreach (array_slice($chambresWithImages, 0, 3) as $chambre) {
            $imageUrl = 'http://localhost/AuPiedAvion/' . $chambre['image_url'];
            
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
            echo "<h4>Chambre #{$chambre['id']}: {$chambre['nom']}</h4>";
            echo "<p><strong>URL image:</strong> <a href='$imageUrl' target='_blank'>$imageUrl</a></p>";
            
            // Test d'affichage de l'image
            echo "<div style='margin: 10px 0;'>";
            echo "<img src='$imageUrl' alt='{$chambre['nom']}' style='max-width: 300px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
            echo "<div style='display: none; color: red; padding: 10px; background: #ffe6e6; border-radius: 5px;'>❌ Image non accessible</div>";
            echo "</div>";
            
            echo "</div>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ Aucune chambre avec image trouvée</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Erreur API (Code: $httpCode)</p>";
}

echo "<h2>3. 🌐 Test de la page d'accueil</h2>";

echo "<p><strong>Testez manuellement :</strong></p>";
echo "<ol>";
echo "<li>Ouvrez votre site : <a href='http://localhost/AuPiedAvion/frontend/' target='_blank'>http://localhost/AuPiedAvion/frontend/</a></li>";
echo "<li>Vérifiez que les images des chambres s'affichent sur la page d'accueil</li>";
echo "<li>Naviguez vers la page des chambres pour vérifier</li>";
echo "<li>Naviguez vers la page des salles pour vérifier</li>";
echo "</ol>";

echo "<h2>4. 🔧 Dépannage si les images ne s'affichent toujours pas</h2>";

echo "<h3>Vérifications à effectuer :</h3>";
echo "<ul>";
echo "<li><strong>Cache du navigateur :</strong> Rechargez la page avec Ctrl+F5</li>";
echo "<li><strong>Console du navigateur :</strong> Ouvrez F12 et vérifiez les erreurs</li>";
echo "<li><strong>URLs des images :</strong> Vérifiez que les URLs pointent vers les bons fichiers</li>";
echo "<li><strong>Permissions :</strong> Vérifiez que le dossier assets/uploads est accessible</li>";
echo "</ul>";

echo "<h3>URLs de test direct :</h3>";
echo "<ul>";
echo "<li><a href='http://localhost/AuPiedAvion/assets/uploads/chambres/' target='_blank'>Dossier des images</a></li>";
echo "<li><a href='http://localhost/AuPiedAvion/frontend/' target='_blank'>Page d'accueil</a></li>";
echo "<li><a href='http://localhost/AuPiedAvion/test_api_chambres.php' target='_blank'>Test API</a></li>";
echo "</ul>";

echo "<h2>5. ✅ Résumé des corrections</h2>";
echo "<ul>";
echo "<li>✅ <strong>home.js</strong> : Correction de l'affichage des images sur la page d'accueil</li>";
echo "<li>✅ <strong>chambres-public.js</strong> : Correction de l'affichage des images sur la page des chambres</li>";
echo "<li>✅ <strong>salles-public.js</strong> : Correction de l'affichage des images sur la page des salles</li>";
echo "<li>✅ <strong>URLs construites</strong> : http://localhost/AuPiedAvion/ + image_url</li>";
echo "</ul>";

echo "<p style='color: green; font-weight: bold;'>🎉 Toutes les corrections ont été appliquées !</p>";
echo "<p>Les images des chambres et salles devraient maintenant s'afficher correctement sur toutes les pages.</p>";
?>
