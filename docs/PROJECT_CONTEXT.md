# Asala Restaurant — Project Guide

Start here when beginning work. This guide summarizes the current repository and points to the focused source documents. Treat implementation, migrations, and installed package versions as authoritative if they differ from this guide. Read `docs/PROGRESS.md` for the current stopping point and next work.

## At a glance

- **Product:** single-tenant, Arabic-first restaurant website with public landing/menu pages and a Filament admin dashboard.
- **Stack:** PHP 8.5, Laravel 13, Filament 5, Livewire 4 (admin), Blade + Alpine.js (public), Tailwind CSS 4, Vite 8, PostgreSQL.
- **Locales:** Arabic and English content stored in JSON translatable columns. Public experience is RTL-first.
- **Admin:** `/admin`; manage restaurant/brand data, menu, branches, landing content, hero, media defaults, and contact inquiries.
- **Public routes:** `/` (home), `/menu`, `POST /contact`.

## Read only what your task needs

| Task | Start with |
| --- | --- |
| Any new task / resume | This file, then [`PROGRESS.md`](./PROGRESS.md) |
| Backend layering | [`architecture/backend.md`](./architecture/backend.md), `.ai/rules/architecture.md` |
| Blade, CSS, Filament UI | [`architecture/frontend.md`](./architecture/frontend.md), [`design-system/README.md`](./design-system/README.md), `.ai/rules/design-system.md` |
| Visual design / tokens | The relevant `design-system/01-07` page; token source is `resources/css/app.css` |
| Database/model changes | Relevant migration, model and `.ai/rules/architecture.md`; use Boost schema for actual DB state |
| Filament resource changes | Relevant resource/form/table and the Filament-specific notes below |
| Tests | Relevant test file under `tests/`; test suite uses PHPUnit |

Do not load every document or source file by default. Use the map below to inspect the paths involved in the requested change. `.ai/rules/index.md` maps path globs to mandatory rules before code edits.

## Repository map

```text
app/
  Enums/                         Domain enums
  Filament/Resources/            Admin resources, schemas, tables, pages
  Http/Controllers/              Thin public HTTP endpoints
  Http/Requests/                 Request validation
  Models/                        Eloquent models and model concerns
  Repositories/Contracts/        Repository interfaces
  Repositories/Eloquent/         Query implementations
  Services/                      Business logic and orchestration
  ViewModels/                    Typed data prepared for Blade
resources/views/
  pages/                         Home and menu pages
  components/                    Public UI and <x-layouts.*> layout components
resources/css/app.css             Tailwind v4 theme/tokens and custom styles
routes/web.php                   Public routes
database/migrations/              Database schema history/source
database/factories/,seeders/       Test/demo data and initial setup
tests/                            PHPUnit unit and feature coverage
docs/                             Architecture, design system, this guide
.ai/rules/                        Path-scoped coding and product constraints
```

## Architecture and request flow

Public pages follow **Route → Controller → Service → View Model → Blade**. Controllers stay thin; services own decisions and orchestration. Repositories are used for non-trivial/reused data access only, with contracts in `app/Repositories/Contracts` and Eloquent implementations in `app/Repositories/Eloquent`. Bindings are registered by `RepositoryServiceProvider` in `bootstrap/providers.php`.

Filament resources access models directly, bypassing public controllers. Put shared business rules in reusable services/model behavior, not only in an admin form. The public site uses server-rendered Blade; Alpine is for small progressive interactions, not rendering SEO-critical content.

### Current public flow

- `GET /` → `HomeController` → `LandingService` → `LandingView` → `pages.home`.
- The landing service also uses `HeroService` to produce a `HeroView` from the active `home` hero setting, its gallery, and selected popular categories.
- `GET /menu` → `MenuController` → `MenuService` → menu View Model → `pages.menu`; supports branch pricing/availability and query filtering.
- `POST /contact` → `ContactMessageController` + `StoreContactMessageRequest` → `ContactMessageService`.

## Domain model

Key data groups (confirm exact columns/constraints in migrations):

- **Restaurant and locations:** `restaurants`, `branches`, `branch_phones`, `branch_working_hours`, `social_links`.
- **Menu:** `categories`, `products`, `product_images`, `allergens`, `allergen_product`, `branch_product`.
- **Landing content:** `hero_settings`, `hero_gallery_images`, `hero_setting_category`, `hero_slides`, `landing_sections`.
- **Operations:** `contact_messages`, `media_defaults`, plus Laravel users/cache/queue tables.

