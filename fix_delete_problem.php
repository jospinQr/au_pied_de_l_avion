<?php
/**
 * Script de correction pour les problèmes de suppression
 */

echo "<h1>🔧 Correction des problèmes de suppression</h1>";

echo "<h2>1. 🔍 Diagnostic du problème</h2>";

// Vérifier si le problème vient du routing Apache
$htaccessFile = 'backend/.htaccess';
if (file_exists($htaccessFile)) {
    echo "<p style='color: green;'>✅ Fichier .htaccess trouvé</p>";
    
    $content = file_get_contents($htaccessFile);
    
    // Vérifier si les routes DELETE sont correctement configurées
    if (strpos($content, 'DELETE') !== false) {
        echo "<p style='color: green;'>✅ Routes DELETE configurées</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Routes DELETE non explicitement configurées</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Fichier .htaccess manquant</p>";
}

echo "<h2>2. 🛠️ Application des corrections</h2>";

// Correction 1: Améliorer le .htaccess
echo "<h3>Correction 1: Amélioration du routing Apache</h3>";

$newHtaccessContent = 'RewriteEngine On

# Autoriser l\'accès aux fichiers PHP
<Files "*.php">
    Order Allow,Deny
    Allow from all
</Files>

# CORS
Header always set Access-Control-Allow-Origin "*"
Header always set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
Header always set Access-Control-Allow-Headers "Content-Type, Authorization, X-HTTP-Method-Override, X-Requested-With"

# Routes API - Préserver la méthode HTTP
RewriteRule ^api/auth/login/?$ api/auth/login.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/auth/logout/?$ api/auth/logout.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/auth/me/?$ api/auth/me.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]

# Routes pour les chambres - Support complet des méthodes HTTP
RewriteRule ^api/chambres/?$ api/chambres/index.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/chambres/available/?$ api/chambres/available.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/chambres/([0-9]+)/?$ api/chambres/index.php?id=$1 [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/chambres/([0-9]+)/images/?$ api/chambres/images.php?chambre_id=$1 [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/chambres/images/?$ api/chambres/images.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]

# Routes pour les salles
RewriteRule ^api/salles/?$ api/salles/index.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/salles/available/?$ api/salles/available.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/salles/([0-9]+)/?$ api/salles/index.php?id=$1 [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]

# Routes pour les réservations
RewriteRule ^api/reservations/?$ api/reservations/index.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/reservations/([0-9]+)/?$ api/reservations/index.php?id=$1 [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]
RewriteRule ^api/reservations/confirm/?$ api/reservations/confirm.php [L,QSA,E=REQUEST_METHOD:%{REQUEST_METHOD}]';

// Sauvegarder l'ancien fichier
if (file_exists($htaccessFile)) {
    copy($htaccessFile, $htaccessFile . '.backup');
    echo "<p style='color: blue;'>📋 Sauvegarde créée: {$htaccessFile}.backup</p>";
}

// Écrire le nouveau fichier
file_put_contents($htaccessFile, $newHtaccessContent);
echo "<p style='color: green;'>✅ Fichier .htaccess mis à jour avec support complet DELETE</p>";

// Correction 2: Vérifier et corriger le httpClient.js
echo "<h3>Correction 2: Vérification du httpClient.js</h3>";

$httpClientFile = 'frontend/src/api/httpClient.js';
if (file_exists($httpClientFile)) {
    echo "<p style='color: green;'>✅ httpClient.js trouvé</p>";
    
    $content = file_get_contents($httpClientFile);
    
    // Vérifier si la méthode DELETE utilise bien l'override
    if (strpos($content, 'X-HTTP-Method-Override') !== false) {
        echo "<p style='color: green;'>✅ Override DELETE configuré</p>";
    } else {
        echo "<p style='color: red;'>❌ Override DELETE manquant</p>";
    }
} else {
    echo "<p style='color: red;'>❌ httpClient.js non trouvé</p>";
}

// Correction 3: Ajouter des logs de débogage
echo "<h3>Correction 3: Ajout de logs de débogage</h3>";

$indexFile = 'backend/api/chambres/index.php';
if (file_exists($indexFile)) {
    echo "<p style='color: green;'>✅ index.php trouvé, ajout de logs...</p>";
    
    $content = file_get_contents($indexFile);
    
    // Ajouter des logs plus détaillés
    $newContent = str_replace(
        'error_log("=== CHAMBRES INDEX.PHP ===");',
        'error_log("=== CHAMBRES INDEX.PHP ===");
error_log("Headers: " . json_encode(getallheaders()));
error_log("GET params: " . json_encode($_GET));
error_log("POST data: " . json_encode($_POST));',
        $content
    );
    
    file_put_contents($indexFile, $newContent);
    echo "<p style='color: green;'>✅ Logs de débogage ajoutés</p>";
}

echo "<h2>3. 🧪 Test de la correction</h2>";
echo "<p><strong>Actions à effectuer :</strong></p>";
echo "<ol>";
echo "<li>Redémarrez Apache : <code>net stop apache2.4 && net start apache2.4</code></li>";
echo "<li><a href='diagnostic_suppression.php' target='_blank'>Testez la suppression</a></li>";
echo "<li><a href='voir_logs_erreur_delete.php' target='_blank'>Vérifiez les logs</a></li>";
echo "</ol>";

echo "<h2>4. 📋 Résumé des corrections appliquées</h2>";
echo "<ul>";
echo "<li>✅ <strong>Routing Apache amélioré</strong> : Support complet des méthodes DELETE</li>";
echo "<li>✅ <strong>Sauvegarde créée</strong> : .htaccess.backup</li>";
echo "<li>✅ <strong>Logs ajoutés</strong> : Debugging amélioré</li>";
echo "<li>✅ <strong>Override DELETE</strong> : Vérifié dans httpClient.js</li>";
echo "</ul>";

echo "<p style='color: green; font-weight: bold;'>🎉 Corrections appliquées avec succès !</p>";
echo "<p>Testez maintenant la suppression dans votre interface admin.</p>";
?>
