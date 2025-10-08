  # Au Pied Avion - Site Web Hôtel

Site web moderne et élégant pour l'hôtel **Au Pied Avion**, avec système de réservation en ligne.

## 🌟 Présentation

Site vitrine et système de réservation pour un hôtel de charme. Interface publique permettant aux clients de :
- Découvrir l'établissement
- Consulter les chambres et salles disponibles
- Effectuer des réservations en ligne
- Contacter l'hôtel

## 🚀 Technologies

- **HTML5** - Structure sémantique et accessible
- **CSS3** - Design moderne avec variables CSS et animations
- **JavaScript ES6+** - Modules, async/await, navigation SPA
- **Bootstrap 5.3.2** - Framework CSS responsive (CDN)
- **Bootstrap Icons** - Bibliothèque d'icônes (CDN)
- **Google Fonts** - Polices Playfair Display et Poppins

## 📁 Structure du Projet

```
frontend/
├── public/
│   ├── index.html              # Page HTML principale
│   └── assets/
│       ├── styles.css          # Styles personnalisés
│       └── logo.svg            # Logo de l'hôtel
├── src/
│   ├── api/
│   │   ├── httpClient.js       # Client HTTP réutilisable
│   │   ├── chambresApi.js      # API des chambres
│   │   ├── sallesApi.js        # API des salles
│   │   └── reservationsApi.js  # API des réservations
│   ├── components/
│   │   ├── toast.js            # Notifications
│   │   ├── modal.js            # Modales (inutilisé pour l'instant)
│   │   ├── table.js            # Tableaux (inutilisé pour l'instant)
│   │   └── spinner.js          # États de chargement
│   ├── pages/
│   │   ├── home.js             # Page d'accueil
│   │   ├── chambres-public.js  # Catalogue de chambres
│   │   ├── salles-public.js    # Catalogue de salles
│   │   ├── reserver.js         # Formulaire de réservation
│   │   ├── a-propos.js         # À propos de l'hôtel
│   │   └── contact.js          # Contact et FAQ
│   └── main.js                 # Point d'entrée + routing
└── README.md
```

## 🎨 Pages du Site

### 🏠 Accueil (`#/`)
- Hero section avec CTA
- Widget de recherche rapide
- Présentation de l'hôtel
- Chambres en vedette
- Services et équipements
- Témoignages clients

### 🛏️ Nos Chambres (`#/chambres`)
- Catalogue complet des chambres
- Filtres de recherche (dates, capacité, prix)
- Fiches détaillées par chambre
- Bouton de réservation directe

### 🏢 Salles de Réunion (`#/salles`)
- Présentation des salles
- Capacité et équipements
- Tarification (heure, demi-journée, journée)
- Réservation en ligne

### 📅 Réservation (`#/reserver`)
- Formulaire complet de réservation
- Sélection chambre ou salle
- Choix des dates et nombre de personnes
- Informations client
- Estimation du prix en temps réel
- Validation côté client

### ℹ️ À Propos (`#/a-propos`)
- Histoire de l'hôtel
- Valeurs et engagements
- Équipe
- Chiffres clés
- Certifications

### 📞 Contact (`#/contact`)
- Formulaire de contact
- Coordonnées complètes
- Plan d'accès (Google Maps)
- FAQ avec accordéon
- Réseaux sociaux

## ⚙️ Configuration

Modifiez la configuration dans `public/index.html` :

```javascript
window.__CONFIG__ = {
    API_BASE_URL: 'http://localhost/AuPiedAvion/backend/api',
    API_TIMEOUT: 30000,
    DEBUG: true
};
```

### 🌐 Pour la Production

```javascript
window.__CONFIG__ = {
    API_BASE_URL: 'https://votre-domaine.com/api',
    API_TIMEOUT: 30000,
    DEBUG: false
};
```

## 🖥️ Installation

### Option 1 : Apache/XAMPP (Recommandé)
```
Accédez à : http://localhost/AuPiedAvion/frontend/public/
```

### Option 2 : Serveur Python
```bash
cd frontend/public
python -m http.server 8000
# Accédez à : http://localhost:8000
```

### Option 3 : Serveur Node.js
```bash
cd frontend/public
npx http-server -p 8000 --yes
```

