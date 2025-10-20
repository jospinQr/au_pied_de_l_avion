@echo off
chcp 65001 >nul
cls
echo ========================================
echo CORRECTIF : Création de Chambre
echo ========================================
echo.
echo Problème identifié :
echo La réponse renvoyait la liste complète des chambres
echo au lieu de la chambre créée.
echo.
echo Corrections appliquées :
echo 1. Amélioration du .htaccess
echo 2. Ajout de logs de débogage
echo 3. Préparation au redémarrage
echo.
echo ========================================
pause
echo.
echo Étape 1 : Redémarrage d'Apache...
echo.
cd /d C:\xampp
if exist apache_stop.bat (
    call apache_stop.bat
    timeout /t 2 /nobreak >nul
    call apache_start.bat
    timeout /t 3 /nobreak >nul
    echo.
    echo ✅ Apache redémarré
) else (
    echo ⚠️ Scripts Apache non trouvés
    echo Redémarrez Apache manuellement depuis le panneau XAMPP
    pause
)
cd /d "%~dp0"
echo.
echo ========================================
echo Étape 2 : Instructions pour le test
echo ========================================
echo.
echo IMPORTANT - VIDEZ LE CACHE DU NAVIGATEUR :
echo.
echo Google Chrome / Edge :
echo   1. Ouvrez les Outils de développement (F12)
echo   2. Clic droit sur le bouton Actualiser
echo   3. Choisissez "Vider le cache et actualiser de force"
echo.
echo OU
echo.
echo   1. Appuyez sur Ctrl+Shift+Delete
echo   2. Cochez "Images et fichiers en cache"
echo   3. Sélectionnez "Toute la période"
echo   4. Cliquez sur "Effacer les données"
echo.
echo Firefox :
echo   1. Appuyez sur Ctrl+Shift+Delete
echo   2. Cochez "Cache"
echo   3. Cliquez sur "Effacer maintenant"
echo.
pause
echo.
echo ========================================
echo Étape 3 : Test de création
echo ========================================
echo.
echo Je vais maintenant ouvrir la page de test.
echo.
echo Actions à faire :
echo 1. Ouvrez la Console (F12)
echo 2. Videz le cache (voir instructions ci-dessus)
echo 3. Actualisez la page (F5)
echo 4. Connectez-vous
echo 5. Créez une chambre
echo 6. Regardez dans la console :
echo    - Ligne "→ Appel POST store()"
echo    - Ligne "Chambre créée avec ID: X"
echo.
pause
echo.
start "" "http://localhost/AuPiedAvion/test_creation_chambre.html"
echo.
echo ========================================
echo Étape 4 : Vérification des logs
echo ========================================
echo.
echo Une fois le test effectué, vous devriez voir dans la console :
echo.
echo Côté Frontend :
echo   === RÉSULTAT CRÉATION CHAMBRE ===
echo   result.id: [UN NUMERO]
echo   OU
echo   result.data.id: [UN NUMERO]
echo.
echo Côté Backend (logs Apache) :
echo   === CHAMBRES INDEX.PHP ===
echo   Méthode HTTP: POST
echo   → Appel POST store()
echo   === CRÉATION CHAMBRE ===
echo   ID créé: [UN NUMERO]
echo.
echo Pour voir les logs backend :
echo   C:\xampp\apache\logs\error.log
echo.
echo ========================================
pause
echo.
echo Voulez-vous ouvrir les logs Apache ? (O/N)
set /p choice=Votre choix : 
if /i "%choice%"=="O" (
    start notepad C:\xampp\apache\logs\error.log
)
echo.
echo ========================================
echo FIN DU CORRECTIF
echo ========================================
echo.
echo Si le problème persiste :
echo 1. Copiez les logs de la console
echo 2. Copiez les dernières lignes de error.log
echo 3. Envoyez-les pour analyse
echo.
pause

