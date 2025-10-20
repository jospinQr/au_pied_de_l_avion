@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   ACTIVATION DE L'EXTENSION GD PHP
echo ==========================================
echo.
echo L'extension GD est nécessaire pour:
echo - Créer des miniatures d'images
echo - Redimensionner les images
echo - Manipuler les images
echo.
echo ==========================================
echo.

set PHP_INI=C:\xampp\php\php.ini

if not exist "%PHP_INI%" (
    echo ❌ Fichier php.ini non trouvé: %PHP_INI%
    echo.
    pause
    exit /b 1
)

echo Fichier php.ini trouvé: %PHP_INI%
echo.

REM Vérifier si GD est déjà activée
findstr /C:";extension=gd" "%PHP_INI%" >nul
if %ERRORLEVEL% EQU 0 (
    echo ✅ Extension GD trouvée mais COMMENTÉE
    echo.
    echo Activation en cours...
    echo.
    
    REM Créer une sauvegarde
    copy "%PHP_INI%" "%PHP_INI%.backup_%date:~-4%%date:~3,2%%date:~0,2%" >nul
    echo ✅ Sauvegarde créée: %PHP_INI%.backup_%date:~-4%%date:~3,2%%date:~0,2%
    echo.
    
    REM Activer GD (décommenter la ligne)
    powershell -Command "(Get-Content '%PHP_INI%') -replace ';extension=gd', 'extension=gd' | Set-Content '%PHP_INI%'"
    
    echo ✅ Extension GD activée!
    echo.
    echo ⚠️  IMPORTANT: Vous devez REDÉMARRER APACHE pour que les changements prennent effet!
    echo.
    echo Voulez-vous redémarrer Apache maintenant? (O/N)
    set /p RESTART=
    
    if /i "%RESTART%"=="O" (
        echo.
        echo Arrêt d'Apache...
        net stop Apache2.4 2>nul
        timeout /t 2 /nobreak >nul
        
        echo Démarrage d'Apache...
        net start Apache2.4
        
        echo.
        echo ✅ Apache redémarré!
    ) else (
        echo.
        echo ⚠️  N'oubliez pas de redémarrer Apache manuellement!
    )
) else (
    findstr /C:"extension=gd" "%PHP_INI%" >nul
    if %ERRORLEVEL% EQU 0 (
        echo ✅ Extension GD déjà activée!
        echo.
        echo Vérification...
        C:\xampp\php\php.exe -m | findstr -i gd
        if %ERRORLEVEL% EQU 0 (
            echo ✅ GD est chargée!
        ) else (
            echo ❌ GD n'est PAS chargée malgré l'activation
            echo.
            echo Essayez de redémarrer Apache:
            echo   - Ouvrez XAMPP Control Panel
            echo   - Arrêtez Apache
            echo   - Démarrez Apache
        )
    ) else (
        echo ❌ Extension GD non trouvée dans php.ini
        echo.
        echo Ajout manuel requis. Ajoutez cette ligne dans php.ini:
        echo   extension=gd
    )
)

echo.
echo ==========================================
echo.
pause