### Option 4 : VS Code Live Server
1. Installez l'extension "Live Server"
2. Clic droit sur `public/index.html` → "Open with Live Server"

## 🎨 Personnalisation

### Couleurs du Thème

Modifiez les variables dans `public/assets/styles.css` :

```css
:root {
    --primary-color: #2c5f8d;       /* Bleu principal */
    --secondary-color: #d4a574;     /* Or/beige */
    --accent-color: #c19a6b;        /* Accent doré */
    /* ... */
}
```

### Polices

Les polices sont chargées depuis Google Fonts :
- **Titres** : Playfair Display (serif élégant)
- **Texte** : Poppins (sans-serif moderne)

Pour changer, modifiez le lien dans `index.html` et les variables CSS.

### Logo

Remplacez `public/assets/logo.svg` par votre propre logo.

### Images

Les images utilisent Unsplash via CDN. Pour la production, remplacez par vos propres images hébergées.

## 📱 Responsive Design

Le site est entièrement responsive :
- **Mobile** : ≥ 360px
- **Tablette** : ≥ 768px  
- **Desktop** : ≥ 992px
- **Large Desktop** : ≥ 1200px

## ♿ Accessibilité

- ✅ Navigation au clavier complète
- ✅ Attributs ARIA appropriés
- ✅ Contrastes WCAG AA
- ✅ Focus visible
- ✅ Labels sur tous les champs
- ✅ Alt sur toutes les images
- ✅ Structure HTML sémantique

## 🔌 API Backend

Le site se connecte aux endpoints suivants :

### Chambres
- `GET /chambres` - Liste des chambres
- `GET /chambres/available?date_debut=...&date_fin=...` - Chambres disponibles

### Salles
- `GET /salles` - Liste des salles
- `GET /salles/available?date_debut=...&date_fin=...` - Salles disponibles

### Réservations
- `POST /reservations` - Créer une réservation

## 🎯 Fonctionnalités Clés

### ✅ Recherche de Disponibilité
- Formulaire de recherche rapide sur la page d'accueil
- Filtres avancés sur la page chambres
- Vérification en temps réel via API

### ✅ Système de Réservation
- Formulaire complet et intuitif
- Validation côté client (HTML5 + JavaScript)
- Calcul automatique du prix
- Confirmation par email (géré par le backend)

### ✅ Design Moderne
- Hero section impactante
- Cartes élégantes avec hover effects
- Animations CSS fluides
- Typographie soignée

### ✅ SEO-Friendly
- Métadonnées appropriées
- Structure HTML sémantique
- Titres de page dynamiques
- URLs avec hash routing

## 🌐 Compatibilité Navigateurs

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ iOS Safari 14+
- ✅ Chrome Android

## 🚀 Performance

- Pas de dépendances npm
- Frameworks via CDN (mise en cache)
- Images optimisées (Unsplash)
- Code minimaliste
- Chargement rapide

## 🔒 Sécurité

- Échappement HTML systématique (XSS)
- Validation formulaires client + serveur
- Pas de données sensibles en localStorage
- CORS géré par le backend
- HTTPS recommandé en production

## 📊 Analytics (À implémenter)

Pour suivre les statistiques, ajoutez :
- Google Analytics 4
- Facebook Pixel
- Hotjar pour l'UX

## 🐛 Débogage

Mode debug activable dans la configuration :

```javascript
window.__CONFIG__ = {
    DEBUG: true  // Affiche les erreurs dans la console et via toasts
};
```

## 📝 TODO / Améliorations Futures

- [ ] Système de paiement en ligne (Stripe/PayPal)
- [ ] Galerie photos avec lightbox
- [ ] Système de reviews/avis clients
- [ ] Programme de fidélité
- [ ] Multi-langue (FR/EN)
- [ ] Mode sombre
- [ ] PWA (Progressive Web App)
- [ ] Newsletter
- [ ] Blog
- [ ] Offres spéciales / Promotions

## 📞 Support

Pour toute question :
- **Email** : contact@aupiedavion.fr
- **Téléphone** : +33 1 23 45 67 89
- **Documentation backend** : voir `backend/README.md`

## 📄 Licence

© 2025 Au Pied Avion - Tous droits réservés

---

**Développé avec ❤️ en JavaScript Vanilla**