# Theme Architecture and Manifest Contract

**Status:** Proposed; ADR-0006 pending user acceptance. Normative shape proposal: `../schemas/theme-manifest.schema.json` version 1.0.

## Separate theme types

`admin` themes render the management surface only; `storefront` themes render public/customer pages only. Each surface has its own active theme, registry, package settings, view/asset namespace and fallback. Cross-surface theme activation is invalid.

## Manifest and compatibility

`theme.json` declares immutable ID/vendor/name/version/type, Theme API, UI API and Layout API constraints, capabilities, regions, breakpoint/grid definitions, design tokens, required/optional component contracts and fallback theme/component references. Core validates manifest and supported API ranges before activation. A theme cannot force a block into a region it has not declared. Region IDs are stable uppercase namespaced tokens; custom regions use a theme namespace.

## Component capabilities

Theme capabilities explicitly list block/component families and variants it can render, supported regions, desktop/tablet/mobile layout support, ordering, visibility and width modes. “Responsive” boolean alone is not a compatibility claim. Required components/contracts that are missing or incompatible block activation or publication. Optional components use explicit generic/plugin fallback.

## Design variables and fallback

Design token keys are namespaced CSS custom properties and values are constrained tokens or validated values; arbitrary unscoped global CSS is prohibited. Resolution: compatible explicit theme override → compatible generic theme adapter → plugin default presentation → platform safe fallback. Missing theme assets/components generate a health warning. No theme owns plugin data or business logic. Updates preserve compatible settings/layout; breaking changes require a versioned transformer and preview/rollback.

## Compatibility and tests

Theme compatibility matrix includes theme API, UI API, Layout API, required component contracts, regions, variants and responsive capabilities. Test each claimed combination with contract fixtures. Theme asset CSS/JS is scoped and cannot use destructive global selectors or silently change unrelated plugin behavior.

## API versions and certification

ValexAdmin is the first Admin theme, immutable theme ID `valexadmin`, `type: admin`, and targets **Admin UI API v1**. Its integration uses the separate Blade partial/component/page structure documented in `docs/Theme-Reference/`; this inventory does not create Blade files.

Theme manifest declarations are claims of compatibility: API ranges, component requirements, supported regions and capabilities. Automated contract and responsive tests provide certification evidence and are recorded against exact theme/API versions. Declaration alone never certifies. A candidate Storefront theme is tested and certified when selected, before it can be activated; changing theme or required plugin/block versions invalidates stale evidence. Theme Engine owner implements selection and registry checks in Phase 08; Layout/component matrix is Phase 08-B and regression certification is Phase 15.
