# Design System Rules

Load-bearing guidance for all frontend work. Full reference lives in
`docs/design-system/` — read it before touching any view, CSS, or Filament UI.

## Applies to

`resources/views/**`, `resources/css/**`, `resources/js/**`, `app/Filament/**`

## Hard rules

1. **No raw values.** Use design tokens only. Tokens are defined in
   `resources/css/app.css` via Tailwind v4 `@theme` and documented in
   `docs/design-system/02-colors.md` and `04-tokens.md`.
2. **RTL-native.** Use logical properties everywhere (`ps-*`, `pe-*`, `ms-*`,
   `me-*`, `start-*`, `end-*`). Never physical `left`/`right` in new code.
   The site is Arabic-first (`dir="rtl"`).
3. **Palette discipline.** Backgrounds only use `surface`/`surface-raised`/
   `surface-sunken`. Text uses `ink`/`ink-muted`/`ink-faint`. Accents use
   `accent`/`accent-deep`/`accent-soft` or `gold`/`gold-soft` — one accent per
   view. Prices always `gold`.
4. **Typography.** Headings use the serif display face; body uses the sans
   face. Follow the scale in `docs/design-system/03-typography.md`. Arabic
   headings must NOT get letter-spacing applied.
5. **Motion.** Respect `prefers-reduced-motion`; durations per
   `docs/design-system/04-tokens.md#motion`.
6. **Content is admin-managed.** Landing page copy, labels, images, categories,
   products, and prices come from the Filament dashboard — never hard-code them
   in views (see `docs/design-system/06-landing-page.md` and `07-menu.md`).
7. **Markdown rendering.** User-editable rich text is stored as markdown and
   rendered through the project's markdown pipeline. Never echo raw HTML from
   admin input.

## Token list (source of truth: `resources/css/app.css`)

`surface`, `surface-raised`, `surface-sunken`, `ink`, `ink-muted`,
`ink-faint`, `accent`, `accent-deep`, `accent-soft`, `gold`, `gold-soft`,
`line`, `success`, `danger`.

When changing a token value, update BOTH `app.css` and
`docs/design-system/02-colors.md`.
