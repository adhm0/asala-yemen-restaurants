# Rules Index

Maps file globs to rule files. Read every rule whose glob covers a path in
scope before creating or editing files there.

## Frontend & Design System

| Globs | Rule file |
| --- | --- |
| `resources/views/**`, `resources/css/**`, `resources/js/**`, `app/Filament/**` | `design-system.md` |

## Backend & Architecture

| Globs | Rule file |
| --- | --- |
| `app/Http/**`, `app/Services/**`, `app/Repositories/**` | `architecture.md` |
| `app/Models/**`, `database/migrations/**` | `architecture.md` |

## Frontend

| Globs | Rule file |
| --- | --- |
| `resources/views/**` | `architecture.md`, `design-system.md` |
| `resources/js/**` | `architecture.md`, `design-system.md` |
