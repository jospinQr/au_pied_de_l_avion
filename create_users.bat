@echo off
echo ========================================
echo Creation de Nouveaux Utilisateurs Admin
echo ========================================
echo.

REM Verifier que XAMPP est installe
if not exist "C:\xampp\php\php.exe" (
    echo [ERREUR] PHP n'est pas trouve dans C:\xampp\php
    echo Veuillez modifier le chemin dans ce script
    pause
    exit /b 1
)

echo [INFO] Creation des utilisateurs...
echo.

"C:\xampp\php\php.exe" backend\create_user.php

if errorlevel 1 (
    echo.
    echo [ERREUR] Echec de la creation
    pause
    exit /b 1
)

echo.
echo ========================================
echo Utilisateurs crees avec succes!
echo ========================================
echo.
pause








