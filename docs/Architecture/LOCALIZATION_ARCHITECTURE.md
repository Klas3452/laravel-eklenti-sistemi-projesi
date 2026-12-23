# Localization Architecture — independent Admin and Storefront

**Status:** Proposed contract; ADR-0004 awaits user acceptance. Runtime implementation is Phase 09; market/integration validation is Phase 14.

## Locale standard and immutable requirements

A locale is a canonical BCP 47 language tag (examples `en`, `tr`, `en-US`, `zh-Hant`). Normalize language subtags lowercase, script title case and region uppercase when displayed/stored canonically; preserve the valid tag semantics. Do not treat locale tags as country codes. Platform locale baseline is `en`. Both surfaces must always have `en` and `tr` enabled, ship Core UI catalogues for both, and reject attempts to remove/disable either. Additional locales can be installed and enabled separately per surface. `en` may not be removed from platform Core; defaults are configurable independently but initially `en`.

## Surface settings

Persist settings per surface: `surface` (`admin`/`storefront`), enabled locale tags, default locale and fallback locale. Enforce default/fallback are enabled for that surface. Admin and Storefront settings are independent. Locale metadata includes canonical tag, native/English names, text direction and plural rules; it is not market metadata.

## Admin resolution

1. Authenticated administrator’s saved Admin locale preference, only if currently enabled.
2. Admin configured default.
3. `en` platform fallback.

Admin preference is a UI preference, stored against the user identity and validated on every read. If disabled/removed locale data is encountered, use Admin default then `en`. Admin route identifiers remain stable and are not translated.

## Storefront URL and visitor preference

All public page URLs include an explicit first-segment locale prefix, e.g. `/en/...`, `/tr/...`. A valid URL prefix is authoritative and canonical. Unprefixed entry may redirect once to the visitor’s stored preference if enabled; otherwise use configured Storefront default. Browser `Accept-Language` and country mappings are suggestions only and must not override an explicit URL or saved choice. A visitor selection changes to the equivalent route when available; otherwise it navigates to the localized section root. Store only an enabled locale in a first-party session/cookie; anonymous preference is not an account property. Authenticated account-level storefront preference is optional and must still be subordinate to an explicit URL.

## Translation ownership and fallback

- Core strings: Core catalogue.
- Plugin Admin strings: owning plugin, namespace `plugins.<plugin-id>.admin`.
- Plugin Storefront strings: owning plugin, namespace `plugins.<plugin-id>.storefront`.
- Admin theme strings: owning Admin theme.
- Storefront theme strings: owning Storefront theme.
- User content: feature plugin-owned localized records, never UI files.

For a request tag, resolve exact tag → valid base language → current surface fallback → platform `en`. Only enabled locales may be user-selected, but fallback may resolve the mandatory Core English catalogue. `tr` remains required even when individual plugin/theme strings are missing; fallback does not count as translation completion. Namespaced keys are stable, and untranslated messages are detectable.

## Content translations

The owning plugin defines translatable fields, source locale, per-locale status (`draft`, `machine_translated`, `reviewed`, `published`), slug/uniqueness policy, fallback display, search indexing and audit history. Content translation data is not merged into UI catalogue coverage. Translation providers are adapters/plugins, not Core dependencies; generated text remains marked machine translated until reviewed.

## Coverage and mutation rules

Coverage report is grouped by owner, surface and locale, showing translated, missing, obsolete and fallback-rendered keys. Include key/source references without exposing private content. Disabling a non-required locale prevents new selection and use in active settings, but does not delete catalogues/content. Re-enabling restores them. Removing locale package metadata requires a reference scan; never delete translated content as a side effect. Attempts to disable/remove `en` or `tr` fail with an auditable reason.

## Separate concepts

Country/market (`TR`), locale (`tr`), timezone (`Europe/Istanbul`) and currency (`TRY`) are separate typed values. A market can suggest locale/timezone/currency but cannot overwrite explicit user selection. Do not infer one field from another without a named, versioned mapping policy.

## Conceptual ownership

Core owns locale metadata, `surface_locale_settings`, `user_locale_preferences`, `locale_market_mappings` and catalogue version/coverage metadata. Plugins own UI string files and content translation tables. Themes own theme UI string files. Exact database schema is deferred to implementation phases.

## Initial packages and anonymous preference lifetime

The only initial required locale packages are `en` and `tr`; both are available on Admin and Storefront, and both remain non-removable. Additional locale packages install independently and can be enabled/disabled separately per surface without deleting translation data. Locale package ownership/registry is Core localization; plugin/theme string files remain their owners’ contributions.

A valid explicit Storefront URL prefix always wins. For an unprefixed entry, an enabled anonymous cookie preference is checked before the Storefront default; browser and market detection are suggestions only. Cookie lifetime is configurable from 1 to 365 days, default 180 days. Use a first-party, secure, SameSite=Lax cookie and do not put locale preference in a third-party cookie. The platform localization owner implements this in Phase 09; Phase 14 handles market suggestion integrations. Consent/legal display is governed by deployment policy and is not inferred from locale.
