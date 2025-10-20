<?php
/**
 * Test en temps réel pour diagnostiquer le problème d'affichage des images
 */

echo "<h1>🔍 Test en temps réel - Images page d'accueil</h1>";

echo "<h2>1. 📊 Données de l'API</h2>";

// Récupérer les données de l'API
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
    
    echo "<p style='color: green;'>✅ API accessible</p>";
    echo "<p><strong>Total chambres:</strong> " . count($chambres) . "</p>";
    
    // Prendre les 3 premières (comme la page d'accueil)
    $featured = array_slice($chambres, 0, 3);
    echo "<p><strong>Chambres en vedette (3 premières):</strong> " . count($featured) . "</p>";
    
    if (count($featured) > 0) {
        echo "<h3>Détails des chambres en vedette :</h3>";
        
        foreach ($featured as $index => $room) {
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
            echo "<h4>Chambre #{$room['id']}: {$room['nom']}</h4>";
            echo "<p><strong>Description:</strong> " . htmlspecialchars($room['description'] ?? 'N/A') . "</p>";
            echo "<p><strong>Capacité:</strong> {$room['capacite']} personnes</p>";
            echo "<p><strong>Prix:</strong> {$room['prix_nuit']} $</p>";
            echo "<p><strong>Statut:</strong> {$room['statut']}</p>";
            echo "<p><strong>Image URL (brute):</strong> <code>" . htmlspecialchars($room['image_url'] ?? 'NULL') . "</code></p>";
            
            if (!empty($room['image_url'])) {
                // Construire l'URL comme le fait le frontend
                $frontendImageUrl = 'http://localhost/AuPiedAvion/' . $room['image_url'];
                echo "<p><strong>Image URL (frontend):</strong> <a href='$frontendImageUrl' target='_blank'>$frontendImageUrl</a></p>";
                
                // Vérifier si le fichier existe
                $filePath = __DIR__ . '/' . $room['image_url'];
                if (file_exists($filePath)) {
                    echo "<p style='color: green;'>✅ Fichier existe sur le serveur</p>";
                    
                    // Test d'affichage
                    echo "<div style='margin: 10px 0;'>";
                    echo "<h5>Test d'affichage :</h5>";
                    echo "<img src='$frontendImageUrl' alt='{$room['nom']}' style='max-width: 300px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                    echo "<div style='display: none; color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; margin-top: 10px;'>❌ Image non accessible - Vérifiez l'URL et les permissions</div>";
                    echo "</div>";
                } else {
                    echo "<p style='color: red;'>❌ Fichier non trouvé sur le serveur: $filePath</p>";
                }
            } else {
                echo "<p style='color: orange;'>⚠️ Aucune image définie pour cette chambre</p>";
            }
            
            echo "</div>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ Erreur API (Code: $httpCode)</p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
}

echo "<h2>2. 🧪 Test JavaScript simulé</h2>";

echo "<p>Simulation de ce que fait le code JavaScript de la page d'accueil :</p>";

if (isset($featured) && count($featured) > 0) {
    echo "<div id='js-simulation'>";
    echo "<h3>Résultat du code JavaScript :</h3>";
    
    foreach ($featured as $room) {
        $imageSrc = !empty($room['image_url']) ? 'http://localhost/AuPiedAvion/' . $room['image_url'] : 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop';
        
        echo "<div style='border: 1px solid #eee; padding: 10px; margin: 5px 0; border-radius: 5px;'>";
        echo "<h5>{$room['nom']}</h5>";
        echo "<p><strong>src calculé:</strong> <code>$imageSrc</code></p>";
        echo "<div style='margin: 10px 0;'>";
        echo "<img src='$imageSrc' alt='{$room['nom']}' style='max-width: 200px; max-height: 150px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
        echo "<div style='display: none; color: red; background: #ffe6e6; padding: 5px; border-radius: 3px; margin-top: 5px;'>❌ Image non accessible</div>";
        echo "</div>";
        echo "</div>";
    }
    
    echo "</div>";
}

echo "<h2>3. 🔍 Vérification des fichiers d'images</h2>";

$uploadDir = __DIR__ . '/assets/uploads/chambres/';
if (is_dir($uploadDir)) {
    echo "<p style='color: green;'>✅ Dossier uploads trouvé</p>";
    
    $files = scandir($uploadDir);
    $imageFiles = array_filter($files, function($file) {
        return preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file);
    });
    
    echo "<p><strong>Images dans le dossier:</strong> " . count($imageFiles) . "</p>";
    
    if (count($imageFiles) > 0) {
        echo "<h4>Liste des images :</h4>";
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

echo "<h2>4. 🎯 Actions de débogage</h2>";

echo "<p><strong>Si les images ne s'affichent pas sur la page d'accueil :</strong></p>";
echo "<ol>";
echo "<li><strong>Vérifiez la console du navigateur :</strong> F12 → Console</li>";
echo "<li><strong>Rechargez sans cache :</strong> Ctrl+Shift+R</li>";
echo "<li><strong>Vérifiez les requêtes réseau :</strong> F12 → Network</li>";
echo "<li><strong>Testez les URLs directement :</strong> Cliquez sur les liens ci-dessus</li>";
echo "</ol>";

echo "<h2>5. 🔄 Test en temps réel</h2>";

echo "<p>Cette page se recharge automatiquement toutes les 10 secondes pour voir les changements en temps réel.</p>";

echo "<script>";
echo "setTimeout(function() { window.location.reload(); }, 10000);";
echo "</script>";

echo "<p><em>Rechargement automatique dans 10 secondes...</em></p>";
?>
