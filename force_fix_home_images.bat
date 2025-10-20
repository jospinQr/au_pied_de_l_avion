@echo off
echo ========================================
echo  CORRECTION FORCEE - IMAGES PAGE ACCUEIL
echo ========================================

echo.
echo 1. Application de la correction renforcee...
php fix_home_page_images.php

echo.
echo 2. Test en temps reel...
php test_real_time_images.php

echo.
echo 3. Diagnostic complet...
php diagnostic_image_home_vs_chambres.php

echo.
echo ========================================
echo  CORRECTION APPLIQUEE !
echo ========================================
echo.
echo Actions effectuees :
echo - Correction renforcee du fichier home.js
echo - Test de l'API des chambres
echo - Verification des URLs d'images
echo - Test d'affichage en temps reel
echo.
echo INSTRUCTIONS IMPORTANTES :
echo 1. Ouvrez votre navigateur
echo 2. Appuyez sur Ctrl+Shift+Delete
echo 3. Videz le cache du navigateur
echo 4. Allez sur http://localhost/AuPiedAvion/frontend/
echo 5. Appuyez sur Ctrl+F5 pour recharger sans cache
echo 6. Ouvrez F12 et verifiez la console
echo.
echo Si les images ne s'affichent toujours pas :
echo - Verifiez les erreurs dans la console F12
echo - Testez les URLs d'images directement
echo - Verifiez que les fichiers existent dans assets/uploads/chambres/
echo.
echo Appuyez sur une touche pour continuer...
pause > nul
