@echo off
echo Correction des problèmes Apache...
echo.

echo ==========================================
echo 1. Vérification de l'emplacement
echo ==========================================
if exist "C:\xampp\htdocs\AuPiedAvion" (
    echo ✅ Projet trouvé dans C:\xampp\htdocs\AuPiedAvion
) else (
    echo ❌ Projet non trouvé - Copie en cours...
    xcopy /E /I /Y "C:\Users\jospin\Documents\AuPiedAvion" "C:\xampp\htdocs\AuPiedAvion"
    if %errorlevel% equ 0 (
        echo ✅ Projet copié avec succès
    ) else (
        echo ❌ Erreur lors de la copie
        pause
        exit /b 1
    )
)

echo.
echo ==========================================
echo 2. Test des URLs
echo ==========================================
echo Testez ces URLs dans votre navigateur :
echo.
echo http://localhost/AuPiedAvion/backend/test_simple.php
echo http://localhost/AuPiedAvion/backend/index.php
echo.

echo ==========================================
echo 3. Vérification des permissions
echo ==========================================
echo Vérifiez que :
echo - Apache est démarré dans XAMPP
echo - Le port 80 n'est pas utilisé par un autre service
echo - Windows Defender n'bloque pas l'accès
echo.

echo ==========================================
echo 4. Solution alternative
echo ==========================================
echo Si le problème persiste :
echo 1. Redémarrez XAMPP complètement
echo 2. Changez le port Apache (8080 par exemple)
echo 3. Testez avec : http://localhost:8080/AuPiedAvion/backend/test_simple.php
echo.

pause
