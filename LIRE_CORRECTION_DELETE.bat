@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   CORRECTION - ERREUR 405 DELETE
echo ==========================================
echo.
echo Problème: Erreur HTTP 405 lors de la suppression
echo Solution: X-HTTP-Method-Override + Query String
echo.
echo Ouverture du guide...
start notepad CORRECTION_DELETE_405.md
echo.
echo ✅ Guide ouvert
echo.
echo ==========================================
echo   ACTION REQUISE
echo ==========================================
echo.
echo 1. Lisez le guide
echo 2. Rafraîchissez (Ctrl+F5)
echo 3. Testez la suppression d'une chambre
echo.
echo ==========================================
echo.
pause

