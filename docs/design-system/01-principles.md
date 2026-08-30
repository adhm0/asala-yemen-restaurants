# 01 — Design Principles

Four pillars guide every visual and interaction decision for Asala. If a design
question has no obvious answer, return to these pillars.

## 1. Warmth and hospitality

The site should feel like being welcomed into the restaurant itself.

- Use warm neutrals (cream, sand, espresso) as the base of every screen.
- Use amber/terracotta accents sparingly — accents should feel like seasoning,
  not the whole dish.
- Imagery should show real food, warm light, and human hands at work.

## 2. Elegance and restraint

A refined restaurant does not shout.

- One accent color per view. No more.
- Generous whitespace over decorative clutter.
- Typography carries the character — use the serif display face for headings,
  not effects like shadows or gradients.
- Animation is subtle and short (see [motion](./04-tokens.md#motion)).

## 3. Appetite and clarity

The menu and dishes are the heroes.

- Product photos always precede text in reading order.
- Prices are always legible, never hidden behind interactions.
- A product name, description, and price must always read as one unit.

## 4. Arabic-first, RTL-native

Arabic is the primary language and the layout is RTL by default.

- RTL is not an afterthought; every component is designed and mirrored from
  the start (see [typography](./03-typography.md#rtl-and-ltr)).
- Arabic typography gets its own optical size choices — never simply reuse the
  Latin scale.
- English, where present, sits cleanly inside the RTL layout without reflowing
  or breaking alignment.

## Decision checklist

Before shipping any UI, confirm:

1. Does it use tokens instead of raw values?
2. Is there exactly one accent color?
3. Is the content clear without any decoration?
4. Does it read correctly in RTL with Arabic content?
