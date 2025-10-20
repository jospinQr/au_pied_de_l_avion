@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   LOGS APACHE EN TEMPS RÉEL
echo ==========================================
echo.
echo Affichage des logs PHP d'Apache...
echo Appuyez sur Ctrl+C pour arrêter
echo.
echo ==========================================
echo.

if exist "C:\xampp\apache\logs\error.log" (
    powershell -Command "Get-Content 'C:\xampp\apache\logs\error.log' -Wait -Tail 0 | Select-String -Pattern 'Chambre|CRÉATION|findById|ID'"
) else (
    echo ❌ Fichier de log non trouvé
    pause
)






