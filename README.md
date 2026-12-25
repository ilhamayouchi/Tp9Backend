# LAB 9 – Gestion des entités et des relations avec Eloquent ORM et MySQL dans Laravel

## Description

API REST pour la gestion des catégories, des produits, des clients et des commandes.

## Technologies

- PHP
- Laravel
- MySQL
- Eloquent ORM
- Postman

## Fonctionnalités

- CRUD des produits, catégories et clients.
- Relations Eloquent.
- Gestion des commandes avec transactions.
- Validation, pagination, filtrage et tri.
- Tests de l'API.

## Installation

```bash
composer install
```

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Créer la base `ecommerce_db` et configurer le fichier `.env`.

```bash
php artisan migrate --seed
php artisan serve
```


## Tests de l’API

Les quatre ressources du Lab 9 sont publiques. La [collection Postman](postman/Ecommerce-API.postman_collection.json) permet de tester les routes. Pour lancer les tests automatisés, exécuter `php artisan test`.

## Les captures d'écrons convenables : 

**GET /api/categories** 

![Catégories et nombres de produits](screenshots/categories.png)

**GET /api/products** 

![Catalogue paginé avec les catégories associées](screenshots/produits.png)
