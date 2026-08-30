# Architecture Rules

Load-bearing guidance for backend and frontend structure. Full references:
`docs/architecture/backend.md` and `docs/architecture/frontend.md`.

## Applies to

`app/Http/**`, `app/Services/**`, `app/Repositories/**`, `app/Models/**`,
`resources/views/**`

## Hard rules

### Backend: Repository → Service → Controller

1. **Thin controllers.** HTTP only: auth, validation, response shaping. NO
   business logic, NO Eloquent, NO repositories.
2. **Services own business logic.** Inject repositories (and other services).
   Stateless. Named for the operation (`MenuService`, `WorkingHoursService`).
3. **Repositories wrap data access.** Interface in `Repositories/Contracts/`,
   implementation in `Repositories/Eloquent/`. Return Models/Collections/paginators
   — never query builders. Reuse model scopes inside repositories.
4. **Only create a repository where queries are non-trivial/reused** — never
   one-per-model that just forwards `Model::all()`.
5. **Dependencies point down only:** Controller → Service → Repository →
   Model. Never call Eloquent from a Controller.
6. **Filament bypasses controllers** — resources/forms use Models and shared
   Services. Shared business rules (offer_price < price, single is_main) MUST
   live in a Service/model hook used by both admin and public paths.
7. **Cache at service/repository level**, invalidated on model events.

### Frontend: Blade components + Alpine + Tailwind

1. **Reusable UI lives in `resources/views/components/`**, named after the
   design system (dish-card, section-heading, price, badge). Props-in, slots.
2. **No business logic in Blade** — data arrives pre-resolved via View Models
   (DTOs) returned by Services. Blade renders; Services think.
3. **Class-based components** for logic; anonymous Blade files for pure
   presentational.
4. **Alpine only for small interactions** (menu toggle, filter chips, slider),
   scoped to the smallest element. Never render SEO-critical content (menu
   items) via JS.
5. **Currency/formatting in one shared helper** — never repeated in templates.
6. **RTL-native** — logical properties only (also enforced by
   `design-system.md`).

## Filament v5 specifics

1. **Translatable:** official spatie plugin is v3-only. Use
   `lara-zeus/spatie-translatable` v2 (registered in `AdminPanelProvider`).
   Resources use its `Translatable` traits + `LocaleSwitcher`. Form fields for
   translatable attributes hold the **active locale's plain string** — never
   `{ar, en}` arrays.
2. **Editing BelongsToMany pivot rows** (e.g. `branch_product`) requires a pivot
   model extending `Pivot` with `$incrementing = true`, an `id` PK on the pivot
   table, and a `HasMany` relationship for the repeater (`Product::branchOverrides`).
   The plain `BelongsToMany` (`branches()`) is kept for read-side queries.
3. **User model** implements `FilamentUser` (`canAccessPanel`).
4. **Postgres JSON ordering trap:** NEVER use `->relationship('...', 'name')`
   on a translatable (JSON) column — it generates `ORDER BY name` which Postgres
   rejects. Instead use `->options(fn () => Model::query()->ordered()->get()->mapWithKeys(...))`
   ordered by a plain column (e.g. `id`/`sort_order`), and remove `->sortable()`
   from any column backed by a JSON attribute.
