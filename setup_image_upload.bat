@echo off
echo ========================================
echo Configuration du Systeme d'Upload d'Images
echo ========================================
echo.

REM Verifier que XAMPP est installe
if not exist "C:\xampp\mysql\bin\mysql.exe" (
    echo [ERREUR] XAMPP n'est pas installe dans C:\xampp
    echo Veuillez modifier le chemin dans ce script
    pause
    exit /b 1
)

echo [1/3] Creation de la table chambre_images...
"C:\xampp\mysql\bin\mysql.exe" -u root -hlocalhost aupiedavion < database\add_images_table.sql
if errorlevel 1 (
    echo [ERREUR] Echec de la creation de la table
    pause
    exit /b 1
)
echo [OK] Table creee avec succes

echo.
echo [2/3] Creation du dossier d'upload...
if not exist "assets\uploads\chambres" (
    mkdir "assets\uploads\chambres"
    echo [OK] Dossier cree: assets\uploads\chambres\
) else (
    echo [OK] Dossier deja existant
)

echo.
echo [3/3] Configuration des permissions...
echo [INFO] Assurez-vous que Apache/PHP a les droits d'ecriture sur assets\uploads\

echo.
echo ========================================
echo Configuration terminee avec succes!
echo ========================================
echo.
echo Vous pouvez maintenant:
echo 1. Demarrer XAMPP (Apache + MySQL)
echo 2. Acceder a l'admin: http://localhost/AuPiedAvion/frontend/public/#/admin/login
echo 3. Se connecter avec admin / admin123
echo 4. Creer ou modifier une chambre
echo 5. Uploader des images dans l'onglet "Images"
echo.
pause

