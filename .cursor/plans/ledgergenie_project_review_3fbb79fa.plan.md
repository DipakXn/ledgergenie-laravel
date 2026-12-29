---
name: LedgerGenie Project Review
overview: "Comprehensive static review of LedgerGenie Laravel 12 + Filament v5 marketing/CMS platform: model and module maturity, security and performance findings, and prioritized recommendations aligned with existing architecture (services, modules, CRM, SEO)."
todos:
  - id: p0-recaptcha
    content: Harden RecaptchaService (env-gate bypass, fail closed without secret)
    status: pending
  - id: p0-dedupe-app
    content: Remove app/app duplicate tree + prevent regression
    status: pending
  - id: p1-kb-fix
    content: Fix KbArticle/KbCategory or shared Category taxonomy
    status: pending
  - id: p1-bot-protection
    content: Extend CAPTCHA/webhook auth to sign-in, newsletter, Calendly
    status: pending
  - id: p2-models
    content: Page/WebsiteSetting/ContactLead/EmailLog model refactors
    status: pending
  - id: p3-modules
    content: Ship Case Studies + Knowledge Base (migrations, admin, public routes)
    status: pending
  - id: p3-tests
    content: Add LedgerGenieApiService + Recaptcha + RedirectMatcher unit tests
    status: pending
isProject: false
---

# LedgerGenie — Comprehensive Project Analysis Report

**Scope:** Static review of [`c:\xampp84\htdocs\ledgergenie-laravel`](c:\xampp84\htdocs\ledgergenie-laravel) (Laravel 12, Filament 5, `App\Modules\*`, ~66 feature/unit tests). No penetration testing or production runtime checks.

**Product shape:** Public marketing site (CMS pages, blog, lead flows) + `/lg-admin` (CRM, SEO, mail, health, redirects). External integration: LedgerGenie signup API, Calendly, dynamic SMTP.

```mermaid
flowchart TB
  subgraph public [Public web]
    Pages[PageController / Blog]
    Leads[Contact / BookDemo / SignIn]
  end
  subgraph admin [Filament lg-admin]
    CRM[Lead resources]
    CMS[Pages Articles Media]
    Ops[Health Queue SMTP]
  end
  subgraph services [Service layer]
    Mail[OutboundMail + Job]
    SEO[SeoService Sitemap]
    API[LedgerGenieApiService]
    Redir[RedirectMatcher]
  end
  Leads --> Mail
  Leads --> API
  Pages --> SEO
  public --> Redir
  admin --> services
```

---

## 1. Model improvements

### 1.1 Core Eloquent models (`app/Models/`)

| Model | Issue | Why | Suggested change |
|-------|--------|-----|------------------|
| [`Page.php`](app/Models/Page.php) | Fat model (~300 lines): publish guards, slug safety, asset assertions, sitemap hooks | Hard to test; mixes persistence with CMS policy | Extract `PagePublishGuard` / slug validation to [`app/Services/Cms/`](app/Services/Cms/); cast `status` to enum; use `casts()` method consistently; add `PageFactory` or remove unused `HasFactory` |
| [`WebsiteSetting.php`](app/Models/WebsiteSetting.php) | Cache + media URL map + static `get`/`set` in model | Stale `settings:all` if rows updated outside `set()` (e.g. [`ManageWebsiteSettings.php`](app/Filament/Pages/ManageWebsiteSettings.php) `firstOrCreate`) | `booted()` → `flushSettingsCache()` on `saved`/`deleted`; optional `SettingsRepository`; fix mount N+1: load `with('media')->keyBy('key')` once |
| [`ContactLead.php`](app/Models/ContactLead.php) | Plaintext `email`/`phone` vs encrypted on [`BookDemoRequest`](app/Models/BookDemoRequest.php) / [`SignInRequest`](app/Models/SignInRequest.php) | Inconsistent PII policy / compliance | Encrypt sensitive fields or document exception; shared `MarksLeadAsRead` trait with demo/sign-in |
| [`EmailLog.php`](app/Models/EmailLog.php) | `canResend()` runs extra `exists()` per row in [`EmailLogResource`](app/Filament/Resources/EmailLogResource.php) | N+1 on paginated admin tables | Move policy to `EmailResender` service; store `resend_available` at write time or batch `whereIn` for page |
| [`UrlRedirect.php`](app/Models/UrlRedirect.php) / [`UrlRedirectSource.php`](app/Models/UrlRedirectSource.php) | `hit_count` in `$fillable`; `match_type` not enum-cast | Mass-assignment / type safety | Remove counters from fillable; `match_type` → `RedirectMatchType` cast |
| [`User.php`](app/Models/User.php) | `role`, `password` in `$fillable` | Elevated risk if any future mass-assignment path appears | `$guarded` for `role` or dedicated `UserRoleAssignment` in admin only; `scopeActive()` |
| [`NotificationRecipientSetting.php`](app/Models/NotificationRecipientSetting.php) | Uncached `emailFor()` | Repeated DB hits | Short TTL cache像 `SmtpSetting::current()`; unique index on `notification_key` |
| [`MaintenanceActionLog.php`](app/Models/MaintenanceActionLog.php) | No admin UI; `action` string | Audit trail underused | Backed enum cast; Filament read-only resource; `User::maintenanceActionLogs()` |

