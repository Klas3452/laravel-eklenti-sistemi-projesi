# Component Catalog — Proposed v1 Contracts

**Status:** Proposed; final IDs/API versions require Phase 00 user acceptance. Actual third-party vendor namespaces are assigned by publisher; `platform.*` and `plugin.*` IDs below are platform-owned conceptual IDs, not sample third-party publishers.

## Common component record

Every catalog entry is represented by the block/component schema and declares: unique immutable component ID; display name; owner plugin/theme/Core; surface; component contract version; required Platform/UI API; JSON settings schema; supported region IDs; width modes; alignment modes; responsive support and device overrides; compatible theme API/capability requirements; deterministic fallback; accessibility contract; and unit, contract, surface, theme-matrix and security test fixtures appropriate to its behavior. Settings are validated server-side. Admin and Storefront components are not interchangeable by default.

Notation in table: `C/A/F` = content/auto/full_bleed, `G`=grid and `Fix/%`=fixed/percentage widths; `S/C/E/T`=`start/center/end/stretch` alignment; `D/T/M`=desktop/tablet/mobile. Theme compatibility means Theme/UI/Layout API and declared region/component capability matrix. All entries require keyboard/accessibility checks and schema/contract tests; entries with data/actions also require authorization/privacy and failure-state tests.

