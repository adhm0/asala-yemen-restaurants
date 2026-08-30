# 06 — Landing Page

The landing page is composed of sections. **Every section's copy, labels, and
images are managed from the Filament admin dashboard** — nothing on the
landing page is hard-coded except layout scaffolding.

## Section model

The landing page is built from ordered sections, each with an editor-managed
label and content. This is the source of truth the admin dashboard edits:

| Section key | Purpose | Editable fields |
| --- | --- | --- |
| `hero` | Top banner | headline, subheadline, primary CTA label, CTA link, background image, visible/hidden |
| `about` | Story / welcome | eyebrow, heading, body (markdown), image, visible/hidden |
| `specialties` | Signature dishes highlight | eyebrow, heading, 3–6 featured products, visible/hidden |
| `menu` | Full menu preview | eyebrow, heading, CTA to full menu, visible/hidden |
| `testimonials` | Social proof | eyebrow, heading, list of testimonials (name + text + optional rating) |
| `reservation` | Booking CTA | heading, body, CTA label, CTA link, background image |
| `contact` | Info + hours | heading, address, phone, hours, map embed |
| `footer` | Site footer | about blurb, quick links, social links |

## Landing page settings (single record)

- **Site identity:** restaurant name, logo image, favicon.
- **Default language** and available languages.
- **Currency symbol / code** for prices (`ر.س`, `SAR`, `$`, …).
- **Brand accent color** override (optional; defaults to the design system
  palette).
- **Social links** (Instagram, WhatsApp, etc.) shown in navbar/footer.

## Content guidelines

- Hero headline: `display` serif, ≤ 8 words in Arabic, ≤ 6 in English.
- Eyebrows: `caption`, gold, always in title-case Arabic/English respectively.
- Body copy (markdown) supports: bold, links, lists. Render with the project's
  markdown processor; never output raw HTML from admin input.
- All labels default to Arabic; English is a translation of the same field.

## Image rules

- Images are uploaded via the Filament dashboard (S3/local disk), stored
  once, referenced by ID.
- Recommended crops:
  - Hero background: `1600×900` (16:9), min 1200px wide.
  - Dish photos: `800×600` (4:3) or square `800×800`.
  - About image: `1200×800`.
- Provide `alt` text (Arabic) for every uploaded image.
- Lazy-load below the fold; `fetchpriority="high"` + eager for hero image.

## Content priority

1. Admin-managed fields always win over code defaults.
2. If a section is hidden or its content is empty, the section is skipped —
   never show empty scaffolding.

## Wireframe (reading order, top → bottom)

```
[ Navbar ]
[ Hero        : image bg, headline, sub, CTA ]
[ About       : eyebrow, heading, body, image ]
[ Specialties : heading + featured dish cards ]
[ Menu        : heading + category chips + dish cards ]
[ Testimonials: heading + quote cards ]
[ Reservation : CTA band with background image ]
[ Contact     : info + hours + map ]
[ Footer      : dark espresso, links + social ]
```

See [07-menu.md](./07-menu.md) for the menu/categories/products model, which
feeds the `menu` and `specialties` sections.
