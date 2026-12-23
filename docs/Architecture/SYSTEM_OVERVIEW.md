# System Overview

**Status:** Proposed; consistent with `docs/ARCHITECTURE.md`.

Laravel boots fixed Core providers. Core verifies and loads the active registry snapshot, classifies Admin/Storefront/API context, applies surface-specific identity/permission/locale policy, resolves Core/plugin routes and renders via the active theme and published layout. Plugin blocks provide contracted data; theme adapters present it. Cache variation follows declared public context.

Extensions depend on published Core contracts. Plugin-to-plugin interactions use versioned contracts/events/hooks. Themes connect through Theme/UI/Layout APIs; they cannot call plugin internals or own business data. Disabled/missing block providers leave recoverable unresolved placements.

Commercial features remain plugins. The runtime is a modular monolith. In-process plugin execution is trusted-code execution, not a sandbox.