| Proposed ID | Name | Owner | Surface | Contract / API | Regions | Width / align | Responsive | Fallback and additional tests |
|---|---|---|---|---|---|---|---|---|
| `platform.admin.shell` | Admin Shell | Core + Admin theme | Admin | 1.0 / Admin UI 1 | ADMIN.* | C,G / S,T | D/T/M | Core safe shell; auth boundary, keyboard nav |
| `platform.admin.navigation` | Admin Navigation | Core | Admin | 1.0 / Admin UI 1 | ADMIN.NAV.* | C,G / S,T | D/T/M | Collapsed nav; permission filtering plus route authorization |
| `platform.admin.language-switcher` | Admin Language Switcher | Core | Admin | 1.0 / Locale UI 1 | ADMIN.HEADER.* | C,Auto / S,C | D/T/M | Hide if only one available; required locale invariants |
| `platform.admin.data-table` | Admin Data Table | Core | Admin | 1.0 / Admin UI 1 | ADMIN.CONTENT.* | C,G,Auto / S,T | D/T/M | Accessible paginated list; sorting/filter authorization |
| `platform.admin.form` | Admin Form | Core | Admin | 1.0 / Admin UI 1 | ADMIN.CONTENT.* | C,Auto / S,T | D/T/M | Native controls; validation/error/focus tests |
| `platform.admin.plugin-card` | Plugin Card | Core | Admin | 1.0 / Plugin UI 1 | ADMIN.PLUGINS.* | C,G / S,T | D/T/M | Text status card; permission/action tests |
| `platform.admin.theme-card` | Theme Card | Core | Admin | 1.0 / Theme UI 1 | ADMIN.THEMES.* | C,G / S,T | D/T/M | Generic metadata card; preview fallback |
| `platform.layout.canvas` | Layout Canvas | Core | Admin | 1.0 / Layout UI 1 | ADMIN.LAYOUT.* | C,Container / T | D/T/M previews | Static preview if editor unavailable; safe preview and drag keyboard parity |
| `platform.layout.block-library` | Block Library | Core | Admin | 1.0 / Layout UI 1 | ADMIN.LAYOUT.* | C,G / S,T | D/T/M | Searchable accessible list; registry permission tests |
| `platform.layout.placement-inspector` | Placement Inspector | Core | Admin | 1.0 / Layout UI 1 | ADMIN.LAYOUT.* | C,Auto / S,T | D/T/M | Validated form fallback; settings schema/authorization tests |
| `platform.layout.revision-history` | Revision History | Core | Admin | 1.0 / Layout UI 1 | ADMIN.LAYOUT.* | C,Auto / S,T | D/T/M | Text list; rollback audit and concurrency tests |
| `platform.site.header` | Site Header | Core contract + Storefront theme | Storefront | 1.0 / Storefront UI 1 | HEADER.* | C,Container,Full Bleed / S,C,E,T | D/T/M | Safe theme header; contrast, navigation, overflow tests |
| `platform.site.footer` | Site Footer | Core contract + Storefront theme | Storefront | 1.0 / Storefront UI 1 | FOOTER.* | C,Container,Full Bleed / S,C,E,T | D/T/M | Minimal links; keyboard and locale-link tests |
| `platform.site.language-switcher` | Storefront Language Switcher | Core | Storefront | 1.0 / Locale UI 1 | HEADER.*, FOOTER.* | C,Auto / S,C,E | D/T/M | Hide if only one locale; URL equivalence and preference tests |
| `platform.site.breadcrumbs` | Breadcrumbs | Core | Storefront | 1.0 / Storefront UI 1 | PAGE.* | C,Auto / S,T | D/T/M | Omit if absent; landmark/current-page tests |
| `platform.content.page` | Content Page | Content plugin | Storefront | 1.0 / Block API 1 | PAGE.MAIN | C,Container / S,T | D/T/M | Omit unavailable content; locale/privacy tests |
| `platform.content.article-list` | Article List | Content plugin | Storefront | 1.0 / Block API 1 | HOME.*, PAGE.* | C,G / S,T | D/T/M | Empty state; pagination and translation tests |
| `platform.content.faq` | FAQ | Content plugin | Storefront | 1.0 / Block API 1 | PAGE.* | C,Container / S,T | D/T/M | Plain text list; keyboard/structured content tests |
| `platform.search.form` | Search Form | Search plugin | Storefront | 1.0 / Block API 1 | HEADER.*, HOME.*, PAGE.* | C,Container / S,C,T | D/T/M | Native GET form; locale and query escaping tests |
| `platform.search.results` | Search Results | Search plugin | Storefront | 1.0 / Block API 1 | SEARCH.MAIN | C,G / S,T | D/T/M | Empty state; pagination/index visibility tests |
| `platform.products.featured-grid` | Featured Products | Products plugin | Storefront | 1.0 / Block API 1 | HOME.*, PAGE.* | C,G,Container / S,T | D/T/M | Product links/list; price/currency and cache tests |
| `platform.products.card` | Product Card | Products plugin | Storefront | 1.0 / Commerce UI 1 | PRODUCT.*, HOME.*, PAGE.* | C,G / S,T | D/T/M | Accessible product link; price snapshot/privacy tests |
| `platform.products.filters` | Product Filters | Products plugin | Storefront | 1.0 / Commerce UI 1 | PRODUCT.LIST.* | C,Container / S,T | D/T/M | Query form; filter state and keyboard tests |
| `platform.products.detail` | Product Detail | Products plugin | Storefront | 1.0 / Commerce UI 1 | PRODUCT.DETAIL.* | C,Container,Grid / S,T | D/T/M | Unavailable state; inventory/action authorization tests |
| `platform.listings.grid` | Sales Listings | Listings plugin | Storefront | 1.0 / Listings UI 1 | HOME.*, LISTING.* | C,G / S,T | D/T/M | Listing links/empty state; moderation visibility tests |
| `platform.listings.card` | Listing Card | Listings plugin | Storefront | 1.0 / Listings UI 1 | LISTING.*, HOME.* | C,G / S,T | D/T/M | Text summary; seller privacy and media tests |
| `platform.listings.detail` | Listing Detail | Listings plugin | Storefront | 1.0 / Listings UI 1 | LISTING.DETAIL.* | C,Container,Grid / S,T | D/T/M | Unavailable state; ownership/privacy tests |
| `platform.wanted.feed` | Wanted Requests | Wanted Listings plugin | Storefront | 1.0 / Wanted UI 1 | HOME.*, WANTED.* | C,G / S,T | D/T/M | Empty state; moderation/visibility tests |
| `platform.wanted.offer-panel` | Offer Panel | Wanted Listings plugin | Storefront | 1.0 / Wanted UI 1 | WANTED.DETAIL.* | C,Container / S,T | D/T/M | Hide without capability; authorization/idempotency tests |
| `platform.cart.summary` | Cart Summary | Cart plugin | Storefront | 1.0 / Cart UI 1 | CART.*, HEADER.* | C,Container / S,T | D/T/M | Empty cart; ownership/cache privacy tests |
| `platform.cart.actions` | Cart Actions | Cart plugin | Storefront | 1.0 / Cart UI 1 | PRODUCT.DETAIL.*, CART.* | C,Auto / S,C | D/T/M | Link to cart; CSRF/idempotency tests |
| `platform.store.profile` | Store Profile | Stores plugin | Storefront | 1.0 / Store UI 1 | STORE.* | C,Container / S,T | D/T/M | Unavailable store; owner/privacy tests |
| `platform.store.collection` | Store Collection | Stores + Products contracts | Storefront | 1.0 / Store UI 1 | STORE.* | C,G / S,T | D/T/M | Empty collection; contract and cache tests |
| `platform.account.navigation` | Account Navigation | Identity plugin | Storefront | 1.0 / Account UI 1 | ACCOUNT.* | C,Auto / S,T | D/T/M | Hide for guest; authorization and focus tests |
| `platform.account.profile-summary` | Profile Summary | Identity plugin | Storefront | 1.0 / Account UI 1 | ACCOUNT.* | C,Container / S,T | D/T/M | Minimal profile; personal-data privacy tests |
| `platform.media.gallery` | Media Gallery | Media plugin | Storefront | 1.0 / Media UI 1 | PRODUCT.*, LISTING.*, PAGE.* | C,G,Full Bleed / C,T | D/T/M | Single image/text alt; file safety and keyboard tests |
| `platform.notifications.announcement` | Announcement | Notifications plugin | Storefront | 1.0 / Block API 1 | HEADER.*, HOME.*, FOOTER.* | C,Container,Full Bleed / S,C,T | D/T/M | Omit expired notice; date and translation tests |
| `platform.reviews.summary` | Review Summary | Reviews plugin | Storefront | 1.0 / Reviews UI 1 | PRODUCT.*, STORE.* | C,Auto / S,T | D/T/M | Omit if unavailable; rating semantics and moderation tests |

The catalog is an inventory proposal, not evidence that those plugins or IDs already exist. Vendor-specific implementations receive IDs under their verified vendor namespace and must pass the same contract fields. Widgets are block definitions with a widget capability and the same validation/security rules; they are not a second bypass API.

## Shared UI contract rule

All UI components use the same versioned metadata contract even when their visual implementations differ by surface/theme: menus and navigation, header, notifications/messages, home page blocks, product cards/grids, listing/wanted-listing blocks, store/profile blocks, footer and all other Core or plugin UI. The contract records owner, surface, stable ID/version/API, settings schema, supported regions, responsive/width/alignment behavior, theme compatibility, fallback, accessibility and tests. A plugin provides business data/behavior; Core validates/registers and places; theme adapters render. Cross-surface reuse must be explicitly declared and tested, never assumed.
