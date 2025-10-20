<?php
/**
 * Test direct de l'endpoint d'upload
 * Affiche exactement ce que retourne l'endpoint
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";
echo "=== TEST DIRECT DE L'ENDPOINT D'UPLOAD ===\n\n";

// Simuler une requête GET pour voir si l'endpoint répond
echo "1. Test de l'endpoint avec GET (devrait retourner une erreur JSON):\n";
echo "-----------------------------------------------------------\n";

ob_start();
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['chambre_id'] = 1;

try {
    include __DIR__ . '/api/chambres/images.php';
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}

$output = ob_get_clean();
echo "Réponse:\n";
echo $output;
echo "\n-----------------------------------------------------------\n\n";

// Vérifier si c'est du JSON valide
$json = json_decode($output, true);
if ($json !== null) {
    echo "✅ La réponse est du JSON valide\n";
    echo "Contenu décodé:\n";
    print_r($json);
} else {
    echo "❌ La réponse N'EST PAS du JSON valide\n";
    echo "Erreur JSON: " . json_last_error_msg() . "\n\n";
    
    echo "Analyse de la réponse:\n";
    if (strpos($output, '<') !== false) {
        echo "⚠️ La réponse contient du HTML (probablement une erreur PHP)\n";
    }
    if (strpos($output, 'Fatal error') !== false) {
        echo "🔴 Erreur fatale PHP détectée\n";
    }
    if (strpos($output, 'Warning') !== false) {
        echo "⚠️ Warning PHP détecté\n";
    }
    if (strpos($output, 'Notice') !== false) {
        echo "ℹ️ Notice PHP détecté\n";
    }
    
    // Afficher les 500 premiers caractères
    echo "\n📄 Premiers caractères de la réponse:\n";
    echo substr($output, 0, 500) . "\n";
}

echo "\n</pre>";
?>