**Factories:** Six models use `HasFactory` without factories ([`database/factories/`](database/factories/) only has User + Blog taxonomy). Add factories for `Page`, CRM leads, `PageVisit` or drop `HasFactory` to avoid false expectations.

### 1.2 Module models (`app/Modules/`)

| Model | Status | Improvement |
|-------|--------|-------------|
| [`Article.php`](app/Modules/Blog/Models/Article.php) | **Production-ready** (factory, SEO, media, content blocks, tests) | Align publish/status with shared trait (below); consider slimming display helpers |
| [`CaseStudy.php`](app/Modules/CaseStudies/Models/CaseStudy.php) | **Stub** — no migrations, no Filament/routes | Add `HasAutoSlug`, SEO/media like Article; migrations + resource before public routes |
| [`KbArticle.php`](app/Modules/KnowledgeBase/Models/KbArticle.php) | **Broken reference** — `morphToMany(KbCategory::class)` but **no `KbCategory` class or migration** | Use shared [`Category`](app/Modules/Common/Models/Category.php) + `TaxonomyType::KnowledgeBase` (pattern from Blog) or implement `KbCategory` + table |
| [`Subscriber.php`](app/Modules/Newsletter/Models/Subscriber.php) | Admin via [`SubscriberResource`](app/Filament/Resources/SubscriberResource.php); public subscribe in [`BlogController`](app/Modules/Blog/Http/Controllers/BlogController.php) | Double opt-in, export, ESP webhooks; encrypt email if policy requires |
| [`MediaAsset`](app/Modules/Media/Models/MediaAsset.php) / catalog | Integrated with Filament media library | Document lifecycle (orphan cleanup job) |

### 1.3 Cross-cutting model patterns

- **`PublishableInterface`** duplicated logic in `CaseStudy`, `KbArticle`, `Page`, `Article` (`scopePublished` + `isPublished`). Add **`HasPublishableStatus` trait** in [`app/Modules/Common/`](app/Modules/Common/) implementing the interface once.
- **`PublishableInterface`** does not enforce status enum — introduce `ContentStatus` enum shared across CMS entities.
- **Domain events:** [`app/Events/`](app/Events/) is empty; lead created / article published could drive webhooks, analytics, cache busts without fat listeners.

---

## 2. New features / modules (recommendations)

