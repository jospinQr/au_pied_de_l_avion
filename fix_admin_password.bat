@echo off
echo ========================================
echo Correction du Mot de Passe Admin
echo ========================================
echo.

REM Verifier que XAMPP est installe
if not exist "C:\xampp\php\php.exe" (
    echo [ERREUR] PHP n'est pas trouve dans C:\xampp\php
    echo Veuillez modifier le chemin dans ce script
    pause
    exit /b 1
)

echo [INFO] Execution du script de configuration...
echo.

"C:\xampp\php\php.exe" backend\setup_admin_user.php

if errorlevel 1 (
    echo.
    echo [ERREUR] Echec de la configuration
    pause
    exit /b 1
)

echo.
echo ========================================
echo Configuration terminee!
echo ========================================
echo.
echo Vous pouvez maintenant vous connecter:
echo   Username: admin
echo   Password: admin123
echo.
echo URL: http://localhost/AuPiedAvion/frontend/public/#/admin/login
echo.
pause








