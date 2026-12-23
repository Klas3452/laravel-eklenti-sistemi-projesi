# ValexAdmin Translation Map

**Theme:** `valexadmin`, Admin only. **Contract:** English (`en`) and Turkish (`tr`); theme strings are owned by the theme and separate from plugin strings. This is an extraction map, not translated runtime files.

All user-visible literal text in the HTML examples must become namespaced Laravel translation keys when extracted. Use the requested Admin key convention, e.g. `admin.navigation.dashboard`; the owning theme package supplies the translation. Plugin keys stay under `plugins.<id>.admin`. Do not place user-facing literals directly in Blade. Preserve non-user-facing HTML attributes/technical IDs; translate accessible labels, validation text and tooltip content too.

| Source text group / UI location | Proposed key family | Notes |
|---|---|---|
| Sidebar main items and nested labels | `admin.navigation.*` | Route/menu data comes from Core/plugin registry; label key is not route authorization. |
| Header search placeholder/clear/no-results | `admin.header.search.*` | Search implementation and permission scope supplied by platform. |
| Notifications and messages tabs, empty states, actions | `admin.header.notifications.*`, `admin.header.messages.*` | Dynamic item content remains owned by the notifying plugin. |
| Profile dropdown and account actions | `admin.header.user.*` | Labels theme-owned; identity fields supplied by Core. |
| Locale switcher labels and accessible names | `admin.header.locale.*` | Locale values from independent Admin locale settings; no hard-coded flag-to-locale assumption. |
| Theme/switcher appearance controls | `admin.header.theme.*` | Includes light/dark, layout, direction, menu/header styles, reset/close. Registry semantics are platform-owned. |
| Page titles, breadcrumbs, generic action buttons | `admin.page.*`, `admin.actions.*` | Page-specific plugin labels remain plugin-owned and are passed as keys. |
| Form labels/help/errors/required/password/upload | `admin.forms.*` | Validation messages follow field owner and Laravel validation conventions. |
| Table sort/filter/pagination/empty state | `admin.tables.*` | Record values are data, not translation strings. |
| Alerts/badges/modals/dropdowns/tabs/offcanvas | `admin.components.*` | Accessible names and status semantics included. |
| Chart/map demo labels and legends | `admin.charts.*` | Real report names/data belong to the owning plugin. |
| Footer legal/version/help text | `admin.footer.*` | License/attribution text must remain accurate and must not be removed. |

## Locale behavior

`en` and `tr` catalogues must be provided separately under the Admin theme package, e.g. `lang/en/admin.php` and `lang/tr/admin.php`. The language dropdown selects an enabled Admin locale and re-renders the current Admin route. It does not select Storefront language. Missing theme keys appear in the owner/surface/locale coverage report; English fallback does not count as completed Turkish coverage. Source template flags demonstrate a UI affordance only and are not canonical locale metadata.

No translation file was created in this inventory-only task. The exact key list is extracted during Phase 02 and reviewed for all 126 application page views.
