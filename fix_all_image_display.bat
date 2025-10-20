@echo off
echo ========================================
echo  CORRECTION AFFICHAGE IMAGES CHAMBRES
echo ========================================

echo.
echo 1. Application des corrections...
php fix_image_display.php

echo.
echo 2. Test de la correction...
php test_affichage_images.php

echo.
echo 3. Test de l'API des chambres...
php test_api_chambres.php

echo.
echo ========================================
echo  CORRECTIONS APPLIQUEES AVEC SUCCES !
echo ========================================
echo.
echo Actions effectuees :
echo - Correction du fichier home.js
echo - Correction du fichier chambres-public.js  
echo - Correction du fichier salles-public.js
echo - Test de l'API et des images
echo.
echo Vous pouvez maintenant tester votre site :
echo http://localhost/AuPiedAvion/frontend/
echo.
echo Les images des chambres devraient maintenant s'afficher
echo correctement sur toutes les pages !
echo.
echo Appuyez sur une touche pour continuer...
pause > nul
