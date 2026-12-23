# ValexAdmin Component Map

**Source:** `D:\valexadmin-80\HTML`, inspected read-only. **Theme ID:** `valexadmin`. **Type:** `admin`. **Status:** inventory and proposed extraction map only; no source files or Blade files changed.

## Shared shell evidence

The representative `dist/html/index.html` contains document metadata, Bootstrap stylesheet and main theme assets, a `.app-header`, `.app-sidebar` with `#sidebar`, `.main-menu-container`, main page content, breadcrumb/title patterns, and `.footer`. Other `dist/html` examples vary; the HTML page map records each file separately. The header includes search/control affordances, notification and message tabs/links, flag-based locale dropdown, user/profile menu and theme/switcher controls. Sidebar markup is static demo navigation with nested items. It has no platform/plugin registry or server-side authorization semantics; those come from the future Core menu provider and middleware.

`dist/html/partials/switcher.html` is a separate offcanvas partial containing appearance/layout/direction controls. It is a theme style switcher, not the platform’s Admin/Storefront theme registry. Do not conflate the two. Locale flag UI is also presentation only and requires the Admin locale service.

## Required separate Blade partials

The user-specified starter structure yields **29 common partial files**. `app.blade.php` composes these partials and a page slot; it must not absorb their HTML. Only files backed by source evidence should be created during Phase 02.

| Area | Count | Candidate Blade partials |
|---|---:|---|
| Layout | 1 | `layouts/app.blade.php` |
| Document | 4 | `partials/document/{head,meta,styles,scripts}.blade.php` |
| Shell | 10 | `partials/shell/{header,topbar,logo,sidebar,sidebar-header,sidebar-navigation,main-content,page-header,breadcrumbs,footer}.blade.php` |
| Header controls | 6 | `partials/header/{search,notifications,messages,user-dropdown,language-switcher,theme-switcher}.blade.php` |
| Navigation | 4 | `partials/navigation/{menu,menu-item,submenu,mobile-navigation}.blade.php` |
| Overlays | 4 | `partials/overlays/{modal-container,offcanvas,dropdown-container,loading-overlay}.blade.php` |
| **Total** | **29** | Future extraction candidates, not files created by this task |

Topbar is a proposed named partial of the observed header container; the source does not provide a separate standalone topbar document. Split it only where source markup supports a clean boundary.

## Reusable component families

The target structure names **11 component families**: buttons, cards, forms, tables, alerts, badges, dropdowns, modals, tabs, pagination and charts. Candidate primitives visible in examples include button variants, icon buttons, cards, alert/toast states, badge/status, form controls/select/date/file upload, responsive table/data-table, dropdown, modal, tabs, paginator, chart wrappers and empty/error states. Their actual Blade component count is not established by static markup alone; Phase 02 should extract only repeated, real source patterns, with no empty placeholder files.

## Evidence and responsibility mapping

| Source evidence | Separate target | Platform responsibility |
|---|---|---|
| `<head>` metadata and ordered CSS/JS references in every `dist/html` page | document `head/meta/styles/scripts` | escaping, asset manifest/versioning, CSP policy |
| `.app-header`, brand image variants, flag entries, search, notification/message/profile controls | shell/header controls | user, locale, notification and message data; permission-aware links |
| `#sidebar`, `.main-menu-container`, nested menu entries | sidebar + navigation partials | ordered menu tree, active route, icons, plugin contributions and server authorization |
| page title, breadcrumb and content wrappers | page-header/breadcrumbs/main-content | route/page metadata and translation keys |
| footer markup | shell footer | theme markup; platform-provided links/content |
| `#switcher-canvas` and tab/radio groups | switcher/offcanvas partial and selected components | persists Admin user theme preference through future Admin settings |
| Bootstrap dialog/dropdown/offcanvas/tab markup | reusable overlay/component families | accessibility, keyboard operation, correct state and CSRF where action is submitted |
| Chart and map demo pages | `components/charts` + separate page views | plugin-owned data/API; chart library adapter and safe empty state |

Responsive classes and data attributes are present in the Bootstrap grid and header/sidebar toggles; they are template presentation behavior, not proof of platform responsive contract coverage. Desktop/tablet/mobile rules must be tested against the accepted theme API later.

## What is not present as platform behavior

The HTML examples do not contain Laravel translation keys, authenticated permission enforcement, plugin-registered menu data, Core locale resolution, Admin theme registry, or durable settings. They are source presentation examples only. The planned locale keys and integration seams are in `VALEXADMIN_TRANSLATION_MAP.md` and `VALEXADMIN_INTEGRATION_PLAN.md`.
