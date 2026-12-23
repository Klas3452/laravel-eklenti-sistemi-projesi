# Security Architecture

**Status:** Proposed; ADR-0007 pending user acceptance.

A PHP plugin running in-process has application privileges. Manifest permissions, namespaces and review do not sandbox it. Initial execution is limited to trusted publishers after signature/checksum, manifest, API compatibility and dependency verification. Arbitrary untrusted code requires a separately designed process/container boundary.

Package handling uses staging and rejects traversal, unsafe symlinks, oversized archives and decompression bombs. Do not run arbitrary Composer scripts from an uploaded package. Admin reviews requested capabilities; permissions are namespaced and enforced server-side on every route/action. API tokens are scoped, revocable and isolated from Admin sessions. Sensitive settings are encrypted/masked; secrets/payment credentials are excluded from logs. Uploads are validated by content, size and allowed media type. Public caches cannot leak personalized output.

Destructive purge requires dependency/reference analysis, backup, explicit confirmation and audit entry. Update flow verifies package, checks compatibility/dependencies, locks state, checkpoints/backs up, applies approved migrations, rebuilds registries, smoke checks and rolls back/re-enters recovery on failure.

## Publisher identity and artifact signature

Publisher/vendor ID is immutable and registry-issued after publisher verification. Plugin ID is permanently bound to `<vendor_id>.<plugin_key>`. Package integrity is SHA-256 plus detached Ed25519. The signature covers a domain-separated canonical manifest and the archive digest; its key ID resolves through the trusted publisher registry, including revocation status. Verify exact bytes and publisher state before extraction or any PHP/provider execution. Keep the detached envelope outside the archive. Publisher registry/package verifier are Phase 03 responsibilities; key lifecycle/distribution is Phase 16; independent security certification is Phase 15.
