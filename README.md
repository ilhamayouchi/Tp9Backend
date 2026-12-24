# LAB 9 — Ecommerce API : relations Eloquent et transactions

**Ilham Ayouchi** — PHP / Laravel / MySQL

Ce projet prolonge le [LAB 8](https://github.com/ilhamayouchi/Tp8Backend) avec les entités Client, Order et OrderItem. Il contient une API REST, des migrations, des factories, des seeders, des Form Requests, des API Resources, une collection Postman et des tests fonctionnels.

## 1. Prérequis

- PHP **8.3** recommandé pour Laravel 10.
- Composer, MySQL 8+, VS Code, Postman.
- Extensions PHP : pdo_mysql, mbstring, openssl, curl, fileinfo, zip, dom, xml et pdo_sqlite pour les tests.

**Le sujet impose Laravel 10**, donc ce projet utilise Laravel 10.48 ou une version 10.x compatible. Cette branche n'est plus maintenue pour la sécurité ; ne pas déployer cette application de laboratoire sur Internet. Utiliser une version maintenue de Laravel pour un véritable projet. Si Composer refuse une dépendance en raison d'un avis de sécurité, ne pas désactiver les vérifications : demander une adaptation vers une version maintenue. PHP 8.4 dépasse la plage officiellement prise en charge par Laravel 10.

## 2. Installation sur Windows

Ouvrir le dossier ecommerce (ou la racine du dépôt GitHub) dans VS Code.

Dans PowerShell :

    php -v
    php --ini
    composer --version
    Remove-Item Env:COMPOSER -ErrorAction SilentlyContinue
    composer install
    Copy-Item .env.example .env
    php artisan key:generate

La commande Remove-Item évite d'utiliser par erreur le composer.json de phpMyAdmin. Elle supprime seulement la variable COMPOSER du terminal courant.
Le répertoire vendor et le fichier composer.lock ne sont pas livrés : Composer les crée à la première installation. Ne pas écraser un .env déjà configuré.

Démarrer MySQL dans XAMPP ou le serveur local puis créer la base :

    CREATE DATABASE IF NOT EXISTS ecommerce_db
        CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

Le script SQL est aussi fourni dans database/create_database.sql. Configurer .env :

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=ecommerce_db
    DB_USERNAME=root
    DB_PASSWORD=

Adapter le compte et le mot de passe MySQL. Le compte root sans mot de passe est un exemple local XAMPP, pas une configuration de production. Ne jamais publier .env.

    php artisan config:clear
    php artisan migrate --seed
    php artisan migrate:status
    php artisan route:list --path=api
    php artisan serve

Accès : http://127.0.0.1:8000

L'accueil contient des liens vers les quatre ressources. Le seeder ajoute, sur une base vide : 3 catégories, 16 produits, 3 clients fictifs et 2 commandes avec 2 lignes chacune.

Pour recommencer **uniquement sur une base de TP jetable** :

    php artisan migrate:fresh --seed

Attention : migrate:fresh efface toutes les tables de la base configurée.

## 3. Structure et reprise du LAB 8

Les CRUD Product et Category sont repris et adaptés au nouveau schéma. Le champ quantity du LAB 8 devient stock. La catégorie est désormais obligatoire ; son nom est unique et elle possède une description facultative. Il s'agit d'une nouvelle base ecommerce_db indépendante, sans écraser la base lab8.

    ecommerce/
    ├── app/
    │   ├── Models/               Category, Product, Client, Order, OrderItem
    │   ├── Http/Controllers/API/  Product, Category, Client, Order
    │   ├── Http/Requests/        Validation des données
    │   ├── Http/Resources/       Représentations JSON normalisées
    │   ├── Services/OrderService.php
    │   └── Support/Money.php
    ├── database/
    │   ├── migrations/           5 tables, PK et FK
    │   ├── factories/            5 factories
    │   └── seeders/DatabaseSeeder.php
    ├── routes/api.php
    ├── postman/
    ├── tests/Feature/EcommerceApiTest.php
    ├── docs/ecommerce.puml
    ├── scripts/capture_api.py
    ├── .github/workflows/lab9.yml
    ├── composer.json
    └── phpunit.xml

L'application utilise l'architecture classique Laravel 10 : bootstrap/app.php, Http/Kernel.php, RouteServiceProvider et routes/api.php. Les fichiers API sont chargés avec le préfixe /api.

Voici les commandes Artisan correspondant à la création des fichiers du sujet (déjà présents, ne pas les relancer) :

    php artisan make:model Category -m
    php artisan make:model Product -m
    php artisan make:model Client -m
    php artisan make:model Order -m
    php artisan make:model OrderItem -m
    php artisan make:factory CategoryFactory --model=Category
    php artisan make:factory ProductFactory --model=Product
    php artisan make:factory ClientFactory --model=Client
    php artisan make:factory OrderFactory --model=Order
    php artisan make:factory OrderItemFactory --model=OrderItem
    php artisan make:controller API/ProductController --api
    php artisan make:controller API/CategoryController --api
    php artisan make:controller API/ClientController --api
    php artisan make:controller API/OrderController --api
    php artisan make:request StoreOrderRequest
    php artisan make:resource OrderResource

## 4. Diagramme de classes et cardinalités

Le diagramme Mermaid apparaît sur GitHub. La version PlantUML est dans docs/ecommerce.puml.

~~~mermaid
classDiagram
    class Category {
        +id PK
        +name unique
        +description
        +products()
    }
    class Product {
        +id PK
        +category_id FK
        +name
        +price
        +stock
        +description
        +category()
        +orderItems()
        +orders()
        +scopeSearch()
    }
    class Client {
        +id PK
        +first_name
        +last_name
        +email unique
        +phone
        +address
        +orders()
        +latestOrder()
    }
    class Order {
        +id PK
        +client_id FK
        +total_amount
        +status
        +client()
        +items()
        +products()
    }
    class OrderItem {
        +id PK
        +order_id FK
        +product_id FK
        +quantity
        +unit_price
        +order()
        +product()
    }
    Category "1" --> "0..*" Product : hasMany
    Client "1" --> "0..*" Order : hasMany
    Order "1" --> "0..*" OrderItem : hasMany
    Product "1" --> "0..*" OrderItem : hasMany
    Order "0..*" ..> "0..*" Product : belongsToMany
    Client "1" ..> "0..1" Order : latestOrder
~~~

| Relation | Eloquent | Cardinalité |
|---|---|---|
| Category → Product | hasMany | 1–N (0..N produits) |
| Product → Category | belongsTo | exactement 1 catégorie |
| Client → Order | hasMany | 1–N (0..N commandes) |
| Order → Client | belongsTo | exactement 1 client |
| Order → OrderItem | hasMany | 1–N (au moins 1 ligne à la création API) |
| OrderItem → Product | belongsTo | exactement 1 produit |
| Order ↔ Product | belongsToMany | N–M, table order_items |
| Client → latestOrder | hasOne()->latestOfMany() | 0..1 commande la plus récente |

La relation hasOne of many permet de récupérer une seule commande récente sans inventer une entité supplémentaire non demandée. La table intermédiaire order_items contient quantity, unit_price et les timestamps. La paire order_id / product_id est unique dans une commande.

Contraintes :

- categories → products : cascade.
- clients → orders → order_items : cascade.
- products → order_items : restrict (HTTP 409 pour une suppression interdite).
- Les migrations sont ordonnées pour que chaque clé étrangère référence une table déjà créée.

## 5. Relations dans Tinker

    php artisan tinker

    $category = App\Models\Category::first();
    $category->products;
    $product = App\Models\Product::first();
    $product->category;
    $product->orders;
    $client = App\Models\Client::first();
    $client->orders;
    $client->latestOrder;
    $order = App\Models\Order::with('items.product', 'client')->first();
    $order->items;
    $order->products;
    $order->products->first()->pivot->quantity;

Lazy loading : accéder à une relation non chargée déclenche une requête. Eager loading : utiliser with() ou load() pour charger les relations en amont. Dans l'API Order, les relations client, items.product.category sont chargées ensemble pour éviter le problème N+1. Les Resources n'exposent les relations imbriquées que si elles sont chargées, afin d'éviter des requêtes supplémentaires et les récursions JSON.

Factories :

    App\Models\Order::factory()
        ->has(App\Models\OrderItem::factory()->count(3), 'items')
        ->create();

Le nom 'items' est donné explicitement, car il diffère du nom déduit orderItems. Les callbacks des factories recalculent le total à partir des lignes. Ces factories sont destinées aux fixtures ; les vraies commandes de l'API passent par OrderService pour contrôler les stocks.

## 6. API REST

| Méthode | Endpoint | Résultat |
|---|---|---|
| GET | /api/categories | Liste paginée |
| POST | /api/categories | Créer (201) |
| GET | /api/categories/{id} | Détails et produits |
| PUT/PATCH | /api/categories/{id} | Modifier |
| DELETE | /api/categories/{id} | Supprimer (204 si autorisé) |
| GET | /api/products | Liste avec catégorie, recherche, filtre et tri |
| POST | /api/products | Créer (201) |
| GET | /api/products/{id} | Détail |
| PUT/PATCH | /api/products/{id} | Modifier |
| DELETE | /api/products/{id} | Supprimer (204 si autorisé) |
| GET | /api/clients | Liste paginée |
| POST | /api/clients | Créer (201) |
| GET | /api/clients/{id} | Détails, commandes et dernière commande |
| PUT/PATCH | /api/clients/{id} | Modifier |
| DELETE | /api/clients/{id} | Supprimer (204) |
| GET | /api/orders | Liste avec client et lignes |
| POST | /api/orders | Créer une commande (201) |
| GET | /api/orders/{id} | Consulter une commande |

Les commandes ne disposent volontairement pas de PUT/PATCH/DELETE : le sujet exige la création transactionnelle et la consultation et ne définit pas de règles de modification/annulation. Une évolution future devra définir ces règles puis gérer les remises en stock.

Les routes sont publiques pour le TP local, avec données fictives seulement. Les réponses utilisent les statuts 200, 201, 204, 404, 409 et 422. Ne pas utiliser ces routes publiques pour de véritables données personnelles.

### Rechercher, filtrer, paginer et trier

    GET /api/products?q=Lenovo
    GET /api/products?name=Lenovo
    GET /api/products?category_id=1
    GET /api/products?price_min=1000&price_max=12000
    GET /api/products?sort=price&direction=desc
    GET /api/products?per_page=5&page=2
    GET /api/products?q=Lenovo&category_id=1&sort=price&direction=asc

Le scope search cherche dans name ou description. Les conditions OR sont groupées afin de ne pas neutraliser le filtre catégorie. Les colonnes de tri autorisées sont id, name, price, stock et created_at. Les valeurs non autorisées génèrent HTTP 422. La pagination est de 15 produits par défaut et per_page est borné à 100. Les autres listes utilisent 10 par page.

### Exemple de création de produit

POST /api/products (Content-Type et Accept : application/json) :

~~~json
{
  "category_id": 1,
  "name": "Souris USB",
  "price": 149.90,
  "stock": 20,
  "description": "Accessoire"
}
~~~

La catégorie doit exister. Form Request impose un nom, un prix du type DECIMAL(8,2) positif ou nul, un stock entier non négatif et une catégorie valide. PATCH valide seulement les champs envoyés.

### Exemple de commande

POST /api/orders :

~~~json
{
  "client_id": 3,
  "items": [
    {"product_id": 5, "quantity": 2},
    {"product_id": 8, "quantity": 1}
  ]
}
~~~

Adapter les identifiants aux clients et produits réels de la base de démonstration. La collection Postman capture automatiquement les identifiants.

La réponse HTTP 201 contient message = "Order created successfully" et data (commande, total, lignes, client). Le prix unitaire de chaque ligne provient du produit enregistré en base, jamais d'une valeur fournie par le client.

## 7. Transaction de création de commande

Flux :

    StoreOrderRequest
      → OrderController
      → OrderService
      → DB::transaction
          1. Verrouiller le client et les produits (ordre par id)
          2. Insérer la commande pending, total initial 0
          3. Contrôler le stock de chaque produit
          4. Créer les lignes avec prix courant
          5. Décrémenter le stock
          6. Calculer et enregistrer total_amount
      → OrderResource (HTTP 201)

Exemple : deux articles à 12,30 et trois articles à 0,10 donnent 24,90.
Le service calcule en centimes entiers pour éviter l'arrondi flottant et contrôle le maximum DECIMAL(10,2).
L'API valide un client existant, 1 à 100 lignes, un produit existant par ligne, une quantité entière positive et des produits distincts. Les prix restent des chaînes décimales dans le JSON.

Un échec sur la seconde ligne annule la commande, toutes les lignes déjà créées et les changements de stock. Pour MySQL, lockForUpdate() protège les produits des commandes simultanées. Le test SQLite vérifie le rollback et la cohérence, mais ne remplace pas un test de concurrence sur MySQL.

Par choix d'implémentation supplémentaire, la création consomme le stock immédiatement. La cascade administrative de suppression du client ne remet pas le stock en place ; il ne s'agit pas d'une annulation commerciale.

## 8. Tester avec Postman et cURL

Importer postman/Ecommerce-API.postman_collection.json dans Postman.
La collection contient 27 requêtes, des assertions et des variables d'identifiants. Lancer Run collection dans l'ordre. Elle crée des objets fictifs indépendants et les nettoie en fin de parcours.

Exemples cURL (Windows) :

    curl.exe -i "http://127.0.0.1:8000/api/products?q=Lenovo" -H "Accept: application/json"
    curl.exe -i "http://127.0.0.1:8000/api/orders" -H "Accept: application/json"

| Test | Statut attendu |
|---|---|
| Création catégorie, produit, client | 201 |
| Création commande et total calculé | 201 |
| Détail commande avec relations | 200 |
| Stock insuffisant, champs invalides | 422 |
| Suppression produit présent dans commande | 409 |
| Suppression de client et cascade | 204 |
| Consultation commande supprimée | 404 |

## 9. Tests automatisés

Activer pdo_sqlite dans php.ini pour les tests et exécuter :

    php artisan config:clear
    php artisan test

18 tests fonctionnels sont fournis dans tests/Feature/EcommerceApiTest.php :
CRUD des trois entités, uniques, filtres et pagination, validation des commandes,
calcul monétaire, snapshot du prix, rollback, stock, relations N–M, hasOne of many,
contraintes de suppression, factories et erreurs 404.

phpunit.xml force une base SQLite en mémoire indépendante de MySQL. La clé fixe dans phpunit.xml est exclusivement une clé factice de test.

## 10. Captures d'écran réelles

Le script scripts/capture_api.py crée des données **fictives temporaires**, envoie de vraies requêtes HTTP au serveur Laravel, vérifie les statuts et les valeurs, puis capture les réponses dans Chromium/Chrome/Edge. Il ne génère pas de résultats simulés.

Pour produire les trois PNG sur une base de démonstration locale, lancer php artisan serve dans un terminal et, dans un second terminal :

    python scripts/capture_api.py --confirm-demo --output screenshots

Si le navigateur n'est pas détecté, spécifier son chemin via --browser. Python 3 et Chromium, Chrome ou Edge sont requis. Les images et les JSON des véritables réponses sont placés dans screenshots/ :

- 01-produits.png : requête GET 200, liste filtrée et triée.
- 02-commande.png : requête POST 201, total et lignes calculés.
- 03-rollback.png : requête POST 422, stock et nombre de commandes vérifiés ensuite par GET.

Le pipeline GitHub Actions LAB 9 - Tests et captures est également fourni. Il installe PHP 8.3, lance PHPUnit sur SQLite, démarre une instance locale, exécute les requêtes de capture et archive les véritables résultats dans l'artefact lab9-captures-reelles uniquement si toutes les étapes réussissent.

## 11. Comparaison Eloquent, JPA / Hibernate et Node.js

| Concept | Eloquent (Laravel) | JPA / Hibernate (Spring Boot) | Node.js (ex. Prisma / Sequelize) |
|---|---|---|---|
| Entité | extends Model | @Entity | model schema / Model |
| Clé étrangère | foreignId + constrained | @JoinColumn | Relation field / foreignKey |
| 1–N | hasMany | @OneToMany | hasMany |
| N–1 | belongsTo | @ManyToOne | belongsTo |
| N–M | belongsToMany + pivot | @ManyToMany / entité associative | belongsToMany / table de jointure |
| Chargement | with(), load() | JOIN FETCH / EntityGraph | include |
| Transaction | DB::transaction() | @Transactional | $transaction() / transaction() |
| Validation | Form Requests | Bean Validation / @Valid | Zod, Joi… |
| JSON | API Resources | DTO / Jackson | sérialisation objet |

Les trois approches visent à représenter les entités et leurs relations, à contrôler les écritures et à éviter les requêtes N+1. Eloquent est un ORM Active Record ; JPA s'appuie sur un contexte de persistance et le modèle Data Mapper. La façade DB donne accès aux requêtes et transactions, mais n'est pas un équivalent exact de l'EntityManager.

## 12. Références et vérification

- Laravel 10 : https://laravel.com/docs/10.x
- Relations : https://laravel.com/docs/10.x/eloquent-relationships
- Transactions : https://laravel.com/docs/10.x/database#database-transactions
- Validation : https://laravel.com/docs/10.x/validation
- API Resources : https://laravel.com/docs/10.x/eloquent-resources

Le livrable fournit les sources et des tests reproductibles. La réussite de PHP, MySQL, PHPUnit et des captures ne doit être affirmée qu'après une exécution réelle ; consulter les résultats du pipeline ou lancer les commandes ci-dessus.
