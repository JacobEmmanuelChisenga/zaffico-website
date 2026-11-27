# Setup and Deployment Guide

## 1. Local development setup

### Prerequisites

- PHP 8.3+ with the `pdo_pgsql`, `mbstring`, `intl`, `gd` (or `imagick`), `fileinfo`, and `zip` extensions
- Composer 2
- Node.js 20+ and npm
- PostgreSQL 15+

### Steps

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment
cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Edit `.env` and set:

```
APP_NAME=ZAFFICO
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=zaffico_website_db
DB_USERNAME=postgres
DB_PASSWORD=<your password>
FILESYSTEM_DISK=public
```

```bash
# 3. Create the database (if it does not exist), then migrate and seed
php artisan migrate --seed

# 4. Make uploaded files publicly reachable
php artisan storage:link

# 5. Admin logins (created by migrate --seed above; password for both: password)
#    superadmin@zaffico.co.zm — Super Admin (manages users)
#    admin@zaffico.co.zm — Content Editor
#    Production: php artisan zaffico:create-admin --super (min 12-character password)

# 6. Run the app
composer dev                  # or: php artisan serve  +  npm run dev
```

- Public site: <http://127.0.0.1:8000>
- Admin CMS: <http://127.0.0.1:8000/admin>

Open the site at the same address as `APP_URL`. If they differ (for example `localhost` vs `127.0.0.1`), uploaded image previews in the CMS will not load.

### Useful commands

| Command | Purpose |
| --- | --- |
| `composer test` | Run the test suite |
| `vendor/bin/pint` | Format code |
| `php artisan migrate:fresh --seed` | Rebuild the database with sample data (destroys local data) |
| `php artisan pail` | Tail application logs |

## 2. Production deployment

### Server requirements

- Linux server (Ubuntu 22.04+ recommended) with Nginx, PHP 8.3-FPM, PostgreSQL, Composer, and Node.js (only needed for building assets)
- A domain name and SSL certificate (for example Let's Encrypt)

### Deployment steps

```bash
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link        # first deploy only
php artisan optimize            # caches config, routes, views
php artisan filament:optimize   # caches Filament components and icons
```

### Production `.env` checklist

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL=https://<domain>` (must match the live site URL exactly — sitemap and Search Console depend on it)
- [ ] Strong, unique `DB_PASSWORD`
- [ ] Google Search Console: add the property, then set either `GOOGLE_SITE_VERIFICATION` (HTML meta tag method) or `GOOGLE_SITE_VERIFICATION_HTML_FILE` (exact file name Google provides) in `.env`, deploy, and click **Verify** in Search Console. Submit `https://<domain>/sitemap.xml` under **Sitemaps**.
- [ ] SMTP mail settings configured (for password resets)
- [ ] `APP_KEY` generated and kept secret

### Web server

- Point the Nginx document root at the project's `public/` folder.
- Redirect all HTTP traffic to HTTPS.
- Give the web server user write permission on `storage/` and `bootstrap/cache/`.
- Set `client_max_body_size` to at least `25M` so 20 MB document uploads work.
- In `php.ini`, set `upload_max_filesize` and `post_max_size` to at least `25M` as well.

### Queue and scheduler

The app uses the database queue. Run a worker under Supervisor or systemd:

```bash
php artisan queue:work --tries=3
```

And add the scheduler to cron:

```
* * * * * cd /path/to/zaffico-website && php artisan schedule:run >> /dev/null 2>&1
```

### Backups

- Back up the PostgreSQL database daily (`pg_dump`).
- Back up `storage/app/public` (uploaded files) daily.
- Keep backups for 30 days and store at least one copy off the server.
- Test a restore at least once before launch.
