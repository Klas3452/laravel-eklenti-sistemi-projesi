# Faz 00 — Nihai Mimari Kapanış Raporu

**Durum:** Mimari karar kapanışı ve ValexAdmin kaynak envanteri hazır. Faz 00 kullanıcı tarafından 2026-12-23 tarihinde kabul edilmiştir; kayıt: `PHASE_00_USER_ACCEPTANCE.md`. Bu rapor, Faz 00 kabul kararının daha sonra kaydedildiği tarihsel mimari teslimattır.
**Proje:** `D:\laragon\www\pazar`
**ValexAdmin kaynağı:** `D:\valexadmin-80\HTML`
**Tarih:** 2026-12-23

## 1. ADR durumları

Kullanıcının açık onayıyla aşağıdaki 10 ADR’nin tümü Accepted durumundadır. Hiçbirinin durumu bu rapor kapsamında değiştirilmedi:

| ADR | Karar | Durum |
|---|---|---|
| ADR-0001 | Modular Monolith | Accepted |
| ADR-0002 | Plugin-first Core boundary | Accepted |
| ADR-0003 | Admin / Storefront ayrımı | Accepted |
| ADR-0004 | Bağımsız çoklu dil | Accepted |
| ADR-0005 | Plugin veri sahipliği | Accepted |
| ADR-0006 | Bağımsız Theme Engine | Accepted |
| ADR-0007 | Güvenilir plugin çalıştırma | Accepted |
| ADR-0008 | Faz kapıları ve doküman source of truth | Accepted |
| ADR-0009 | Plugin manifest ve lifecycle | Accepted |
| ADR-0010 | Core Presentation / Layout Engine | Accepted |

## 2. Açık kararların kapanışı, sorumlu ve faz

Aşağıdaki teknik seçimler Accepted ADR’lerle uyumlu closure kararıdır. Sorumlular bireysel isim değil, hesap verebilir rol olarak yazılmıştır. Fiziksel uygulama ve test ilgili fazlarda yapılır.

| Karar | Kapanmış tanım | Sorumlu rol | Uygulanacağı faz |
|---|---|---|---|
| Platform API | Semantic Versioning, başlangıç `v1.0.0`. API sürümü Laravel/plugin sürümünden ayrıdır. v1 minor geriye uyumlu ekleme, patch uyumlu düzeltme; breaking değişiklik major ve migration planı gerektirir. | Core/API contract owner | 02 tanım; 03 doğrulama; 10 SDK/fixture |
| Vendor ID | Publisher doğrulamasından sonra platform registry tarafından verilen, globally unique ve değişmez yayıncı kimliği. Görünen şirket adı/slug değildir, yeniden atanmaz. | Publisher registry owner | 03 registry; 10 tooling; 16 dağıtım |
| Plugin ID | Değişmez ve global benzersiz `<vendor_id>.<plugin_key>`; Core registry prefix/owner bağını doğrular. ID paket adı değişse de değişmez ve tekrar kullanılmaz. | Publisher registry + Plugin Engine owner | 03 registry/validator; 10 SDK |
| Paket imzası | SHA-256 arşiv özeti + detached Ed25519 imzası. İmza JCS/RFC 8785 ile kanonikleştirilmiş manifest ve digest’i, domain-separated payload içinde kapsar. Key ID güvenilir publisher registry’den çözülür; revoke durumu kontrol edilir. | Platform package security owner | 03 doğrulayıcı; 15 güvenlik sertifikasyonu; 16 anahtar/dağıtım |
| İlk diller | Başlangıç locale paketleri `en` ve `tr`; ikisi de Admin ve Storefront’ta açık, zorunlu ve kaldırılamaz. İki yüzeyin default/fallback ayarları ayrı; başlangıç değeri `en`. | Localization owner | 09 runtime; 14 locale/market entegrasyonu |
| Ek diller | Locale paketleri bağımsız kurulur; Admin ve Storefront için ayrı etkinleştirilir/devre dışı bırakılır. Dil kapatma katalog veya içerik verisini silmez. | Localization owner | 09 paket/registry; 14 katalog/market entegrasyonu |
| Anonymous tercih | Açık Storefront URL locale’i her tercihten önce gelir. Prefixsiz girişte etkin locale cookie tercihi, sonra Storefront default kullanılır; browser/market yalnız öneridir. First-party cookie süresi yapılandırılabilir 1–365 gün, varsayılan 180 gün; Secure, HttpOnly, SameSite=Lax. | Localization owner | 09 |
| Theme compatibility | Manifest deklarasyonu yalnız uyumluluk iddiasıdır. Otomatik contract/matrix test sonucu ayrı sertifikasyon kanıtıdır; exact theme/API/component sürümlerine bağlanır. | Theme Engine owner | 08 registry; 08-B layout/component matrix; 15 regresyon/sertifikasyon |
| ValexAdmin | İlk Admin teması ID `valexadmin`, type `admin`, hedef **Admin UI API v1**. Mevcut çalışma yalnız inventory ve Blade planıdır. | Core Admin UI contract owner | 02 shell/partial entegrasyonu; 08 Theme registry |
| Storefront tema seçimi | Aday tema seçilince, live activation öncesi deklarasyon kontrolü ve otomatik supported component/layout matrix sertifikasyonu yapılır. Test başarısızsa etkinleştirme engellenir. | Theme Engine + Presentation owners | 08 seçim/registry; 08-B matrix; 15 sertifikasyon |
| Git başlangıcı | Şu an `.git` yok. Faz 01 öncesi repository owner authoritative remote’u doğrular. Remote varsa sibling klasöre clone edip çalışma ağacıyla diff karşılaştırılır; mevcut klasör korunur. Remote yoksa doğrulanmış yedek alınıp `.gitignore` (özellikle `.env`, vendor/build/cache) incelendikten sonra izole başlangıç yapılır. | Repository/project owner | Faz 01 preflight, foundation kodlamasından önce |
| Veritabanı sahipliği | Mantıksal sahiplik kesin: Core platform/runtime/locale/theme/plugin registry/layout; plugin kendi domain tabloları, migration’ları ve içerik çevirileri; theme business tablo sahibi değildir. Fiziksel tablo/index/type bu sahiplik içinde ilgili fazda belirlenir. | Core database steward + plugin domain owners | 02 Core; 03–04 Plugin Engine; 08-B layout; 11–14 feature plugin şemaları |

