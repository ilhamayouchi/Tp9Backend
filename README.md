# LAB 9 – E-Commerce API avec Laravel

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

### Catalogue dans le navigateur

Les deux captures suivantes proviennent du Lab 10, qui reprend les routes publiques du catalogue du Lab 9.

**GET /api/categories** renvoie trois catégories et le nombre de produits de chacune.

![Catégories et nombres de produits](screenshots/categories.png)

**GET /api/products** renvoie une première page de 15 produits sur 16. Chaque produit contient sa catégorie, son prix et son stock.

![Catalogue paginé avec les catégories associées](screenshots/produits.png)

## Vérifications effectuées sur le Lab 9

Ces trois tests ont été exécutés directement sur le Lab 9 avec une base SQLite de démonstration isolée. Les captures Chrome présentent les réponses HTTP mises en page par le script de test.

### 1. Filtrer et trier les produits · 200 OK

La recherche combine un nom et une catégorie. Les deux produits correspondants apparaissent du plus cher au moins cher.

![Résultat du filtre et du tri décroissant](screenshots/01-produits.png)

[Consulter la réponse JSON](screenshots/01-produits.json)

### 2. Créer une commande · 201 Created

Le serveur calcule le montant à partir des prix en base. Deux articles à 12,30 et trois à 0,10 donnent un total de **24,90**. Le stock du premier produit passe de 10 à 8.

![Commande créée avec deux lignes et total de 24,90](screenshots/02-commande.png)

[Consulter la réponse JSON](screenshots/02-commande.json)

### 3. Vérifier l’annulation de la transaction · 422 Unprocessable Entity

Une deuxième commande demande 100 unités du second produit. Le stock est insuffisant. Après le refus, le premier produit a toujours **8 unités** et le client a toujours **une seule commande**. Ces deux contrôles confirment que la transaction a été annulée intégralement.

![Refus de la commande et vérification du stock](screenshots/03-rollback.png)

[Consulter la réponse et les contrôles après annulation](screenshots/03-rollback.json)
