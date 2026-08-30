# 02 — Colors

The palette is warm, earthy, and built around amber/terracotta on cream.

## Semantic tokens

These are the tokens you reference in code. They are mapped to Tailwind CSS v4
theme values in `resources/css/app.css`.

| Token | Hex | Tailwind utility class | Usage |
| --- | --- | --- | --- |
| `surface` | `#FAF6F0` | `bg-surface` | Page background (cream) |
| `surface-raised` | `#FFFDFA` | `bg-surface-raised` | Cards, modals, raised panels |
| `surface-sunken` | `#F1E9DD` | `bg-surface-sunken` | Footers, muted bands, hover fills |
| `ink` | `#2B2118` | `text-ink` | Primary text (espresso) |
| `ink-muted` | `#6B5B4B` | `text-ink-muted` | Secondary text (mocha) |
| `ink-faint` | `#9C8B7A` | `text-ink-faint` | Disabled / placeholder text |
| `accent` | `#C2531A` | `text-accent`, `bg-accent` | Primary accent (terracotta) |
| `accent-deep` | `#8F3D12` | `text-accent-deep` | Accent hover, pressed states |
| `accent-soft` | `#F4DED0` | `bg-accent-soft` | Accent tints, tags, highlights |
| `gold` | `#B8872C` | `text-gold`, `bg-gold` | Prices, ratings, decorative lines |
| `gold-soft` | `#F3E4BE` | `bg-gold-soft` | Gold tint backgrounds |
| `line` | `#E7DCCB` | `border-line` | Hairline borders and dividers |
| `success` | `#4E6B3A` | `text-success`, `bg-success` | Available / open states |
| `danger` | `#B23A2E` | `text-danger`, `bg-danger` | Sold out, errors |

## Color usage rules

1. **Backgrounds** use `surface`, `surface-raised`, or `surface-sunken` only.
   Never use a saturated color as a full background.
2. **One accent per view.** Pick `accent` or `gold` as the single accent — not
   both on the same screen unless one is decorative (e.g. a gold divider line
   beside terracotta buttons).
3. **Text contrast** (WCAG AA, 4.5:1):
   - Body text: `ink` on `surface`.
   - Muted text: `ink-muted` on `surface` (passes AA for normal text).
   - Accent text on light backgrounds: use `accent-deep` (`#8F3D12`) — plain
     `accent` only at display sizes (≥24px).
4. **Buttons:**
   - Primary button: `accent` background, white text, `accent-deep` on hover.
   - Ghost button: transparent background, `accent-deep` text, `accent-soft`
     fill on hover.
5. **Prices** always use `gold` (`text-gold`) so they are instantly scannable.
6. **RTL note:** color use is direction-agnostic; no color changes for RTL.

## Deriving shades

When you need a lighter/darker step of any token, use Tailwind's built-in
shade utilities on the same hue family (e.g. `amber-*`, `stone-*` for warm
neutrals) rather than inventing hex values. The brand hues:

- Warm neutrals → Tailwind `stone`
- Accent family → Tailwind `orange` / `amber`
- Gold family → Tailwind `yellow`

## Dark surfaces

Some sections (footer, hero overlay) use a dark espresso surface for depth.

- Dark surface: `#201812` (espresso-black), decorative text `#EDE3D5`.
- Never place a saturated accent on dark directly; use `gold` for highlights
  and `accent-soft` for fills.
