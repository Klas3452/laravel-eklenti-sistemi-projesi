# Project Rules

**Status:** Phase 00 accepted by the user on 2026-12-23; ADR-0001–0010 remain Accepted; Phase 01 is in progress.

1. **Framework:** Keep Laravel Framework `13.49.0` in the existing lock/vendor state. Target major is Laravel 13; do not downgrade or upgrade the major without an accepted ADR and phase. PHP target is `^8.3`; validate the actual runtime before execution/deployment.
2. **Phase gate:** Phase 00 acceptance is recorded in `docs/Phases/PHASE_00_USER_ACCEPTANCE.md`. Phase 01 may proceed. Do not start Phase 02 until Phase 01 meets its completion criteria and is explicitly accepted.
3. **Core:** Keep Core to platform runtime and shared contracts. Products, listings, wanted listings, cart, orders, payments, shipping, stores and other commercial rules belong to plugins.
4. **Surfaces:** Admin and Storefront have separate route groups, middleware, authorization, views, assets, themes and locale settings. Hiding a menu entry is not authorization.
5. **Plugin execution:** A directory or manifest does not authorize execution. Verify manifest, publisher/package integrity, compatibility and dependencies first. Initial in-process PHP is trusted-code execution, not a sandbox.
6. **Lifecycle and data:** Disable preserves records/settings/migration history. Uninstall unregisters runtime but does not purge data. Purge requires dependency analysis, backup, explicit administrator authorization and audit record.
7. **Ownership:** Plugin owns its business data and migrations. Core owns shared runtime/layout records. No arbitrary cross-plugin table access. Themes do not own business data or rules.
8. **Localization:** Admin and Storefront are independently multilingual. `en` is baseline; `tr` is required, enabled and non-removable for each. UI strings and user-content translations have separate ownership and storage.
9. **Theme/layout:** Presentation/Layout is a Core capability. Plugin blocks declare contracts; theme regions and capabilities are declared. Alignment and width are separate; responsive behavior is explicit per device class.
10. **Security and operations:** Validate uploads by content and size; reject unsafe archive paths/links and resource bombs; never execute arbitrary package scripts. Protect secrets and user-specific cache output. Updates must be recoverable.
11. **Schema policy:** JSON Schemas under `docs/schemas/` are proposed v1 contracts pending user acceptance. Runtime-specific rules that JSON Schema cannot express must be implemented by a validator and covered by contract fixtures.
12. **Change scope:** During architecture freeze, edit documentation only. Do not change application source, dependencies, migrations, database, Laravel version or phase state to accepted.
13. **Source of truth:** `docs/ARCHITECTURE.md`, `docs/PROJECT_RULES.md`, `docs/IMPLEMENTATION_STATUS.md`, ADRs and active phase reports, including `PHASE_00_FINAL_ACCEPTANCE_REPORT.md`, must agree. Record unresolved decisions rather than silently resolving user-owned choices.



14. **Platform API:** Semantic Versioning starts at `v1.0.0`; compatibility is checked against the declared API range. Major changes need an accepted migration plan.
15. **Publisher/plugin identity:** Vendor ID is an immutable verified publisher identity; plugin ID is immutable `<vendor_id>.<plugin_key>`. Neither ID is recycled or reassigned.
16. **Package signature:** Require SHA-256 artifact digest and detached Ed25519 publisher signature verified against the trusted publisher registry before extraction/execution.
17. **Locale packages:** Ship `en` and `tr` for both surfaces. Any additional locale is an independently installable package, enabled separately by surface; `en` and `tr` cannot be removed/disabled.
18. **Anonymous locale preference:** Explicit Storefront URL locale always wins. An anonymous preference is a first-party cookie with configurable 1–365 day lifetime, default 180 days.
19. **Theme compatibility:** Manifest declaration is a claim; automated contract/matrix test is separate certification evidence. ValexAdmin targets Admin UI API v1. A Storefront candidate is tested and certified when selected, before activation.
20. **Database:** Core owns platform/runtime/layout records; each plugin owns its domain data/migrations. Physical schema is finalized in its implementation phase, without changing these ownership rules.
21. **Git:** Before Phase 01, repository owner verifies the authoritative remote or approves a backed-up local initialization. Clone/compare in a sibling path where a remote exists; never overwrite the working tree blindly.
