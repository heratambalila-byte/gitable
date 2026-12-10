# Local setup

This folder contains a standard Laravel application using SQLite.

Verified with PHP 8.5.12, Composer 2.11.0, and Laravel 13.46.0.
PHP is supplied by the existing Laravel Herd installation on this machine.

## Run

```powershell
cd D:\gitable\laravel-php
composer run dev
```

Open http://localhost:8000. Press Ctrl+C to stop the development processes.
To run only the PHP server with the built assets, use `php artisan serve`.

## Set up another checkout

With PHP, Composer, Node.js and npm installed, run these commands from this folder:

```powershell
composer run setup
```

This installs dependencies, creates `.env`, generates the application key,
runs database migrations, and builds the frontend. The default connection is SQLite.
The font build requires access to fonts.bunny.net.

`.env`, the SQLite database, dependencies, and compiled assets are excluded from Git.

## Verify

```powershell
php artisan test
composer check-platform-reqs
npm run build
```
