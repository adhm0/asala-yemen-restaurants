# Frontend Architecture — Blade Components + Alpine + Tailwind

Server-rendered Laravel app with **Blade components**, **Tailwind v4**, and
**Alpine.js** for progressive interactivity. No SPA framework — the project is
a marketing/menu site that benefits from SEO, fast first paint, and simple
deployment. This keeps the frontend clear and scalable without the overhead of
a JS framework.

## Stack & toolchain

- **Server rendering:** Blade layouts + components.
- **Styling:** Tailwind CSS v4 (CSS-first `@theme` in `resources/css/app.css`,
  tokens from `docs/design-system/`).
- **Interactivity:** Alpine.js (declarative, small, server-friendly).
- **Bundling:** Vite (`resources/js/app.js` entry, `@vite` directive).

## Directory structure

```
resources/views/
├── layouts/                  # page shells (layout with header/footer slots)
│   └── app.blade.php
├── components/               # REUSABLE UI components (design-system pieces)
│   ├── navbar.blade.php
│   ├── footer.blade.php
│   ├── dish-card.blade.php
│   ├── category-chips.blade.php
│   └── section-heading.blade.php
├── pages/                    # page templates (hero, menu, contact sections)
│   ├── home.blade.php
│   └── menu.blade.php
└── partials/                 # page-specific fragments (home/*)
```

## Component rules

- **Everything reusable lives in `components/`** — named after the design
  system (see `docs/design-system/05-components.md`): `dish-card`,
  `section-heading`, `price`, `badge`, etc.
- Components are **props-in / slots**: data passed as props, layout via slots.
  No business logic in Blade — it's already resolved by the Service before
  rendering.
- **Atomic naming:** one component = one thing. `price` renders a formatted
  gold price; `dish-card` composes `price`, `badge`, image, title.
- Use **class-based components** for anything with logic/conditionals
  (`php artisan make:component`), anonymous Blade files for pure presentational
  components.
- RTL: components use logical properties (`ps-*`, `pe-*`) — never physical
  `left/right` (enforced by `.ai/rules/design-system.md`).

## View models / DTOs

- Services return **View Models (DTOs)** so Blade templates get typed, flat,
  render-ready data — not raw collections and not `Response` objects.
- Example: `MenuView` with `->categories()`, `->productsFor(Category $c)`.
- This keeps Blade dumb: it renders, the service thinks.

## Alpine.js usage

- For small client interactions only: mobile menu toggle, category filter
  chips, hero slider, "back to top".
- `x-data` scoped on the smallest component, not the whole page.
- Respect `prefers-reduced-motion` (design system motion rules).
- No Alpine for SEO-critical content (menu items must be in initial HTML).

## Data flow (frontend + backend contract)

```
Route → Controller (thin) → Service → View Model → Blade component → render
```

- Controller passes the View Model to the view.
- Components receive props (strings, formatted numbers, resolved flags) — never
  raw models where avoidable, and never raw SQL.

## Currency & number formatting

- Formatting lives in ONE shared helper/class (e.g. a `PriceFormatter` or
  `Money` value object) used by both the service and views. Never repeat
  currency/format logic in templates.
- RTL: currency symbol position depends on `dir` (see
  `docs/design-system/07-menu.md`).

## Images & assets

- Asset paths are resolved through the model accessor / a helper (relative
  storage path → CDN/URL), never hard-coded in Blade.
- Use `loading="lazy"` below the fold, `fetchpriority="high"` for the hero.

## Performance

- Cache the resolved menu View Model; cache compiled Blade is automatic.
- Keep Alpine bundles small — import only what the page needs.
- Defer scripts; no blocking JS in the header beyond Vite.
