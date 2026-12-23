# Phase 00 — Architecture and Requirements Freeze

**Status:** Accepted by the user on 2026-12-23. See `PHASE_00_USER_ACCEPTANCE.md`.

## Scope

Inspect the actual Laravel repository and architecture pack; reconcile existing work; specify Core/Plugin, lifecycle, data ownership, surfaces, languages, themes, layout and component contracts; record environment evidence and unresolved decisions. Phase 00 is documentation/decision work. It does not implement the engines.

## Required decisions

- Modular monolith and small Core; commercial capabilities remain plugins.
- Separate Admin and Storefront policy and presentation surfaces.
- `en` baseline and mandatory non-removable `tr` for each independently configured locale system.
- Plugin manifest, compatibility, dependencies, lifecycle and safe data retention.
- Independent theme types and compatibility/fallback rules.
- Core-owned Presentation/Layout contracts and component families.
- Plugin-owned business data and Core-owned runtime/layout data.
- Trusted in-process plugin model with no sandbox claim.

ADRs 0001–0010 were accepted by the user on 2026-12-23. Detailed schema/API fields and remaining operational choices still require review where identified.

## Evidence and deliverables

- [Audit report](PHASE_00_AUDIT_REPORT.md) preserves repository findings and environment evidence.
- [Architecture freeze report](PHASE_00_ARCHITECTURE_FREEZE_REPORT.md) lists proposed contracts and open decisions.
- ADRs 0001–0010 are under `../ADR/`.
- Runtime contracts and catalogs are under `../Architecture/` and `../schemas/`.

## Acceptance checklist

- [x] Laravel lock/vendor report Framework 13.49.0.
- [x] Laragon-selected PHP 8.3.26 directly runs Artisan successfully.
- [x] Composer 2.4.1 directly validates `composer.json`.
- [x] Repository and prior work inventoried; no Git metadata available.
- [x] Proposed Core/Plugin, surface, locale, lifecycle, theme/layout, security and ownership contracts documented.
- [x] JSON Schema proposals and component catalog prepared.
- [x] User accepted ADRs 0001–0010 on 2026-12-23.
- [x] ValexAdmin inventory completed: 173/173 HTML mapped; asset manifest includes all 28,648 files.
- [x] User explicitly accepted Phase 00; acceptance recorded in `PHASE_00_USER_ACCEPTANCE.md`.

Phase 01 is authorized. Do not begin Phase 02 or commercial plugin development outside their planned phase gates.
