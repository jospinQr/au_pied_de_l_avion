@echo off
chcp 65001 >nul
echo ========================================
echo Test du correctif d'upload d'images
echo ========================================
echo.
echo Ce script va ouvrir :
echo 1. La console de développement (pour voir les logs)
echo 2. La page d'administration
echo.
echo Instructions de test :
echo ----------------------
echo 1. Connectez-vous avec vos identifiants admin
echo 2. Allez dans "Gestion des Chambres"
echo 3. Cliquez sur "Ajouter une Chambre"
echo 4. Remplissez les champs obligatoires
echo 5. Cliquez sur "Ajouter"
echo 6. IMPORTANT : Regardez la console (F12)
echo    - Vous devriez voir "Chambre créée avec ID: X"
echo    - Puis "ImageUploader créé avec chambreId: X"
echo 7. L'onglet "Images" s'ouvre automatiquement
echo 8. Sélectionnez une ou plusieurs images
echo 9. Vérifiez dans la console que l'upload se fait
echo.
echo Attendu :
echo - Pas d'erreur "Veuillez enregistrer la chambre"
echo - Les images s'uploadent correctement
echo.
pause
echo.
echo Ouverture du navigateur...
start "" "http://localhost/AuPiedAvion/frontend/public/#/admin/login"
echo.
echo ========================================
echo NOTES IMPORTANTES :
echo ========================================
echo - Ouvrez la Console (F12) pour voir les logs
echo - Les logs vous montreront le chambreId utilisé
echo - Si vous voyez une erreur, vérifiez les logs
echo.
echo Documentation complète : CORRECTIF_UPLOAD_APRES_CREATION.md
echo.
pause

