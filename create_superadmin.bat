@echo off
chcp 65001 >nul
echo ==========================================
echo     CRÉATION D'UN SUPER ADMINISTRATEUR
echo ==========================================
echo.
echo Ce script va créer un nouvel utilisateur
echo avec les privilèges de Super Admin
echo.
echo Appuyez sur une touche pour continuer...
pause >nul
echo.

REM Vérifier si PHP est disponible
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ❌ PHP n'est pas trouvé dans le PATH
    echo.
    echo Essai avec le chemin XAMPP par défaut...
    set PHP_PATH=C:\xampp\php\php.exe
) else (
    set PHP_PATH=php
)

REM Vérifier que PHP existe
if not exist "%PHP_PATH%" (
    if "%PHP_PATH%"=="php" (
        echo ❌ PHP n'est pas accessible
        echo.
        echo Veuillez installer PHP ou XAMPP
        goto :end
    )
)

echo Exécution du script de création...
echo.
"%PHP_PATH%" "%~dp0backend\create_superadmin.php"

echo.
echo ==========================================
echo.

:end
echo Appuyez sur une touche pour fermer...
pause >nul






