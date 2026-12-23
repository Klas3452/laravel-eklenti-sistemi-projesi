# Project Context — Resume Anchor

**Status:** Phase 00 accepted by the user on 2026-12-23; ADR-0001–0010 remain Accepted; Phase 01 is in progress.

This repository has Laravel Framework 13.49.0 in lock/vendor records. Laragon selects PHP 8.3.26 and direct CLI confirms Artisan boots as Laravel Framework 13.49.0. Composer PHAR is 2.4.1 and composer validation succeeds. A local Git repository was initialized on `main`; it has no commits or remote. Git author identity is not configured yet.

Fixed project direction accepted by user through ADR-0001–0010: modular monolith; Laravel 13; small Core; business features as plugins; separate Admin/Storefront; separate themes and locale settings; `en` baseline, `tr` mandatory/non-removable in both; Core Plugin, Theme and Presentation/Layout runtimes; plugin-owned business data; no claim that in-process PHP is sandboxed. The architecture ADRs are accepted. Phase 00 acceptance remains gated by remaining deliverables.

Read first: `docs/ARCHITECTURE.md`, `docs/PROJECT_RULES.md`, `docs/IMPLEMENTATION_STATUS.md`, `docs/ADR/`, active phase specification and latest phase report. Phase 01 is in progress; Phase 02 remains gated on Phase 01 completion and user acceptance.
