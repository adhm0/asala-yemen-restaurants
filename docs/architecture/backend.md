# Backend Architecture — Repository → Service → Controller

The backend follows a layered pattern: **Repository → Service → Controller**.
It's Laravel-first, pragmatic, and avoids over-abstraction. The goal is clear
boundaries, testable logic, and thin controllers — not ceremony.

## Layering rules

```
Request
   │
   ▼
Controller        — HTTP only: auth, validation, response shape. NO business logic.
   │
   ▼
Service           — Business logic & orchestration: menu resolution, "open now"
   │                logic, price formatting, cross-aggregate operations.
   │                Depends on Repositories (and other services).
   ▼
Repository        — Data access: wraps Eloquent. Returns Models/Collections,
   │                never raw builders leaking to callers.
   ▼
Model / Eloquent  — Persistence layer.
```

Dependencies point **down only**. A Service may inject multiple Repositories.
A Controller may inject Services (and often a single one). Never call Eloquent
directly from a Controller.

## Directory structure

```
app/
├── Http/Controllers/        # thin, HTTP-only
├── Services/                # business logic
│   ├── Menu/MenuService.php
│   └── ...
├── Repositories/
│   ├── Contracts/           # interfaces
│   │   └── MenuRepository.php
│   └── Eloquent/            # implementations
│       └── EloquentMenuRepository.php
└── Models/
```

## Repository

- One repository **per aggregate / hot data path** — NOT one per model.
  Create one where queries are non-trivial or reused (menu, products, working
  hours). Don't create a repo that just forwards `Model::all()`.
- Interface in `Contracts/`, Eloquent implementation in `Eloquent/`. Bind in a
  service provider:
  ```php
  $this->app->bind(MenuRepository::class, EloquentMenuRepository::class);
  ```
- Methods return `Model`, `Collection`, `LengthAwarePaginator`, or `null` —
  never a query builder.
- Reuse Eloquent **scopes** defined on the model (e.g. `availableForBranch`,
  `openNow`) inside repositories. Business rules live in the model scope or
  service; the repository composes them.

### When NOT to use a repository

- A one-off simple lookup (`find($id)`) with no reuse → just use the model in
  the service. Avoid the "repository for everything" anti-pattern.

## Service

- Holds the business logic and orchestrates repositories.
- Named for the operation: `MenuService`, `WorkingHoursService`,
  `ContactMessageService`.
- Stateless: no properties mutated across calls; inject dependencies via
  constructor.
- Returns plain data / DTOs / view-ready payloads — not `Response` objects.
- Where a returned shape is consumed by views, consider a **View Model /
  DTO** (see frontend doc) instead of a fat array.

### Example boundary

- `MenuService->menuForBranch(Branch $branch): MenuView` — resolves
  categories + available products (via repo), applies price overrides from
  `branch_product`, formats currency, and returns a structured result.
- "Open now" badge logic lives in `WorkingHoursService`, driven by a
  `branch_working_hours` repository. The cross-midnight rule from the schema
  doc is a **service concern**.

## Controller

- Thin: validate (FormRequest), call one service method, return a response.
- No Eloquent, no repositories, no business rules.
- HTTP exceptions (`Abort::`) belong here.

## Filament admin boundary

Filament **Resources and Forms bypass the Controller layer** — they operate on
Models directly. That's intentional and correct. Business logic shared with the
public site (e.g. price override resolution) should still live in a Service so
both the admin and public site call the same code.

## Caching

- Cache at the **service/repository** level, not in controllers.
- Menu tree is small and read-heavy — cache it (e.g. `Cache::remember('menu',
  now()->addMinutes(30), fn () => ...)`), invalidated on model `saved`/`deleted`
  events.

## Validation of money & constraints (from schema doc)

- `offer_price < price` — enforce in the Service (or model validation) used by
  both Filament and public paths.
- `is_main` single-per-restaurant — enforce in a Service / model hook so the
  rule is shared, not duplicated in the form.

## Testing

- Unit-test **Services** with mocked repositories (or in-memory fakes) — this
  is where business rules live and where tests give the most value.
- Repositories: test against the real DB (feature tests) since they're thin
  query wrappers.
- Controllers: feature tests hitting the HTTP route end-to-end.
