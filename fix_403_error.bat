@echo off
echo Correction de l'erreur 403 Forbidden - AuPiedAvion
echo.

echo ==========================================
echo 1. Vérification de XAMPP
echo ==========================================
if exist "C:\xampp\htdocs" (
    echo ✅ XAMPP trouvé
) else (
    echo ❌ XAMPP non trouvé dans C:\xampp
    echo Installez XAMPP ou changez le chemin
    pause
    exit /b 1
)

echo.
echo ==========================================
echo 2. Arrêt d'Apache (si en cours)
echo ==========================================
taskkill /F /IM httpd.exe 2>nul
echo Apache arrêté

echo.
echo ==========================================
echo 3. Suppression de l'ancien projet
echo ==========================================
if exist "C:\xampp\htdocs\AuPiedAvion" (
    echo Suppression de l'ancien projet...
    rmdir /S /Q "C:\xampp\htdocs\AuPiedAvion"
    echo ✅ Ancien projet supprimé
)

echo.
echo ==========================================
echo 4. Copie du projet vers htdocs
echo ==========================================
echo Copie en cours...
xcopy /E /I /Y "C:\Users\jospin\Documents\AuPiedAvion" "C:\xampp\htdocs\AuPiedAvion"
if %errorlevel% equ 0 (
    echo ✅ Projet copié avec succès
) else (
    echo ❌ Erreur lors de la copie
    pause
    exit /b 1
)

echo.
echo ==========================================
echo 5. Vérification des fichiers
echo ==========================================
if exist "C:\xampp\htdocs\AuPiedAvion\backend\test.html" (
    echo ✅ test.html trouvé
) else (
    echo ❌ test.html manquant
)

if exist "C:\xampp\htdocs\AuPiedAvion\backend\index.php" (
    echo ✅ index.php trouvé
) else (
    echo ❌ index.php manquant
)

echo.
echo ==========================================
echo 6. Démarrage d'Apache
echo ==========================================
echo Démarrage d'Apache...
start "" "C:\xampp\apache\bin\httpd.exe"
timeout /t 3 /nobreak >nul

echo.
echo ==========================================
echo 7. Test des URLs
echo ==========================================
echo Testez ces URLs dans votre navigateur :
echo.
echo http://localhost/AuPiedAvion/backend/test.html
echo http://localhost/AuPiedAvion/backend/index.php
echo http://localhost/AuPiedAvion/backend/test_simple.php
echo.

echo ==========================================
echo 8. Vérification du statut
echo ==========================================
netstat -an | findstr :80
echo.

echo ==========================================
echo 9. Si le problème persiste
echo ==========================================
echo 1. Redémarrez XAMPP depuis le panneau de contrôle
echo 2. Vérifiez les logs dans C:\xampp\apache\logs\error.log
echo 3. Testez avec un autre port (8080)
echo 4. Vérifiez que Windows Defender n'bloque pas
echo.

echo ✅ Correction terminée !
pause
