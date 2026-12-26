# Deployment and maintenance

## Runtime requirements

- PHP 8.3 or newer with Laravel's required extensions, including PDO MySQL, fileinfo, GD, mbstring, OpenSSL, and tokenizer.
- Composer 2.
- MySQL 8 compatible database.
- A Linux web server configured to serve only the Laravel `public/` directory.
- Outbound SMTP service for email delivery.

For automated tests, install `pdo_sqlite` as well. The current runtime has PDO MySQL but not the SQLite PDO driver, and this workspace has no MySQL server available for migrations or database-backed tests.

## First production deployment

1. Create the MySQL database and a dedicated account with privileges limited to that database.
2. Deploy the source code outside the web document root. Point the virtual host document root at the project's `public/` directory.
3. Create `.env` from `.env.example`. Set `APP_ENV=production`, `APP_DEBUG=false`, a public HTTPS `APP_URL`, database credentials, and a strong unique `APP_KEY` generated with `php artisan key:generate`.
4. Set `SESSION_SECURE_COOKIE=true`. Configure `MAIL_MAILER`, the SMTP host, port, credentials, `MAIL_FROM_ADDRESS`, and `CHOIR_CONTACT_EMAIL`.
5. Install production dependencies and apply the database schema:

   ```sh
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan admin:create
   php artisan optimize
   ```

   Run `admin:create` interactively from a trusted terminal. Do not put the administrator password in shell history or deployment logs. The production `db:seed` command installs the built-in roles and permissions; it does not create a login account.
6. Make `storage/` and `bootstrap/cache/` writable by the PHP service account. Keep `.env`, source files, and backups outside public access.
7. Confirm HTTPS, administrator login, public forms, a test email, media uploads, and the `/up` health endpoint before announcing the site.

The application currently sends email synchronously. It does not require a queue worker or scheduled task for the implemented notification flow. If background work is added later, configure a supervised queue worker and update this section.

## Updates

- Back up the database and uploaded media before deployment.
- Deploy the reviewed release and run `composer install --no-dev --optimize-autoloader`.
- Run `php artisan migrate --force` for reviewed migrations.
- Run `php artisan optimize` after environment values and code are in place.
- Smoke test public pages, administrator access, uploads, email delivery, and exports.
- Keep a previous release available for code rollback. Database rollback should use a reviewed restore or migration plan; do not run `migrate:rollback` blindly in production.

## Backups

Back up the MySQL database and `storage/app/public` together. Store encrypted copies away from the application server and test restoration regularly. Example commands (replace the placeholders with values from the protected deployment environment):

```sh
mysqldump --single-transaction --routines --triggers DATABASE_NAME > choir-db.sql
tar -czf choir-media.tar.gz -C storage/app public
```

Do not place backup files under `public/` or commit them. Retention and offsite replication should match the choir's recovery needs. To restore, create an empty database, import a verified SQL backup, and restore the media archive to `storage/app/` with the correct service ownership.

## Logs and routine maintenance

- Review Laravel logs for failed mail delivery, authorization failures, and storage/database errors.
- Rotate `storage/logs` and configure server-level monitoring for disk space, database availability, TLS expiry, and `/up` responses.
- Keep PHP, Composer packages, and the operating system patched; review dependency updates before production rollout.
- Verify database and media backups, administrator access, and SMTP delivery on a regular schedule.
- Keep `APP_DEBUG=false` in every public environment. Never send `.env`, passwords, session cookies, or database dumps to support channels.

## Testing before release

```sh
composer validate --no-check-publish
vendor/bin/pint --dirty --format agent
php artisan test
```

The feature suite uses SQLite in memory. Install PHP's `pdo_sqlite` extension before running it. Tests do not replace a production-like MySQL migration check; run migrations against a disposable MySQL database before release.
