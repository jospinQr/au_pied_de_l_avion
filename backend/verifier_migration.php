<?php
/**
 * Script de Vérification de la Migration
 * Vérifie si les tables et colonnes nécessaires existent
 */

require_once __DIR__ . '/config/database.php';

header('Content-Type: text/html; charset=utf-8');

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <title>Vérification Migration - Au Pied de l'Avion</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px;
            background: #f5f5f5;
        }
        .card { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h1 { 
            color: #28a745; 
            margin-top: 0;
        }
        .check { 
            margin: 15px 0; 
            padding: 15px; 
            border-radius: 4px;
            border-left: 4px solid;
        }
        .success { 
            background: #d4edda; 
            border-color: #28a745; 
            color: #155724;
        }
        .error { 
            background: #f8d7da; 
            border-color: #dc3545; 
            color: #721c24;
        }
        .warning { 
            background: #fff3cd; 
            border-color: #ffc107; 
            color: #856404;
        }
        .icon { font-size: 20px; margin-right: 10px; }
        .details { 
            margin-top: 10px; 
            padding: 10px; 
            background: rgba(0,0,0,0.05);
            border-radius: 4px;
            font-size: 14px;
        }
        .action {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        .action:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class='card'>
        <h1>🔍 Vérification de la Migration</h1>
        <p>Ce script vérifie que toutes les tables et colonnes nécessaires existent dans la base de données.</p>
    </div>
";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $allGood = true;
    
    // 1. Vérifier la connexion
    echo "<div class='card'>";
    echo "<h2>1. Connexion à la Base de Données</h2>";
    if ($db) {
        echo "<div class='check success'><span class='icon'>✅</span> Connexion réussie à la base de données</div>";
    } else {
        echo "<div class='check error'><span class='icon'>❌</span> Impossible de se connecter à la base de données</div>";
        $allGood = false;
    }
    echo "</div>";
    
    // 2. Vérifier la table chambres
    echo "<div class='card'>";
    echo "<h2>2. Table 'chambres'</h2>";
    $query = "SHOW TABLES LIKE 'chambres'";
    $stmt = $db->query($query);
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "<div class='check success'><span class='icon'>✅</span> La table 'chambres' existe</div>";
        
        // Vérifier la colonne numero_chambre
        $query = "SHOW COLUMNS FROM chambres LIKE 'numero_chambre'";
        $stmt = $db->query($query);
        $columnExists = $stmt->rowCount() > 0;
        
        if ($columnExists) {
            echo "<div class='check success'><span class='icon'>✅</span> La colonne 'numero_chambre' existe</div>";
        } else {
            echo "<div class='check error'><span class='icon'>❌</span> La colonne 'numero_chambre' n'existe PAS</div>";
            echo "<div class='details'>⚠️ <strong>Action requise :</strong> Vous devez appliquer la migration SQL pour ajouter cette colonne.</div>";
            $allGood = false;
        }
        
        // Compter les chambres
        $query = "SELECT COUNT(*) as total FROM chambres";
        $stmt = $db->query($query);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<div class='details'>📊 Nombre de chambres : <strong>{$result['total']}</strong></div>";
        
    } else {
        echo "<div class='check error'><span class='icon'>❌</span> La table 'chambres' n'existe PAS</div>";
        echo "<div class='details'>⚠️ <strong>Action requise :</strong> Vous devez exécuter le script database/schema.sql</div>";
        $allGood = false;
    }
    echo "</div>";
    
    // 3. Vérifier la table chambre_images
    echo "<div class='card'>";
    echo "<h2>3. Table 'chambre_images'</h2>";
    $query = "SHOW TABLES LIKE 'chambre_images'";
    $stmt = $db->query($query);
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "<div class='check success'><span class='icon'>✅</span> La table 'chambre_images' existe</div>";
        
        // Compter les images
        $query = "SELECT COUNT(*) as total FROM chambre_images";
        $stmt = $db->query($query);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<div class='details'>📊 Nombre d'images : <strong>{$result['total']}</strong></div>";
        
    } else {
        echo "<div class='check error'><span class='icon'>❌</span> La table 'chambre_images' n'existe PAS</div>";
        echo "<div class='details'>⚠️ <strong>Action requise :</strong> Vous devez appliquer la migration SQL pour créer cette table.</div>";
        $allGood = false;
    }
    echo "</div>";
    
    // 4. Vérifier le dossier uploads
    echo "<div class='card'>";
    echo "<h2>4. Dossier d'Upload</h2>";
    $uploadDir = __DIR__ . '/../assets/uploads/chambres/';
    
    if (file_exists($uploadDir)) {
        echo "<div class='check success'><span class='icon'>✅</span> Le dossier 'assets/uploads/chambres/' existe</div>";
        
        if (is_writable($uploadDir)) {
            echo "<div class='check success'><span class='icon'>✅</span> Le dossier est accessible en écriture</div>";
        } else {
            echo "<div class='check warning'><span class='icon'>⚠️</span> Le dossier n'est PAS accessible en écriture</div>";
            echo "<div class='details'>Vous pourriez avoir des problèmes pour uploader des images. Vérifiez les permissions du dossier.</div>";
        }
    } else {
        echo "<div class='check warning'><span class='icon'>⚠️</span> Le dossier 'assets/uploads/chambres/' n'existe pas</div>";
        echo "<div class='details'>Le dossier sera créé automatiquement lors du premier upload.</div>";
    }
    echo "</div>";
    
    // 5. Vérifier la table users
    echo "<div class='card'>";
    echo "<h2>5. Table 'users' (Authentification)</h2>";
    $query = "SHOW TABLES LIKE 'users'";
    $stmt = $db->query($query);
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "<div class='check success'><span class='icon'>✅</span> La table 'users' existe</div>";
        
        // Compter les utilisateurs
        $query = "SELECT COUNT(*) as total, 
                         SUM(CASE WHEN role = 'super_admin' THEN 1 ELSE 0 END) as super_admins,
                         SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admins
                  FROM users";
        $stmt = $db->query($query);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<div class='details'>
                📊 Utilisateurs : <strong>{$result['total']}</strong> 
                (Super admins : {$result['super_admins']}, Admins : {$result['admins']})
              </div>";
        
    } else {
        echo "<div class='check error'><span class='icon'>❌</span> La table 'users' n'existe PAS</div>";
        $allGood = false;
    }
    echo "</div>";
    
    // Résumé final
    echo "<div class='card'>";
    echo "<h2>📋 Résumé</h2>";
    
    if ($allGood) {
        echo "<div class='check success' style='font-size: 18px;'>
                <span class='icon'>🎉</span> 
                <strong>Tout est en ordre ! Le système est prêt à fonctionner.</strong>
              </div>";
        echo "<p>Vous pouvez maintenant :</p>
              <ul>
                <li>✅ Vous connecter à l'interface admin</li>
                <li>✅ Ajouter des chambres</li>
                <li>✅ Uploader des images</li>
              </ul>";
        echo "<a href='../frontend/public/#/admin/login' class='action'>Accéder à l'Admin</a>";
    } else {
        echo "<div class='check error' style='font-size: 18px;'>
                <span class='icon'>⚠️</span> 
                <strong>Des problèmes ont été détectés. Veuillez appliquer la migration SQL.</strong>
              </div>";
        echo "<p><strong>Actions à effectuer :</strong></p>
              <ol>
                <li>Ouvrez <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>
                <li>Sélectionnez la base de données 'aupiedavion'</li>
                <li>Cliquez sur l'onglet 'SQL'</li>
                <li>Copiez le contenu du fichier <code>database/migration_complete.sql</code></li>
                <li>Cliquez sur 'Exécuter'</li>
                <li>Rechargez cette page pour vérifier</li>
              </ol>";
        echo "<p>📄 <strong>Voir aussi :</strong> APPLIQUER_MIGRATION.md et SOLUTION_PROBLEME_CHAMBRES.md</p>";
        echo "<a href='javascript:location.reload()' class='action'>Recharger cette page</a>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='card'>";
    echo "<div class='check error'>
            <span class='icon'>❌</span> 
            <strong>Erreur :</strong> " . htmlspecialchars($e->getMessage()) . "
          </div>";
    echo "</div>";
}

echo "<div class='card' style='text-align: center; color: #666; font-size: 14px;'>
        <p>Au Pied de l'Avion - Système de Gestion Hôtelière</p>
      </div>";

echo "</body></html>";
?>







