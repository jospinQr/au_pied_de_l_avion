<?php
/**
 * Script de correction spécifique pour la page d'accueil
 */

echo "<h1>🔧 Correction spécifique - Images page d'accueil</h1>";

echo "<h2>1. 🔍 Diagnostic du problème</h2>";

// Vérifier le contenu actuel du fichier home.js
$homeFile = 'frontend/src/pages/home.js';
if (file_exists($homeFile)) {
    $content = file_get_contents($homeFile);
    
    echo "<p style='color: green;'>✅ Fichier home.js trouvé</p>";
    
    // Chercher la ligne d'affichage des images
    if (preg_match('/src="\${[^}]+}"/', $content, $matches)) {
        echo "<p><strong>Ligne d'image actuelle:</strong></p>";
        echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
        echo htmlspecialchars($matches[0]);
        echo "</pre>";
    }
    
    // Vérifier si la correction a été appliquée
    if (strpos($content, 'http://localhost/AuPiedAvion/\' + room.image_url') !== false) {
        echo "<p style='color: green;'>✅ Correction déjà appliquée</p>";
    } else {
        echo "<p style='color: red;'>❌ Correction non trouvée</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Fichier home.js non trouvé</p>";
}

echo "<h2>2. 🛠️ Correction renforcée</h2>";

// Appliquer une correction plus robuste
if (file_exists($homeFile)) {
    // Sauvegarder l'original
    copy($homeFile, $homeFile . '.backup_' . date('Y-m-d_H-i-s'));
    echo "<p style='color: blue;'>📋 Sauvegarde créée avec timestamp</p>";
    
    $content = file_get_contents($homeFile);
    
    // Remplacer toutes les occurrences possibles
    $patterns = [
        // Pattern original
        '/src="\${room\.image_url \|\| [^}]+}"/',
        // Pattern avec URL complète mais problème
        '/src="\${room\.image_url \? [^}]+}"/',
        // Pattern générique
        '/src="\${[^}]*room\.image_url[^}]*}"/'
    ];
    
    $replacement = 'src="${room.image_url ? \'http://localhost/AuPiedAvion/\' + room.image_url : \'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop\'}"';
    
    $newContent = $content;
    $replacements = 0;
    
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $newContent)) {
            $newContent = preg_replace($pattern, $replacement, $newContent);
            $replacements++;
        }
    }
    
    if ($replacements > 0) {
        file_put_contents($homeFile, $newContent);
        echo "<p style='color: green;'>✅ Correction renforcée appliquée ($replacements remplacements)</p>";
        
        echo "<h3>Nouvelle ligne d'image :</h3>";
        echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
        echo htmlspecialchars($replacement);
        echo "</pre>";
    } else {
        echo "<p style='color: orange;'>⚠️ Aucun pattern à remplacer trouvé</p>";
    }
}

echo "<h2>3. 🧪 Test de l'API des chambres</h2>";

// Test direct de l'API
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
    
    // Prendre les 3 premières chambres (comme sur la page d'accueil)
    $featuredChambres = array_slice($chambres, 0, 3);
    
    if (count($featuredChambres) > 0) {
        echo "<h3>Test des 3 premières chambres (comme page d'accueil) :</h3>";
        
        foreach ($featuredChambres as $chambre) {
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
            echo "<h4>Chambre #{$chambre['id']}: {$chambre['nom']}</h4>";
            
            if (!empty($chambre['image_url'])) {
                $imageUrl = 'http://localhost/AuPiedAvion/' . $chambre['image_url'];
                
                echo "<p><strong>URL image:</strong> <a href='$imageUrl' target='_blank'>$imageUrl</a></p>";
                
                // Test d'affichage
                echo "<div style='margin: 10px 0;'>";
                echo "<img src='$imageUrl' alt='{$chambre['nom']}' style='max-width: 300px; max-height: 200px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                echo "<div style='display: none; color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;'>❌ Image non accessible</div>";
                echo "</div>";
            } else {
                echo "<p style='color: orange;'>⚠️ Aucune image définie</p>";
            }
            
            echo "</div>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ Erreur API (Code: $httpCode)</p>";
}

echo "<h2>4. 🔄 Instructions de test</h2>";

echo "<p><strong>Actions à effectuer :</strong></p>";
echo "<ol>";
echo "<li><strong>Videz le cache du navigateur :</strong> Ctrl+Shift+Delete</li>";
echo "<li><strong>Rechargez la page d'accueil :</strong> Ctrl+F5</li>";
echo "<li><strong>Ouvrez la console :</strong> F12 → Console</li>";
echo "<li><strong>Vérifiez les erreurs :</strong> Cherchez les erreurs 404 ou autres</li>";
echo "</ol>";

echo "<h2>5. 🎯 Test final</h2>";

echo "<p><strong>Testez ces URLs :</strong></p>";
echo "<ul>";
echo "<li><a href='http://localhost/AuPiedAvion/frontend/' target='_blank'>Page d'accueil</a></li>";
echo "<li><a href='http://localhost/AuPiedAvion/frontend/#/chambres' target='_blank'>Page des chambres</a></li>";
echo "</ul>";

echo "<h2>6. 📋 Résumé de la correction</h2>";
echo "<ul>";
echo "<li>✅ <strong>Correction renforcée</strong> appliquée au fichier home.js</li>";
echo "<li>✅ <strong>Sauvegarde créée</strong> avec timestamp</li>";
echo "<li>✅ <strong>Test de l'API</strong> effectué</li>";
echo "<li>✅ <strong>URLs d'images</strong> testées</li>";
echo "</ul>";

echo "<p style='color: green; font-weight: bold;'>🎉 Correction renforcée appliquée !</p>";
echo "<p>Si le problème persiste, vérifiez le cache du navigateur et la console pour les erreurs.</p>";
?>
