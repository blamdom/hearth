# Hearth theme — port notes (mechanism map)

Source design: `concepts/07-toggle.html` (approved 2026-12-27, commit 3327b82).
Paymenter reference: `themes/default` @ v1.6.1 (php ^8.3||^8.4, Laravel ^13, Filament 4, Tailwind 4, Livewire 3, Alpine 3).
Bed: E5 `/fast/hearth-bed/` — containerized Paymenter v1.6.1 (docker compose: mariadb + php8.4-cli image with composer+node22), localhost-only :8090, SSH-tunneled for verification. **Temporary — remove container when done (Dominic's authorization 2026-12-27). Production Paymenter untouched.**

## How the default theme works (verified from source, not docs)

- **Layout** `views/layouts/app.blade.php`:
  - `@vite(['themes/<config(settings.theme)>/js/app.js', '.../css/app.css'], config('settings.theme'))` — theme-aware assets.
  - `@include('layouts.colors')` in `<head>` — emits CSS variables from `theme()` settings.
  - **Dark mode is native**: body has `x-data="{ theme: $persist('system').as('theme_mode'), systemDark: matchMedia(...), get isDark() {...} }"` + `:class="{'dark': isDark}"`. localStorage-persisted, system default, live listener. **Our toggle button just writes to this same store** (`@click="theme = isDark ? 'light' : 'dark'"`) — no new persistence machinery.
  - Components: `x-navigation`, `x-navigation.sidebar`, `x-navigation.footer`, `x-notification`, `x-confirmation`, `x-impersonating`. Hooks: `hook('head'|'body'|'footer')`, `hook('pages.home')` in home view.
  - `<main class="mt-16 grow">{{ $slot }}</main>` — component layout (slot-based).
- **Colors** `views/layouts/colors.blade.php`: `theme('key', 'H S% L%')` → `--color-*` vars; `:root` block (light) + `.dark` block (dark). Values pass through `preg_replace('/^hsl\((.+)\)$/', '$1', ...)` + `str_replace(',', '')` so admin-picker `hsl(...)` strings normalize to space-separated. **Keep this exact pipeline for inherited Tailwind views.**
- **CSS** `css/app.css`: `@import "tailwindcss"` + forms/typography plugins + `@custom-variant dark (&:where(.dark, .dark *))` + `@source` globs (views, extensions, **extensions/Others/Pages**) + `@theme` tokens (`--font-sans: Nunito`).
- **JS** `js/app.js`: Livewire + Alpine from vendor ESM, `@alpinejs/anchor`, `@laravel/passkeys`, notification store, 419-reload hook.
- **Theme.php**: `settings` array (NOT `config` — docs are wrong, code is right) → native admin editor at Admin → Settings; `theme('key', default)` helper reads saved values.

## Port plan

1. **Scaffold from default** (`php artisan app:theme:create hearth` in bed, then overwrite) — keeps vite.js root build working (`npm run build hearth` → `public/hearth/`).
2. **layouts/colors.blade.php**: keep their `--color-*` emission (same keys/defaults pipeline → inherited views stay styled) AND add `--hearth-*` vars from the same settings (accent, accent-deep, background, tint, card, ink, ink-2, line + dark counterparts). Single source: admin edits one color set, whole theme moves.
3. **css/app.css**: keep tailwind import + plugins + @theme (swap `--font-sans` to Inter) + append full Hearth CSS. Our CSS keys off `.dark` class (their convention), NOT `[data-theme]` — the concept file's `html[data-theme="dark"]` selectors become `.dark` selectors; variables come from `--color-*`/`--hearth-*`.
4. **layouts/app.blade.php**: keep ALL machinery (vite, colors, livewireStyles/ScriptConfig, hooks, csrf meta, title/og, x-data dark store, `:class="{'dark': isDark}"`, sidebar/impersonating/notification components) — replace body classes, nav, footer, util-bar with Hearth markup. Theme-toggle button in nav: sun/moon via `x-show="isDark"` / `x-show="!isDark"`, click writes `theme`.
5. **components/**: port `navigation` + `navigation.footer` to Hearth; copy the rest from default initially (x-button.primary etc. must keep working for inherited views).
6. **home.blade.php**: Hearth sections (hero/stats/games/pricing/why/CTA) rendered from real Paymenter data ($categories → catalog grid, plans where applicable) + keep `hook('pages.home')`.
7. **Fonts**: extract Bricolage Grotesque + Inter woff2 from the base64 data-URIs in 07-toggle.html → `themes/hearth/resources/fonts/`, @font-face in app.css (proper files, not data-URIs, for a real theme).
8. **Polish order after home**: products/, cart/, auth/, client dashboard (they inherit our shell; restyle per-page later).

## Phase 2 lead (blocks/pages)

`extensions/Others/Pages` exists in the Paymenter repo tree (and is in the default theme's @source glob). **Investigate it before building block CRUD** — integrate or extend rather than reinvent page management. Filament 4 resources auto-register from extensions; Repeater field = add/edit/reorder blocks.

## Workflow

- Develop here (git-tracked): `paymenter/themes/hearth/...`
- Deploy to bed: `rsync -a paymenter/themes/ ron-swanson@192.168.0.173:/fast/hearth-bed/paymenter/themes/`
- Build+verify in bed: `sudo docker compose exec app sh -c "npm install && npm run build hearth"` then activate theme (Admin → Settings or settings table), verify via SSH tunnel `ssh -L 8090:127.0.0.1:8090` + headless Chrome screenshots.
- Teardown when phase complete: `sudo docker compose down -v` + remove `/fast/hearth-bed/`.