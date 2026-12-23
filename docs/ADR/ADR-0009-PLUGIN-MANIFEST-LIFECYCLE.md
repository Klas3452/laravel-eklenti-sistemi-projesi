# ADR-0009 — Plugin manifest and lifecycle contract

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
`plugin.json` is the versioned package declaration validated against `docs/schemas/plugin-manifest.schema.json`. It declares immutable ID/vendor/version, runtime compatibility, surfaces, dependencies/conflicts, scoped capabilities and contribution references. The Core—not the manifest—owns lifecycle state and transition authorization. Proposed states are discovered → verified → installed → enabled ↔ disabled, with failed transitions entering quarantined/recovery state. Uninstall removes runtime registration; purge is separate.

## Rationale
One stable declaration supports deterministic compatibility checks. Keeping state authority in Core prevents a package from self-asserting activation or deleting data.

## Alternatives
- Infer metadata from filenames or Composer namespaces: rejected as incomplete and mutable.
- Let a package declare its own lifecycle state or destructive uninstall: rejected as unsafe.
- Permit automatic dependency updates/scripts during activation: rejected due to supply-chain risk.

## Technical consequences
Manifest paths are relative, normalized and constrained to package root. Contribution IDs are namespaced. Dependencies use explicit plugin IDs and version constraints. Schema validation is supplemented by checks for vendor/ID prefix, file existence, namespace/path safety and dependency cycles. Package install/update is staged, locked, recoverable and audited.

## Dependencies
ADR-0002, ADR-0005, ADR-0007; manifest schema and Plugin Engine phases 03–04; SDK phase 10.


## Manifest version/identity/signature parameter
Platform API uses SemVer `v1.0.0`; manifest ranges target the API line. Immutable vendor ID identifies a verified publisher; plugin ID is `<vendor_id>.<plugin_key>`. The detached package envelope holds Ed25519 signature and SHA-256 digest; it is verified before extraction and is not self-signed by data inside the package. Core registry owner delivers ID and manifest checks in Phase 03.
