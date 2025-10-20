<?php
/**
 * Script pour voir les logs d'erreur en temps réel
 * Utile pour diagnostiquer les problèmes de suppression
 */

echo "<h2>📋 Logs d'erreur en temps réel</h2>";
echo "<p>Ce script affiche les dernières erreurs des logs Apache et PHP.</p>";

// Logs Apache
$apacheErrorLog = 'C:\\xampp\\apache\\logs\\error.log';
$apacheAccessLog = 'C:\\xampp\\apache\\logs\\access.log';

// Logs PHP
$phpErrorLog = 'C:\\xampp\\php\\logs\\php_error_log';

echo "<h3>🔍 Vérification des fichiers de logs</h3>";

$logs = [
    'Apache Error Log' => $apacheErrorLog,
    'Apache Access Log' => $apacheAccessLog,
    'PHP Error Log' => $phpErrorLog
];

foreach ($logs as $name => $file) {
    echo "<h4>$name</h4>";
    if (file_exists($file)) {
        echo "<p style='color: green;'>✅ Fichier trouvé: $file</p>";
        
        // Afficher les 10 dernières lignes
        $lines = file($file);
        $lastLines = array_slice($lines, -10);
        
        echo "<div style='background: #f5f5f5; padding: 10px; border: 1px solid #ddd; max-height: 200px; overflow-y: auto;'>";
        echo "<strong>Dernières 10 lignes :</strong><br>";
        foreach ($lastLines as $line) {
            echo htmlspecialchars($line) . "<br>";
        }
        echo "</div>";
    } else {
        echo "<p style='color: red;'>❌ Fichier non trouvé: $file</p>";
    }
}

echo "<h3>🧪 Test de diagnostic rapide</h3>";
echo "<p>Pour diagnostiquer votre problème de suppression :</p>";
echo "<ol>";
echo "<li><a href='test_delete_chambre.php' target='_blank'>Tester la suppression de chambre</a></li>";
echo "<li><a href='test_delete_image.php' target='_blank'>Tester la suppression d'image</a></li>";
echo "<li>Vérifiez les logs ci-dessus après avoir testé</li>";
echo "</ol>";

echo "<h3>📝 Instructions</h3>";
echo "<p><strong>Pour reproduire l'erreur :</strong></p>";
echo "<ol>";
echo "<li>Ouvrez votre interface admin</li>";
echo "<li>Tentez de supprimer une chambre ou une image</li>";
echo "<li>Rechargez cette page pour voir les nouvelles erreurs dans les logs</li>";
echo "</ol>";

// Auto-refresh toutes les 5 secondes
echo "<script>";
echo "setTimeout(function() { window.location.reload(); }, 5000);";
echo "</script>";
echo "<p><em>Cette page se recharge automatiquement toutes les 5 secondes.</em></p>";
?>
