# ADR-0004 — Independent multilingual Admin and Storefront

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Use independent Admin and Storefront locale registries/settings. Canonical platform locale is `en`; `tr` is required, enabled and non-removable in both. Each surface starts with active locales `{en,tr}`, default `en`, fallback `en`. UI catalogues and user-content translations are distinct. Use canonical BCP 47 tags; country, locale, currency and timezone are separate fields.

## Rationale
Administrators and visitors can have different language requirements. Mandatory Turkish support must survive configuration changes without conflating language with market or money.

## Alternatives
- One global locale list/default: rejected because it couples surfaces.
- Infer locale from country or currency: rejected because these concepts are not equivalent.
- Store content translations in UI string files: rejected because content ownership and editorial lifecycle differ.

## Technical consequences
Admin user preference is limited to enabled Admin locales. Storefront URLs have explicit locale prefixes; an explicit URL wins over a saved visitor hint. Fallback output is measurable and missing translations remain reportable. `en` and `tr` Core catalogues ship with Core.

## Dependencies
ADR-0003, plugin/theme ownership ADRs, locale metadata and translation contracts in Phase 09; market integration in Phase 14.


## Initial locale and preference parameters
Initial locale packages are `en` and `tr` for both independent surfaces. Additional locales are separate installable packages and are enabled per surface. Explicit Storefront URL locale wins over anonymous cookie/browser/market hints. Anonymous cookie lifetime is configurable 1–365 days (default 180); localization owner delivers in Phase 09.
