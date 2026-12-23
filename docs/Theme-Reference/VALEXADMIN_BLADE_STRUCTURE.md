# ValexAdmin Blade Structure Proposal

**Status:** Phase 02 integration input only. No Blade files/assets were copied or created by this report task.

Theme identity is `valexadmin`; theme type is `admin`. The template must remain modular. `resources/views/layouts/app.blade.php` composes separate document, shell, header, navigation and overlay partials and yields a page view. Page views remain separate. Repeated UI patterns use reusable Blade components from the 11 families catalogued in `VALEXADMIN_COMPONENT_MAP.md`. Do not produce one giant layout.

## Future structure

```text
themes/Admin/valexadmin/
├── theme.json
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── partials/document/{head,meta,styles,scripts}.blade.php
│   ├── partials/shell/{header,topbar,logo,sidebar,sidebar-header,sidebar-navigation,main-content,page-header,breadcrumbs,footer}.blade.php
│   ├── partials/header/{search,notifications,messages,user-dropdown,language-switcher,theme-switcher}.blade.php
│   ├── partials/navigation/{menu,menu-item,submenu,mobile-navigation}.blade.php
│   ├── partials/overlays/{modal-container,offcanvas,dropdown-container,loading-overlay}.blade.php
│   ├── components/{buttons,cards,forms,tables,alerts,badges,dropdowns,modals,tabs,pagination,charts}/
│   └── pages/{dashboard,authentication,forms,tables,charts,applications,other}/
├── lang/{en,tr}/
├── assets/{css,js,fonts,images,icons,vendor}/
├── tests/
└── README.md
```

The **29** listed shared partial files are backed by source structures or explicit shell boundaries. Component family directories are categories, not empty files. The page map enumerates 126 actual `dist/html` page examples. Upstream icon library documentation HTML is not turned into platform page views.

## Asset loading contract

Keep the observed ordered per-page dependencies in the HTML page map. In the representative `index.html`, the head order is: favicon; Choices bootstrap script; `main.js`; Bootstrap CSS; Valex `styles.min.css`; icons CSS; Waves CSS; Simplebar CSS; Flatpickr CSS; Pickr CSS; Choices CSS; jsVectorMap CSS. Body/page script order follows each source page and is recorded in the map. During Phase 02, extract the common ordered head once and keep page-specific JS after required libraries; do not reorder dependencies without browser verification. Asset URL generation is theme-namespaced and CSS selectors are scoped to the Admin theme.

Keep the original source untouched. Do not plan to copy all 28,648 source files into the Laravel theme. In Phase 02 select only assets actually referenced by the extracted views, plus runtime dependencies proven by CSS/JS imports; preserve source/vendor files in place until usage and license review approves packaging. Report duplicates and unused candidates; do not delete them automatically. Theme implementation must preserve third-party license/notice files.

## Inventory counts (not implemented file counts)

- Shared partial candidates: 29; actual Blade files created in this task: **0**.
- Component family directories proposed: 11; actual Blade component files created: **0**.
- Application page views mapped from built examples: 126; actual page views created: **0**.
- Theme switcher partial mapped separately from the 126 pages.
- Unmapped available HTML: **0 / 173**. Original `src/html` build sources are absent; all page mappings use the available built `dist/html` files.
