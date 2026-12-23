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

- [Project rules](PROJECT_RULES.md)
- [Implementation status](IMPLEMENTATION_STATUS.md)
- [Plugin architecture](Architecture/PLUGIN_ARCHITECTURE.md)
- [Admin and Storefront](Architecture/ADMIN_STOREFRONT.md)
- [Localization](Architecture/LOCALIZATION_ARCHITECTURE.md)
- [Theme architecture](Architecture/THEME_ARCHITECTURE.md)
- [Presentation/Layout](Architecture/PRESENTATION_LAYOUT_ENGINE.md)
- [Database ownership](Architecture/DATABASE_ARCHITECTURE.md)
- [Component catalog](Architecture/COMPONENT_CATALOG.md)
- [Phase 00 freeze report](Phases/PHASE_00_ARCHITECTURE_FREEZE_REPORT.md)
- [Phase 00 final acceptance report](Phases/PHASE_00_FINAL_ACCEPTANCE_REPORT.md)

ADRs 0001–0010 are accepted by the user. Detailed schemas and implementation contracts remain subject to their stated validation. Phase 00 acceptance is recorded in [the user acceptance record](Phases/PHASE_00_USER_ACCEPTANCE.md). Phase 02 remains gated by Phase 01 completion and user acceptance.


## Versioning and package identity

Platform API follows Semantic Versioning and starts at `v1.0.0` (major API line `v1`). Within a major, minor versions add backward-compatible contracts and patch versions correct compatible behavior; a major may break contracts and requires a new accepted migration/compatibility plan. Platform API version is distinct from Laravel and package versions.

`vendor_id` is an immutable, globally unique publisher identity issued/verified by the platform publisher registry. It is not a display name and is never reassigned. A plugin ID is immutable and unique as `<vendor_id>.<plugin_key>`; the registry checks that the ID is bound to that vendor. Package versions use SemVer. Core owns Plugin API registry/validation; publishers request their ID and cannot self-claim a different publisher.

## Package signing and compatibility evidence

Package artifact integrity uses SHA-256 plus detached Ed25519 signature. The signature covers a domain-separated canonical manifest and the SHA-256 artifact digest; key ID resolves to the trusted publisher registry. Signature verification, publisher status/revocation, manifest and compatibility checks happen before archive extraction or PHP execution. In-process code remains trusted-code execution, not a sandbox.

Compatibility declarations are package metadata and state what APIs, capabilities, components and regions a package claims. Automated contract tests are separate evidence. A declaration alone is not certification. Core records test results against exact package/API versions; incompatible required contracts block activation/publishing.

## Shared component contract

All Admin and Storefront UI contributions use the versioned component definition contract: stable ID and owner, surface, version/API, settings schema, supported region, width/alignment modes, responsive capabilities, theme compatibility declaration, fallback, accessibility and test requirements. Header, navigation/menu, notifications, homepage blocks, product cards/grids, listing and wanted-listing blocks, store components and other plugin UI follow this contract. Core owns registration/placement, plugin owns business behavior/data, theme adapter owns visual rendering.

## Decision owners and phase delivery

The final decision closure, accountable role and delivery phase for Platform API, publisher/plugin identity, Ed25519, locales/cookies, theme certification, ValexAdmin UI API, Git and physical database design is recorded in [the final Phase 00 report](Phases/PHASE_00_FINAL_ACCEPTANCE_REPORT.md). Owners are role-based (Core/API owner, publisher registry/security owner, localization owner, Theme Engine owner, repository owner, database/domain owner); they are not individual assignees yet.


## Final closure reference

See [Phase 00 final acceptance report](Phases/PHASE_00_FINAL_ACCEPTANCE_REPORT.md) for decision owners, phase assignments and current acceptance gate.
