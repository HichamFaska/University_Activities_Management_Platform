<h1 align="center">N7 Activities</h1>

<p align="center"><strong>Application de gestion des activités universitaires</strong></p>

<p align="center">
  <a href="https://laravel.com"><img src="https://cdn.jsdelivr.net/npm/devicon@2.18.0/icons/laravel/laravel-original.svg" alt="Laravel" title="Laravel" width="70" height="70"></a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://livewire.laravel.com"><img src="https://cdn.jsdelivr.net/npm/devicon@2.18.0/icons/livewire/livewire-original.svg" alt="Livewire" title="Livewire" width="70" height="70"></a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://fluxui.dev"><img src="https://www.google.com/s2/favicons?domain=fluxui.dev&sz=128" alt="Flux UI" title="Flux UI" width="70" height="70"></a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://tailwindcss.com"><img src="https://cdn.jsdelivr.net/npm/devicon@2.18.0/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind CSS" title="Tailwind CSS" width="70" height="70"></a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://vite.dev"><img src="https://cdn.jsdelivr.net/npm/devicon@2.18.0/icons/vitejs/vitejs-original.svg" alt="Vite" title="Vite" width="70" height="70"></a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://www.postgresql.org"><img src="https://cdn.jsdelivr.net/npm/devicon@2.18.0/icons/postgresql/postgresql-original.svg" alt="PostgreSQL" title="PostgreSQL" width="70" height="70"></a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://redis.io"><img src="https://cdn.jsdelivr.net/npm/devicon@2.18.0/icons/redis/redis-original.svg" alt="Redis" title="Redis" width="70" height="70"></a>
  &nbsp;&nbsp;&nbsp;
  <a href="https://mailpit.axllent.org"><img src="https://raw.githubusercontent.com/axllent/mailpit/develop/server/ui/mailpit.svg" alt="Mailpit" title="Mailpit" width="70" height="70"></a>
</p>

<p align="center">
  <a href="https://reverb.laravel.com"><img src="https://img.shields.io/badge/WebSockets-Reverb-010101?style=for-the-badge" alt="WebSockets" height="45"></a>
</p>

---

## Prérequis

Installer les outils suivants avant de commencer :

- PHP 8.3 ou une version ultérieure compatible
- Composer
- Node.js et npm
- PostgreSQL
- Redis
- Docker Desktop
- Extensions PHP requises par Laravel et les dépendances du projet

## Installation après le clonage

Depuis la racine du projet :

```bash
cd backend
```

Le nom de l'application est défini dans `backend/.env` :

```dotenv
APP_NAME="N7 Activities"
```

### 1. Installer les dépendances PHP

```bash
composer install
```

### 2. Configurer l'environnement

Créer le fichier `.env` à partir du modèle :

```bash
cp .env.example .env
```

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

Générer la clé de l'application :

```bash
php artisan key:generate
```

### 3. Créer et configurer la base PostgreSQL

Créer une base de données PostgreSQL, puis modifier les variables suivantes dans `backend/.env` :

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nom_de_la_base
DB_USERNAME=utilisateur_postgresql
DB_PASSWORD=mot_de_passe
```

L'application utilise Redis pour les sessions, le cache et les files d'attente. Configurer les variables suivantes dans `backend/.env` :

```dotenv
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=null

SESSION_DRIVER=redis
CACHE_STORE=redis
QUEUE_CONNECTION=redis
```

### 4. Préparer les dossiers Laravel

Créer le lien symbolique vers le stockage public :

```bash
php artisan storage:link
```

### 5. Installer les dépendances JavaScript

```bash
npm install
```

Compiler les ressources :

```bash
npm run build
```

### 6. Créer les tables et les données initiales

```bash
php artisan migrate --seed
```

Cette commande crée les tables et initialise les rôles, permissions, utilisateurs de test et autres données nécessaires.

## Démarrage de l'application

Vérifier que PostgreSQL et Redis sont démarrés, puis depuis `backend` lancer :

```bash
composer run dev
```

Cette commande lance les processus de développement Laravel configurés par le projet, notamment le serveur applicatif et Vite.

Ouvrir ensuite l'application à l'adresse indiquée dans le terminal, généralement :

```text
http://127.0.0.1:8000
```

Pour lancer les processus séparément :

```bash
php artisan serve
npm run dev
php artisan queue:work
php artisan reverb:start
```

## Compte administrateur de développement

Après l'exécution des seeders, un compte administrateur peut être disponible avec les identifiants définis dans les seeders :

- Adresse : `admin@example.com`
- Mot de passe : `password`

Ces identifiants sont destinés uniquement au développement local.

## Commandes utiles

```bash
# Vérifier l'état des migrations
php artisan migrate:status

# Réinitialiser la base et relancer les seeders
php artisan migrate:fresh --seed

# Lancer les tests
php artisan test

# Lancer le formatter Laravel Pint
./vendor/bin/pint
```