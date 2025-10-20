<?php
/**
 * Script de test pour l'upload d'images
 * Teste si l'endpoint d'upload fonctionne correctement
 */

// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Test Upload - Au Pied de l'Avion</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; 
            max-width: 900px; 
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
        h1 { color: #28a745; margin-top: 0; }
        .test { 
            margin: 15px 0; 
            padding: 15px; 
            border-radius: 4px;
            border-left: 4px solid;
        }
        .success { background: #d4edda; border-color: #28a745; color: #155724; }
        .error { background: #f8d7da; border-color: #dc3545; color: #721c24; }
        .warning { background: #fff3cd; border-color: #ffc107; color: #856404; }
        .info { background: #d1ecf1; border-color: #17a2b8; color: #0c5460; }
        pre { 
            background: #f8f9fa; 
            padding: 15px; 
            border-radius: 4px; 
            overflow-x: auto;
            font-size: 13px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #0056b3; }
        input[type="file"] { margin: 10px 0; }
        #result { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🧪 Test d'Upload d'Images</h1>
        <p>Ce script teste l'upload d'images vers l'API</p>
    </div>

    <?php
    require_once __DIR__ . '/config/database.php';
    
    echo "<div class='card'>";
    echo "<h2>1. Vérification de la table chambre_images</h2>";
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Vérifier que la table existe
        $query = "SHOW TABLES LIKE 'chambre_images'";
        $stmt = $db->query($query);
        $tableExists = $stmt->rowCount() > 0;
        
        if ($tableExists) {
            echo "<div class='test success'>✅ La table 'chambre_images' existe</div>";
        } else {
            echo "<div class='test error'>❌ La table 'chambre_images' n'existe PAS</div>";
            echo "<p><strong>Action requise :</strong> Appliquez la migration SQL</p>";
        }
        
        // Vérifier les chambres
        $query = "SELECT id, nom, numero_chambre FROM chambres LIMIT 5";
        $stmt = $db->query($query);
        $chambres = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($chambres) > 0) {
            echo "<div class='test success'>✅ " . count($chambres) . " chambre(s) trouvée(s)</div>";
            echo "<div class='info'>";
            echo "<strong>Chambres disponibles pour le test :</strong><br>";
            foreach ($chambres as $c) {
                echo "ID: {$c['id']} - {$c['numero_chambre']} - {$c['nom']}<br>";
            }
            echo "</div>";
        } else {
            echo "<div class='test warning'>⚠️ Aucune chambre dans la base de données</div>";
            echo "<p>Ajoutez d'abord une chambre avant de tester l'upload</p>";
        }
        
    } catch (Exception $e) {
        echo "<div class='test error'>❌ Erreur: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    echo "</div>";
    
    echo "<div class='card'>";
    echo "<h2>2. Vérification du dossier d'upload</h2>";
    $uploadDir = __DIR__ . '/../assets/uploads/chambres/';
    
    if (file_exists($uploadDir)) {
        echo "<div class='test success'>✅ Le dossier existe : " . htmlspecialchars($uploadDir) . "</div>";
        
        if (is_writable($uploadDir)) {
            echo "<div class='test success'>✅ Le dossier est accessible en écriture</div>";
        } else {
            echo "<div class='test error'>❌ Le dossier n'est PAS accessible en écriture</div>";
            echo "<p>Vous devez modifier les permissions du dossier</p>";
        }
    } else {
        echo "<div class='test warning'>⚠️ Le dossier n'existe pas encore</div>";
        echo "<p>Tentative de création...</p>";
        
        if (mkdir($uploadDir, 0755, true)) {
            echo "<div class='test success'>✅ Dossier créé avec succès</div>";
        } else {
            echo "<div class='test error'>❌ Impossible de créer le dossier</div>";
        }
    }
    echo "</div>";
    
    echo "<div class='card'>";
    echo "<h2>3. Test de l'endpoint d'upload</h2>";
    echo "<p>Sélectionnez une image pour tester l'upload (utilisera la première chambre disponible)</p>";
    ?>
    
    <form id="uploadForm" enctype="multipart/form-data">
        <input type="file" id="imageFile" accept="image/*" required>
        <input type="hidden" id="chambre_id" value="<?php echo isset($chambres[0]['id']) ? $chambres[0]['id'] : ''; ?>">
        <br>
        <button type="submit">Tester l'Upload</button>
    </form>
    
    <div id="result"></div>
    
    <script>
        document.getElementById('uploadForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const resultDiv = document.getElementById('result');
            const file = document.getElementById('imageFile').files[0];
            const chambreId = document.getElementById('chambre_id').value;
            
            if (!file) {
                resultDiv.innerHTML = '<div class="test error">❌ Veuillez sélectionner une image</div>';
                return;
            }
            
            if (!chambreId) {
                resultDiv.innerHTML = '<div class="test error">❌ Aucune chambre disponible pour le test</div>';
                return;
            }
            
            resultDiv.innerHTML = '<div class="test info">⏳ Upload en cours...</div>';
            
            const formData = new FormData();
            formData.append('image', file);
            formData.append('chambre_id', chambreId);
            formData.append('is_primary', '1');
            
            try {
                const response = await fetch('/AuPiedAvion/backend/api/chambres/images.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'include'
                });
                
                const contentType = response.headers.get('content-type');
                console.log('Content-Type:', contentType);
                console.log('Status:', response.status);
                
                let data;
                const text = await response.text();
                console.log('Réponse brute:', text);
                
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    resultDiv.innerHTML = `
                        <div class="test error">
                            ❌ La réponse n'est pas du JSON valide
                            <pre>${escapeHtml(text.substring(0, 500))}</pre>
                        </div>
                    `;
                    return;
                }
                
                if (response.ok) {
                    resultDiv.innerHTML = `
                        <div class="test success">
                            ✅ Upload réussi !
                            <pre>${JSON.stringify(data, null, 2)}</pre>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <div class="test error">
                            ❌ Erreur HTTP ${response.status}
                            <pre>${JSON.stringify(data, null, 2)}</pre>
                        </div>
                    `;
                }
            } catch (error) {
                resultDiv.innerHTML = `
                    <div class="test error">
                        ❌ Erreur: ${error.message}
                    </div>
                `;
                console.error('Erreur:', error);
            }
        });
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
    
    </div>
    
    <div class="card" style="text-align: center; color: #666; font-size: 14px;">
        <p>Ce script affiche la réponse brute du serveur pour diagnostiquer les problèmes</p>
    </div>
</body>
</html>







