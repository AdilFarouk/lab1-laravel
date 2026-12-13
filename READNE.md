# Lab 1 : Découverte de Laravel

> Application de gestion des produits : routage, vues Blade, contrôleurs, migrations et Eloquent ORM.

**Auteur :** Adil Farouk – LST-DI (Gr2)
**Formation :** Licence Développement Web Full Stack et DevOps – FST Marrakech
**Année universitaire :** 2026/2027

---

## Table des matières

1. [Objectif](#objectif)
2. [Technologies utilisées](#technologies-utilisées)
3. [Prérequis](#prérequis)
4. [Installation](#installation)
5. [Configuration de la base de données](#configuration-de-la-base-de-données)
6. [Lancer l'application](#lancer-lapplication)
7. [Structure du projet](#structure-du-projet)
8. [Routes de l'application](#routes-de-lapplication)
9. [Base de données](#base-de-données)
10. [Opérations CRUD avec Tinker](#opérations-crud-avec-tinker)
11. [Architecture MVC](#architecture-mvc)
12. [Captures d'écran](#captures-décran)
13. [Historique des commits](#historique-des-commits)
14. [Suite du projet](#suite-du-projet)

---

## Objectif

Ce laboratoire a pour but de découvrir Laravel en construisant progressivement une application de gestion de produits. Il couvre :

- le **routage** (routes simples et paramètres de route) ;
- les **vues Blade** et la transmission de données aux vues ;
- les **contrôleurs** et la séparation des responsabilités ;
- les **migrations** pour versionner la structure de la base ;
- les **modèles Eloquent** pour manipuler les données ;
- les quatre opérations **CRUD** testées dans **Tinker**.

Le CRUD depuis des formulaires Web sera réalisé dans le prochain TP.

## Technologies utilisées

| Outil | Rôle |
|-------|------|
| PHP 8.3+ | Langage serveur |
| Laravel 13 (v13.44.1) | Framework Web |
| Blade | Moteur de templates |
| Eloquent ORM | Accès aux données |
| MariaDB (XAMPP) | Base de données |
| phpMyAdmin | Consultation de la base |
| Laravel Herd | Environnement PHP / Composer / Node sous Windows |
| Bootstrap 5.3 (CDN) | Mise en forme du tableau |
| Pest | Framework de tests |

## Prérequis

- PHP **8.3 ou supérieur**
- [Composer](https://getcomposer.org/)
- Node.js et npm
- Un serveur MariaDB ou MySQL (par exemple XAMPP)
- Git

## Installation

```bash
# 1. Cloner le dépôt
git clone https://github.com/AdilFarouk/tp-laravel.git
cd tp-laravel

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances frontend et compiler les ressources
npm install
npm run build

# 4. Créer le fichier d'environnement et générer la clé
copy .env.example .env      # sous Linux/macOS : cp .env.example .env
php artisan key:generate
```

## Configuration de la base de données

1. Démarrer **MySQL** dans XAMPP.
2. Créer la base dans phpMyAdmin (`http://localhost/phpmyadmin`, onglet SQL) :

```sql
CREATE DATABASE tp_laravel;
```

3. Renseigner la connexion dans le fichier `.env` :

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tp_laravel
DB_USERNAME=root
DB_PASSWORD=
```

> Avec un vrai serveur MySQL, utiliser `DB_CONNECTION=mysql`.
> Le fichier `.env` contient des paramètres locaux : il n'est **jamais** publié sur GitHub.

4. Créer les tables avec les migrations :

```bash
php artisan config:clear
php artisan migrate
```

## Lancer l'application

```bash
php artisan serve
```

Ouvrir ensuite [http://127.0.0.1:8000](http://127.0.0.1:8000). Si un autre port est annoncé dans le terminal, utiliser celui affiché.

## Structure du projet

```text
tp-laravel/
├── app/
│   ├── Http/Controllers/
│   │   └── ProduitController.php     # Contrôleur des produits
│   └── Models/
│       └── Produit.php               # Modèle Eloquent
├── database/
│   └── migrations/
│       └── ..._create_produits_table.php   # Structure de la table produits
├── resources/
│   └── views/
│       └── produits/
│           └── index.blade.php       # Vue : liste des produits
├── routes/
│   └── web.php                       # Routes Web
├── public/index.php                  # Point d'entrée des requêtes
├── .env                              # Configuration locale (non versionné)
└── composer.json                     # Dépendances PHP
```

| Emplacement | Responsabilité |
|-------------|----------------|
| `app/Http/Controllers/` | Traitement des requêtes |
| `app/Models/` | Modèles Eloquent |
| `resources/views/` | Interfaces Blade |
| `routes/web.php` | Déclaration des routes |
| `database/migrations/` | Évolution du schéma de la base |

## Routes de l'application

| Méthode | URL | Action | Description |
|---------|-----|--------|-------------|
| GET | `/` | closure | Page d'accueil Laravel |
| GET | `/bonjour` | closure | Affiche « Bonjour Laravel ! » |
| GET | `/contact` | closure | Affiche « Page de contact » |
| GET | `/produits` | `ProduitController@index` | Liste des produits depuis la base |
| GET | `/produits/{id}` | closure | Affiche le numéro du produit (`id` numérique uniquement, sinon erreur 404) |

Les routes peuvent être listées avec :

```bash
php artisan route:list
```

## Base de données

### Table `produits`

Créée par la migration `create_produits_table` :

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | BIGINT non signé, auto-incrémenté | Clé primaire |
| `nom` | VARCHAR(255) | Nom du produit |
| `prix` | DECIMAL(10, 2) | Prix en DH |
| `quantite` | INT | Quantité en stock |
| `created_at` | TIMESTAMP | Date de création |
| `updated_at` | TIMESTAMP | Date de dernière modification |

### Modèle `Produit`

```php
class Produit extends Model
{
    protected $table = 'produits';

    protected $fillable = ['nom', 'prix', 'quantite'];
}
```

`$fillable` autorise l'affectation de masse (par exemple avec `create()`). Elle ne remplace pas la validation des données.

## Opérations CRUD avec Tinker

```bash
php artisan tinker
```

```php
use App\Models\Produit;

// CREATE
Produit::create(['nom' => 'Clavier', 'prix' => 150, 'quantite' => 10]);
Produit::create(['nom' => 'Souris',  'prix' => 80,  'quantite' => 25]);
Produit::create(['nom' => 'Ecran',   'prix' => 1200, 'quantite' => 5]);

// READ
Produit::all();
Produit::find(1);
Produit::where('prix', '>', 100)->get();

// UPDATE
$produit = Produit::findOrFail(1);
$produit->prix = 200;
$produit->save();

// DELETE
$produit = Produit::findOrFail(3);
$produit->delete();
```

| Opération | SQL | Eloquent |
|-----------|-----|----------|
| Create | `INSERT` | `Produit::create([...])` |
| Read | `SELECT` | `Produit::all()` |
| Read par ID | `SELECT ... WHERE` | `Produit::find($id)` |
| Update | `UPDATE` | `$produit->save()` |
| Delete | `DELETE` | `$produit->delete()` |

**Résultat attendu sur `/produits`** (base initialement vide, après les opérations ci-dessus) :

| ID | Nom | Prix (DH) | Quantité |
|----|-----|-----------|----------|
| 1 | Clavier | 200.00 | 10 |
| 2 | Souris | 80.00 | 25 |

## Architecture MVC

```text
GET /produits
  -> Route      : routes/web.php
  -> Controller : ProduitController::index()
  -> Model      : Produit::all()
  -> Eloquent   -> MariaDB (SELECT)
  <- Collection d'objets Produit
  -> View       : produits/index.blade.php
  -> Réponse HTML envoyée au navigateur
```

- **Route** : associe l'URL à une action.
- **Controller** : coordonne le traitement et demande les données au modèle.
- **Model** : représente les données et interroge la base via Eloquent.
- **View** : génère le HTML avec Blade.

## Captures d'écran

> Placer les images dans `docs/screenshots/`.

**Liste des produits (`/produits`)**

![Liste des produits](docs/screenshots/produits.png)

**CRUD dans Tinker**

![CRUD Tinker](docs/screenshots/tinker-crud.png)

**Table `produits` dans phpMyAdmin**

![phpMyAdmin](docs/screenshots/phpmyadmin.png)

## Historique des commits

| Commit | Contenu |
|--------|---------|
| Initial commit | Projet Laravel 13 créé avec `laravel new` |
| Partie I | Routes et vue Blade des produits |
| ProduitController | Contrôleur avec la méthode `index` |
| Partie II | Migration `produits` et modèle Eloquent `Produit` |

## Suite du projet

Le prochain TP portera sur le **CRUD depuis l'interface Web** : formulaires de création, de modification et de suppression des produits, avec validation des données.

---

*Projet réalisé dans le cadre du Lab 1 – Licence Développement Web Full Stack et DevOps, FST Marrakech.*