Paket imza payload biçimi: `UTF8("pazar-plugin-package:v1\n") || JCS(plugin.json) || UTF8("\nsha256:" + lowercase_hex_digest)`. Detached envelope en az `format`, `algorithm`, `key_id`, `artifact_sha256` ve base64url `signature` alanlarını taşır. İmza/arşiv/manifest/publisher doğrulanmadan extraction, Composer script’i veya PHP/provider çalıştırılmaz. Aynı integrity envelope packaged theme dağıtımına da uygulanır.

## 3. ValexAdmin envanteri

Kaynak `D:\valexadmin-80\HTML` tekrar recursive sayımla kontrol edildi. Kaynağa hiçbir yazma yapılmadı. Tam eşleme raporları `docs/Theme-Reference/` altındadır.

| Ölçü | Yeniden doğrulanan sonuç |
|---|---:|
| Toplam dosya | 28,648 |
| Toplam HTML | 173 |
| İncelenen HTML | 173 |
| Eşleştirilen HTML | 173 |
| CSS (`.css`) | 190 |
| JavaScript (`.js` + `.mjs`) | 3,403 |
| Vendor `assets/libs` | 1,402 |
| Vendor `assets/icon-fonts` | 26,803 |
| Font | 153 |
| Image/icon | 21,028 |
| Gelecek ortak Blade partial adayı | 29; bu görevde oluşturulan 0 |
| Blade component family | 11 family; bu görevde oluşturulan component dosyası 0 |
| Gelecek page view | 126 eşleştirildi; bu görevde oluşturulan 0 |
| Eşleşmeyen mevcut HTML dosyası | 0 |

127 `dist/html` dosyasının 126’sı page example, biri ayrı switcher partial’dır. Kalan 46 HTML upstream icon-library documentation/test sayfasıdır; Admin Blade page olarak taşınmaz. Gulpfile `src/html/` bekliyor ancak klasör yok; 126 sayfanın mevcut kopyası built `dist/html` referansıdır. Bu eksiklik envanterde korunur.

HTML local path scan 28,383 `href`/`src` referansını inceledi; 28,075’i çözüldü. `dist/html` içindeki 234 tekrar, tek eksik `checkout.html` hedefini gösterir; mevcut örnek `check-out.html` adındadır. Kaynak HTML değiştirilmedi. Tam HTML/asset path’leri ve her sayfanın CSS/JS sıra bağımlılıkları `VALEXADMIN_HTML_PAGE_MAP.md` ve `VALEXADMIN_ASSET_MAP.md` içindedir.

SHA-256 taraması 28,648 dosyada 9,693 identical-content group / 21,317 dosya buldu. Hiçbir dosya otomatik silinmedi. 28,648 dosyanın tümünün Laravel temasına kopyalanması planlanmıyor: sonraki entegrasyonda yalnız seçilen Blade view’ların gerçekten referans verdiği CSS/JS/font/image/vendor assetleri alınacak. Dinamik JS/CSS/icon registry kullanımı ve lisans kontrolü ayrıca gözden geçirilecek. `Readme-Legal.txt` geçerli lisans gerektiriyor; redistribution öncesi lisans hakkı doğrulanmalı.

