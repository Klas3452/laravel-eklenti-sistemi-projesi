# ADR-0001 — Modular Monolith

**Status:** Accepted by user for Phase 00 on 2026-12-23. **Date:** 2026-12-23.

## Decision
Use one Laravel 13 application with explicit internal modules and published boundaries. Keep one deployment/runtime until a separately accepted architecture decision requires extraction.

## Rationale
The current repository is a Laravel 13.49.0 skeleton. One deployable lowers operational complexity while namespaces, contracts, ownership rules and tests can preserve separability.

## Alternatives
- Start with distributed services: rejected for initial complexity and no demonstrated operational need.
- Unstructured single application: rejected because business capabilities and platform runtime need independent ownership.

## Technical consequences
Modules own their domain/application/infrastructure code. Cross-module calls use published contracts or versioned events. No plugin may patch Core to install ordinary features. Extraction remains possible but is not a present requirement.

## Dependencies
Laravel 13 foundation (Phase 01), Core boundaries (ADR-0002), service contracts (ADR-0010), CI boundary checks. No implementation is authorized by this proposal.


## API compatibility parameter
The Platform API starts at Semantic Version `v1.0.0`. API version is separate from Laravel and plugin version. Core/API owner defines additive v1 minor and compatible v1 patch behavior in Phase 02; Phase 03 enforces package ranges and Phase 10 distributes SDK contract fixtures.
