# ADR-0008 — Phase gates and source of truth

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Architecture, project rules, implementation status, ADRs and active phase reports are the project documentation source of truth. Each phase requires its evidence/report and explicit user acceptance before the next phase begins. A drafted decision is not an accepted decision.

## Rationale
A durable source of truth prevents architecture drift, repeated redesign and claiming completion without evidence.

## Alternatives
- Treat code or an assistant-generated report alone as acceptance: rejected because neither grants user approval.
- Start later phases while ADRs remain unresolved: rejected because implementation would embed unapproved choices.

## Technical consequences
Every ADR has a visible status. The implementation status and freeze report must agree. Conflicts are recorded and routed to the user; no automatic phase transition or acceptance marker is allowed.

## Dependencies
All Phase 00 deliverables and user review. Phase 01 is gated on explicit Phase 00 acceptance.


## Git bootstrap parameter
Before Phase 01, repository owner verifies the authoritative remote or approves local initialization. Where a remote exists, clone to a sibling directory, compare the full working tree and preserve the current folder until reviewed. Without a remote, take a verified backup and apply project .gitignore before first commit. No repository operation is implied by this ADR.
