@echo off
chcp 65001 >nul
cls
echo.
echo ╔═══════════════════════════════════════════════════════════╗
echo ║                                                           ║
echo ║      🗄️  TEST BASE DE DONNÉES - CHAMBRES 🗄️            ║
echo ║                                                           ║
echo ╚═══════════════════════════════════════════════════════════╝
echo.
echo Ce script va tester directement la base de données
echo pour identifier si le problème vient de là.
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 📋 MENU DE TEST :
echo.
echo 1. Test PHP direct (création de chambre en PHP)
echo 2. Vérifier la structure de la table (SQL)
echo 3. Corriger la table chambres (SQL - ATTENTION : sauvegarde auto)
echo 4. Annuler
echo.
set /p choice=Votre choix (1-4) : 
echo.

if "%choice%"=="1" goto test_php
if "%choice%"=="2" goto verif_structure
if "%choice%"=="3" goto corriger_table
if "%choice%"=="4" goto end

:test_php
echo ═══════════════════════════════════════════════════════════════
echo.
echo 🧪 Test PHP Direct - Création de chambre
echo.
echo Ce test va :
echo   • Se connecter à la base de données
echo   • Créer une chambre de test
echo   • Récupérer son ID
echo   • Afficher la structure de la réponse
echo   • Supprimer la chambre de test
echo.
pause
echo.
echo Ouverture du test dans le navigateur...
start "" "http://localhost/AuPiedAvion/backend/test_creation_directe.php"
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 📋 Instructions :
echo.
echo 1. Regardez la page web qui s'est ouverte
echo.
echo 2. Vérifiez ces informations :
echo    • "✅ INSERTION RÉUSSIE !"
echo    • "ID de la chambre créée : X" (un numéro)
echo    • "✅ L'ID est bien présent dans l'objet"
echo    • response.data.id existe : ✅ OUI
echo.
echo 3. Si tout est OK ici mais pas dans l'API :
echo    → Le problème vient du contrôleur ou du routage
echo.
echo 4. Si l'ID n'est pas présent :
echo    → Le problème vient de la base de données
echo.
pause
goto end

:verif_structure
echo ═══════════════════════════════════════════════════════════════
echo.
echo 🔍 Vérification de la structure de la table
echo.
echo Ce script SQL va afficher :
echo   • La structure de la table chambres
echo   • Les indexes
echo   • Les triggers (qui pourraient causer des problèmes)
echo   • Le nombre de chambres
echo.
pause
echo.
echo Ouverture de phpMyAdmin...
start "" "http://localhost/phpmyadmin"
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 📋 Instructions :
echo.
echo 1. Dans phpMyAdmin, sélectionnez la base "aupiedavion"
echo.
echo 2. Cliquez sur l'onglet "SQL"
echo.
echo 3. Copiez le contenu du fichier :
echo    database\verifier_structure_chambres.sql
echo.
echo 4. Collez-le dans phpMyAdmin et cliquez "Exécuter"
echo.
echo 5. Vérifiez les résultats affichés
echo.
pause
echo.
echo Voulez-vous ouvrir le fichier SQL ? (O/N)
set /p open_sql=Votre choix : 
if /i "%open_sql%"=="O" (
    start "" notepad.exe "database\verifier_structure_chambres.sql"
)
goto end

:corriger_table
echo ═══════════════════════════════════════════════════════════════
echo.
echo ⚠️  CORRECTION DE LA TABLE CHAMBRES
echo.
echo ⚠️  ATTENTION : Ce script va :
echo    1. Créer une sauvegarde (chambres_backup)
echo    2. Supprimer les triggers
echo    3. Recréer la table
echo    4. Restaurer les données
echo    5. Tester une insertion
echo.
echo    Vos données seront sauvegardées !
echo.
echo Voulez-vous continuer ? (O/N)
set /p confirm=Votre choix : 
echo.

if /i NOT "%confirm%"=="O" (
    echo Opération annulée.
    goto end
)

echo.
echo Ouverture de phpMyAdmin...
start "" "http://localhost/phpmyadmin"
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 📋 Instructions :
echo.
echo 1. Dans phpMyAdmin, sélectionnez la base "aupiedavion"
echo.
echo 2. Cliquez sur l'onglet "SQL"
echo.
echo 3. Copiez TOUT le contenu du fichier :
echo    database\corriger_table_chambres.sql
echo.
echo 4. Collez-le dans phpMyAdmin et cliquez "Exécuter"
echo.
echo 5. Vérifiez les messages de succès :
echo    • "Sauvegarde créée"
echo    • "Triggers supprimés"
echo    • "Table chambres recréée"
echo    • "Données restaurées"
echo    • "✅ Script de correction terminé avec succès !"
echo.
echo 6. Si tout s'est bien passé, testez la création de chambre
echo.
pause
echo.
echo Voulez-vous ouvrir le fichier SQL ? (O/N)
set /p open_sql2=Votre choix : 
if /i "%open_sql2%"=="O" (
    start "" notepad.exe "database\corriger_table_chambres.sql"
)

:end
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 📊 Résumé des tests disponibles :
echo.
echo • test_creation_directe.php : Test PHP direct
echo • verifier_structure_chambres.sql : Vérifier la structure
echo • corriger_table_chambres.sql : Corriger la table
echo.
echo Après avoir effectué un test, relancez l'application et
echo essayez de créer une chambre pour voir si c'est corrigé !
echo.
echo ═══════════════════════════════════════════════════════════════
pause

