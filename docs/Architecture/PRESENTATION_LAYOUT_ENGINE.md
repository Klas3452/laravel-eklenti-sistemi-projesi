# Presentation / Layout Engine Contract

**Status:** Proposed Core contract; ADR-0010 pending user acceptance. Implementation is Phase 08-B.

## Ownership and registries

Core owns Region Registry, Block Registry, Layout Manager, Placement Manager, immutable revision/publish state and render orchestration. Theme declares regions, layout capabilities, breakpoints and adapters. Plugin owns its block/widget implementation, settings schema and business data. A placement references stable plugin/block IDs; it does not own plugin business data. A theme cannot create a placement or bypass registry policy from markup.

- **Region:** stable location declared by active theme or approved namespaced contract.
- **Block definition:** versioned plugin/theme presentation contract and settings schema.
- **Block instance:** an explicitly configured use of a definition.
- **Section/row/column:** layout tree containers; sections group full horizontal bands, rows divide section content and columns express grid spans.
- **Placement:** instance assignment to a region/tree node plus order and responsive configuration.
- **Layout:** page type/context composition with draft and published revision.

## Grid and geometry

Desktop logical grid is 12 columns. Theme declares tablet/mobile column counts; initial mobile baseline is 4. Column spans are integers within the device grid and sum/overflow behavior is validated at each row. Gutters, breakpoints and container widths are theme design tokens.

Alignment: `start`, `center`, `end`, `stretch` (cross-axis/content alignment). Width mode: `content`, `auto`, `container`, `full_bleed`, `fixed`, `percentage`, `grid`. `fixed` carries a bounded CSS size; `percentage` is 1–100; `grid` uses span; `full_bleed` is viewport edge-to-edge; `container` is theme content max width. Alignment never implies width.

## Responsive rules

Each placement may declare desktop/tablet/mobile overrides for visibility, order, span, target region where allowed, width mode, alignment and spacing. Resolve most specific device override, then nearest larger configured mode, then base placement. Device class is derived from server-independent responsive viewport behavior, not trusted as authorization. Reordering changes presentation order only. One logical block instance must not execute business actions multiple times because it has multiple device variants. Duplicate display requires explicit instances and safe/idempotent rendering contract.

## Conditions

Declarative, schema-validated operators only: page type/ID, route key, locale, country/market, authenticated boolean, approved role, device class, date window and plugin enabled. Unknown condition fails closed for output and shows Admin compatibility warning. Arbitrary PHP, SQL, templates or administrator-entered code are forbidden. Role/user-specific output is private and must not enter shared public cache.

## Editor and publication

Visual editor provides block library, canvas/region outlines, drag/drop handles/drop targets, tree, section/row/column editing, placement inspector, settings validation, desktop/tablet/mobile preview, draft save, preview, publish, immutable revision history and rollback. Drag/drop changes draft order/parent only; server revalidates ownership, allowed region, contract and constraints. Preview is isolated and cannot mutate live records. Publish atomically points a page/context to a validated revision; prior revision remains restorable.

## Theme adapter and fallback

Theme adapters map a stable block/UI contract to theme components and design tokens. Plugin block supplies data and declared behavior; theme supplies rendering. Resolution order: compatible explicit theme adapter → generic theme adapter → plugin default renderer → safe platform fallback. Missing/disabled plugin leaves layout references intact, suppresses visitor rendering and shows recoverable Admin warning. Re-enable plus compatible contract restores rendering.

## Cache

Cache layout definition by immutable published revision and theme version. Rendered public output keys vary by theme, revision, locale, market/country when used, plugin/block contract version and any other declared public condition. User/role/personalized output is private or uncached unless complete safe variation is proven. Invalidate on publish, theme/plugin activation/version change and relevant setting change. Never share preview output with public cache.

## Data ownership

Core owns regions registry snapshots, layouts, revisions, tree nodes, instances, placements, condition definitions and publish pointers. Plugin owns block code, settings semantics and business data. Theme owns manifest, regions/capability declaration, adapter code, design tokens and assets. Core retains unresolved references when plugins/themes are disabled; uninstall/purge policy never silently cascades layout deletion.
