@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   DEBUG - CONFLIT RÉSERVATION
echo ==========================================
echo.
echo Problème: Conflit alors qu'aucune réservation existe
echo.
echo Ouverture du guide...
start notepad GUIDE_DEBUG_RESERVATION.md
echo.
echo ✅ Guide ouvert
echo.
echo ==========================================
echo   ACTIONS À FAIRE
echo ==========================================
echo.
echo 1. Lisez le guide
echo 2. Lancez: voir_logs_reservation.bat
echo 3. Testez une réservation
echo 4. Observez les logs
echo.
echo ==========================================
echo.
pause






