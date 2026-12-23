# Architecture — Master Contract

**Status:** Architecture baseline and Phase 00 accepted by the user on 2026-12-23; ADR-0001–0010 remain Accepted. Phase 01 foundation work is in progress.

## Product and runtime

The platform is a Laravel 13 modular monolith. Keep the Core small and stable. Business capabilities are installed as plugins. Admin and Storefront are separate surfaces with distinct routes, middleware, authorization policies, views, assets, themes and locale configuration. The Core owns Plugin, Theme and Presentation/Layout runtimes and their public, versioned contracts.

## Core boundary

Core owns platform bootstrap, identity/authentication primitives, authorization infrastructure, plugin/theme/presentation runtimes, shared localization runtime, settings infrastructure, audit/logging, media abstraction, cache/queue/scheduler integration, API infrastructure and shared contracts. Core does not own product, listing, wanted-listing, inventory, cart, checkout, order, payment, shipping, store, offer, promotion, coupon, review or sector-specific workflows.

## Plugin boundary and lifecycle

A plugin has an immutable reverse-domain ID, a versioned manifest and Platform Plugin API compatibility declaration. Filesystem presence never makes code executable. Verify package identity, signature/checksum, manifest, platform compatibility and dependency graph before install/activation. Registration happens through Core registries and scoped contracts. Hard dependencies, optional dependencies and conflicts are distinct. Disable removes active registrations but preserves data and migration history. Uninstall unregisters runtime contributions and preserves data by default. Purge is a separate audited, backed-up, dependency-checked administrator operation. In-process PHP is not sandboxed; only trusted verified publishers may execute in the initial model.

## Theme and presentation boundary

Admin and Storefront themes have separate registries and activation. Themes control visual presentation, design tokens, layouts, regions and component adapters; they do not own plugin business rules/data. Core Presentation/Layout resolves theme-declared regions, plugin-declared blocks, placements, responsive overrides and immutable layout revisions. Alignment (`start`, `center`, `end`, `stretch`) is independent of width (`content`, `auto`, `container`, `full_bleed`, `fixed`, `percentage`, `grid`). Unsupported required contracts prevent activation/publishing; explicitly optional capabilities use declared fallbacks.

## Localization

Use canonical BCP 47 language tags for locales. `en` is the platform locale baseline and `tr` is mandatory, enabled and non-removable in both surfaces. Admin and Storefront each have independent active locale sets, default, fallback and UI catalogues. Each begins with `en` and `tr`, default/fallback `en`. Admin users may choose an enabled Admin locale. Storefront routes use explicit locale prefixes; a visitor preference is a navigation hint and never overrides an explicit URL. UI catalogues (Core/plugin/theme owned) are distinct from translated user content owned by its feature plugin. Country/market, locale, currency and timezone are independent values.

## Data ownership

Core owns platform runtime tables and the shared layout/revision records. Plugins own business records and plugin migrations. Themes own package assets/configuration, not business data. Cross-plugin access uses stable IDs and published versioned contracts; no direct table coupling by default. Durable business records retain historical snapshots. A disabled or removed provider must not erase placements or historical transactions.

## Required cross-links

- [Project rules](docs/PROJECT_RULES.md)
- [Implementation status](docs/IMPLEMENTATION_STATUS.md)
- [Plugin architecture](docs/Architecture/PLUGIN_ARCHITECTURE.md)
- [Admin and Storefront](docs/Architecture/ADMIN_STOREFRONT.md)
- [Localization](docs/Architecture/LOCALIZATION_ARCHITECTURE.md)
- [Theme architecture](docs/Architecture/THEME_ARCHITECTURE.md)
- [Presentation/Layout](docs/Architecture/PRESENTATION_LAYOUT_ENGINE.md)
- [Database ownership](docs/Architecture/DATABASE_ARCHITECTURE.md)
- [Component catalog](docs/Architecture/COMPONENT_CATALOG.md)
- [Phase 00 freeze report](docs/Phases/PHASE_00_ARCHITECTURE_FREEZE_REPORT.md)

ADRs 0001–0010 are accepted by the user. Detailed schemas and implementation contracts remain subject to their stated validation. Phase 00 acceptance is recorded in `docs/Phases/PHASE_00_USER_ACCEPTANCE.md`. Phase 02 remains gated by Phase 01 completion and user acceptance.
