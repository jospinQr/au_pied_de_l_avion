<?php
/**
 * Script de test pour vérifier les données retournées par l'API des chambres
 */

echo "<h1>🧪 Test API Chambres - Vérification des images</h1>";

// Configuration
$baseUrl = 'http://localhost/AuPiedAvion/backend';

echo "<h2>1. Test de récupération des chambres</h2>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "$baseUrl/api/chambres/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<p><strong>Code HTTP:</strong> $httpCode</p>";

if ($httpCode === 200) {
    echo "<p style='color: green;'>✅ API accessible</p>";
    
    $data = json_decode($response, true);
    
    if ($data && isset($data['data'])) {
        $chambres = $data['data'];
        echo "<p><strong>Nombre de chambres:</strong> " . count($chambres) . "</p>";
        
        echo "<h3>Détails des chambres :</h3>";
        foreach ($chambres as $index => $chambre) {
            echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
            echo "<h4>Chambre #{$chambre['id']}: {$chambre['nom']}</h4>";
            echo "<p><strong>Description:</strong> " . htmlspecialchars($chambre['description'] ?? 'N/A') . "</p>";
            echo "<p><strong>Capacité:</strong> {$chambre['capacite']} personnes</p>";
            echo "<p><strong>Prix:</strong> {$chambre['prix_nuit']} $</p>";
            echo "<p><strong>Statut:</strong> {$chambre['statut']}</p>";
            echo "<p><strong>Image URL:</strong> <code>" . htmlspecialchars($chambre['image_url'] ?? 'NULL') . "</code></p>";
            
            // Test de l'image
            if (!empty($chambre['image_url'])) {
                $imagePath = $chambre['image_url'];
                echo "<p><strong>Test de l'image:</strong></p>";
                
                // Vérifier si le fichier existe
                $fullPath = __DIR__ . '/' . $imagePath;
                if (file_exists($fullPath)) {
                    echo "<p style='color: green;'>✅ Fichier image existe: $fullPath</p>";
                    
                    // Construire l'URL complète pour le frontend
                    $frontendImageUrl = 'http://localhost/AuPiedAvion/' . $imagePath;
                    echo "<p><strong>URL frontend:</strong> <a href='$frontendImageUrl' target='_blank'>$frontendImageUrl</a></p>";
                    
                    // Afficher l'image
                    echo "<div style='margin: 10px 0;'>";
                    echo "<img src='$frontendImageUrl' alt='Image chambre' style='max-width: 200px; max-height: 150px; border: 1px solid #ddd;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
                    echo "<div style='display: none; color: red;'>❌ Image non accessible</div>";
                    echo "</div>";
                } else {
                    echo "<p style='color: red;'>❌ Fichier image non trouvé: $fullPath</p>";
                }
            } else {
                echo "<p style='color: orange;'>⚠️ Aucune image définie pour cette chambre</p>";
            }
            
            echo "</div>";
        }
    } else {
        echo "<p style='color: red;'>❌ Format de réponse invalide</p>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
    }
} else {
    echo "<p style='color: red;'>❌ Erreur API</p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
}

echo "<h2>2. Test de construction d'URL pour le frontend</h2>";

echo "<h3>URLs possibles pour les images :</h3>";
echo "<ul>";
echo "<li><code>http://localhost/AuPiedAvion/assets/uploads/chambres/chambre_27_68f6082216c8f.PNG</code></li>";
echo "<li><code>./assets/uploads/chambres/chambre_27_68f6082216c8f.PNG</code></li>";
echo "<li><code>/assets/uploads/chambres/chambre_27_68f6082216c8f.PNG</code></li>";
echo "</ul>";

echo "<h2>3. Vérification des fichiers d'images existants</h2>";

$uploadDir = __DIR__ . '/assets/uploads/chambres/';
if (is_dir($uploadDir)) {
    echo "<p style='color: green;'>✅ Dossier uploads trouvé: $uploadDir</p>";
    
    $files = scandir($uploadDir);
    $imageFiles = array_filter($files, function($file) {
        return preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file);
    });
    
    echo "<p><strong>Images trouvées:</strong> " . count($imageFiles) . "</p>";
    
    foreach ($imageFiles as $file) {
        $filePath = $uploadDir . $file;
        $fileSize = filesize($filePath);
        $fileUrl = 'http://localhost/AuPiedAvion/assets/uploads/chambres/' . $file;
        
        echo "<div style='border: 1px solid #eee; padding: 10px; margin: 5px 0;'>";
        echo "<p><strong>Fichier:</strong> $file</p>";
        echo "<p><strong>Taille:</strong> " . number_format($fileSize / 1024, 2) . " KB</p>";
        echo "<p><strong>URL:</strong> <a href='$fileUrl' target='_blank'>$fileUrl</a></p>";
        echo "<img src='$fileUrl' alt='$file' style='max-width: 100px; max-height: 75px; border: 1px solid #ddd; margin: 5px 0;' onerror='this.style.display=\"none\"; this.nextElementSibling.style.display=\"block\";'>";
        echo "<div style='display: none; color: red;'>❌ Image non accessible</div>";
        echo "</div>";
    }
} else {
    echo "<p style='color: red;'>❌ Dossier uploads non trouvé: $uploadDir</p>";
}

echo "<h2>4. Recommandations de correction</h2>";
echo "<p><strong>Problème identifié:</strong> L'URL de l'image dans la base de données ne contient pas le préfixe complet pour le frontend.</p>";
echo "<p><strong>Solution:</strong> Modifier le frontend pour construire l'URL complète ou corriger l'API pour retourner l'URL complète.</p>";
?>
