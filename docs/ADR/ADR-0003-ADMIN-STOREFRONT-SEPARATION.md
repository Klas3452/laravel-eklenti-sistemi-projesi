# ADR-0003 — Separate Admin and Storefront surfaces

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Admin and Storefront are separate surfaces with distinct route namespaces, middleware, authorization, views, assets, active locale/default/fallback settings, themes and cache variation. A plugin declares each capability separately. Shared infrastructure must be surface-aware.

## Rationale
Administrative authorization and workflows differ from public/customer rendering. Sharing surface policy implicitly risks privilege leaks and prevents independent UX.

## Alternatives
- One shared route/UI surface with conditional navigation: rejected; presentation hiding does not establish a security boundary.
- Fully separate applications: deferred; the accepted starting deployment is a modular monolith.

## Technical consequences
Admin uses stable `/admin` routes and server-side permissions. Storefront uses public locale-prefixed routes. Explicit route middleware and surface test suites are mandatory. Assets and theme resolution cannot cross surfaces implicitly.

## Dependencies
ADR-0001 and ADR-0004; Admin foundation phase 02/05; Storefront phase 06; Theme Engine phase 08.
