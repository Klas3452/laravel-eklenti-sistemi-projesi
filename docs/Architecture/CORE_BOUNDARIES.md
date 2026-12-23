# Core Boundaries and Components

**Status:** Proposed; ADR-0002 pending user acceptance.

Core contains bootstrap/runtime, identity/authentication primitives, authorization, Plugin Engine, Theme Engine, Presentation/Layout Engine, localization runtime, settings infrastructure, API routing/auth infrastructure, logs/audit, media abstraction, cache/queue/scheduler/notification transport integration and shared UI/service contracts.

Core excludes products, commercial taxonomy, inventory, listings, wanted listings, offers, messaging business workflows, cart, checkout, orders, payment/shipping providers, stores, promotions, coupons, reviews, blog/CMS and sector-specific behavior. Canonical user identity is Core-owned; seller, buyer, store, professional and other profiles are plugin extensions.

Module dependency direction is plugin → public Core contracts. Plugin ↔ plugin uses versioned contracts/events/hooks. Theme → Presentation/UI contracts. Theme never owns business rules or plugin tables. Core can share infrastructure, but does not absorb plugin-specific workflows.
