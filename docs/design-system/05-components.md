# 05 — Components

Reusable UI components and their anatomy. Build them once, reference by name.
All components are RTL-native (logical properties only).

## Buttons

| Variant | Style |
| --- | --- |
| Primary | `bg-accent` (terracotta), white text, `radius-md`, hover `bg-accent-deep` |
| Ghost | transparent, `text-accent-deep` border `line`, hover `bg-accent-soft` |
| Gold | `bg-gold`, white text, for premium CTAs (e.g. "book a table") |

- Height: `44px` minimum (touch target).
- Padding: `ps-5 pe-6` (RTL: more padding on the icon side).
- Loading state: keep width stable, show spinner inside.

## Navbar

- Sticky top, `surface` with subtle bottom border `line` + `shadow-soft`.
- Contains: brand (logo + name), nav links, language toggle, CTA button.
- Mobile: hamburger opens a full-screen overlay menu with staggered links.
- Nav links use `body` size, `ink` color; active link uses `accent-deep`.

## Footer

- Dark espresso surface (`#201812`), light text.
- Columns: about, quick links, contact, hours.
- Divider lines use `white/10`.

## Hero

- Full-width, full-bleed food image with dark gradient overlay from bottom
  (espresso, 60% → transparent) for legibility.
- Content: eyebrow label (`caption`, `gold`), `display` headline (light),
  `body-lg` lead, CTA row (primary + ghost inverted).
- Text sits `start` (right in RTL), vertically centered.
- Height: `min-h-[560px]` mobile → `min-h-[680px]` desktop.

## Section heading (eyebrow pattern)

```
eyebrow  : caption, gold, uppercase, tracking-wide
heading  : h2, ink, serif display
lede     : body-lg, ink-muted, max-w prose
```

## Dish card

- Surface-raised card, `radius-md`, `shadow-card`, hover `shadow-raised`.
- Structure (reading order): image → name (`h3`) → description (`body-sm`,
  ink-muted) → price row (`gold`, tabular-nums).
- RTL: text block flows right; price row uses `flex justify-between`.
- Optional: "tag" pill top-start over the image (`accent-soft`, `accent-deep`).

## Category chip / tab

- Filter chips for categories: pill `radius-full`, `line` border, `ink`
  text; active = `bg-accent` white text.
- Used to filter the menu without page reload.

## Price badge

- For specials/deals: `gold-soft` background, `gold`-deep text, `radius-full`.
- Standard prices: plain `text-gold`, tabular-nums, `body` size.

## Section divider

- Hairline `line` with a centered decorative element (e.g. `— ✻ —` in gold).
- Use between major sections, not inside them.

## Empty / loading states

- Skeleton blocks use `surface-sunken` with a soft pulse.
- Empty states (no products in a category) show a warm illustration/icon,
  `ink-muted` text, and a suggested next action.

## Language toggle

- Compact pill in the navbar; shows `عربي` / `EN`.
- Switches `dir` and swaps content instantly; no full-screen reload if it can
  be avoided.
