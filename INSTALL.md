# Installing Hearth + HearthBlocks

Tested against Paymenter **v1.6.1** (PHP 8.4, MariaDB 10.11). Paymenter ≥ 1.6 required.

## 1. Theme

1. Copy `themes/hearth/` into your Paymenter installation's `themes/` directory.
2. Copy the pre-built `public/hearth/` directory into your installation's `public/` directory.
   *(Prefer building from source? Node ≥ 22.12: `cd themes/hearth && npm install && npm run build` — this regenerates `public/hearth/`.)*
3. Admin panel → **Settings → Theme** → select **Hearth**. Every color token (light + dark), logo display, home-page text and custom CSS are editable there with live preview.

## 2. HearthBlocks extension

1. Copy `extensions/Others/HearthBlocks/` into your installation's `extensions/Others/` directory.
2. Admin panel → **Extensions** → install/enable **HearthBlocks**. Enabling runs the migrations (`ext_hearth_pages`, `ext_hearth_blocks`).
3. Admin panel → **Administration → HearthBlocks Pages** → create a page, add blocks (each block type shows its own fields), reorder by drag, save.
4. Published pages appear in the site navigation and at `/pages/{slug}`.

## Upgrading

1. Replace `themes/hearth/` (and `public/hearth/`, or rebuild).
2. Replace `extensions/Others/HearthBlocks/`.
3. Run new migrations if the release adds any: `php artisan migrate --path=extensions/Others/HearthBlocks/database/migrations --force`.
4. Admin panel → clear caches (or `php artisan optimize:clear`).

## Rollback / uninstall

1. Admin panel → **Extensions** → disable/uninstall **HearthBlocks** (uninstall rolls back its migrations).
2. Delete `extensions/Others/HearthBlocks/` and `themes/hearth/` (and `public/hearth/`).
3. Switch the theme back in Admin → Settings → Theme.

No core Paymenter files are modified by either component.

## Honest limits (v1.0/v1.1)

- Bed-tested only (temporary containerized Paymenter v1.6.1 install) — **not** production-tested.
- Blocks consume the Paymenter theme contract (`--color-*` CSS variables, bare HSL triplets, `hsl(var(...))` wrapping). They follow any theme that emits those variables; exotic themes may need small tweaks.
- Saving a page rewrites its block rows in sort order (block ids regenerate — nothing references them externally).
- Rich-text/embed blocks render raw HTML as entered — restrict editing to trusted administrators.
- Permissions (`admin.hearthblocks.*`) are registered but the Filament panel's admin-role gate does the actual locking in v1.
- No drag-and-drop canvas; the editor is a structured repeater (add/edit/reorder/clone/remove).