| Feature | Justification | Expected benefit |
|---------|---------------|------------------|
| **Complete Case Studies module** | README lists “scaffolded”; model only | Social proof pages, SEO long-tail, sales enablement |
| **Knowledge Base (fix + ship)** | Model exists; missing `KbCategory`/routes | Support deflection, SEO for product terms |
| **White papers / gated assets** | Listed “Planned” in [README](README.md) | Lead magnet + MQL scoring tied to [`ContactLead`](app/Models/ContactLead.php) |
| **Campaign landing pages** | `Page` + templates exist; no A/B or UTM dashboard | Faster marketing experiments |
| **CRM enhancements** | Lead resources exist | Status pipeline, assignee, notes, export CSV, HubSpot/webhook sync |
| **Calendly signed webhooks** | Today: public [`BookDemoController::storeFromCalendly`](app/Http/Controllers/BookDemoController.php) | Stop forged lead injection |
| **reCAPTCHA / Turnstile on all write endpoints** | Sign-in + newsletter gaps | Less spam, API abuse, mail queue noise |
| **Async redirect analytics** | Sync `increment` in [`RedirectMatcher`](app/Services/Redirects/RedirectMatcher.php) | Lower 404/redirect latency under traffic |
| **Maintenance log UI** | [`MaintenanceActionLog`](app/Models/MaintenanceActionLog.php) write-only | Compliance and ops forensics |
| **Disk health: dual-volume** | [`DiskSpaceChecker`](app/Services/WebsiteHealth/Checkers/DiskSpaceChecker.php) only reports `storage_path()` | Production media on separate `public_html/uploads` — warn on media volume free space |
| **Privacy / consent** | [`TrackVisitor`](app/Http/Middleware/TrackVisitor.php) stores IP/UA | Cookie banner, retention job, anonymize IPs |
| **README accuracy pass** | Blog is fully live; Case Studies/KB overstated as “scaffolded” only | Onboarding clarity |

---

## 3. Bugs and issues (by severity)

### Critical

*None identified that break core production paths in code review alone.* Deploy/config mistakes (missing reCAPTCHA secret, debug on) are operational Critical — see High.

### High

| # | Finding | Location |
|---|---------|----------|
| H1 | **reCAPTCHA bypass token always accepted:** `dev-bypassed-token` returns true in all environments | [`app/Services/RecaptchaService.php`](app/Services/RecaptchaService.php) L23–25 |
| H2 | **reCAPTCHA fail-open:** empty `secret_key` ⇒ `verify()` returns true | Same file L19–21 |
| H3 | **`KbArticle` references missing `KbCategory`** — autoload fatal if relationship loaded | [`app/Modules/KnowledgeBase/Models/KbArticle.php`](app/Modules/KnowledgeBase/Models/KbArticle.php) L45 |

### Medium

| # | Finding | Location |
|---|---------|----------|
| M1 | Sign-in POST: honeypot + throttle only — no CAPTCHA; drives LedgerGenie API | [`SignInController`](app/Http/Controllers/SignInController.php), [`StoreSignInRequest`](app/Http/Requests/StoreSignInRequest.php), [`routes/web.php`](routes/web.php) |
| M2 | Calendly completion endpoint public, no shared secret / signature | [`CalendlyBookDemoSync`](app/Services/Calendly/CalendlyBookDemoSync.php), `BookDemoController` |
| M3 | Newsletter subscribe without bot protection | [`SubscribeNewsletterRequest`](app/Http/Requests/SubscribeNewsletterRequest.php) |
| M4 | **Stored XSS surface for privileged CMS users** — unescaped `schema_markup`, `additional_js` | [`seo-head.blade.php`](resources/views/components/seo-head.blade.php), [`blogs/show.blade.php`](resources/views/blogs/show.blade.php), [`ArticleResource`](app/Filament/Resources/ArticleResource.php) |
| M5 | SVG uploads on public `media` disk | [`ManageWebsiteSettings.php`](app/Filament/Pages/ManageWebsiteSettings.php), [`config/filesystems.php`](config/filesystems.php) |
| M6 | Duplicate **`app/app/`** tree (74 files) — not PSR-4 autoloaded; divergent copies of widgets/controllers | [`app/app/`](app/app/) vs [`app/`](app/) |
| M7 | **Committed `node_modules`** under `resources/css/filament/admin/node_modules` (git-tracked) | Repo bloat, supply-chain noise, confused builds |
| M8 | Redirect hit counting: synchronous DB write per redirect | [`RedirectMatcher::responseFor`](app/Services/Redirects/RedirectMatcher.php) |
| M9 | `Cache::flush()` in [`ApplicationCacheService`](app/Services/ApplicationCacheService.php) nukes redirects, plans, SEO caches — heavy toolbar action | By design but blast-radius risk |
| M10 | Fat [`SignInController`](app/Http/Controllers/SignInController.php) (~330 lines) — error mapping duplication | Maintainability / regression risk |

