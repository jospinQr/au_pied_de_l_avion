@echo off
echo ========================================
echo   Migration: Ajout du numero_chambre
echo ========================================
echo.

cd /d "%~dp0"

REM Appliquer la migration
echo Application de la migration...
"C:\xampp\mysql\bin\mysql.exe" -u root aupiedavion < "database\add_numero_chambre.sql"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo [SUCCESS] Migration appliquee avec succes !
    echo Le champ numero_chambre a ete ajoute a la table chambres.
) else (
    echo.
    echo [ERREUR] Echec de la migration.
    echo Verifiez votre configuration MySQL.
)

echo.
pause