## 4. Çoklu dil mimarisi

Admin ve Storefront farklı surface locale ayarlarına ve bağımsız UI kataloglarına sahiptir. İlk ve zorunlu diller `en` ve `tr`; ikisi de kaldırılamaz. Ek locale paketleri surface başına ayrı etkinleştirilir. Platform default `en`’dir; Admin ve Storefront default/fallback başlangıç değeri ayrı ayrı `en` olur. Locale BCP 47 dil etiketi olarak saklanır. Ülke/market, dil, para birimi ve saat dilimi farklı kavramlardır.

Admin resolution: etkin administrator locale tercihi → Admin default → `en`. Storefront: açık URL prefix’i önce gelir; anonymous cookie tercihi yalnız prefixsiz girişte kullanılır ve süresi ayarlanabilir. Core, plugin ve theme UI strings sahipliğe göre ayrılır; kullanıcı içerik çevirisi feature plugin verisidir. Coverage raporu fallback ile karşılanan eksik çeviriyi tamamlanmış saymaz.

## 5. Plugin mimarisi

Platform API `v1.0.0` SemVer’dir. Vendor ID immutable publisher ID; Plugin ID `<vendor_id>.<plugin_key>`. `plugin.json` schema/compatibility/dependency/contribution declaration sağlar, ama lifecycle state otoritesi Core’dur. Registry/validator dependency cycles, conflicts, API ranges, contributions ve path containment kontrol eder.

Lifecycle: discovered → verified → installed → enabled ↔ disabled; failure/recovery quarantine. Disable data’yı korur. Uninstall runtime registration’ı kaldırır fakat purge yapmaz. Destructive purge ayrı explicit, backed-up, dependency-checked ve audit’li operasyondur. Core business ürün/ilan/sipariş/ödeme/kargo/store mantığı içermez; bunlar pluginlerde kalır.

## 6. Theme mimarisi

Admin/Storefront theme registries, activation, assets, view resolution ve locale catalogues ayrıdır. Theme presentation, region, design token ve adapters sahibidir; plugin business data/rules sahibi olamaz. ValexAdmin Admin type ve Admin UI API v1 hedefler. Manifest declaration ile automated certification ayrı tutulur. Storefront theme candidate seçildiğinde test matrix çalışır; başarı kanıtı olmadan aktivasyon yoktur. Theme version veya required block/API değişikliği eski kanıtı geçersiz kılar.

## 7. Presentation / Layout mimarisi

Core Region Registry, Block Registry, Layout/Placement Manager, revisions, publication, renderer orchestration ve safe cache variation sahibidir. Plugin block/widget behavior/settings/business data sahibidir. Theme region/capability declarations ve visual adapters sahibidir.

Tüm UI bileşenleri ortak versioned component definition sözleşmesi kullanır: menü/header/bildirim, anasayfa blokları, ürün kartı/grid, satış/alım ilanı, mağaza/profil, footer ve diğer Core/plugin bileşenleri. Surface, owner, ID/version/API, settings schema, allowed regions, width/alignment/responsive capabilities, theme compatibility, fallback, accessibility ve test gereksinimi beyan edilir. Tüm bileşenler aynı metadata standardındadır; Admin/Storefront kodu otomatik olarak ortak sayılmaz. Desktop 12 kolon; tablet/mobile grid ve breakpoint theme tarafından açıklanır. Drag/drop sadece validate edilmiş draft’ı değiştirir; publish immutable revision üretir; rollback önceki revision’a döner. Koşullar declarative’dir, arbitrary PHP/SQL yoktur. Personalized output shared public cache’e girmez.

## 8. Veritabanı sahipliği

Core: identity/authorization altyapısı, plugin registry/dependency/lifecycle/signature records, locale/surface ayarları, theme registry, layout/region/revisions, settings/audit/runtime. Plugin: feature domain tabloları, migration’lar, içerik çevirileri ve kendi durable history/snapshots. Theme: business table sahibi değil.

Fiziksel şema fazı: Core/Admin Phase 02; Plugin registry/lifecycle Phase 03–04; Presentation/Layout Phase 08-B; feature plugin tabloları Phase 11–14. Cross-plugin direct table access ve cascade delete varsayılan olarak yasaktır. Disable/uninstall data silmez.

## 9. Güvenlik

