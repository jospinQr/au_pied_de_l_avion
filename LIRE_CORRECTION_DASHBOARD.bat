@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   CORRECTION - DASHBOARD ZÉRO
echo ==========================================
echo.
echo Problème: Dashboard affiche 0 chambres et 0 réservations
echo Solution: URLs API et accès aux données corrigés
echo.
echo Ouverture du guide...
start notepad CORRECTION_DASHBOARD_ZERO.md
echo.
echo ✅ Guide ouvert
echo.
echo ==========================================
echo   ACTIONS RAPIDES
echo ==========================================
echo.
echo 1. Lisez le guide
echo 2. Rafraîchissez (Ctrl+F5)
echo 3. Vérifiez le dashboard
echo.
echo Pour vérifier les données:
echo   C:\xampp\php\php.exe verifier_donnees_dashboard.php
echo.
echo ==========================================
echo.
pause


