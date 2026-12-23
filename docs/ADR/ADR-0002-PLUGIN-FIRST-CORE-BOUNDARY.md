# ADR-0002 — Plugin-first Core boundary

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Core provides platform runtime and contracts only. Business capabilities—including products, listings, wanted listings, inventory, cart, checkout, orders, payments, shipping, stores, offers and promotions—are plugins. Core includes Plugin, Theme and Presentation/Layout engines as platform capabilities.

## Rationale
A reusable platform must compose features without fixing one marketplace or commerce domain into its runtime. Stable contracts let plugins be enabled independently.

## Alternatives
- Put commerce in Core: rejected because it couples every deployment to one business model.
- Let plugins modify Core files: rejected because upgrades and isolation become ungovernable.

## Technical consequences
Each plugin declares immutable ID, ownership, API compatibility, surfaces and contributions. Core owns registration and shared contracts. Plugin-to-plugin database access is forbidden by default. Canonical user identity is Core-owned; seller/store/business profiles are plugin-owned.

## Dependencies
ADR-0001, ADR-0005 and ADR-0009; Plugin Engine phases 03–07; platform services phase 09.


## Identity parameter
A vendor ID is an immutable, verified publisher identity. A plugin ID is immutable `<vendor_id>.<plugin_key>` and is unique in the Core registry. Publishers request IDs; Core registry owner verifies/binds them in Phase 03. Never reuse IDs after publisher/plugin removal.
