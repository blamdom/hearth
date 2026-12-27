# Hearth — Paymenter theme + HearthBlocks editor

A production-ready **Paymenter theme** and a **WordPress-style page & block editor** extension for [Paymenter](https://paymenter.org), by [Blamdom](https://blamdom.com).

## What's inside

| Path | What it is |
|------|------------|
| `themes/hearth/` | The Hearth theme — Blade views, Vite/Tailwind 4 assets, admin-editable design tokens (light + dark) |
| `extensions/Others/HearthBlocks/` | The HearthBlocks extension — pages + block registry + Filament admin editor |
| `public/hearth/` | **Pre-built theme assets** (Vite manifest + hashed bundles) — no Node.js required to install |
| `INSTALL.md` | Install, upgrade and rollback instructions |

## Hearth theme

- Warm light / warm dark palettes out of the box; every color token is admin-editable (Admin → Settings → Theme) with live preview
- Native 2-state theme toggle (localStorage-persisted, system-preference default)
- Bricolage Grotesque + Inter self-hosted (woff2 bundled)
- Follows Paymenter's theme contract: `theme.php` settings → CSS variables (`--color-*`, bare HSL triplets)

## HearthBlocks extension

Build pages from configurable sections — add, edit, reorder, clone and remove blocks from the admin panel (Filament 5, auto-registered under *Administration → HearthBlocks Pages*). Published pages appear in the site navigation automatically.

**14 block types (v1.1):**

| Block | Data |
|-------|------|
| Hero, Stats, Features, FAQ, CTA, Rich text, Embed | Admin-entered content |
| **Game catalog** | Live — top-level categories with children or non-hidden products |
| **Pricing** | Live — plans + prices from the product catalog (`products.plans.prices`) |
| Testimonials, Team, Gallery, Logo strip, Text + image | Admin-entered content |

The editor form is generated from the block registry — registering a new `BlockType` class + Blade view makes it appear in the admin UI automatically.

## Requirements

- Paymenter **≥ 1.6** (PHP 8.4, MariaDB 10.4+)
- Node.js ≥ 22.12 **only if** you rebuild theme assets from source (pre-built assets are included)

## Tested

Bed-verified against **Paymenter v1.6.1** (PHP 8.4, MariaDB 10.11, Filament 5): theme renders light + dark with live catalog/pricing data; all 14 block types render; admin editor round-trip (create/edit/reorder blocks) verified; nav injection verified. **Not** production-tested — see INSTALL.md for the honest limits.

## License

© Blamdom LLC. No license file is included yet — contact blamdom.com before redistributing.