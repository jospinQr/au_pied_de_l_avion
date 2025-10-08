@echo off
echo Test de l'API AuPiedAvion avec cURL
echo.

set BASE_URL=http://localhost/AuPiedAvion/backend

echo ==========================================
echo 1. Test de connexion à l'API
echo ==========================================
curl -X GET "%BASE_URL%/api/auth/me" -H "Content-Type: application/json"
echo.
echo.

echo ==========================================
echo 2. Test de connexion admin
echo ==========================================
curl -X POST "%BASE_URL%/api/auth/login" ^
  -H "Content-Type: application/json" ^
  -d "{\"username\":\"admin\",\"password\":\"admin123\"}"
echo.
echo.

echo ==========================================
echo 3. Test de récupération des chambres
echo ==========================================
curl -X GET "%BASE_URL%/api/chambres" -H "Content-Type: application/json"
echo.
echo.

echo ==========================================
echo 4. Test de récupération des salles
echo ==========================================
curl -X GET "%BASE_URL%/api/salles" -H "Content-Type: application/json"
echo.
echo.

echo ==========================================
echo 5. Test de disponibilité des chambres
echo ==========================================
curl -X GET "%BASE_URL%/api/chambres/available?date_debut=2024-01-01&date_fin=2024-01-02" -H "Content-Type: application/json"
echo.
echo.

echo ==========================================
echo 6. Test de création d'une réservation
echo ==========================================
curl -X POST "%BASE_URL%/api/reservations/create" ^
  -H "Content-Type: application/json" ^
  -d "{\"type\":\"chambre\",\"chambre_id\":1,\"nom_client\":\"Test Client\",\"email_client\":\"test@example.com\",\"telephone\":\"0123456789\",\"date_debut\":\"2024-01-01 14:00:00\",\"date_fin\":\"2024-01-03 11:00:00\",\"nombre_personnes\":2}"
echo.
echo.

echo Tests terminés !
pause
