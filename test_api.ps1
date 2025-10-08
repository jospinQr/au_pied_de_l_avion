# Script PowerShell pour tester l'API AuPiedAvion avec authentification
# Ce script gère les sessions et les cookies automatiquement

param(
    [string]$Action = "login",
    [string]$Username = "admin",
    [string]$Password = "admin123"
)

# Variables globales
$BaseUrl = "http://localhost/AuPiedAvion/backend/api"
$CookieJar = ".\api_cookies.txt"

# Fonction pour faire des requêtes avec gestion des cookies
function Invoke-ApiRequest {
    param(
        [string]$Endpoint,
        [string]$Method = "GET",
        [hashtable]$Body = $null,
        [hashtable]$Headers = @{}
    )
    
    $url = "$BaseUrl/$Endpoint"
    
    # Préparer les paramètres de la requête
    $params = @{
        Uri = $url
        Method = $Method
        ContentType = "application/json"
        WebSession = $script:WebSession
    }
    
    # Ajouter le body si fourni
    if ($Body) {
        $params.Body = ($Body | ConvertTo-Json -Depth 10)
    }
    
    # Ajouter les headers personnalisés
    foreach ($header in $Headers.GetEnumerator()) {
        $params[$header.Key] = $header.Value
    }
    
    try {
        $response = Invoke-WebRequest @params
        return @{
            Success = $true
            StatusCode = $response.StatusCode
            Content = $response.Content | ConvertFrom-Json
        }
    }
    catch {
        return @{
            Success = $false
            StatusCode = $_.Exception.Response.StatusCode.value__
            Content = $_.Exception.Response.GetResponseStream() | ForEach-Object { $reader = New-Object System.IO.StreamReader($_); $reader.ReadToEnd() } | ConvertFrom-Json
        }
    }
}

# Initialiser la session web
$script:WebSession = New-Object Microsoft.PowerShell.Commands.WebRequestSession

# Fonction de connexion
function Connect-Admin {
    param([string]$Username, [string]$Password)
    
    Write-Host "🔐 Connexion de l'utilisateur: $Username" -ForegroundColor Yellow
    
    $loginData = @{
        username = $Username
        password = $Password
    }
    
    $result = Invoke-ApiRequest -Endpoint "auth/login.php" -Method "POST" -Body $loginData
    
    if ($result.Success -and $result.Content.success) {
        Write-Host "✅ Connexion réussie!" -ForegroundColor Green
        Write-Host "Utilisateur: $($result.Content.data.user.username)" -ForegroundColor Cyan
        Write-Host "Role: $($result.Content.data.user.role)" -ForegroundColor Cyan
        return $true
    } else {
        Write-Host "❌ Échec de la connexion: $($result.Content.message)" -ForegroundColor Red
        return $false
    }
}

# Fonction pour créer une chambre
function New-Chambre {
    param(
        [string]$Nom,
        [string]$Description = "Chambre créée via PowerShell",
        [int]$Capacite = 2,
        [decimal]$PrixNuit = 95.00,
        [string]$ImageUrl = "/assets/images/chambre-powershell.jpg",
        [string]$Statut = "disponible",
        [array]$Equipements = @("WiFi", "TV", "Climatisation"),
        [int]$Superficie = 25,
        [string]$LitType = "double",
        [string]$VueType = "jardin"
    )
    
    Write-Host "🏨 Création d'une nouvelle chambre: $Nom" -ForegroundColor Yellow
    
    $chambreData = @{
        nom = $Nom
        description = $Description
        capacite = $Capacite
        prix_nuit = $PrixNuit
        image_url = $ImageUrl
        statut = $Statut
        equipements = $Equipements
        superficie = $Superficie
        lit_type = $LitType
        vue_type = $VueType
    }
    
    $result = Invoke-ApiRequest -Endpoint "chambres/index.php" -Method "POST" -Body $chambreData
    
    if ($result.Success -and $result.Content.success) {
        Write-Host "✅ Chambre créée avec succès!" -ForegroundColor Green
        Write-Host "ID: $($result.Content.data.id)" -ForegroundColor Cyan
        Write-Host "Nom: $($result.Content.data.nom)" -ForegroundColor Cyan
        Write-Host "Prix: $($result.Content.data.prix_nuit)EUR" -ForegroundColor Cyan
        return $result.Content.data
    } else {
        Write-Host "❌ Échec de la création: $($result.Content.message)" -ForegroundColor Red
        return $null
    }
}

