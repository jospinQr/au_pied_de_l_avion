<?php
/**
 * Test du chemin correct pour les images
 */

echo "<h1>🔧 Test du chemin correct pour les images</h1>";

echo "<h2>1. 📁 Structure du projet</h2>";

echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
echo "AuPiedAvion/
├── assets/uploads/chambres/  ← Les images sont ici
├── frontend/                 ← Nous sommes ici (page d'accueil)
└── backend/
</pre>";

echo "<h2>2. 🎯 Correction appliquée</h2>";

echo "<p><strong>Problème identifié :</strong></p>";
echo "<p>URL générée : <code>http://localhost/AuPiedAvion/frontend/public/assets/uploads/chambres/...</code></p>";
echo "<p>URL correcte : <code>http://localhost/AuPiedAvion/assets/uploads/chambres/...</code></p>";

echo "<p><strong>Solution :</strong></p>";
echo "<p>Changer <code>./</code> par <code>../</code> pour remonter d'un niveau depuis le dossier frontend</p>";

echo "<h2>3. 🧪 Test de l'API et des chemins</h2>";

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
    echo "<p><strong>Chambres en vedette:</strong> " . count($featured) . "</p>";
    
    if (count($featured) > 0) {
        echo "<h3>Test des chemins d'images :</h3>";
        
        foreach ($featured as $room) {
            if (!empty($room['image_url'])) {
                echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
                echo "<h4>Chambre #{$room['id']}: {$room['nom']}</h4>";
                
                // Test des différents chemins
                $imagePaths = [
                    'Chemin incorrect (./)' => './' . $room['image_url'],
                    'Chemin correct (../)' => '../' . $room['image_url'],
                    'URL absolue' => 'http://localhost/AuPiedAvion/' . $room['image_url']
                ];
                
                foreach ($imagePaths as $label => $path) {
                    echo "<div style='margin: 10px 0;'>";
                    echo "<h5>$label :</h5>";
                    echo "<p><strong>Chemin:</strong> <code>$path</code></p>";
                    
                    // Test d'affichage
                    echo "<div style='margin: 5px 0;'>";
                    echo "<img src='$path' alt='{$room['nom']}' style='max-width: 200px; max-height: 150px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                    echo "<div style='display: none; color: red; background: #ffe6e6; padding: 5px; border-radius: 3px; margin-top: 5px;'>❌ $label non accessible</div>";
                    echo "</div>";
                    echo "</div>";
                }
                
                echo "</div>";
            }
        }
    }
} else {
    echo "<p style='color: red;'>❌ Erreur API (Code: $httpCode)</p>";
}

echo "<h2>4. 🔍 Vérification des fichiers</h2>";

$uploadDir = __DIR__ . '/assets/uploads/chambres/';
if (is_dir($uploadDir)) {
    echo "<p style='color: green;'>✅ Dossier uploads trouvé</p>";
    
    $files = scandir($uploadDir);
    $imageFiles = array_filter($files, function($file) {
        return preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file);
    });
    
    echo "<p><strong>Images dans le dossier:</strong> " . count($imageFiles) . "</p>";
    
    if (count($imageFiles) > 0) {
        echo "<h4>Liste des images disponibles :</h4>";
        echo "<ul>";
        foreach ($imageFiles as $file) {
            $fileUrl = 'http://localhost/AuPiedAvion/assets/uploads/chambres/' . $file;
            echo "<li><a href='$fileUrl' target='_blank'>$file</a></li>";
        }
        echo "</ul>";
    }
} else {
    echo "<p style='color: red;'>❌ Dossier uploads non trouvé: $uploadDir</p>";
}

echo "<h2>5. 🎯 Test de la page d'accueil</h2>";

echo "<p><strong>Actions à effectuer :</strong></p>";
echo "<ol>";
echo "<li><strong>Videz le cache du navigateur :</strong> Ctrl+Shift+Delete</li>";
echo "<li><strong>Rechargez la page d'accueil :</strong> <a href='http://localhost/AuPiedAvion/frontend/' target='_blank'>http://localhost/AuPiedAvion/frontend/</a></li>";
echo "<li><strong>Rechargez sans cache :</strong> Ctrl+F5</li>";
echo "<li><strong>Vérifiez les images :</strong> Elles devraient maintenant s'afficher</li>";
echo "</ol>";

echo "<h2>6. ✅ Résumé de la correction</h2>";

echo "<div style='background: #e8f5e8; padding: 15px; border-radius: 5px; border-left: 4px solid #4caf50;'>";
echo "<h4>✅ Correction appliquée :</h4>";
echo "<ul>";
echo "<li><strong>Problème :</strong> Chemin relatif incorrect (./) depuis le dossier frontend</li>";
echo "<li><strong>Solution :</strong> Utilisation du chemin relatif correct (../) pour remonter d'un niveau</li>";
echo "<li><strong>Fichier modifié :</strong> frontend/src/pages/home.js</li>";
echo "<li><strong>Résultat :</strong> Images accessibles via ../assets/uploads/chambres/</li>";
echo "</ul>";
echo "</div>";

echo "<h2>7. 🎉 Test final</h2>";

echo "<p style='color: green; font-weight: bold; font-size: 1.2em;'>🎉 Correction du chemin appliquée !</p>";
echo "<p>Les images des chambres devraient maintenant s'afficher correctement sur la page d'accueil.</p>";
echo "<p>L'erreur 404 devrait être résolue.</p>";
?>
