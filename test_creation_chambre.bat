@echo off
chcp 65001 >nul
echo ==========================================
echo   TEST CRÉATION DE CHAMBRE - DIAGNOSTIC
echo ==========================================
echo.
echo Ce script va:
echo 1. Ouvrir la page de test dans le navigateur
echo 2. Afficher les logs Apache en temps réel
echo.
echo ==========================================
echo.

REM Ouvrir la page de test
echo 📱 Ouverture de la page de test...
start http://localhost/AuPiedAvion/test_api_create_chambre.html
timeout /t 2 /nobreak >nul

echo.
echo 📋 Instructions:
echo.
echo 1. Dans la page qui vient de s'ouvrir:
echo    - Cliquez sur "Se connecter"
echo    - Cliquez sur "Créer Chambre"
echo    - Regardez les logs dans la console
echo.
echo 2. Revenez ici pour voir les logs PHP
echo.
echo ==========================================
echo   LOGS PHP APACHE (error.log)
echo ==========================================
echo.
echo Appuyez sur Ctrl+C pour arrêter
echo.

REM Afficher les dernières lignes du log et suivre en temps réel
if exist "C:\xampp\apache\logs\error.log" (
    echo Dernières lignes du log:
    echo.
    powershell -Command "Get-Content 'C:\xampp\apache\logs\error.log' -Tail 20"
    echo.
    echo ========== SUIVI EN TEMPS RÉEL ==========
    echo.
    powershell -Command "Get-Content 'C:\xampp\apache\logs\error.log' -Wait -Tail 0"
) else (
    echo ❌ Fichier de log non trouvé: C:\xampp\apache\logs\error.log
    echo.
    echo Vérifiez que XAMPP est installé et que Apache est démarré.
)

pause






