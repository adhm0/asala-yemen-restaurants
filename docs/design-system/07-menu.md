# 07 — Menu: Categories, Products, and Prices

The public menu and the `specialties`/`menu` landing sections are driven
entirely by **categories** and **products** managed in the Filament dashboard.

## Data model

### Category

| Field | Notes |
| --- | --- |
| `name` | Arabic default + optional English translation |
| `slug` | URL-friendly identifier, unique |
| `description` | Optional, markdown |
| `icon` | Optional emoji/icon shown on category chips |
| `sort_order` | Controls display order |
| `is_active` | Hides the category and its products from the public site |
| `featured` | Marked categories surface in the `specialties` landing section |

### Product

| Field | Notes |
| --- | --- |
| `name` | Arabic default + optional English translation |
| `description` | Optional, markdown |
| `category_id` | Belongs to one category |
| `price` | Decimal, stored in the app currency |
| `old_price` | Optional original price for a "special" badge |
| `image` | Dish photo (4:3 or square) |
| `is_active` | Shows/hides the dish publicly |
| `is_featured` | Featured dishes appear in the `specialties` section |
| `sort_order` | Controls order within its category |
| `tags` | Optional labels, e.g. "نباتي / Vegetarian", "حار / Spicy" |

## Display rules

- **Categories render as filter chips** (see
  [category chip](./05-components.md#category-chip)). Default view shows all
  active products.
- **Products render as dish cards** (see
  [dish card](./05-components.md#dish-card)). Sort by `sort_order`, then name.
- A category with no active products is not shown.
- A product with `old_price` shows a **price badge** (`special`) next to the
  current price.
- Prices always use the `gold` color + tabular numerals, formatted with the
  currency set in Landing Page Settings.

## Pricing details

- Stored as a decimal (e.g. `15.50`); formatting (thousands separators,
  currency symbol, decimals) is decided centrally in one Blade/format helper,
  not repeated in views.
- Prices shown without trailing `.00` when the value is a whole number, with
  two decimals otherwise.
- RTL: the currency symbol sits to the **left** of the number in Arabic
  (`١٥ ر.س`), the standard convention — verify with the `dir` and format
  accordingly.

## Admin dashboard (Filament) mapping

| Public entity | Filament resource |
| --- | --- |
| Categories | `CategoryResource` |
| Products | `ProductResource` (with category select, price, image upload) |
| Landing sections | `LandingSectionResource` (or a settings page per section) |
| Site settings | `SiteSettings` settings page |
| Testimonials | `TestimonialResource` |
| Users | default `UserResource` (admins) |

Relationships:
- `Product belongsTo Category` (one product → one category).
- `Category hasMany Product`.
- Landing `specialties`/`menu` sections read active products directly.

## Menu section link

The `menu` landing section links to either:
- the landing page's inline menu block (if all products fit), or
- a dedicated public `/menu` page with the same category chips + cards.

Decide once at build time and keep the data flow identical.
