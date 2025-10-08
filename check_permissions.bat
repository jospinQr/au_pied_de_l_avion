@echo off
echo Vérification des permissions et configuration...
echo.

echo ==========================================
echo 1. Vérification de l'emplacement
echo ==========================================
if exist "C:\xampp\htdocs\AuPiedAvion" (
    echo ✅ Projet trouvé dans C:\xampp\htdocs\AuPiedAvion
) else (
    echo ❌ Projet non trouvé dans C:\xampp\htdocs\AuPiedAvion
    echo Copiez le projet dans ce dossier
    pause
    exit /b 1
)

echo.
echo ==========================================
echo 2. Vérification des fichiers principaux
echo ==========================================
if exist "C:\xampp\htdocs\AuPiedAvion\backend\index.php" (
    echo ✅ index.php trouvé
) else (
    echo ❌ index.php manquant
)

if exist "C:\xampp\htdocs\AuPiedAvion\backend\test_api.php" (
    echo ✅ test_api.php trouvé
) else (
    echo ❌ test_api.php manquant
)

echo.
echo ==========================================
echo 3. Test d'accès direct
echo ==========================================
echo Testez ces URLs dans votre navigateur :
echo.
echo http://localhost/AuPiedAvion/backend/
echo http://localhost/AuPiedAvion/backend/index.php
echo http://localhost/AuPiedAvion/backend/test_api.php
echo.

echo ==========================================
echo 4. Vérification Apache
echo ==========================================
echo Vérifiez que :
echo - Apache est démarré dans XAMPP
echo - Le port 80 est libre
echo - mod_rewrite est activé
echo.

echo ==========================================
echo 5. Solution si Forbidden persiste
echo ==========================================
echo 1. Redémarrez Apache dans XAMPP
echo 2. Vérifiez les logs d'erreur Apache
echo 3. Testez avec : http://localhost/AuPiedAvion/backend/index.php
echo 4. Si ça marche, le problème vient du .htaccess
echo.

pause
