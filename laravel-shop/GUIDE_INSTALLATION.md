# 📦 Guide d'Installation Complet — Google Card Shop

## 🧩 Technologies utilisées

| Couche | Technologie |
|--------|-------------|
| Framework | Laravel 12 |
| Auth | Laravel Breeze (implémentation manuelle compatible) |
| ORM | Eloquent |
| Templates | Blade + Bootstrap 5 |
| Base de données | MySQL / MariaDB |
| Versioning | Git + GitHub |

---

## 📐 Modèle de données (inspiré de ton diagramme de classe)

```
User          1 ─── N   Adresse
User          1 ─── 1   Panier
User          1 ─── N   Commande
Panier        1 ─── N   PanierProduit  ─── N ─ 1   Produit
Categorie     1 ─── N   Produit
Commande      1 ─── N   LigneCommande
Commande      1 ─── 1   Vente
LigneCommande N ─── 1   Produit
```

---

## 👥 Acteurs et cas d'utilisation

### Visiteur (non connecté)
- Consulter le catalogue de cartes Google
- Rechercher / filtrer par catégorie
- Voir les détails d'un produit
- S'inscrire / Se connecter

### Client (connecté)
- Tout ce que fait le visiteur +
- Ajouter un produit au panier
- Modifier les quantités / vider le panier
- Passer une commande (checkout)
- Choisir son mode de paiement
- Consulter ses commandes
- Gérer son profil (nom, tel, mot de passe)
- Gérer ses adresses de livraison

### Administrateur
- Tableau de bord (stats, CA, alertes stock)
- CRUD Catégories
- CRUD Produits (avec activation/désactivation, gestion stock)
- Voir toutes les commandes
- Mettre à jour le statut des commandes
- Gérer les utilisateurs (créer, activer/désactiver, supprimer)

---

## 🚀 Installation pas à pas

### Prérequis
- PHP ≥ 8.2 (XAMPP/WAMP)
- Composer
- Node.js + npm
- MySQL

### Étape 1 : Cloner le projet
```bash
git clone https://github.com/votre-username/google-card-shop.git
cd google-card-shop
```

### Étape 2 : Installer les dépendances
```bash
composer install
npm install
```

### Étape 3 : Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Modifier `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=google_card_shop
DB_USERNAME=root
DB_PASSWORD=
```

### Étape 4 : Créer la base de données
Dans phpMyAdmin → Créer une base `google_card_shop` (utf8mb4_general_ci)

### Étape 5 : Migrations et données de test
```bash
php artisan migrate --seed
```

### Étape 6 : Lien de stockage pour les images
```bash
php artisan storage:link
```

### Étape 7 : Assets front-end
```bash
npm run build
```

### Étape 8 : Lancer le serveur
```bash
php artisan serve
```

Accéder à http://127.0.0.1:8000

---

## 🔐 Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | admin@demo.com | password |
| Client | client@demo.com | password |

---

## 📁 Structure du projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── AuthenticatedSessionController.php  (login/logout)
│   │   │   └── RegisteredUserController.php        (inscription)
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── ProduitController.php
│   │   │   ├── CategorieController.php
│   │   │   ├── CommandeController.php
│   │   │   └── UserController.php
│   │   ├── CatalogueController.php
│   │   ├── PanierController.php
│   │   ├── CommandeController.php
│   │   └── ProfilController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── User.php
│   ├── Adresse.php
│   ├── Categorie.php
│   ├── Produit.php
│   ├── Panier.php
│   ├── PanierProduit.php
│   ├── Commande.php
│   ├── LigneCommande.php
│   └── Vente.php
database/
├── migrations/          (6 fichiers de migrations)
└── seeders/
    └── DatabaseSeeder.php
resources/views/
├── layouts/
│   ├── app.blade.php    (layout client)
│   └── admin.blade.php  (layout admin sidebar)
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── public/
│   ├── catalogue.blade.php
│   └── show.blade.php
├── panier/
│   └── index.blade.php
├── commandes/
│   ├── checkout.blade.php
│   ├── confirmation.blade.php
│   └── index.blade.php
├── profil/
│   └── index.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── produits/  (index, create, edit)
    ├── categories/ (index, create, edit)
    ├── commandes/ (index, show)
    └── users/ (index, create, show)
routes/
└── web.php
bootstrap/
└── app.php          (enregistrement du RoleMiddleware)
```

---

## 🔒 Sécurité

- Inscription publique → rôle `client` forcé (jamais admin)
- Middleware `auth` : vérifie la connexion
- Middleware `role:admin` / `role:client` : vérifie le rôle
- Vérification d'ownership : un client ne peut voir que ses propres données
- Mot de passe haché avec `Hash::make()` (bcrypt)
- Protection CSRF sur tous les formulaires POST
- Validation de toutes les entrées avec `$request->validate()`

---

## 📊 Routes principales

### Publiques
```
GET  /                     → Catalogue
GET  /catalogue            → Liste des cartes
GET  /catalogue/{produit}  → Détail d'une carte
```

### Auth
```
GET  /register   → Formulaire d'inscription
POST /register   → Traitement inscription
GET  /login      → Formulaire de connexion
POST /login      → Traitement connexion
POST /logout     → Déconnexion
```

### Client (auth + role:client)
```
GET  /panier               → Voir le panier
POST /panier/ajouter/{id}  → Ajouter au panier
DELETE /panier/supprimer/{id} → Retirer un article
GET  /checkout             → Formulaire commande
POST /checkout/passer      → Valider commande
GET  /mes-commandes        → Historique
GET  /profil               → Mon profil
```

### Admin (auth + role:admin)
```
GET  /admin                → Dashboard
GET  /admin/produits       → Liste produits
GET  /admin/produits/create → Créer un produit
...  (CRUD complet)
GET  /admin/commandes      → Toutes les commandes
GET  /admin/users          → Gestion utilisateurs
```

---

## 🐙 Git et GitHub

### Initialiser le dépôt
```bash
git init
git add .
git commit -m "feat: projet e-commerce Google Card Shop"
git branch -M main
git remote add origin https://github.com/votre-username/google-card-shop.git
git push -u origin main
```

### Convention de commits recommandée
```
feat: ajout de la fonctionnalité panier
fix: correction du bug de quantité
refactor: restructuration des contrôleurs admin
docs: mise à jour du README
```

---

## 💡 Extensions possibles (hors périmètre initial)
- Paiement en ligne (Stripe, Wave, Orange Money API)
- Export des commandes en PDF
- Notifications email
- API REST pour mobile
- Système de codes promo
- Avis et notes sur les produits
