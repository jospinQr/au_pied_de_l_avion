@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   REDÉMARRAGE D'APACHE
echo ==========================================
echo.
echo Extension GD activée - Redémarrage nécessaire
echo.
echo ==========================================
echo.

echo Arrêt d'Apache...
net stop Apache2.4 2>nul

if %ERRORLEVEL% EQU 0 (
    echo ✅ Apache arrêté
) else (
    echo ⚠️  Apache n'était pas démarré ou erreur
)

echo.
timeout /t 3 /nobreak >nul

echo Démarrage d'Apache...
net start Apache2.4

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ✅ ✅ ✅ Apache redémarré avec succès!
    echo.
    echo L'extension GD est maintenant active.
    echo Vous pouvez maintenant uploader des images!
) else (
    echo.
    echo ❌ Erreur lors du démarrage d'Apache
    echo.
    echo Essayez manuellement:
    echo   1. Ouvrez XAMPP Control Panel
    echo   2. Cliquez sur "Stop" pour Apache
    echo   3. Cliquez sur "Start" pour Apache
)

echo.
echo ==========================================
echo.
pause






