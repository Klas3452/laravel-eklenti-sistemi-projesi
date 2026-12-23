# ValexAdmin Integration Plan

**Status:** Phase map only. Does not change the master phase sequence or start implementation.

## Phase 02 — Admin shell and Blade extraction

1. Start from the accepted Modular Monolith/Core and Admin contracts. Add the first Admin theme package `valexadmin` using separate files; keep `app.blade.php` as a partial composer only.
2. Extract the shared document head with its per-page dependency order; then header/topbar, logo, sidebar/navigation, content frame, page header/breadcrumb, footer, header controls and overlays as separate partials.
3. Feed menus from a platform contract with nested items, stable IDs, sort order, icon, active-route state, mobile rendering and server-side permission evaluation. Theme renders it; it never decides authorization or trusts menu visibility.
4. Extract reusable component patterns only where source examples repeat. Keep page views separate and map all 126 page examples. Do not create empty component placeholders.
5. Replace visible strings with theme-owned `en`/`tr` translation keys. Connect the locale picker to the independent Admin locale service, and theme switcher preference to Admin user settings.
6. Namespace assets under the Admin theme. Copy only files actually referenced by extracted views and verified runtime dependencies, not the full 28,648-file tree. Validate every selected path, preserve CSS/JS execution order and attribution/licenses, and scope styles. Do not automatically delete duplicates or unused files. Map unresolved/misnamed link targets explicitly before route/view creation.
7. Add Admin theme rendering, navigation authorization, locale, responsive, component and asset regression tests. The HTML page map is the fixture checklist.

## Phase 08 — Theme Engine

Register/validate theme manifest, Admin type, API compatibility, capability/region/component declarations, design tokens, activation/fallback, isolated asset/view resolution, user/Admin preference and compatibility matrix. Theme changing is platform registry behavior, not the source offcanvas switcher alone.

## Phase 08-B dependency

Admin theme contract remains distinct from the Core Storefront Presentation/Layout Engine. ValexAdmin can declare Admin regions/components when supported by the Theme API. Do not change Phase 08-B or force Storefront blocks into the Admin theme.

## Licensing and source integrity

`Readme-Legal.txt` says a valid license is required and links to the standard license and Spruko license details. Before copying/redistributing assets, confirm the project has the appropriate license. Preserve all notices. The supplied source directory remains unchanged by this task.

## Known source issue

The HTML examples repeatedly link to `checkout.html`; the actual file is `check-out.html`. The source mismatch is recorded in the page map and asset map. Do not silently edit the reference source; during Phase 02 map it intentionally or ask whether source correction is desired.

## Inventory readiness

The seven Theme-Reference documents enumerate all 173 available HTML files and all 28,648 files in the supplied source tree. Hash review found 9,693 identical-content groups (21,317 files); preserve every copy until package/build usage and license review. The original `src/html/` folder expected by Gulp is missing, so do not rebuild the HTML from this source directory. Resolve the repeated `checkout.html` → available `check-out.html` demo target during integration without modifying the original theme.
