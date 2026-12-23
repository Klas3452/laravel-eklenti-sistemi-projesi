# Developer Experience and Plugin SDK

**Status:** Proposed; SDK implementation belongs to Phase 10.

Plugin workflow: generate skeleton; choose immutable ID and `plugin.json`; declare Platform Plugin API/runtime/dependencies/surfaces; implement domain/application/infrastructure; add only needed Admin/Storefront/API contributions; own translations/migrations/permissions/settings; add unit/feature/contract/security/surface tests; validate schemas and architecture; sign/package/publish. Theme workflow uses `theme.json`, surface type, API compatibility, regions, tokens and component matrix.

SDK contract includes stable CLI commands and schemas, examples, validator, test harness/Workbench, contract fixtures and package tooling. SDK version is distinct from Laravel and Platform Plugin API versions. Ordinary plugins must not need to modify Core. SDK code is not part of the current freeze.
