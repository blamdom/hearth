# Installing Hearth + HearthBlocks

Tested against Paymenter **v1.6.1** (PHP 8.4, MariaDB 10.11). Paymenter ≥ 1.6 required.

## Which download do I need?

Each release ships two zips:

- **`hearthblocks-extension-<version>.zip`** — the HearthBlocks extension only.
  Upload it via **Admin panel → Extensions → Upload** (Paymenter's native installer).
  This is the recommended way to install the extension.
- **`hearth-full-<version>.zip`** — the complete bundle: theme + extension + pre-built assets + docs.
  Use it for **manual** installation (copying files). Paymenter has no native theme uploader, so the
  theme is always installed by copying files.

> **Do not upload the full bundle as an extension.** The bundle is a directory tree for manual copying,
> and its extension files sit three levels deep (`extensions/Others/HearthBlocks/`). Paymenter's
> extension uploader only looks for the extension class at the zip root or one level down, so uploading
> the bundle fails with *"No valid extension files found in the provided path."* Use
> `hearthblocks-extension-<version>.zip` for the native upload.

## 1. Theme (manual — no native uploader)

1. Copy `themes/hearth/` into your Paymenter installation's `themes/` directory.
2. Copy the pre-built `public/hearth/` directory into your installation's `public/` directory.
   *(Prefer building from source? Node ≥ 22.12: `cd themes/hearth && npm install && npm run build` — this regenerates `public/hearth/`.)*
3. Admin panel → **Settings → Theme** → select **Hearth**. Every color token (light + dark), logo display, home-page text and custom CSS are editable there with live preview.

## 2. HearthBlocks extension

### Option A — native upload (recommended)

1. Download `hearthblocks-extension-<version>.zip` from the release page.
2. Admin panel → **Extensions → Upload** → select the zip. Paymenter extracts it, detects the
   `HearthBlocks` extension class, copies it to `extensions/Others/HearthBlocks/`, and runs the
   installer (migrations `ext_hearth_pages`, `ext_hearth_blocks`).
3. Admin panel → **Extensions** → ensure **HearthBlocks** is enabled.
4. Admin panel → **Administration → HearthBlocks Pages** → create a page, add blocks (each block type
   shows its own fields), reorder by drag, save.
5. Published pages appear in the site navigation and at `/pages/{slug}`.

### Option B — manual copy

1. Copy `extensions/Others/HearthBlocks/` into your installation's `extensions/Others/` directory.
2. Admin panel → **Extensions** → install/enable **HearthBlocks**. Enabling runs the migrations.
3. Then follow steps 4–5 of Option A above.

## Upgrading

1. Replace `themes/hearth/` (and `public/hearth/`, or rebuild).
2. Replace `extensions/Others/HearthBlocks/` — or re-upload the extension zip; Paymenter detects the
   existing install and runs its upgrade path.
3. Run new migrations if the release adds any: `php artisan migrate --path=extensions/Others/HearthBlocks/database/migrations --force`.
4. Admin panel → clear caches (or `php artisan optimize:clear`).

## Rollback / uninstall

1. Admin panel → **Extensions** → disable/uninstall **HearthBlocks** (uninstall rolls back its migrations).
2. Delete `extensions/Others/HearthBlocks/` and `themes/hearth/` (and `public/hearth/`).
3. Switch the theme back in Admin → Settings → Theme.

No core Paymenter files are modified by either component.

## Honest limits (v1.0/v1.1)

- Bed-tested only (temporary containerized Paymenter v1.6.1 install) — **not** production-tested.
- Blocks consume the Paymenter theme contract (`--color-*` CSS variables, bare HSL triplets,
  `hsl(var(...))` wrapping). They follow any theme that emits those variables; exotic themes may need small tweaks.
- Saving a page rewrites its block rows in sort order (block ids regenerate — nothing references them externally).
- Rich-text/embed blocks render raw HTML as entered — restrict editing to trusted administrators.
- Permissions (`admin.hearthblocks.*`) are registered but the Filament panel's admin-role gate does the actual locking in v1.
- No drag-and-drop canvas; the editor is a structured repeater (add/edit/reorder/clone/remove).


## v1.0.6 — QC release (build notes)

- **Asset rebuild required.** This release changes `css/app.css` Tailwind
  sources; the bundled `public/hearth/` assets were rebuilt with
  `node vite.js hearth` and are included. If you build from source, run the
  same command after `npm install`.
- **`themes/hearth/scan/` is part of the build.** It is a Tailwind `@source`
  token scan for pages whose Blade source lives elsewhere (blog marketplace
  extension, legal pages). Do not delete it, or those pages lose their
  layout utilities.
- **HearthBlocks 1.1.0** (new "HTML" block type, permission policy, block
  sync transaction). Upgrade by uploading `hearthblocks-v1.1.0.zip` via
  Admin → Extensions → Upload (extension-only zip, class at root).
  Existing pages/blocks are untouched; no migration needed.
- After deploying: `php artisan optimize:clear` (or `view:clear`) and a hard
  browser refresh (asset hashes changed).
- New optional theme settings: "Site links" group — Discord / status / KB /
  contact / about URLs. Empty = the corresponding links hide themselves.
  Set `status_url` to restore the status indicator in the top bar and
  closing CTA (fabricated uptime claims were removed in this version).
