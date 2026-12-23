# Project Context — Resume Anchor

**Status:** Phase 00 accepted by the user on 2026-12-23; ADR-0001–0010 remain Accepted; Phase 01 is in progress.

This repository has Laravel Framework 13.49.0 in lock/vendor records. Laragon selects PHP 8.3.26 and direct CLI confirms Artisan boots as Laravel Framework 13.49.0. Composer PHAR is 2.4.1 and composer validation succeeds. A local Git repository was initialized on `main`; it has no commits or remote. Git author identity is not configured yet.

Fixed project direction accepted by user through ADR-0001–0010: modular monolith; Laravel 13; small Core; business features as plugins; separate Admin/Storefront; separate themes and locale settings; `en` baseline, `tr` mandatory/non-removable in both; Core Plugin, Theme and Presentation/Layout runtimes; plugin-owned business data; no claim that in-process PHP is sandboxed. Phase 00 acceptance is recorded in `docs/Phases/PHASE_00_USER_ACCEPTANCE.md`.

Read first: `docs/ARCHITECTURE.md`, `docs/PROJECT_RULES.md`, `docs/IMPLEMENTATION_STATUS.md`, `docs/ADR/`, active phase specification and latest phase report, especially `docs/Phases/PHASE_00_FINAL_ACCEPTANCE_REPORT.md`. Phase 01 is in progress; Phase 02 remains gated on Phase 01 completion and user acceptance.




Platform API is SemVer `v1.0.0`. Vendor IDs are immutable publisher IDs and plugin IDs are `<vendor_id>.<plugin_key>`. Package verification uses SHA-256 plus Ed25519. `en`/`tr` are the initial locale packages; anonymous Storefront URL locale wins, with a configurable preference cookie (default 180 days, 1–365). ValexAdmin targets Admin UI API v1. Theme declarations and automated certification are separate. Core/plugin data ownership is fixed; physical tables are specified by their implementation phases. See `docs/Phases/PHASE_00_FINAL_ACCEPTANCE_REPORT.md` for accountable roles and phase assignments.
