# ADR-0005 — Plugin-owned data and migrations

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Core owns platform/runtime tables; each plugin owns its business tables, migrations and content translations. Themes own packaged presentation assets/configuration only. Disabling or uninstalling never implicitly deletes plugin data. Cross-plugin relations use stable IDs and published contracts; foreign keys across plugin ownership require an explicit versioned dependency decision.

## Rationale
Independent plugin lifecycle must not silently destroy records or couple domains to another plugin’s schema.

## Alternatives
- One shared generic business schema: rejected because ownership and lifecycle become ambiguous.
- Cascade-delete plugin data on uninstall: rejected as irreversible and unsafe.
- Arbitrary cross-plugin foreign keys: rejected as hidden coupling.

## Technical consequences
Core tracks plugin-scoped migration IDs and lifecycle history. Durable orders/payments retain snapshots needed after catalogue removal. Purge is a distinct, audited operation requiring dependency scan, backup and explicit administrator authorization.

## Dependencies
ADR-0002 and ADR-0009; database architecture; lifecycle phase 04 and backup/update phase 16.


## Physical schema ownership phases
Core/Admin identity and settings schema belongs to Phase 02; plugin registry/dependency/migration ledger to Phases 03–04; Core layout tables to Phase 08-B; feature plugin schemas to Phases 11–14. Domain owners choose indexes and physical types within the accepted ownership contract.