# Fonction pour lister les chambres
function Get-Chambres {
    Write-Host "📋 Récupération de la liste des chambres..." -ForegroundColor Yellow
    
    $result = Invoke-ApiRequest -Endpoint "chambres/index.php" -Method "GET"
    
    if ($result.Success -and $result.Content.success) {
        Write-Host "✅ Liste récupérée avec succès!" -ForegroundColor Green
        Write-Host "Nombre de chambres: $($result.Content.data.Count)" -ForegroundColor Cyan
        
        foreach ($chambre in $result.Content.data) {
            Write-Host "  - ID: $($chambre.id) | $($chambre.nom) | $($chambre.prix_nuit)EUR | $($chambre.capacite) pers." -ForegroundColor White
        }
        
        return $result.Content.data
    } else {
        Write-Host "❌ Échec de la récupération: $($result.Content.message)" -ForegroundColor Red
        return $null
    }
}

# Fonction pour se déconnecter
function Disconnect-Admin {
    Write-Host "🚪 Déconnexion..." -ForegroundColor Yellow
    
    $result = Invoke-ApiRequest -Endpoint "auth/logout.php" -Method "POST"
    
    if ($result.Success) {
        Write-Host "✅ Déconnexion réussie!" -ForegroundColor Green
    } else {
        Write-Host "⚠️ Problème lors de la déconnexion" -ForegroundColor Yellow
    }
}

# Fonction d'aide
function Show-Help {
    Write-Host @"
=== Script de test API AuPiedAvion ===

Usage:
  .\test_api.ps1 -Action action [-Username user] [-Password pass]

Actions disponibles:
  login          - Se connecter en tant qu'admin (défaut)
  logout         - Se déconnecter
  list           - Lister les chambres
  create         - Créer une nouvelle chambre
  full           - Test complet (connexion + liste + création)

Exemples:
  .\test_api.ps1 -Action login
  .\test_api.ps1 -Action create
  .\test_api.ps1 -Action full

Paramètres:
  -Username      Nom d'utilisateur (défaut: admin)
  -Password      Mot de passe (défaut: admin123)
"@ -ForegroundColor Cyan
}

# Script principal
Write-Host "=== Test API AuPiedAvion ===" -ForegroundColor Magenta

switch ($Action.ToLower()) {
    "login" {
        Connect-Admin -Username $Username -Password $Password
    }
    
    "logout" {
        Disconnect-Admin
    }
    
    "list" {
        Get-Chambres
    }
    
    "create" {
        if (Connect-Admin -Username $Username -Password $Password) {
            $nom = "Chambre PowerShell $(Get-Date -Format 'yyyy-MM-dd-HH-mm')"
            New-Chambre -Nom $nom -Description "Chambre créée via PowerShell le $(Get-Date)"
        }
    }
    
    "full" {
        Write-Host "🔄 Test complet de l'API..." -ForegroundColor Magenta
        
        # 1. Connexion
        if (Connect-Admin -Username $Username -Password $Password) {
            # 2. Lister les chambres existantes
            Get-Chambres
            
            # 3. Créer une nouvelle chambre
            $nom = "Chambre Test $(Get-Date -Format 'HH-mm-ss')"
            New-Chambre -Nom $nom -Description "Test complet via PowerShell"
            
            # 4. Relister pour voir la nouvelle chambre
            Write-Host "`n📋 Liste mise à jour:" -ForegroundColor Yellow
            Get-Chambres
            
            # 5. Déconnexion
            Disconnect-Admin
        }
    }
    
    "help" {
        Show-Help
    }
    
    default {
        Write-Host "❌ Action inconnue: $Action" -ForegroundColor Red
        Show-Help
    }
}

Write-Host "`n=== Test terminé ===" -ForegroundColor Magenta
