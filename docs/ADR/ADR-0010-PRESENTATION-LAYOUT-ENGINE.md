# ADR-0010 — Core Presentation/Layout Engine

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Presentation/Layout is a Core engine. Themes declare stable regions/capabilities; plugins register versioned blocks/widgets; Core owns layout definitions, placements, responsive rules, conditions, revision history, publishing and rendering orchestration. Theme adapters render compatible blocks. Layout records survive provider disable/removal and unresolved placements are omitted from public output with an Admin warning.

## Rationale
Central placement lets plugin functionality work across themes without coupling business code to arbitrary markup.

## Alternatives
- Hard-code blocks inside themes: rejected because plugin behavior becomes theme-dependent.
- Allow plugins to inject arbitrary markup anywhere: rejected due to portability, accessibility and security risks.
- Store layout ownership in each plugin: rejected because a page composition spans multiple owners.

## Technical consequences
Use 12 logical desktop columns and theme-declared tablet/mobile grids. Alignment and width are separate enums. Each placement can override visibility, ordering, span, width, alignment and spacing for desktop/tablet/mobile. Drafts and immutable published revisions support rollback. Conditions are declarative and schema-validated; no user-entered PHP. Cache keys include all public output-affecting context and cannot leak personalized output.

## Dependencies
ADR-0003, ADR-0005, ADR-0006 and component/block schema; implementation phase 08-B after theme contracts.


## Component-wide application parameter
Menu, header, notification, homepage block, commerce/listing/store components and every other UI contribution share the versioned component definition contract. Surface is explicit, and cross-surface use needs separate compatibility evidence. Core owns registration/placement; plugin owns business data/behavior; theme adapter renders. Layout/component owner implements in Phase 08-B and certifies matrices in Phase 15.
