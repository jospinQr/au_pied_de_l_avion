<?php
/**
 * Diagnostic pour comparer l'affichage des images entre la page d'accueil et la page des chambres
 */

echo "<h1>🔍 Diagnostic : Images page d'accueil vs page des chambres</h1>";

echo "<h2>1. 📋 Test de l'API des chambres</h2>";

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
    echo "<p><strong>Chambres disponibles:</strong> " . count($chambres) . "</p>";
    
    if (count($chambres) > 0) {
        echo "<h3>Détails des chambres :</h3>";
        
        foreach (array_slice($chambres, 0, 5) as $chambre) {
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
            echo "<h4>Chambre #{$chambre['id']}: {$chambre['nom']}</h4>";
            echo "<p><strong>Image URL:</strong> <code>" . htmlspecialchars($chambre['image_url'] ?? 'NULL') . "</code></p>";
            
            if (!empty($chambre['image_url'])) {
                // URL pour la page d'accueil (home.js)
                $homeImageUrl = 'http://localhost/AuPiedAvion/' . $chambre['image_url'];
                
                // URL pour la page des chambres (chambres-public.js)
                $chambresImageUrl = 'http://localhost/AuPiedAvion/' . $chambre['image_url'];
                
                echo "<p><strong>URL page d'accueil:</strong> <a href='$homeImageUrl' target='_blank'>$homeImageUrl</a></p>";
                echo "<p><strong>URL page chambres:</strong> <a href='$chambresImageUrl' target='_blank'>$chambresImageUrl</a></p>";
                
                // Test d'affichage pour la page d'accueil
                echo "<h5>Test page d'accueil :</h5>";
                echo "<div style='margin: 10px 0;'>";
                echo "<img src='$homeImageUrl' alt='{$chambre['nom']}' style='max-width: 200px; max-height: 150px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                echo "<div style='display: none; color: red; background: #ffe6e6; padding: 5px; border-radius: 3px;'>❌ Image non accessible (page d'accueil)</div>";
                echo "</div>";
                
                // Test d'affichage pour la page des chambres
                echo "<h5>Test page des chambres :</h5>";
                echo "<div style='margin: 10px 0;'>";
                echo "<img src='$chambresImageUrl' alt='{$chambre['nom']}' style='max-width: 200px; max-height: 150px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                echo "<div style='display: none; color: red; background: #ffe6e6; padding: 5px; border-radius: 3px;'>❌ Image non accessible (page des chambres)</div>";
                echo "</div>";
                
                // Vérifier si le fichier existe
                $filePath = __DIR__ . '/' . $chambre['image_url'];
                if (file_exists($filePath)) {
                    echo "<p style='color: green;'>✅ Fichier existe: $filePath</p>";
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
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
}

echo "<h2>2. 🔍 Comparaison du code frontend</h2>";

echo "<h3>Page d'accueil (home.js) :</h3>";
echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
echo htmlspecialchars('src="${room.image_url ? \'http://localhost/AuPiedAvion/\' + room.image_url : \'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop\'}"');
echo "</pre>";

echo "<h3>Page des chambres (chambres-public.js) :</h3>";
echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
echo htmlspecialchars('src="${chambre.image_url ? \'http://localhost/AuPiedAvion/\' + chambre.image_url : getDefaultImage()}"');
echo "</pre>";

echo "<h2>3. 🧪 Test des URLs complètes</h2>";

echo "<p>Testez ces URLs directement dans votre navigateur :</p>";

if (isset($chambres) && count($chambres) > 0) {
    foreach (array_slice($chambres, 0, 3) as $chambre) {
        if (!empty($chambre['image_url'])) {
            $testUrl = 'http://localhost/AuPiedAvion/' . $chambre['image_url'];
            echo "<p><a href='$testUrl' target='_blank'>$testUrl</a></p>";
        }
    }
}

echo "<h2>4. 🔧 Solutions possibles</h2>";

echo "<h3>Solution 1: Vérifier le cache du navigateur</h3>";
echo "<ul>";
echo "<li>Rechargez la page d'accueil avec Ctrl+F5</li>";
echo "<li>Videz le cache du navigateur</li>";
echo "<li>Ouvrez la page en navigation privée</li>";
echo "</ul>";

echo "<h3>Solution 2: Vérifier la console du navigateur</h3>";
echo "<ul>";
echo "<li>Ouvrez F12 → Console</li>";
echo "<li>Rechargez la page d'accueil</li>";
echo "<li>Cherchez les erreurs 404 ou autres</li>";
echo "</ul>";

echo "<h3>Solution 3: Uniformiser le code</h3>";
echo "<p>Assurez-vous que les deux pages utilisent exactement la même logique d'affichage des images.</p>";

echo "<h2>5. 📋 Actions de débogage</h2>";
echo "<ol>";
echo "<li>Testez les URLs d'images directement dans le navigateur</li>";
echo "<li>Vérifiez la console du navigateur sur la page d'accueil</li>";
echo "<li>Comparez les requêtes réseau entre les deux pages</li>";
echo "<li>Vérifiez que les données JSON sont identiques</li>";
echo "</ol>";

echo "<p><strong>Testez maintenant :</strong></p>";
echo "<ul>";
echo "<li><a href='http://localhost/AuPiedAvion/frontend/' target='_blank'>Page d'accueil</a></li>";
echo "<li><a href='http://localhost/AuPiedAvion/frontend/#/chambres' target='_blank'>Page des chambres</a></li>";
echo "</ul>";
?>
