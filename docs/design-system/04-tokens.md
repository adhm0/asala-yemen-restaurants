# 04 — Tokens

Tokens are the single source of truth for spacing, radius, shadows, motion,
and layout. Reference them by name; never hard-code raw values.

## Spacing scale

Base unit `4px`. Use Tailwind's spacing utilities (`p-*`, `m-*`, `gap-*`).

| Token | Value | Common use |
| --- | --- | --- |
| `space-1` | 4px | Tight gaps between inline elements |
| `space-2` | 8px | Icon/text gaps |
| `space-3` | 12px | Compact card padding, small gaps |
| `space-4` | 16px | Standard card padding |
| `space-6` | 24px | Section internal padding |
| `space-8` | 32px | Large card / panel padding |
| `space-10` | 40px | Section vertical rhythm |
| `space-16` | 64px | Page section spacing (mobile) |
| `space-24` | 96px | Page section spacing (desktop) |

## Radius

| Token | Value | Use |
| --- | --- | --- |
| `radius-sm` | 6px | Buttons, inputs, tags |
| `radius-md` | 10px | Cards, image frames |
| `radius-lg` | 16px | Modals, featured cards, hero image |
| `radius-full` | 9999px | Pills, avatars, price badges |

## Shadows

| Token | Value | Use |
| --- | --- | --- |
| `shadow-card` | `0 1px 2px rgb(43 33 24 / 0.06), 0 4px 12px rgb(43 33 24 / 0.06)` | Resting cards |
| `shadow-raised` | `0 8px 24px rgb(43 33 24 / 0.12)` | Modals, dropdowns, hover cards |
| `shadow-soft` | `0 1px 3px rgb(43 33 24 / 0.08)` | Subtle floating elements |

## Motion

Keep it short and natural — elegance over spectacle.

| Token | Duration | Curve | Use |
| --- | --- | --- | --- |
| `ease-fast` | 120ms | ease-out | Color/hover states |
| `ease-base` | 200ms | ease-in-out | Transitions, toggles |
| `ease-slow` | 320ms | cubic-bezier(0.22, 1, 0.36, 1) | Reveals, hero, section entrances |

Rules:

- Hover states change within `ease-fast`; layout shifts with `ease-base`.
- Entrance reveals: fade + translate up by `12–16px`, `ease-slow`, with a
  slight per-item stagger (`40–60ms`).
- Respect `prefers-reduced-motion`: disable all non-essential animation.
- Do not animate decorative elements on every scroll — one entrance per
  section is enough.

## Breakpoints & container

| Breakpoint | Tailwind | Min width |
| --- | --- | --- |
| Mobile | `sm` | 640px |
| Tablet | `md` | 768px |
| Desktop | `lg` | 1024px |
| Wide | `xl` | 1280px |

- Max content width: `1200px` (`max-w-6xl` + padding), centered.
- Grid: 12-column desktop, collapsing to single column on mobile.
- Section horizontal padding: `space-4` mobile, `space-8` desktop.

## Direction & RTL

- Use **logical properties** everywhere: `ms-*`/`me-*`/`ps-*`/`pe-*`/`start-*`/
  `end-*`. Do not use physical `left`/`right` in new code.
- The layout flips automatically when `dir` changes.
- Ensure sticky headers, scroll-to-top, and progress bars mirror correctly.

## Focus & accessibility

- Visible focus ring on all interactive elements:
  `outline: 2px solid #8F3D12; outline-offset: 2px` (accent-deep).
- Minimum touch target: 44×44px on mobile.
- Contrast: follow [colors > text contrast](./02-colors.md#text-contrast).