### Low

| # | Finding | Location |
|---|---------|----------|
| L1 | `env()` in [`MediaStoragePaths`](app/Support/Media/MediaStoragePaths.php) — breaks config cache convention | |
| L2 | `DiskSpaceChecker::sameVolume()` heuristic weak on Windows/multi-mount | [`DiskSpaceChecker.php`](app/Services/WebsiteHealth/Checkers/DiskSpaceChecker.php) |
| L3 | Service locator `app()` in several controllers vs constructor DI | Contact/BookDemo/SignIn controllers |
| L4 | Visitor tracking PII without documented retention | [`TrackVisitor.php`](app/Http/Middleware/TrackVisitor.php) |
| L5 | `User::$fillable` includes `role` (mitigated by Filament policy) | [`User.php`](app/Models/User.php) |
| L6 | Case Studies / KB models with **no migrations** — dead code until implemented | `database/migrations/` |
| L7 | Test gaps: `LedgerGenieApiService`, `RecaptchaService` (prod rules), `RedirectMatcher` unit, dashboard metrics services | [`tests/`](tests/) |

### Architectural strengths (context)

- Thin public controllers for CMS/crawlers; **service boundaries** (Mail, Redirects, Sitemap, WebsiteHealth).
- **Isolated PHPUnit** + [`tests/bootstrap.php`](tests/bootstrap.php) DB safeguards.
- **Checkout redirect allowlist** in [`LedgerGenieApiService::isSafeRedirectUrl`](app/Services/LedgerGenie/LedgerGenieApiService.php).
- **Content sanitization** for most blocks ([`ContentBlocks`](app/Support/Content/ContentBlocks.php), [`HtmlSanitizer`](app/Support/Content/HtmlSanitizer.php)).
- **Signed blog preview**, capability-based Filament ([`config/admin-capabilities.php`](config/admin-capabilities.php)).
- Strong mail/queue/redirect/sitemap **feature test** coverage (~68 test files).

---

## 4. Prioritized action list

| Priority | Action | Effort |
|----------|--------|--------|
| P0 | Gate `dev-bypassed-token` to `local`/`testing` only; **fail closed** when reCAPTCHA secret missing outside local | Small |
| P0 | Remove or quarantine [`app/app/`](app/app/) duplicate; add CI grep guard | Small–medium |
| P1 | Fix `KbArticle` taxonomy (shared `Category` or implement `KbCategory` + migrations) | Medium |
| P1 | CAPTCHA on sign-in + newsletter; Calendly HMAC/shared secret | Medium |
| P1 | Untrack nested `node_modules`; rely on root [`package.json`](package.json) build | Small |
| P2 | Extract `Page` publish logic; `WebsiteSetting` cache invalidation on all writes | Medium |
| P2 | Align `ContactLead` PII encryption; shared lead-read trait | Medium |
| P2 | Email log resend N+1 fix | Small |
| P2 | Async/batched redirect hit counts | Medium |
| P3 | `HasPublishableStatus` trait + `ContentStatus` enum | Medium |
| P3 | Case Studies + Knowledge Base end-to-end (migrations, Filament, routes, sitemap) | Large |
| P3 | Unit tests for `LedgerGenieApiService`, production `RecaptchaService` rules | Medium |
| P3 | Maintenance audit Filament resource; dual-volume disk check for media root | Small–medium |
| P3 | Restrict SVG / super-admin-only raw JS+schema; document trusted-author model | Small |
| P4 | CRM pipeline, webhooks, gated downloads, consent management | Large |

---

## 5. Documentation drift

Update [README Future Scalability](README.md) (lines 922–935): **Blog** is implemented (not merely scaffolded); **Case Studies** and **Knowledge Base** remain model-only stubs; **Newsletter** has admin + subscribe API.

---

## Limitations of this review

- No live DAST, dependency CVE scan (`composer audit` / `npm audit`), or production `.env` verification.
- Filament UI regressions and Core Web Vitals need browser/Lighthouse passes.
- Database schema review inferred from models/migrations grep, not full ERD.

**After you confirm this plan, I can turn any P0–P3 item into implementation tasks or produce a exportable markdown report file in `doc/` if you want it committed.**