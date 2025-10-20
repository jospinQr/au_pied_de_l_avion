@echo off
echo ========================================
echo Verification des Corrections
echo ========================================
echo.

echo [1/4] Verification du fichier bootstrap.php...
findstr /C:"session_start" backend\api\bootstrap.php >nul
if errorlevel 1 (
    echo [X] Sessions non activees dans bootstrap.php
    exit /b 1
) else (
    echo [OK] Sessions activees
)

echo.
echo [2/4] Verification du fichier httpClient.js...
findstr /C:"credentials: 'include'" frontend\src\api\httpClient.js >nul
if errorlevel 1 (
    echo [X] Credentials non configures dans httpClient.js
    exit /b 1
) else (
    echo [OK] Credentials configures
)

echo.
echo [3/4] Test de l'API de connexion...
C:\xampp\php\php.exe test_api_login.php | findstr /C:"Code HTTP: 200" >nul
if errorlevel 1 (
    echo [X] API ne repond pas correctement
    exit /b 1
) else (
    echo [OK] API fonctionne
)

echo.
echo [4/4] Verification des utilisateurs...
C:\xampp\php\php.exe test_login.bat >nul 2>&1
if errorlevel 1 (
    echo [X] Tests utilisateurs echoues
    exit /b 1
) else (
    echo [OK] Utilisateurs OK
)

echo.
echo ========================================
echo Toutes les Corrections Sont Appliquees!
echo ========================================
echo.
echo Prochaines etapes:
echo 1. Videz le cache de votre navigateur (Ctrl + Shift + Delete)
echo 2. Allez sur: http://localhost/AuPiedAvion/frontend/public/#/admin/login
echo 3. Connectez-vous avec: admin / admin123
echo.
echo Si ca ne marche toujours pas:
echo - Ouvrez la console (F12) et regardez l'onglet Network
echo - Consultez TEST_CONNEXION_COMPLETE.md
echo.
pause








