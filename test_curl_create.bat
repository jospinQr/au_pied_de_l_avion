@echo off
chcp 65001 >nul
echo ==========================================
echo   TEST CURL - CRÉATION CHAMBRE
echo ==========================================
echo.
echo Test de création via curl...
echo.

REM D'abord se connecter pour obtenir un cookie de session
echo 1. Connexion...
curl -c cookies.txt -X POST http://localhost/AuPiedAvion/backend/api/auth/login.php ^
  -H "Content-Type: application/json" ^
  -d "{\"username\":\"superadmin\",\"password\":\"SuperAdmin2024!\"}"

echo.
echo.
echo ==========================================
echo.
echo 2. Création de chambre...
curl -b cookies.txt -X POST http://localhost/AuPiedAvion/backend/api/chambres ^
  -H "Content-Type: application/json" ^
  -d "{\"numero_chambre\":\"CURL-TEST-%random%\",\"nom\":\"Test Curl\",\"description\":\"Test\",\"capacite\":2,\"prix_nuit\":100,\"statut\":\"disponible\",\"equipements\":[\"wifi\"],\"superficie\":20,\"lit_type\":\"double\",\"vue_type\":\"jardin\"}"

echo.
echo.
echo ==========================================
echo.
pause






