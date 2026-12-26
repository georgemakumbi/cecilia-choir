# St. Cecilia Choir Website and Management System

Laravel foundation for the public choir website and its internal management system.

## Foundation status

Phase 1 is scaffolded with Laravel 13, PHP 8.3+, Composer dependencies, environment configuration, and the existing Git repository. The project is prepared to use MySQL through `.env.example`. Local credentials and database provisioning are environment-specific and are not included in source control.

## Requirements

- PHP 8.3 or newer with the extensions required by Laravel
- Composer 2
- MySQL 8 compatible server (for the planned application database)

## Setup

```sh
composer install
cp .env.example .env
php artisan key:generate
```

Set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to the local MySQL account and create that database before running migrations.

```sh
php artisan migrate
php artisan serve
```

Open the local URL printed by `artisan serve`. Never commit `.env` or production credentials.

## Development sequence

The master brief calls for incremental delivery. Phase 2 provides administrator sign-in, role and permission definitions, and protected dashboard access. Public pages, membership workflows, and content modules will follow their respective phases.

## Administrator access

There is no public administrator registration. Once the database is available, initialize the roles and permission tables, then create accounts interactively:

```sh
php artisan migrate
php artisan db:seed
php artisan admin:create
```

The command asks for the administrator's name, email, a password (at least 12 characters), and one of the seeded roles. Login attempts are limited to five per minute per email and IP address. Role and permission checks protect the dashboard on the server. Administrators can sign in at `/admin/login`.

Run the authentication feature checks with `php artisan test --filter AdminAuthenticationTest` after configuring a test database with the required PDO driver.