In-process PHP plugin sandbox değildir; sadece trusted, verified publisher package çalışabilir. SHA-256 + Ed25519 detached envelope, trusted publisher/key/revocation check, manifest/API/dependency validation extraction/execution öncesi gerekir. Archive staging traversal/symlink/oversize/decompression-bomb saldırılarını reddeder; upload sırasında arbitrary Composer scripts çalıştırılmaz. Permission server-side enforce edilir. Secret loglanmaz, public cache kullanıcıya özel data sızdırmaz. Update lock/checkpoint/smoke test/rollback recoverability gerektirir. Untrusted code execution ancak ileride ayrı process/container isolation kararıyla ele alınabilir.

## 10. Git hazırlığı

Mevcut project root’ta `.git` yok; remote, branch, commit ve worktree state bilinmiyor. Git başlangıcı bu görevde yapılmadı. Faz 01’den önce repository owner remote/provenance doğrular; varsa sibling clone ve diff review ile başlar. Remote yoksa yedek, `.gitignore`, secret exclusion ve initial commit kapsamını doğrulayıp izole local repo başlatır. Bu preflight Phase 01 kapı kriteridir.

## 11. Sonraki faz görevleri

| Faz | Sorumlu rol | Sonraki görev |
|---|---|---|
| 01 | Repository owner + Core lead | Güvenli Git başlangıç preflight; PHP/Laravel13 foundation, CI ve version guard. |
| 02 | Core/Admin lead | Admin auth shell; ValexAdmin için ayrı partial/component/page Blade extraction; Admin UI API v1; locale/menu contract wiring. Yalnız kullanılan assetleri lisansla birlikte seç. |
| 03 | Plugin Engine + package security owner | Vendor/plugin ID registry, `plugin.json` validator, SemVer API range, Ed25519/SHA-256 verifier, dependency graph. |
| 04 | Plugin lifecycle/data owner | Install/enable/disable/update/uninstall, migration ledger, preserve-data/recovery rules. |
| 05–07 | Admin/Storefront/API contract owners | Ayrı plugin surfaces ve versioned events/hooks/services. |
| 08 | Theme Engine owner | Admin/Storefront registries; Admin UI API v1; theme declaration validation, selection/certification/fallback. |
| 08-B | Presentation/Layout owner | Shared component/region/block/placement contracts, editor, responsive revisions and theme matrix. |
| 09 | Localization owner | `en`/`tr`, independent surfaces, extra locale packages, cookie and coverage. |
| 10 | SDK owner | Manifest generators, signatures, validators, fixtures and workbench. |
| 11–14 | Plugin domain owners | Feature data tables and business capabilities remain plugin-owned. |
| 15–16 | Security/release owners | Certification/regression, signed packages, key lifecycle and rollback distribution. |

Ana faz sırası değişmedi. Hiçbir sonraki faz başlamış değildir.

## 12. Faz 00 kabul kontrol listesi

| Kriter | Durum | Kanıt |
|---|---|---|
| ADR-0001–0010 | Tamamlandı — Accepted | On ADR’nin file status’ü Accepted. |
| Platform API/vendor/plugin IDs/signing | Belgelerde kapatıldı; implementasyon sonraki faz | Bölüm 2 ve ADR-0001/0002/0007/0009. |
| İlk/ek diller ve anonymous URL/cookie policy | Belgelerde kapatıldı; runtime Phase 09/14 | Localization architecture. |
| Theme declarations vs automated certification | Belgelerde kapatıldı; engine/test sonraki fazlar | Theme architecture; Phases 08/08-B/15. |
| ValexAdmin 173/173 HTML mapping | Tamamlandı | Page map 173 rows; source remains unchanged. |
| Asset inventory 28,648 entries | Tamamlandı | Asset map row count 28,648; copy-everything plan yok. |
| `src/html/` eksikliği / `checkout.html` referansı | Raporlandı | Source inventory and HTML map. |
| Logical DB ownership | Tamamlandı | Core/plugin/theme boundaries fixed; physical DDL deferred by phase. |
| Project docs mutually consistent | Tamamlandı | `docs/ARCHITECTURE.md`, RULES, CONTEXT, STATUS and reports cross-checked. |
| Git repo/remote provenance | Faz 01 yerel başlangıcı | Local `main` initialized; no remote or commit; owner Git identity required. |
| Faz 00 kullanıcı kabulü | Kabul edildi: 2026-12-23 | Kayıt: `PHASE_00_USER_ACCEPTANCE.md`. |

## 13. Nihai sonuç

Teknik closure kararları, sorumlu roller ve faz eşlemesi belgelendi. ValexAdmin envanteri tekrar doğrulandı. Kullanıcı Faz 00’ı 2026-12-23 tarihinde kabul etmiştir; bu karar `PHASE_00_USER_ACCEPTANCE.md` dosyasında kayıtlıdır. Faz 01’in durumu `PHASE_01_COMPLETION_REPORT.md` içinde raporlanmaktadır.
