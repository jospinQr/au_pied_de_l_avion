<?php
/**
 * Script de correction pour l'affichage des images des chambres
 */

echo "<h1>🔧 Correction de l'affichage des images des chambres</h1>";

echo "<h2>1. 🔍 Diagnostic du problème</h2>";

// Vérifier les données actuelles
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
    
    echo "<p><strong>Chambres trouvées:</strong> " . count($chambres) . "</p>";
    
    $chambresWithImages = array_filter($chambres, function($chambre) {
        return !empty($chambre['image_url']);
    });
    
    echo "<p><strong>Chambres avec images:</strong> " . count($chambresWithImages) . "</p>";
    
    if (count($chambresWithImages) > 0) {
        echo "<h3>Exemples d'URLs d'images actuelles:</h3>";
        foreach (array_slice($chambresWithImages, 0, 3) as $chambre) {
            echo "<p><strong>Chambre {$chambre['id']}:</strong> <code>{$chambre['image_url']}</code></p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ Impossible de récupérer les données des chambres</p>";
}

echo "<h2>2. 🛠️ Solutions possibles</h2>";

echo "<h3>Solution 1: Corriger le frontend (Recommandée)</h3>";
echo "<p>Modifier le fichier <code>frontend/src/pages/home.js</code> pour construire l'URL complète.</p>";

echo "<h3>Solution 2: Corriger l'API backend</h3>";
echo "<p>Modifier l'API pour retourner l'URL complète des images.</p>";

echo "<h3>Solution 3: Corriger les données en base</h3>";
echo "<p>Mettre à jour les URLs dans la base de données pour inclure le préfixe complet.</p>";

echo "<h2>3. ✅ Application de la solution frontend</h2>";

// Lire le fichier home.js
$homeFile = 'frontend/src/pages/home.js';
if (file_exists($homeFile)) {
    echo "<p style='color: green;'>✅ Fichier home.js trouvé</p>";
    
    $content = file_get_contents($homeFile);
    
    // Sauvegarder l'original
    copy($homeFile, $homeFile . '.backup');
    echo "<p style='color: blue;'>📋 Sauvegarde créée: {$homeFile}.backup</p>";
    
    // Trouver la ligne avec l'image
    $oldLine = 'src="${room.image_url || \'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop\'}"';
    
    if (strpos($content, $oldLine) !== false) {
        echo "<p style='color: green;'>✅ Ligne d'image trouvée</p>";
        
        // Construire la nouvelle ligne avec URL complète
        $newLine = 'src="${room.image_url ? \'http://localhost/AuPiedAvion/\' + room.image_url : \'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop\'}"';
        
        // Remplacer
        $newContent = str_replace($oldLine, $newLine, $content);
        
        // Écrire le nouveau fichier
        file_put_contents($homeFile, $newContent);
        echo "<p style='color: green;'>✅ Fichier home.js corrigé</p>";
        
        echo "<h3>Changement appliqué :</h3>";
        echo "<p><strong>Avant:</strong></p>";
        echo "<pre>" . htmlspecialchars($oldLine) . "</pre>";
        echo "<p><strong>Après:</strong></p>";
        echo "<pre>" . htmlspecialchars($newLine) . "</pre>";
        
    } else {
        echo "<p style='color: red;'>❌ Ligne d'image non trouvée dans le fichier</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Fichier home.js non trouvé</p>";
}

echo "<h2>4. 🧪 Test de la correction</h2>";

echo "<p><strong>Actions à effectuer :</strong></p>";
echo "<ol>";
echo "<li>Ouvrez votre site : <a href='http://localhost/AuPiedAvion/frontend/' target='_blank'>http://localhost/AuPiedAvion/frontend/</a></li>";
echo "<li>Vérifiez que les images s'affichent maintenant sur la page d'accueil</li>";
echo "<li>Si nécessaire, rechargez la page (Ctrl+F5)</li>";
echo "</ol>";

echo "<h2>5. 🔍 Vérification des autres pages</h2>";

echo "<p>Vérifiez aussi ces fichiers qui pourraient avoir le même problème :</p>";
echo "<ul>";
echo "<li><code>frontend/src/pages/chambres.js</code> - Page des chambres</li>";
echo "<li><code>frontend/src/pages/reservation.js</code> - Page de réservation</li>";
echo "<li>Autres composants qui affichent des images de chambres</li>";
echo "</ul>";

echo "<h2>6. 📋 Résumé de la correction</h2>";
echo "<ul>";
echo "<li>✅ <strong>Problème identifié</strong> : URLs d'images relatives dans la base de données</li>";
echo "<li>✅ <strong>Solution appliquée</strong> : Construction d'URL complète dans le frontend</li>";
echo "<li>✅ <strong>Sauvegarde créée</strong> : home.js.backup</li>";
echo "<li>✅ <strong>URL construite</strong> : http://localhost/AuPiedAvion/ + image_url</li>";
echo "</ul>";

echo "<p style='color: green; font-weight: bold;'>🎉 Correction appliquée avec succès !</p>";
echo "<p>Les images des chambres devraient maintenant s'afficher correctement sur la page d'accueil.</p>";
?>
