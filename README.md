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
php artisan storage:link
php artisan serve
```

Open the local URL printed by `artisan serve`. Never commit `.env` or production credentials.

## Development sequence

The master brief calls for incremental delivery. Phase 2 provides administrator sign-in and role permissions. Phase 3 defines the data schema and models. Phase 4 provides the public website and contact form. Phase 5 adds membership applications, interview assessment, approval decisions, member records, and audit history. Phase 6 adds administrative content management. Phase 7 adds reports, CSV exports, email notifications, and audit activity.

## Administrator access

There is no public administrator registration. Once the database is available, initialize the roles and permission tables, then create accounts interactively:

```sh
php artisan migrate
php artisan db:seed
php artisan admin:create
```

The command asks for the administrator's name, email, a password (at least 12 characters), and one of the seeded roles. Login attempts are limited to five per minute per email and IP address. Role and permission checks protect the dashboard on the server. Administrators can sign in at `/admin/login`.

Set `CHOIR_CONTACT_EMAIL` to receive contact messages and use it as a fallback for new application alerts. Configure the standard `MAIL_*` environment variables for delivery; `MAIL_MAILER=log` writes messages to the Laravel log for local development. Reports and CSV exports are permission checked in the administrator dashboard.

Run the authentication feature checks with `php artisan test --filter AdminAuthenticationTest` after configuring a test database with the required PDO driver.

## Database foundation

Phase 3 adds the choir domain tables, foreign keys, indexes, model relationships, member and application uniqueness constraints, interview rescheduling history, and administrator activation fields. See the [database relationship diagram](docs/database-erd.md). Apply the schema with `php artisan migrate`; role and permission records are seeded with `php artisan db:seed`.

## Public website

The public site includes home, about, music, videos, events, announcements, gallery, and contact pages. It reads only published content, uses the public Laravel storage disk for media, validates YouTube IDs before embedding, and stores contact messages with a five-per-hour request limit. Site name, tagline, location, contact details, and social links are defined in `config/choir.php` for later management through system settings.

## Membership applications

Applicants can submit the public form at `/membership/apply`. Administrators with application permissions can review, shortlist, schedule or reschedule interviews, record assessments, and make decisions. Approval requires a passed assessment from the latest interview and creates one active member record. Workflow actions are permission checked and written to the audit log. Configure the database and run migrations and seeders before using the workflow:

```sh
php artisan migrate
php artisan db:seed
php artisan test --filter MembershipWorkflowTest
```

## Production and administrator guides

See [deployment and maintenance](docs/deployment.md) for production setup, backups, and updates. See the [administrator guide](docs/admin-guide.md) for membership, content, reports, and audit workflows. Automated tests use an in-memory SQLite database, so the PHP `pdo_sqlite` extension must be installed before running the database-backed suite.
