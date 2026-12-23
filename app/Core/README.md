# Core Foundation

`app/Core` is reserved for small, stable platform infrastructure shared by Admin and Storefront. Its planned areas are:

- `Contracts/`: versioned interfaces shared across platform boundaries.
- `Exceptions/`: platform-level exceptions with stable handling semantics.
- `Support/`: small, non-domain utilities required by Core contracts.
- `Providers/`: Core service providers, registered centrally through Laravel bootstrap when a concrete Core service is introduced.

Core owns platform runtime and shared contracts. Commercial behavior and business records belong to plugins. Plugin Engine, Theme Engine, Presentation/Layout Engine, and commercial modules are outside this foundation task and are not implemented here. Keep folders empty until a reviewed requirement needs a concrete class; do not add placeholder runtime behavior.
