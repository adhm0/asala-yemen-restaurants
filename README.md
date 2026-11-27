# Asala Restaurant

Arabic-first, multi-branch restaurant website with a server-rendered public site and a Filament admin dashboard.

## Project documentation

- **Start here:** [`docs/PROJECT_CONTEXT.md`](docs/PROJECT_CONTEXT.md) — architecture, domain map, workflows, paths and project-specific traps.
- **Resume work:** [`docs/PROGRESS.md`](docs/PROGRESS.md) — current stopping point, open tasks and latest verification.
- **Backend:** [`docs/architecture/backend.md`](docs/architecture/backend.md).
- **Frontend:** [`docs/architecture/frontend.md`](docs/architecture/frontend.md).
- **Design system:** [`docs/design-system/README.md`](docs/design-system/README.md).

## Stack

Laravel 13 · PHP 8.5 · Filament 5 · PostgreSQL · Blade · Alpine.js · Tailwind CSS 4 · Vite.

## Local development

Install Composer and npm dependencies, configure `.env` for a PostgreSQL database, then run migrations and build assets:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
npm run build
```

Run the application using the local Laravel/Vite workflow supported by your environment (`composer run dev` or separate application and Vite servers).

## Common checks

```bash
php artisan test --compact
npm run build
php artisan route:list --except-vendor
vendor/bin/pint --dirty --format agent
```

The public site is served at `/`; the Filament panel is at `/admin`. Configure an administrator through the project's approved setup process. Do not use example credentials in production.
