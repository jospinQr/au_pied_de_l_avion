@echo off
chcp 65001 >nul
cls
echo ==========================================
echo   TEST API - CRÉATION CHAMBRE (DIRECT)
echo ==========================================
echo.
echo Ce script teste la création d'une chambre
echo directement depuis PHP (sans frontend)
echo.
echo ==========================================
echo.

C:\xampp\php\php.exe backend\test_creation_chambre_debug.php

echo.
echo ==========================================
echo.
echo Appuyez sur une touche pour fermer...
pause >nul






