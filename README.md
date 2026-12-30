# Jardi Plant

Site web Laravel dédié aux plantes : catalogue, conseils d'entretien, gestion de son jardin et partage de conseils entre utilisateurs.

Groupe : Noa BIGEARD, Alban CHOULET, Martin CUINET

## Prérequis

- PHP 8.2 ou plus
- Composer
- MySQL
- Node.js et npm

## Installation

```bash
# 1. Récupérer le projet
git clone https://github.com/Alban-70/LaravelProject.git
cd LaravelProject/jardiplant

# 2. Installer les dépendances PHP
composer install

# 3. Créer le fichier d'environnement
cp .env.example .env
php artisan key:generate
```

## Configuration de la base de données

Créer une base MySQL :

```sql
CREATE DATABASE jardiplant;
```

Puis renseigner les identifiants dans le fichier `.env` :

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jardiplant
DB_USERNAME=ton_user
DB_PASSWORD=ton_mot_de_passe
```

## Lancement

```bash
# Créer les tables
php artisan migrate

# (Optionnel) Ajouter des données de démonstration, sans rien effacer
# Comptes : camille@example.com et leo@example.com, mot de passe : password
php artisan db:seed

# Installer et compiler les assets front
npm install
npm run build

# Lancer le serveur
php artisan serve
```

Le site est alors accessible sur http://127.0.0.1:8000

## Commandes utiles

```bash
# Attention : efface toute la base, puis la remplit avec les données de démonstration
php artisan migrate:fresh --seed

# Lancer les tests
php artisan test

# Vider les caches en cas de souci
php artisan optimize:clear
```