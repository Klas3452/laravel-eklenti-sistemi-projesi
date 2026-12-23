# Plugin Architecture and Manifest Contract

**Status:** Proposed; ADR-0009 pending user acceptance. Normative schema: `../schemas/plugin-manifest.schema.json` (draft contract version 1.0).

## Identity and package structure

Immutable plugin ID uses lowercase reverse-domain segments: `<vendor>.<name>`; `vendor` is the exact first ID segment. Plugin version follows SemVer. Platform Plugin API is independent of plugin version. Composer dependencies are not installed automatically from an upload. Package-relative contribution paths must stay inside the verified package root.

## Manifest fields

The schema requires schema version, identity, vendor, name/version/type, platform API/Laravel/PHP constraints, surface booleans, provider entrypoint, routes, menus, settings, migrations, translations, blocks, widgets, events and lifecycle declarations. Dependencies, optional dependencies and conflicts use stable plugin IDs with Composer-style version constraints. Permissions are namespaced. Contribution IDs are unique and namespaced. Validation requires both JSON Schema validation and runtime checks (ID/vendor match, referenced files exist, path containment, class/contract compatibility and dependency graph).

The schema does not prove publisher trust, signatures, API behavior or file safety. Package verifier must check signature/checksum and archive contents before install. Example IDs and publisher metadata in examples are illustrative only and are not reserved or trusted identities.

## Lifecycle authority and preservation

Core owns state: discovered → verified → installed → enabled ↔ disabled. Quarantine/recovery captures verification/activation/update failures. Transition requires integrity, platform compatibility and dependency checks. The manifest declares contribution/handler IDs, not permission to set state. Disable unregisters active runtime contributions and preserves records/settings/migration ledger. Uninstall unregisters runtime and preserves data. Purge is a separate explicit, audited, backed-up, dependency-checked operation. Activation/update runs under a lock, stages changes and can restore prior registry/package state on failure.

## Dependency semantics

Hard dependency must be installed, enabled and version-compatible before activation. Optional dependency may be absent; dependent integration must provide a no-op/fallback. Conflicts prohibit simultaneous activation. Resolver rejects missing hard dependencies, incompatible version ranges and cycles. Dependency order is topological and deterministic by immutable ID for ties. Plugin-to-plugin calls require a versioned service/event contract; direct internal classes/tables are not public API.

## Runtime registration

Routes, menus, settings schema, permissions, migrations, translation catalogue roots, blocks/widgets/events and lifecycle handlers register through Core-owned registries. Disable removes runtime registrations while retaining durable definitions where appropriate. Every handler is permission checked server-side; hiding a menu is not authorization. PHP providers execute only after package verification and explicit activation; the trust model is in ADR-0007.

## Final identity and API decisions

Platform Plugin API begins at SemVer `v1.0.0`. Plugins declare a Composer-compatible range for the v1 API line. Vendor ID is a globally unique immutable publisher ID, assigned after publisher verification; it is not a mutable company/display name. Plugin ID is immutable `<vendor_id>.<plugin_key>` and globally unique. Core validates the vendor prefix and registry binding; package name/version changes do not change the ID. IDs are never recycled.

Package trust uses a detached signature envelope: SHA-256 digest of the exact archive plus Ed25519 signature over a domain-separated RFC 8785 JCS canonical manifest and digest payload. The signature is outside the archive to avoid self-reference. Key ID resolves to the platform trusted publisher registry; verify publisher state, key revocation, digest and signature before extraction, Composer processing or PHP execution. Publisher registry/security ownership is assigned to the platform package security role; registry work Phase 03, signing/distribution Phase 16, security certification Phase 15.

Additional locales are separately installable locale packages. A plugin may ship per-locale Admin and Storefront catalogues, independently declared in the manifest; enabling a locale for one surface does not enable it for the other. Initial platform catalogues are `en` and `tr`.
