# Project Context — Asala Restaurant

Live source of truth for anyone (human or AI) starting work on this project.
Read this first. It explains what was built, how, and the decisions that must
be respected going forward.

> Stack facts: **Laravel 13.29** · **PHP 8.5** · **Filament 5.7** · **Tailwind v4** ·
> **PostgreSQL 18** · **Livewire 4** · **Node 24**

---

## 1. What this project is

A single-tenant restaurant website with:

- A **public landing page** (hero slider, sections, menu, testimonials, contact)
- A **Filament admin dashboard** that controls all landing-page content,
  categories, products, prices, branches, and inquiries
- **Multi-branch** support: each branch has phones, working hours (multi-shift),
  map coordinates, and per-branch product availability/prices
- **Arabic-first (RTL)** with English as a secondary language
- **Localization** via JSON translatable columns (spatie/laravel-translatable)

## 2. What has been done so far

### Foundation
- Fresh Laravel 13 project created at `C:\laravelprojects\asala_res`
- **Laravel Boost** installed and configured (guidelines synced to `AGENTS.md`,
  skills in `.agents/skills/`)
- **Filament 5.7** installed, panel created at `app/Providers/Filament/AdminPanelProvider.php`,
  path `/admin`
- **PostgreSQL connection** configured in `.env`:
  `DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, `DB_PORT=5432`,
  `DB_DATABASE=asala_res`, `DB_USERNAME=postgres`
- Base migrations (users, cache, jobs) applied; migration table created
- Admin user on PostgreSQL: `admin@asala.test` / `password` *(recreate if needed)*
- Frontend: Vite + Tailwind v4 builds cleanly (`npm run build`)

### Documentation (read these)
| Doc | Purpose |
| --- | --- |
| `docs/design-system/README.md` | Design system index |
| `docs/design-system/01-07` | Colors, typography, tokens, components, landing page, menu |
| `docs/architecture/backend.md` | **Repository → Service → Controller** pattern |
| `docs/architecture/frontend.md` | Blade components + Alpine + Tailwind (no SPA) |
| `docs/database-schema-review.md` | *(planned)* Schema review notes |

### Enforced rules (`.ai/rules/`)
- `index.md` — maps file globs → rule files (READ THIS before editing)
- `design-system.md` — frontend tokens, RTL, admin-managed content
- `architecture.md` — layering, thin controllers, services, view models
- `docs/*` referenced from `.ai/rules/*` are **load-bearing**, not decoration

## 3. Approved database schema (v2.1)

Written by the user, reviewed and approved. Source of truth for all migrations.

### Tables (13 + pivots)
1. `restaurants` — brand identity, SEO, `default_currency` (VARCHAR(3))
2. `branches` — locations, coords, `is_main`, `is_active`, soft deletes
3. `branch_phones` — multi-contact per branch (type enum, `is_primary`)
4. `branch_working_hours` — multi-shift (`shift_number`), cross-midnight OK
5. `social_links` — brand social profiles
6. `hero_slides` — carousel media + CTAs, soft deletes
7. `landing_sections` — keyed content blocks (`section_key`), soft deletes
8. `categories` — hierarchical (self-ref `parent_id SET NULL`), soft deletes
9. `products` — price, offer_price, dietary flags, SEO, soft deletes
10. `branch_product` — per-branch availability + price overrides (pivot PK)
11. `product_images` — gallery, `is_primary`
12. `allergens` + `allergen_product` — M2M allergens
13. `contact_messages` — visitor inquiries

### Key rules baked into the schema
- **Translatable fields are `JSON` columns** (e.g. `{"ar":"...","en":"..."}`)
- **Slugs unique with soft deletes:** `UNIQUE (slug, deleted_at)`
- **Indexes:** all FKs + hot query composites
  (`category_id,is_available,sort_order`, `is_featured,is_available,sort_order`,
  `restaurant_id,is_active,sort_order`, `is_read,created_at`)
- **Storage paths are relative** (`media/products/burger.webp`) — resolved via
  accessors/CDN at render time
- `products.category_id` → `RESTRICT`; children → `CASCADE`
- `is_main` single-per-restaurant: app-layer enforcement (model booted hook)

## 4. Architecture decisions (enforced)

- **Backend:** Repository → Service → Controller. Controllers thin, Services own
  business logic, Repositories wrap data access. Filament bypasses controllers
  but shares Services. See `docs/architecture/backend.md`.
- **Frontend:** Server-rendered Blade components + Alpine.js for small
  interactions. Services return View Models/DTOs; Blade stays dumb.
  See `docs/architecture/frontend.md`.
- **Design:** Elegant & warm (amber/terracotta on cream), Arabic-first RTL.
  Design tokens live in `resources/css/app.css` under Tailwind v4 `@theme`.
  See `docs/design-system/`.

## 5. Built code map (models → repos → services → seeders)

### Enums — `app/Enums/`
- `BranchPhoneType` (mobile, landline, whatsapp, hotline)
- `MediaType` (image, video)
- `SocialPlatform` (instagram, tiktok, facebook, x, snapchat)

### Default images / media fallback (NEVER null to frontend)
- Bundled SVG placeholders in `public/media/defaults/` (product, hero, category, logo, favicon, og-image)
- `media_defaults` table — admin-managed per-key overrides (uploaded via Filament, replaces the bundled SVG)
- `MediaService` (`app/Services/MediaService.php`) — `url(?path, defaultKey)` resolves stored path → URL, falls back to admin default → bundled SVG
- `HasMediaDefaults` trait (`app/Models/Concerns/`) — adds `mediaUrl`, `mediaUrlFromPath`, `mediaDefaultUrl` helpers
- Model accessors: `Restaurant::logo_url/favicon_url/og_image_url`, `HeroSlide::media_url/poster_url`, `Category::image_url`, `LandingSection::image_url`, `Product::primary_image_url`, `Allergen::icon_url`
- Filament resource: `app/Filament/Resources/MediaDefaults/` → `/admin/media-defaults`
- `media` disk in `config/filesystems.php` rooted at `public/` (stored paths like `media/products/burger.webp` served directly)

### Models — `app/Models/`
| Model | Notes |
| --- | --- |
| `Restaurant` | Translatable: name, description, meta_* |
| `Branch` | `is_main` single-per-restaurant via `saving` hook; scopes `active`, `main`, `ordered` |
| `BranchPhone` | Casts `type` → `BranchPhoneType` |
| `BranchWorkingHour` | TIME stored as string (no datetime cast — cross-midnight logic needs raw times) |
| `SocialLink` | Casts `platform` → `SocialPlatform` |
| `HeroSlide` | Translatable title/subtitle/cta_text; casts `media_type` → `MediaType` |
| `LandingSection` | Unique `section_key`; translatable title/content |
| `Category` | Self-ref `parent`/`children`; scopes `active`, `root`, `ordered` |
| `Product` | **`availableForBranch(Branch)` scope** = whereDoesntHave pivot marked unavailable (default-available semantics) |
| `ProductImage` | `is_primary` flag |
| `Allergen` | Translatable name |
| `ContactMessage` | Scope `unread` |

All models use Laravel 13 PHP attributes (`#[Fillable([...])]`), `HasTranslations`
from spatie (JSON `$translatable` arrays), and `SoftDeletes` where the schema
specified it. Pivot access via `->withPivot([...])`.

### Repositories — `app/Repositories/`
- `Contracts/MenuRepository` + `Eloquent/EloquentMenuRepository` — menu + featured for branch
- `Contracts/BranchRepository` + `Eloquent/EloquentBranchRepository` — active/main branches, working hours
- Bound in `app/Providers/RepositoryServiceProvider.php` (auto-registered in `bootstrap/providers.php`)

### Services — `app/Services/`
- `MenuService` — returns **`MenuView`/`CategoryView`/`ProductView`** DTOs (in `app/ViewModels/`), applies branch price overrides
- `PriceService` — currency formatting, RTL-aware (Arabic-Indic digits, `ر.س`)
- `WorkingHoursService` — `isOpen(Branch, ?CarbonImmutable)`, handles multi-shift + cross-midnight spillover
- `ContactMessageService` — store + markAsRead

### Factories & Seeders
- Factories for Restaurant, Branch, HeroSlide, LandingSection, Category, Product, Allergen
- `DatabaseSeeder` seeds: admin user, restaurant + social links, 2 branches with phones + hours, hero slides, landing sections, 1 category + 3 products, allergens, contact message

### Tests — `tests/Feature/Services/`
- `WorkingHoursServiceTest` — 7 tests (single/multi shift, cross-midnight, closure)
- `MenuServiceTest` — 5 tests (branch pricing override, availability, fallback, featured)
- `tests/Feature/Filament/ProductResourceTest` — 5 tests (list/create/edit render, validation, translatable create)
- Run: `php artisan test --compact`

### Filament (v5) admin
- **Translatable integration:** official `filament/spatie-laravel-translatable-plugin` is v3-only (abandoned). Using **`lara-zeus/spatie-translatable` v2** (Filament v5 compatible). Registered in `AdminPanelProvider` with locales `['ar', 'en']`. Resources apply `LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable` + page traits + `LocaleSwitcher::make()` header action.
- **`ProductResource`** (`app/Filament/Resources/Products/`) — translatable name/description/SEO, price + `offer_price` (validated `< price` via `lt('price')`), category select, dietary toggles, image gallery repeater (disk `media`, dir `media/products`), allergen checkbox list, branch overrides repeater, soft-delete actions.
- **Pivot schema note:** `branch_product` now has an `id` PK + `timestamps` + `UNIQUE(branch_id, product_id)` instead of composite PK — required so Filament's repeater can edit pivot rows. `BranchProduct` extends `Pivot` with `$incrementing = true`; `Product::branchOverrides()` is a `HasMany` used by the form repeater (the `branches()` BelongsToMany is still used for reads in services).
- **User model** implements `Filament\Models\Contracts\FilamentUser` (`canAccessPanel` returns true — single admin dashboard).

## 6. What's next

- [x] Foundation, docs, DB connection
- [x] Migrations for the 13 tables
- [x] Models + spatie translatable + scopes
- [x] Repositories + Services
- [x] Factories + seeders
- [x] Tests for core services (WorkingHours cross-midnight, Menu branch pricing)
- [x] Default image placeholders + admin-managed media defaults (MediaService, Filament resource)
- [x] Filament v5 resources: `ProductResource` (translatable, gallery, allergens, branch overrides)
- [x] Filament v5 resources: Categories, Branches (phones + shifts), HeroSlides, LandingSections, Restaurants (singular), SocialLinks, Allergens, ContactMessages (inbox)
- [ ] Public Blade views (landing, menu)

## Admin resource map (`/admin`)

| Resource | Group | Notes |
| --- | --- | --- |
| `Products` | Menu | translatable, gallery, allergens, branch overrides repeater |
| `Categories` | Menu | parent/child, image |
| `Allergens` | Menu | translatable, icon |
| `Branches` | Locations | phones + working-hours repeaters, coords |
| `HeroSlides` | Landing | media image/video + poster, CTA |
| `LandingSections` | Landing | keyed content, markdown body |
| `Restaurants` | Settings | **singular** (no list/create; routes to edit page; `getIndexUrl` overridden) |
| `SocialLinks` | Settings | platform enum, ordering |
| `ContactMessages` | Settings | read-only inbox; viewing marks as read |
| `MediaDefaults` | Settings | default images per key |

Translatable resources share `App\Filament\Resources\Concerns\IsTranslatable` (ar/en).

## 7. Commands

```bash
php artisan migrate                 # run migrations
php artisan tinker                  # debug
php artisan test --compact          # run tests
npm run build                       # build frontend
npm run dev                         # vite dev server
vendor/bin/pint --dirty             # format changed PHP files
```
