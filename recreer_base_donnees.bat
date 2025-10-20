@echo off
chcp 65001 >nul
cls
echo.
echo ╔═══════════════════════════════════════════════════════════════════╗
echo ║                                                                   ║
echo ║     ⚠️  RECRÉATION COMPLÈTE DE LA BASE DE DONNÉES  ⚠️          ║
echo ║                                                                   ║
echo ╚═══════════════════════════════════════════════════════════════════╝
echo.
echo.
echo  ⚠️  ATTENTION : OPÉRATION DESTRUCTIVE !
echo.
echo  Cette opération va :
echo    1. SUPPRIMER la base de données actuelle
echo    2. CRÉER une nouvelle base vierge
echo    3. Créer TOUTES les tables (8 tables)
echo    4. Insérer les données de démonstration :
echo       • 1 utilisateur admin (admin/admin123)
echo       • 4 chambres d'exemple
echo       • 4 salles de réunion
echo       • 6 paramètres du site
echo.
echo  ❌ Toutes vos données actuelles seront PERDUES !
echo.
echo ═══════════════════════════════════════════════════════════════════
echo.
echo Voulez-vous continuer ? (O/N)
set /p confirm=Votre choix : 
echo.

if /i NOT "%confirm%"=="O" (
    echo.
    echo ✅ Opération annulée. Aucune modification effectuée.
    echo.
    pause
    exit /b
)

echo.
echo ═══════════════════════════════════════════════════════════════════
echo.
echo 🔄 MÉTHODE D'EXÉCUTION
echo.
echo Choisissez votre méthode :
echo.
echo 1. phpMyAdmin (Interface graphique - RECOMMANDÉ)
echo 2. Ligne de commande MySQL (Avancé)
echo 3. Annuler
echo.
set /p method=Votre choix (1-3) : 
echo.

if "%method%"=="3" (
    echo Opération annulée.
    pause
    exit /b
)

if "%method%"=="1" goto phpmyadmin
if "%method%"=="2" goto mysql_cli
goto invalid_choice

:phpmyadmin
echo ═══════════════════════════════════════════════════════════════════
echo.
echo 📋 MÉTHODE: phpMyAdmin
echo.
echo Étapes à suivre :
echo.
echo 1. La fenêtre phpMyAdmin va s'ouvrir
echo.
echo 2. Dans phpMyAdmin :
echo    • Cliquez sur l'onglet "SQL"
echo.
echo 3. Un fichier Notepad va s'ouvrir avec le script SQL
echo.
echo 4. Copiez TOUT le contenu du fichier (Ctrl+A, Ctrl+C)
echo.
echo 5. Collez-le dans phpMyAdmin (dans la zone SQL)
echo.
echo 6. Cliquez sur "Exécuter" (en bas à droite)
echo.
echo 7. Vérifiez les messages de succès :
echo    • ✅ Base de données créée
echo    • ✅ Table users créée
echo    • ✅ Table chambres créée
echo    • ... (8 tables au total)
echo    • ✅ BASE DE DONNÉES CRÉÉE AVEC SUCCÈS !
echo.
pause
echo.
echo Ouverture de phpMyAdmin...
start "" "http://localhost/phpmyadmin"
timeout /t 2 /nobreak >nul
echo.
echo Ouverture du script SQL...
start "" notepad.exe "database\recreer_base_complete.sql"
echo.
echo ═══════════════════════════════════════════════════════════════════
echo.
echo 📊 Après l'exécution, vous aurez :
echo.
echo • 8 tables créées
echo • Admin : admin / admin123
echo • 4 chambres d'exemple (CH-001 à CH-004)
echo • 4 salles de réunion
echo.
pause
goto end

:mysql_cli
echo ═══════════════════════════════════════════════════════════════════
echo.
echo 📋 MÉTHODE: Ligne de commande MySQL
echo.
echo Cette méthode nécessite que MySQL soit dans votre PATH.
echo.
echo Entrez votre mot de passe MySQL root :
set /p mysql_pass=Mot de passe : 
echo.
echo Exécution du script...
echo.

cd /d "%~dp0"

if "%mysql_pass%"=="" (
    mysql -u root -e "source database/recreer_base_complete.sql"
) else (
    mysql -u root -p%mysql_pass% -e "source database/recreer_base_complete.sql"
)

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ✅ Script exécuté avec succès !
    echo.
) else (
    echo.
    echo ❌ Erreur lors de l'exécution du script.
    echo    Essayez la méthode phpMyAdmin à la place.
    echo.
)

pause
goto end

:invalid_choice
echo.
echo ❌ Choix invalide.
pause
exit /b

:end
echo.
echo ═══════════════════════════════════════════════════════════════════
echo.
echo 📋 APRÈS LA RECRÉATION
echo.
echo Vous devez :
echo.
echo 1. ✅ Redémarrer Apache (si nécessaire)
echo    • Ouvrez le panneau XAMPP
echo    • Stop puis Start Apache
echo.
echo 2. ✅ Vous connecter à l'admin :
echo    • URL : http://localhost/AuPiedAvion/frontend/public/#/admin/login
echo    • Username : admin
echo    • Password : admin123
echo.
echo 3. ✅ Vider le cache du navigateur (Ctrl+Shift+Delete)
echo.
echo 4. ✅ Tester la création de chambre
echo    • Créez une nouvelle chambre
echo    • Vérifiez que l'ID est récupéré
echo    • Uploadez des images
echo.
echo ═══════════════════════════════════════════════════════════════════
echo.
echo 📁 FICHIER SQL CRÉÉ :
echo    database\recreer_base_complete.sql
echo.
echo ═══════════════════════════════════════════════════════════════════
pause

