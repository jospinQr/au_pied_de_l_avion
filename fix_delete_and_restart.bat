@echo off
echo ========================================
echo  CORRECTION DES PROBLEMES DE SUPPRESSION
echo ========================================

echo.
echo 1. Application des corrections...
php fix_delete_problem.php

echo.
echo 2. Redemarrage d'Apache...
net stop apache2.4
timeout /t 3 /nobreak > nul
net start apache2.4

echo.
echo 3. Verification du statut...
timeout /t 2 /nobreak > nul
sc query apache2.4 | findstr "RUNNING"

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo  SUCCES ! Apache redemarre correctement
    echo ========================================
    echo.
    echo Vous pouvez maintenant tester la suppression :
    echo - Ouvrez diagnostic_suppression.php
    echo - Testez dans votre interface admin
) else (
    echo.
    echo ========================================
    echo  ERREUR ! Apache n'a pas redemarre
    echo ========================================
    echo.
    echo Verifiez manuellement :
    echo 1. Ouvrez les services Windows
    echo 2. Redemarrez Apache manuellement
    echo 3. Verifiez les logs dans C:\xampp\apache\logs\
)

echo.
echo Appuyez sur une touche pour continuer...
pause > nul
