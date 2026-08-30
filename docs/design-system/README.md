# Asala Restaurant — Design System

This is the single source of truth for the Asala Restaurant website's visual and
interaction design. It drives the landing page, the public menu, and the
Filament admin dashboard theming.

The design system is deliberately **elegant & warm**: rich amber and terracotta
tones, a refined serif display face, soft cream surfaces, and generous spacing —
built around an authentic-cuisine feel. The site is **Arabic-first (RTL)** with
English as a secondary language.

## How to use this system

- Every component, token, and pattern below is authoritative.
- Tokens are defined once (see [Tokens](./04-tokens.md)) and referenced by name
  everywhere else. Never hard-code a raw value that has a token.
- Before building or changing any UI, read the matching section so the change
  is consistent with the system.

## Table of contents

| File | Covers |
| --- | --- |
| [01-principles.md](./01-principles.md) | The design pillars that guide every decision |
| [02-colors.md](./02-colors.md) | The full color palette and how to use it |
| [03-typography.md](./03-typography.md) | Typefaces, scales, and RTL/LTR typography |
| [04-tokens.md](./04-tokens.md) | Spacing, radius, shadows, motion, and breakpoints |
| [05-components.md](./05-components.md) | Reusable UI components and their anatomy |
| [06-landing-page.md](./06-landing-page.md) | The landing page sections and content model |
| [07-menu.md](./07-menu.md) | Categories, products, and pricing presentation |

## Related project rules

The `.ai/rules` directory maps these docs onto the codebase so agents and
teammates apply them automatically when touching frontend files.

## Content and copy tone

- Primary language: **Arabic** (Modern Standard Arabic), RTL layout.
- English is optional but must never break the RTL layout.
- Keep copy warm, appetizing, and direct. Prices are shown as plain numbers
  with the local currency (e.g. `15 ر.س` or `15 SAR`) — the currency symbol is
  decided once in the Filament settings, not hard-coded in views.
