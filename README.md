# LAB 9 — Ecommerce API

Application REST de gestion de produits, catégories, clients et commandes avec Laravel, Eloquent et MySQL.

**Réalisé par : Ilham Ayouchi**

## Fonctionnalités

- CRUD des catégories, produits et clients.
- Relations Eloquent entre les entités.
- Création de commandes avec transaction et gestion du stock.
- Validation, filtrage, tri et pagination.
- Tests PHPUnit et collection Postman.

## Installation

Prérequis : PHP 8.3, Composer et MySQL.

Créer la base de données :

```sql
CREATE DATABASE ecommerce_db;
```

Depuis la racine du projet (PowerShell) :

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Configurer les identifiants MySQL dans le fichier `.env`.

## API

| Endpoint | Fonction |
|---|---|
| `/api/categories` | CRUD des catégories |
| `/api/products` | CRUD des produits |
| `/api/clients` | CRUD des clients |
| `/api/orders` | Création et consultation des commandes |

Adresse : http://127.0.0.1:8000

## Tests et diagramme

- [Collection Postman](postman/Ecommerce-API.postman_collection.json)
- [Diagramme UML](docs/ecommerce.puml)
- Tests automatisés : `php artisan test`

> Le projet utilise Laravel 10 conformément au sujet. L'installation est actuellement bloquée par les avis de sécurité Composer ; les tests n'ont pas encore pu être exécutés. Ne pas désactiver ces vérifications.
