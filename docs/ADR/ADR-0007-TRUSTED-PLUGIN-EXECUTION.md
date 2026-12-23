# ADR-0007 — Trusted in-process plugin execution

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Initial plugins are executable only after package integrity, trusted publisher, manifest, platform compatibility and dependency checks. In-process PHP has the application’s effective privileges. A manifest permission list is governance and is not a sandbox. Arbitrary untrusted packages are not supported in-process.

## Rationale
PHP code in the process can access application capabilities; describing it as sandboxed would be false. Verifiable provenance and staged installation reduce package risks but do not create isolation.

## Alternatives
- Execute any uploaded ZIP: rejected.
- Claim PHP namespaces/permissions sandbox plugin code: rejected as technically false.
- Isolate arbitrary third-party code in a worker/container: valid future direction, deferred pending a separate threat model and architecture decision.

## Technical consequences
Verify signatures/checksums, stage extraction, reject traversal/unsafe links and oversized/decompression-bomb archives, do not run untrusted Composer scripts, review requested capabilities, and audit updates. Untrusted execution requires process/container isolation.

## Dependencies
ADR-0009, Security Architecture and update/rollback phase 16; comprehensive verification phase 15.


## Signature parameter
Use SHA-256 for exact archive digest and a detached Ed25519 signature over a domain-separated canonical manifest plus that digest. Resolve key ID through the verified publisher registry and check revocation before extraction/execution. Package security owner implements verifier in Phase 03; distribution/key lifecycle in Phase 16; audit certification in Phase 15.
