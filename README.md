# LAB 9 – E-Commerce API avec Laravel

## Description

API REST pour la gestion des catégories, des produits, des clients et des commandes.

**Réalisé par : Ilham Ayouchi**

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

## Tests

- [Collection Postman](postman/Ecommerce-API.postman_collection.json)
- [Diagramme UML](docs/ecommerce.puml)

## Screenshots

Les captures de l'API restent à réaliser : Composer bloque actuellement Laravel 10 lors de l'installation pour des raisons de sécurité. [Voir le résultat de l'exécution](https://github.com/ilhamayouchi/Tp9Backend/actions/runs/51644448916).