Most public-facing multilingual text uses JSON translations via Spatie Translatable. Media paths are relative paths on the configured `media` disk; `MediaService` and `HasMediaDefaults` resolve actual URLs and fallbacks. Do not assume the earlier schema proposal is still complete: migrations now include the hero settings/gallery/category tables.

### Important behavior and traps

- `WorkingHoursService` handles multi-shift hours and cross-midnight spillover; `BranchWorkingHour` keeps SQL TIME values as strings for that logic.
- Product menu availability and branch price overrides are resolved by menu services/model relationships; do not duplicate pricing rules in Blade.
- Branch main-location and product offer-price constraints are documented in their models, service, and admin validation; inspect current code before changing them.
- The branch/product pivot has a surrogate `id` plus timestamps to support Filament repeater editing. `BranchProduct` is an incrementing Pivot model; `Product::branchOverrides()` is the admin write relationship and `branches()` is used for reads.
- Postgres cannot order a JSON-translated name like an ordinary string in common Filament relationship helpers. Use options ordered by plain columns (see `.ai/rules/architecture.md`).
- Public layout components are in `resources/views/components/layouts/`, so `<x-layouts.app>` resolves there; there is no public `resources/views/layouts/` layout convention.
- Hero external/internal links are validated in the form and checked by `HeroService::safeLink()` before rendering.
- Keep frontend additions RTL-native and use the tokens in `resources/css/app.css`; admin-managed copy/media should not be hard-coded into public views.

## Service and View Model index

| Class | Responsibility |
| --- | --- |
| `LandingService` | Assemble restaurant, hero, landing sections, featured products, branches/open status |
| `HeroService` | Resolve active home hero into headline, CTAs, search, popular categories, and three gallery columns |
| `MenuService` | Resolve categories/products, branch availability and price overrides into menu View Models |
| `WorkingHoursService` | Evaluate branch open status across shifts and midnight |
| `SettingsService` | Resolve restaurant, default branch, currency, locale |
| `PriceService` | Currency and locale-aware display formatting |
| `MediaService` | Resolve media paths and layered fallback images |
| `ContactMessageService` | Store and mark visitor messages read |

## Admin resource index

Resources live under `app/Filament/Resources/` and the panel provider is `app/Providers/Filament/AdminPanelProvider.php`.

| Resource | Domain |
| --- | --- |
| Products, Categories, Allergens | Menu catalogue |
| Branches | Locations, phones, working shifts |
| HeroSettings | Main home hero content and popular category selections |
| Hero Gallery | Dedicated sortable table at `/admin/hero-settings/hero-gallery-images` for home hero gallery images |
| HeroSlides, LandingSections | Landing page content records |
| Restaurants, SocialLinks | Brand settings |
| ContactMessages | Inquiry inbox |
| MediaDefaults | Replacement images for built-in fallback keys |

Translatable Filament resources use `lara-zeus/spatie-translatable` v2 and shared `IsTranslatable` concern. Use the current Filament 5 API and sibling resources as examples.

## Frontend and design

- Tailwind v4 is CSS-first; `resources/css/app.css` defines `@theme` values and custom hero styles.
- Visual style is warm cream, terracotta and gold; Arabic-first with RTL layout.
- Use logical spacing/direction utilities (`ps-*`, `pe-*`, `start-*`, `end-*`), shared color/typography tokens, and reduced-motion support.
- Detailed specifications are in [`design-system/README.md`](./design-system/README.md) and its linked pages.
- Vite entries are configured in `vite.config.js`; frontend dependencies are in `package.json` (Alpine.js, Tailwind, Vite).

## Tests and routine commands

Tests are PHPUnit feature tests, especially for services, controllers, and Filament resources.

```bash
php artisan test --compact
php artisan test --compact tests/Feature/Services/MenuServiceTest.php
npm run build
npm run dev
php artisan route:list --except-vendor
```

After PHP edits run `vendor/bin/pint --dirty --format agent`. Do not run migrations or seeders against a shared/production database without explicit context. `DatabaseSeeder` is demo/setup data, not a production-safe deployment action by assumption.

## Documentation maintenance

- Keep this page as a stable, navigable architecture summary, not a chronological work log.
- Update [`PROGRESS.md`](./PROGRESS.md) at a meaningful stopping point: date, completed work, current state, next actions, and verification performed.
- Update a focused architecture/design doc when the underlying convention changes.
- Code and migrations win over statements in docs; reconcile stale documentation when discovered.
