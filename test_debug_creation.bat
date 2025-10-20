@echo off
chcp 65001 >nul
echo ========================================
echo TEST DEBUG - Création de Chambre
echo ========================================
echo.
echo Ce script va ouvrir une page de test qui permet de :
echo.
echo 1. Se connecter en tant qu'admin
echo 2. Créer une chambre de test
echo 3. Voir EXACTEMENT la structure de la réponse
echo.
echo IMPORTANT :
echo - Ouvrez la Console (F12) pour voir les logs détaillés
echo - La page affichera la structure complète de la réponse
echo.
pause
echo.
echo Ouverture de la page de test...
start "" "http://localhost/AuPiedAvion/test_creation_chambre.html"
echo.
echo La page de test est ouverte.
echo.
echo ÉTAPES À SUIVRE :
echo ----------------
echo 1. Ouvrez la Console du navigateur (F12)
echo 2. Entrez vos identifiants admin
echo 3. Cliquez sur "Se connecter"
echo 4. Remplissez le formulaire (déjà pré-rempli)
echo 5. Cliquez sur "Créer la Chambre"
echo 6. Regardez la console ET la page
echo.
echo Vous verrez :
echo - La structure EXACTE de la réponse
echo - Où se trouve l'ID (ou pourquoi il n'existe pas)
echo.
echo Une fois le test fait, COPIEZ les logs de la console
echo et envoyez-les pour analyse.
echo.
pause

