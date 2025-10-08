@echo off
echo Debug Apache - AuPiedAvion
echo.

echo ==========================================
echo 1. Vérification des services
echo ==========================================
netstat -an | findstr :80
echo.

echo ==========================================
echo 2. Vérification des processus Apache
echo ==========================================
tasklist | findstr httpd
echo.

echo ==========================================
echo 3. Test de l'emplacement
echo ==========================================
if exist "C:\xampp\htdocs\AuPiedAvion\backend\test_simple.php" (
    echo ✅ Fichier test trouvé
) else (
    echo ❌ Fichier test manquant
    echo Copie du projet...
    xcopy /E /I /Y "C:\Users\jospin\Documents\AuPiedAvion" "C:\xampp\htdocs\AuPiedAvion"
)

echo.
echo ==========================================
echo 4. Test avec un fichier HTML simple
echo ==========================================
echo ^<html^>^<body^>^<h1^>Test Apache^</h1^>^</body^>^</html^> > "C:\xampp\htdocs\AuPiedAvion\backend\test.html"

echo.
echo ==========================================
echo 5. URLs à tester
echo ==========================================
echo Testez ces URLs dans votre navigateur :
echo.
echo http://localhost/AuPiedAvion/backend/test.html
echo http://localhost/AuPiedAvion/backend/test_simple.php
echo http://localhost/
echo.

echo ==========================================
echo 6. Solution alternative
echo ==========================================
echo Si le problème persiste :
echo 1. Redémarrez XAMPP complètement
echo 2. Vérifiez les logs dans C:\xampp\apache\logs\error.log
echo 3. Testez avec un autre port (8080)
echo.

pause
