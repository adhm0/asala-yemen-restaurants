# Project Progress — Asala Restaurant

Last reviewed: 2026-11-08

This is the resumption note. Read `docs/PROJECT_CONTEXT.md` for the stable project map, then use this file to see what is complete and what to do next. Update this file when work reaches a useful stopping point.

## Current state

The core restaurant website and admin are implemented: public home/menu/contact flows, Filament management for the principal content domains, menu/branch services, translatable content, and the configurable home hero with an image gallery and popular categories. Existing architecture and design-system documents remain relevant. The prior project context listed the public language switcher and deployment preparation as open tasks; verify the current implementation before assuming either was addressed.

Recent source additions discovered during this review that were missing from the old context document:

- `HeroSetting`, `HeroGalleryImage`, and `HeroPopularCategory` models and their migrations.
- `HeroService`, `HeroView`, and the `HeroSettings` Filament resource.
- Hero content form supports localized badge/headlines/copy, CTAs, menu search, and selected popular categories.
- Public hero is rendered from a `HeroView` and includes the configured gallery/search/popular category data.
- Hero gallery management is a dedicated Filament table under Landing (`/admin/hero-settings/hero-gallery-images`), so images can be added, edited, toggled, and removed individually. The Hero settings page no longer embeds a gallery repeater.

## Next actions

1. **Public language switching:** inspect locale middleware/routing and navbar. If still absent, implement Arabic/English switching while preserving the current path/query and ensuring translated content updates correctly.
2. **Deployment preparation:** document/verify runtime configuration, database/storage setup, asset build, queue/cache/session behavior, and secure admin access for the chosen host. Do not record credentials in docs.
3. **Bring remaining project docs into agreement:** especially design-system landing-page/menu descriptions and the README, if their content no longer matches the current hero and public UI.
4. **Re-verify test inventory:** run the PHPUnit suite and update the test list only from current test files/results.

## Verification in this review

- The working tree already contains substantial uncommitted application changes (public pages/controllers, hero settings/gallery, service/repository updates, assets, and related tests). These were present before this documentation update; inspect `git status`/`git diff` and preserve them when resuming.
- Read project context, architecture docs, design-system index, rule index and applicable architecture/design rules.
- Inspected current public routes, hero service/model/admin form and view, Composer/npm dependency manifests, and CSS theme source.
- Queried the configured PostgreSQL schema read-only; schema includes the new hero tables.
- Added dedicated hero gallery resource/table with photo previews, localized alt text, visibility toggle, sorting, add/create, edit, row delete and bulk delete.
- Added feature coverage for gallery list, create and edit pages; `php artisan test --compact tests/Feature/Filament/AllResourcesRenderTest.php` passed (4 tests, 16 assertions).
- `vendor/bin/pint --dirty --format agent` passed; `git diff --check` passed.
- Confirmed routes are registered under `/admin/hero-settings/hero-gallery-images`.

## Resume protocol

1. Read `docs/PROJECT_CONTEXT.md` and this file.
2. Inspect Git status/diff before making assumptions about uncommitted work.
3. For the requested paths, consult `.ai/rules/index.md` and read all matching rule files; search `.ai/rules` for relevant domain keywords.
4. Read only directly relevant source, tests, and detailed design docs.
5. After meaningful work, update the current state, next actions, and verification here.
