<?php
/**
 * Tester l'upload d'image
 */

// Connexion d'abord
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/auth/login.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'username' => 'superadmin',
    'password' => 'SuperAdmin2024!'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, 'cookies.txt');
curl_exec($ch);
curl_close($ch);

echo "✅ Connexion OK\n\n";

// Créer une image de test
$testImagePath = sys_get_temp_dir() . '/test_image.jpg';
$image = imagecreatetruecolor(200, 200);
$color = imagecolorallocate($image, 255, 0, 0);
imagefilledrectangle($image, 0, 0, 200, 200, $color);
imagejpeg($image, $testImagePath, 90);
imagedestroy($image);

echo "✅ Image de test créée: $testImagePath\n\n";

// Tester l'upload
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/chambres/images.php');
curl_setopt($ch, CURLOPT_POST, true);

$postData = [
    'chambre_id' => 1,  // ID de la chambre (ajustez si nécessaire)
    'is_primary' => false,
    'ordre' => 0,
    'image' => new CURLFile($testImagePath, 'image/jpeg', 'test.jpg')
];

curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');
curl_setopt($ch, CURLOPT_VERBOSE, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "==========================================\n";
echo "   RÉSULTAT DE L'UPLOAD\n";
echo "==========================================\n\n";

echo "HTTP Code: $httpCode\n\n";

echo "Réponse:\n";
echo "---START---\n";
echo $response;
echo "\n---END---\n\n";

// Parser le JSON si possible
$json = json_decode($response, true);
if ($json) {
    echo "JSON parsé:\n";
    echo json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    echo "\n";
} else {
    echo "⚠️ Réponse non JSON\n";
}

// Nettoyer
@unlink($testImagePath);
@unlink('cookies.txt');
?>






