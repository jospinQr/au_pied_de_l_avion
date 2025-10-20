<?php
echo "Test direct des URLs:\n\n";

$urls = [
    'http://localhost/AuPiedAvion/backend/api/chambres/',
    'http://localhost/AuPiedAvion/backend/api/chambres/13',
    'http://localhost/AuPiedAvion/backend/api/chambres/13/',
];

foreach ($urls as $url) {
    echo "Testing: $url\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'X-HTTP-Method-Override: DELETE'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "  HTTP Code: $httpCode\n";
    echo "  Response: " . substr($response, 0, 100) . "...\n\n";
}

@unlink('cookies.txt');
?>

