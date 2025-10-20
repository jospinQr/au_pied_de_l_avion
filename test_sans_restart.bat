@echo off
chcp 65001 >nul
cls
echo.
echo ╔═══════════════════════════════════════════════════════════╗
echo ║                                                           ║
echo ║      🧪 TEST SANS REDÉMARRAGE APACHE 🧪                 ║
echo ║                                                           ║
echo ╚═══════════════════════════════════════════════════════════╝
echo.
echo 📋 Ce script ouvre directement l'interface de test
echo    sans redémarrer Apache.
echo.
echo ⚠️ IMPORTANT :
echo    Si vous avez modifié le .htaccess, vous DEVEZ redémarrer Apache
echo    manuellement depuis le panneau de contrôle XAMPP !
echo.
echo ═══════════════════════════════════════════════════════════════
pause
echo.
echo 🧹 ÉTAPE 1 : Vider le cache du navigateur (OBLIGATOIRE !)
echo.
echo Google Chrome / Edge :
echo   • F12 ^> Clic droit sur Actualiser ^> "Vider le cache et actualiser de force"
echo   OU
echo   • Ctrl+Shift+Delete ^> "Images et fichiers en cache" ^> "Toute la période"
echo.
pause
echo.
echo 🌐 ÉTAPE 2 : Ouverture de l'interface admin...
echo.
start "" "http://localhost/AuPiedAvion/frontend/public/#/admin/login"
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 📋 INSTRUCTIONS :
echo.
echo 1. Ouvrez la Console (F12) MAINTENANT
echo.
echo 2. Connectez-vous à l'admin
echo.
echo 3. Allez dans "Gestion des Chambres"
echo.
echo 4. Créez une nouvelle chambre
echo.
echo 5. Dans la console, cherchez :
echo    🔵 HTTP POST: api/chambres
echo    🌐 Requête HTTP: { method: "POST", ... }
echo    📥 Réponse reçue: { status: 201 ou 200 }
echo    === RÉSULTAT CRÉATION CHAMBRE ===
echo    result.id: ... (devrait contenir un numéro)
echo.
echo 6. Copiez TOUTES ces lignes et envoyez-les moi
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 💡 ASTUCE : Si Apache n'a pas été redémarré :
echo.
echo    1. Ouvrez le panneau de contrôle XAMPP
echo    2. Cliquez sur "Stop" pour Apache
echo    3. Attendez 2-3 secondes
echo    4. Cliquez sur "Start" pour Apache
echo    5. Puis relancez ce script
echo.
echo ═══════════════════════════════════════════════════════════════
pause

