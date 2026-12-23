# Admin and Storefront Surfaces

**Status:** Proposed; ADR-0003 pending user acceptance.

Admin uses `/admin`, dedicated middleware, server-side permissions, views/assets and independently selected Admin theme/locale. Its core menu is dashboard, settings, users, plugins, themes and system health/logs; plugins register their own namespaced contributions. Admin locale preference is per administrator and restricted to enabled Admin locales.

Storefront serves public/customer/member pages with independent route/middleware/view/assets/theme/locale policy. Every public page URL has an explicit `/en/...` or `/tr/...` style locale prefix. Plugin capabilities are declared separately for Admin, Storefront and API. Admin route labels/localization do not change stable route identifiers.

Identity, permission evaluator, settings, translation runtime and media services may be shared implementations, but their surface policy/context is explicit. API is a separate versioned surface and does not inherit Admin session privileges implicitly.
