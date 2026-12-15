# Ecommerce (FlightPHP + SQLite)

## Structure

```
ecommerce/
├── public/                  point d'entrée unique
│   ├── index.php            configuration + routes
│   ├── .htaccess            réécriture vers index.php (Apache)
│   ├── assets/              css, js, images, fonts du template
│   └── uploads/             photos ajoutées depuis le backoffice
├── app/
│   ├── views/
│   │   ├── layout.php       squelette commun
│   │   ├── partials/        header.php, footer.php, carte_produit.php
│   │   ├── home.php, produits.php, fiche.php, 404.php
│   │   └── admin/           login.php, produits.php, formulaire.php
│   └── models/              categorie.php, produit.php, admin.php
├── data/shop.db             base SQLite
└── sql/schema.sql           tables + données de départ
```

## Lancer le projet

Prérequis : PHP >= 7.4 avec l'extension `pdo_sqlite`.

```bash
php -S localhost:8000 -t public
```

Puis ouvrir http://localhost:8000

## Réinitialiser la base

```bash
sqlite3 data/shop.db < sql/schema.sql
# ou sans sqlite3 :
php -r '$p=new PDO("sqlite:data/shop.db");$p->exec(file_get_contents("sql/schema.sql"));'
```

## Backoffice

http://localhost:8000/admin/login : **admin / admin123** (à changer en production).
Les dossiers `data/` et `public/uploads/` doivent être accessibles en écriture par PHP.
