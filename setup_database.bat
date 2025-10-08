@echo off
echo Configuration de la base de données AuPiedAvion...
echo.

REM Vérifier si MySQL est installé
mysql --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERREUR: MySQL n'est pas installé ou pas dans le PATH
    echo Installez XAMPP, WAMP ou MySQL Server
    pause
    exit /b 1
)

echo MySQL détecté. Création de la base de données...
mysql -u root -p < database/schema.sql

if %errorlevel% equ 0 (
    echo.
    echo ✅ Base de données créée avec succès !
    echo.
    echo Données de test insérées :
    echo - Utilisateur admin : admin / admin123
    echo - 4 chambres d'exemple
    echo - 4 salles d'exemple
    echo.
) else (
    echo.
    echo ❌ Erreur lors de la création de la base de données
    echo Vérifiez vos identifiants MySQL
)

pause
