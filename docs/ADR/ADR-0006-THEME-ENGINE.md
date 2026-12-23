# ADR-0006 — Independent Admin and Storefront Theme Engine

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Provide separate Admin and Storefront theme types, registries, activation, assets, settings and resolution. Themes own visual presentation, regions, design tokens and adapters; they do not own plugin business logic or data. A theme declares Theme/UI/Layout API versions, capabilities, component requirements, regions and breakpoints.

## Rationale
Surface-specific presentation can evolve independently while plugin behavior remains portable across compatible themes.

## Alternatives
- One theme controls both surfaces: rejected due to distinct surface and security needs.
- Plugins render directly into arbitrary theme markup: rejected because it bypasses stable placement contracts.
- Theme owns business rules: rejected as a portability and ownership violation.

## Technical consequences
Resolution order is compatible explicit override → generic adapter → plugin default presentation → safe Core fallback. Required missing contracts block activation/publishing; optional capability fallback is explicit. Compatibility claims require a tested theme/component matrix.

## Dependencies
ADR-0003 and ADR-0007; theme manifest; Presentation/Layout contract (ADR-0010); implementation phase 08.


## API and certification parameters
ValexAdmin is immutable ID `valexadmin`, Admin type, and targets Admin UI API v1. Manifest declarations state candidate compatibility; automated tests are separate evidence. A Storefront theme is compatibility-tested and certified when selected, before activation. Theme Engine owns registry/certification flow in Phase 08; Presentation matrix in 08-B and regression certification in 15.
