@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   🎨 CORRECTION - COULEUR FOOTER
echo ==========================================
echo.
echo Problème: Footer changé en vert par erreur
echo Solution: CSS ciblé uniquement pour admin
echo.
echo Ouverture du guide...
start notepad CORRECTION_COULEUR_FOOTER.md
echo.
echo ✅ Guide ouvert
echo.
echo ==========================================
echo   ACTION REQUISE
echo ==========================================
echo.
echo 1. Videz le cache (Ctrl+Shift+Delete)
echo 2. Rafraîchissez (Ctrl+F5)
echo 3. Vérifiez le footer du site public
echo    → Devrait être BLEU FONCÉ (couleur d'origine)
echo 4. Vérifiez l'admin
echo    → Devrait rester VERT
echo.
echo ==========================================
echo.
pause

