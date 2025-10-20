@echo off
echo ========================================
echo Test de Connexion Admin
echo ========================================
echo.

REM Verifier que XAMPP est installe
if not exist "C:\xampp\php\php.exe" (
    echo [ERREUR] PHP n'est pas trouve dans C:\xampp\php
    echo Veuillez modifier le chemin dans ce script
    pause
    exit /b 1
)

echo [INFO] Execution des tests...
echo.

"C:\xampp\php\php.exe" backend\test_connection.php

echo.
pause
