# 03 — Typography

Typography carries the restaurant's character. Two faces work together: a
**serif display** for headings and a **clean sans** for body and UI.

## Typefaces

| Role | Arabic | Latin |
| --- | --- | --- |
| Display (headings) | **Amiri** or **Noto Kufi Arabic** (weight 700/900) | **Playfair Display** (weights 600/700/800) |
| Body & UI | **Tajawal** or **IBM Plex Sans Arabic** (400/500/700) | **Instrument Sans** (project default, 400/500/600) |

> Confirm the final Arabic webfont availability before building; if a webfont
> CDN is unavailable, fall back to system fonts: `system-ui, -apple-system,
> "Segoe UI", Tahoma` — Segoe UI renders Arabic acceptably on Windows.

### When to use the display face

- Section headings, hero headline, dish names on cards.
- Never for long body copy or prices.
- Arabic display copy needs extra letter-spacing care — Arabic scripts
  generally should **not** get letter-spacing applied (it breaks ligatures);
  instead use heavier weights for emphasis.

## Type scale (fluid)

Use the Tailwind CSS v4 fluid scale. Reference sizes (mobile → desktop):

| Token | Mobile | Desktop | Use |
| --- | --- | --- | --- |
| `display` | 2.25rem | 4rem | Hero headline |
| `h1` | 1.875rem | 2.75rem | Page title |
| `h2` | 1.5rem | 2.125rem | Section heading |
| `h3` | 1.25rem | 1.5rem | Card / dish name |
| `body-lg` | 1.0625rem | 1.1875rem | Lead paragraphs, dish description |
| `body` | 1rem | 1.0625rem | Default text |
| `body-sm` | 0.875rem | 0.875rem | Secondary / meta text |
| `caption` | 0.75rem | 0.75rem | Labels, eyebrow text |

### Arabic optical adjustments

Arabic scripts are denser; when typesetting Arabic:

- Use **1.15–1.3** line-height for Arabic headings vs 1.1 for Latin.
- Arabic body text is comfortable at **0.875–0.9375rem** when Latin would be
  1rem — prefer `body-sm` for Arabic paragraphs where appropriate.
- Increase paragraph spacing slightly in Arabic to preserve readability.

## Line height & letter spacing

- Body: `1.6` line-height.
- Headings: `1.1–1.2` line-height, `-0.01em` letter-spacing for Latin only.
- Prices: tabular figures (`font-variant-numeric: tabular-nums`) so digits
  align in menus and lists.

## RTL and LTR

- The document root uses `dir="rtl"` for Arabic and `dir="ltr"` for English.
- All layout, padding, and icon placement is mirrored via logical properties
  (`ps-*`, `pe-*`, `ms-*`, `me-*`) — never physical `left`/`right` in new code.
- Icons flip their direction automatically for RTL where the glyph is
  directional (arrows, chevrons, phone icons). Non-directional icons do not
  flip.
- Mixed content: wrap Latin numerals/brands in `<span dir="ltr">` when they
  appear inline in Arabic sentences.

## Text contrast

Always `ink` on light surfaces and light text on dark espresso surfaces.
See [colors](./02-colors.md#text-contrast).
