@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   LOGS RÉSERVATION EN TEMPS RÉEL
echo ==========================================
echo.
echo Ce script affiche les logs de réservation
echo.
echo 1. Laissez cette fenêtre ouverte
echo 2. Dans votre navigateur, essayez de faire une réservation
echo 3. Les logs apparaîtront ici en temps réel
echo.
echo Appuyez sur Ctrl+C pour arrêter
echo.
echo ==========================================
echo.

if exist "C:\xampp\apache\logs\error.log" (
    echo Affichage des logs...
    echo.
    powershell -Command "Get-Content 'C:\xampp\apache\logs\error.log' -Wait -Tail 0 | Select-String -Pattern 'RESERVATION|hasConflict|Resource ID'"
) else (
    echo ❌ Fichier de log non trouvé
    pause
)






