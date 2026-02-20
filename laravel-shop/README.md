# 🎴 Google Card Shop — Projet E-Commerce Laravel

Plateforme de vente de cartes cadeaux Google (Google Play, YouTube Premium, Google One).

## 🚀 Installation (Windows + XAMPP)

### Étape 1 — Ouvrir un terminal dans ce dossier
```bash
composer install
copy .env.example .env
php artisan key:generate
```

### Étape 2 — Configurer la base de données
Dans phpMyAdmin, créer la base `google_card_shop` (utf8mb4_general_ci)

Modifier `.env` :
```
DB_DATABASE=google_card_shop
DB_USERNAME=root
DB_PASSWORD=
```

### Étape 3 — Migrations et données
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Accéder à : http://127.0.0.1:8000

## Comptes de test
- Admin  : admin@demo.com / password
- Client : client@demo.com / password
