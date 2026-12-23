# Database Architecture and Ownership

**Status:** Proposed; ADR-0005 pending user acceptance. Exact physical schema is deferred to implementation phases.

## Ownership

- **Core:** identity/framework records, roles/permissions, plugin registry/dependencies/lifecycle/migration ledger/verification records, theme registry/settings, locale metadata/surface configuration/user Admin locale, layout/region/revision/placement records, settings, audit and operations.
- **Plugin:** feature domain tables, content translations, plugin-owned migrations, durable domain history and snapshots.
- **Theme:** no business tables. Theme package/config data is registered in Core; assets remain in the package.

Each migration is owned and namespaced by immutable plugin ID or Core. Migration IDs are recorded and migration history is not erased on disable/uninstall. Cross-plugin foreign keys are prohibited by default; use stable IDs plus published contract. A foreign key requires explicit versioned dependency contract and review.

## Durability and deletion

Disable preserves all records/settings/history. Uninstall unregisters runtime and preserves data. Purge is a separate operation after dependency/reference scan, backup, retention check, explicit administrator confirmation and audit event. Orders/payments retain snapshots of names, prices, taxes, currency and status sufficient for history even when source catalogue plugins are unavailable. No cascaded deletion crosses ownership boundaries.

## Layout ownership

Core owns layout definitions, immutable revisions, layout tree, region and placement records. Plugin owns block implementation/settings schema/business data. Theme owns adapters, declared regions and design assets. Disabling a provider marks placements unresolved without deleting them.

## Phase 00 status

These are ownership contracts only. Current repository migrations are Laravel skeleton users/cache/jobs. The live SQLite schema was not read during initial audit. No tables or migrations were changed as part of architecture freeze.

## Physical schema phase assignment

Logical ownership is final: Core owns identity/runtime/locale/theme/plugin/layout infrastructure; each plugin owns its domain data and migrations; themes own no business tables. Physical tables, indexes and database-specific types are designed in their owner phase: Core/Admin identity and settings in Phase 02; plugin registry, dependency and migration ledger in Phases 03–04; layout/placement/revisions in Phase 08-B; foundational and commercial domain tables in Phases 11–14. Phase implementation must not reinterpret ownership or add implicit cross-plugin cascade deletion.
