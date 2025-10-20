@echo off
chcp 65001 >nul
cls
echo.
echo ╔═══════════════════════════════════════════════════════════╗
echo ║                                                           ║
echo ║   🔧 CORRECTIF : Méthode POST convertie en GET  🔧      ║
echo ║                                                           ║
echo ╚═══════════════════════════════════════════════════════════╝
echo.
echo 📊 DIAGNOSTIC :
echo   Les logs montrent que la requête arrive en GET au lieu de POST
echo.
echo ✅ CORRECTIONS APPLIQUÉES :
echo   • Ajout de flags pour préserver la méthode HTTP dans .htaccess
echo   • Ajout de logs détaillés dans httpClient.js
echo   • Les logs vont maintenant montrer l'URL et la méthode envoyée
echo.
echo ═══════════════════════════════════════════════════════════════
pause
echo.
echo 🔄 Étape 1 : Redémarrage d'Apache...
echo.
cd /d C:\xampp
if exist apache_stop.bat (
    call apache_stop.bat
    timeout /t 3 /nobreak >nul
    call apache_start.bat
    timeout /t 3 /nobreak >nul
    echo.
    echo ✅ Apache redémarré avec la nouvelle configuration
) else (
    echo ⚠️ Scripts Apache non trouvés dans C:\xampp
    echo Veuillez redémarrer Apache manuellement depuis le panneau de contrôle XAMPP.
    pause
)
cd /d "%~dp0"
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 🧹 Étape 2 : VIDER LE CACHE DU NAVIGATEUR (CRUCIAL !)
echo.
echo Google Chrome / Edge :
echo   1. Appuyez sur F12 (Outils de développement)
echo   2. Clic DROIT sur le bouton Actualiser
echo   3. Choisissez "Vider le cache et actualiser de force"
echo.
echo OU bien :
echo   1. Ctrl+Shift+Delete
echo   2. Cochez "Images et fichiers en cache"
echo   3. "Toute la période"
echo   4. "Effacer les données"
echo.
pause
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 🧪 Étape 3 : Test avec logs détaillés
echo.
echo Je vais ouvrir l'interface admin.
echo.
echo ⚠️ IMPORTANT - Dans la console (F12), vous verrez maintenant :
echo.
echo   🔵 HTTP POST: api/chambres        ← Méthode envoyée
echo   📦 Body: {nom: "...", ...}         ← Données envoyées
echo   🌐 Requête HTTP:                   ← Détails de la requête
echo      method: POST
echo      url: http://localhost/AuPiedAvion/backend/api/chambres
echo      hasBody: true
echo   📥 Réponse reçue:                  ← Ce que le serveur renvoie
echo      status: 201 (devrait être 201, pas 200)
echo      url: ...
echo.
pause
echo.
start "" "http://localhost/AuPiedAvion/frontend/public/#/admin/login"
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 📋 INSTRUCTIONS DE TEST :
echo.
echo 1. Ouvrez la Console (F12) MAINTENANT
echo 2. Videz le cache (voir instructions ci-dessus)
echo 3. Connectez-vous à l'admin
echo 4. Allez dans "Gestion des Chambres"
echo 5. Cliquez sur "Ajouter une Chambre"
echo 6. Remplissez le formulaire
echo 7. Cliquez sur "Ajouter"
echo.
echo 8. OBSERVEZ LA CONSOLE :
echo    ┌─────────────────────────────────────────────────────────┐
echo    │ ✅ Si c'est corrigé, vous verrez :                      │
echo    │    🔵 HTTP POST: api/chambres                          │
echo    │    🌐 method: POST                                      │
echo    │    📥 status: 201                                       │
echo    │    ✅ Chambre créée avec ID: 8                         │
echo    │                                                         │
echo    │ ❌ Si le problème persiste :                           │
echo    │    🔵 HTTP POST: api/chambres    (POST envoyé)        │
echo    │    📥 status: 200                 (mais GET reçu!)     │
echo    │    result.data: [array]           (liste complète)     │
echo    └─────────────────────────────────────────────────────────┘
echo.
pause
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 📊 Étape 4 : Vérification des logs backend
echo.
echo Voulez-vous voir les logs Apache pour vérifier la méthode reçue ?
set /p view_logs=Ouvrir les logs ? (O/N) : 
echo.
if /i "%view_logs%"=="O" (
    echo Ouverture des logs...
    start notepad C:\xampp\apache\logs\error.log
    echo.
    echo Cherchez les lignes récentes avec :
    echo   "=== CHAMBRES INDEX.PHP ==="
    echo   "Méthode HTTP: POST"    ← Devrait être POST maintenant!
    echo   "→ Appel POST store()"   ← Devrait appeler store()
)
echo.
echo ═══════════════════════════════════════════════════════════════
echo.
echo 💬 RÉSULTATS À M'ENVOYER :
echo.
echo Si le problème persiste, envoyez-moi ces informations :
echo.
echo 1. De la console du navigateur :
echo    • La ligne "🔵 HTTP POST: ..."
echo    • La ligne "🌐 Requête HTTP: {...}"
echo    • La ligne "📥 Réponse reçue: {...}"
echo    • La section "=== RÉSULTAT CRÉATION CHAMBRE ==="
echo.
echo 2. Des logs Apache (si ouverts) :
echo    • Les lignes "Méthode HTTP: ..."
echo    • Les lignes "→ Appel ..."
echo.
echo ═══════════════════════════════════════════════════════════════
pause

