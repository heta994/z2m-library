# SEO Audit Report — Zero2Maker Library (z2m-library)

**Project:** Laravel 12 full-stack part library (`library.zero2maker.com`)  
**Report date:** May 30, 2026  
**Scope:** All SEO-related implementation found in the repository (code, config, public assets, routes)

---

## Executive summary

The project has a **solid foundational SEO layer** aimed at public discovery of published parts: dynamic meta tags, Open Graph / Twitter cards, canonical URLs, JSON-LD structured data, XML sitemaps, `robots.txt`, Google Search Console verification, and Google Analytics. Implementation is **custom (no dedicated SEO package)** and centered on `StructuredDataService`, layout components, and two sitemap controllers.

**Strengths:** Part detail pages are the most complete (unique title, description, OG image, Product + Breadcrumb schema). URL structure is human-readable. Sitemaps only include **published** parts.

**Main gaps:** Duplicate part URLs without 301 consolidation, missing default OG image asset, kits and secondary sitemap not fully wired, no `noindex` on private/admin surfaces, FAQ schema unused, `keywords` DB field not surfaced in UI, and several on-page / technical refinements listed in Section 8.

---

## 1. Technical SEO infrastructure

### 1.1 XML sitemaps

| Endpoint | Controller | Purpose |
|----------|------------|---------|
| `/sitemap.xml` | `App\Http\Controllers\SitemapController` | Primary sitemap |
| `/parts-sitemap.xml` | `App\Http\Controllers\PartsSitemapController` | Parts-only sitemap |

**Primary sitemap (`SitemapController`) includes:**

- Home `/` — `changefreq: daily`, `priority: 1.0`
- `/parts` — `daily`, `0.9`
- Static routes (if registered): `appnotes`, `terms-of-use`, `terms-conditions`, `privacy-policy` — `monthly`, `0.5`
- Every **published** part via `$part->full_url` — `weekly`, `0.8`, `lastmod` from `updated_at` or `published_at`

**Parts-only sitemap:** Same published parts and SEO URLs; no home/static pages.

**Implementation details:**

- XML escaped with `htmlspecialchars(..., ENT_XML1)`
- `Content-Type: application/xml; charset=utf-8`
- `Cache-Control: public, max-age=3600` (1 hour)
- Base URL from `config('app.url')` — must match production `APP_URL`

**Routes:** `routes/web.php` lines 17–19.

**Not in sitemap (gaps):**

- `/kits` and `/kits/{kit}` (public kit pages exist)
- `/contributors/{contributorKey}`
- `/sticker`, `/sticker2` (likely intentional — utility, not core content)
- `/parts-sitemap.xml` is **not** referenced in `robots.txt` (only main sitemap is)

### 1.2 robots.txt

**File:** `public/robots.txt`

```
User-agent: *
Allow: /

Sitemap: https://library.zero2maker.com/sitemap.xml
```

- Allows full site crawl (no `Disallow` for `/admin`, `/vendor`, `/reviewer`, `/login`, etc.)
- Hard-coded production sitemap URL (correct for prod; local/staging crawlers still point at production unless overridden at deploy)

### 1.3 Canonical URLs

Implemented in:

- `resources/views/components/app-layout.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/guest.blade.php`

```html
<link rel="canonical" href="{{ url()->current() }}">
```

**Behavior:** Canonical always matches the **currently requested URL**, not necessarily the preferred SEO URL.

**Duplicate URL risk:** Two public routes resolve to the same part:

- **Preferred (SEO):** `/parts/{category}/{name}/{part}` → `parts.show` → `Part::full_url`
- **Legacy/simple:** `/parts/{part}` → `parts.show.simple` (part number or numeric id)

`PartController::show()` does **not** 301-redirect simple URLs to `full_url`. Search engines may index both unless canonicals consistently use one pattern (they currently reflect whichever URL was opened).

### 1.4 SEO-friendly URLs (`Part` model)

**Accessor:** `Part::getFullUrlAttribute()` (`app/Models/Part.php`)

Pattern: `/parts/{categorySlug}/{nameSlug}/{part_number}`

- Category slug: category name stripped of prefixes like `EM - `, then `Str::slug()`
- Name slug: from part name
- Part segment: `part_number` (route key)

**Route binding:** `getRouteKeyName()` returns `part_number`; binding supports numeric id and suffix variants.

### 1.5 Trailing slashes

`public/.htaccess` — 301 redirect removes trailing slashes (good for URL consistency).

### 1.6 Indexation controls

- **No** `meta name="robots"` (`noindex` / `nofollow`) found on admin, dashboard, auth, or sticker views.
- Unpublished / draft / rejected parts: `abort(404)` for guests (good — not in sitemap).
- Soft-deleted parts: custom `parts.deleted` view (may still be reachable if URL known; not in sitemap).

### 1.7 Health check

- Laravel health route: `/up` (not SEO-critical).

### 1.8 Environment & config

| Setting | Role |
|---------|------|
| `APP_URL` | Canonical base, sitemap `<loc>`, schema.org URLs |
| `APP_NAME` | Default `<title>` suffix (default config: `PartNumber`) |
| `RESPONSE_CACHE_*` | Optional full-page cache (Spatie) — see Section 6 |

---

## 2. On-page SEO (meta tags & document structure)

### 2.1 Primary layout: `x-app-layout`

**File:** `resources/views/components/app-layout.blade.php`

**Props:** `title`, `metaDescription`, `ogImage`, `noMainPadding`

| Element | Implementation |
|---------|----------------|
| `<html lang>` | `{{ str_replace('_', '-', app()->getLocale()) }}` |
| `<title>` | `{title} • {APP_NAME}` or app name alone |
| Meta description | Prop or default copy about Zero2Maker Library |
| Canonical | `url()->current()` |
| Favicon | `storage/z2m-logo/fevicon.jpg` |
| apple-touch-icon | Same |

**Default meta description (site-wide fallback):**

> Zero2Maker Library is an open learning platform for electronics, robotics and maker education.

Variants exist for OG/Twitter default strings (slightly different wording).

### 2.2 Open Graph

| Property | Value |
|----------|--------|
| `og:title` | Page title or app name |
| `og:description` | Meta description or default |
| `og:url` | Current URL |
| `og:type` | **Always `article`** (even for listing/home — suboptimal for `/` and `/parts`; `website` is more typical for indexes) |
| `og:image` | `$ogImage` or `asset('images/default-share.png')` |

**Missing (common recommendations):** `og:site_name`, `og:locale`, `og:image:width` / `og:image:height`, absolute URL enforcement for images.

### 2.3 Twitter Card

- `twitter:card`: `summary_large_image`
- `twitter:title`, `twitter:description`, `twitter:image` — aligned with OG
- **No** `twitter:site` or `twitter:creator`

### 2.4 Google Search Console

```html
<meta name="google-site-verification" content="7xd6d7oz5iHsqxH0XKpEKv8BRAVMBW96Sz9JWbEN_u8" />
```

Present **only** in `components/app-layout.blade.php`, **not** in `layouts/guest.blade.php` (auth pages use guest layout).

### 2.5 Page-level customization

| Page | Title | Meta description | OG image | Schema (extra) |
|------|-------|------------------|----------|----------------|
| **Part detail** `parts/show.blade.php` | Part name | `Str::limit(strip_tags(description), 155)` | `resolve_part_image($part)` or default | Product, Breadcrumb |
| **Parts index** `parts/index.blade.php` | `Parts` | Default only | Default | Breadcrumb (Home → Library) |
| **Kits index/show** | Kit name / `Kits` | Default only | Default | None |
| **Static legal** | Page title | Default | Default | None |
| **Admin/vendor/reviewer** | Various | Default | Default | Org + WebSite only (via layout) |

**Only part show pages** pass custom `metaDescription` and `ogImage` into the layout.

### 2.6 Heading structure (public pages)

- **Parts index:** `<h1>Browse Components</h1>` — good
- **Part show:** `<h1>` with part number styling — good primary heading
- **Kits:** No dedicated audit of `<h1>` in this report; kit show uses layout title but verify on-page `<h1>` matches kit name

### 2.7 Internal linking

- Header/footer: Browse Library, legal pages, social profiles
- Part cards link via `$part->full_url` (`resources/views/parts/partials/card.blade.php`)
- Breadcrumb schema on index/show (not always visible UI breadcrumbs on every page)
- Footer links to Instagram, Facebook, LinkedIn (`rel="noopener noreferrer"`)

### 2.8 Content fields supporting findability

**Database** (`parts` table migration): `description`, `specification`, `keywords` (nullable text).

**Search** (`PartController::index`): queries `name`, `part_number`, `slug`, `sku`, `keywords`, `specification`, `description`, category, manufacturer, tags, vendors, kits.

**Gap:** `keywords` column is **not** exposed in create/edit Blade forms (grep shows no form fields) — SEO intent in DB without editor workflow.

---

## 3. Structured data (JSON-LD)

### 3.1 Service

**Class:** `App\Services\StructuredDataService`  
**Registered:** Singleton in `AppServiceProvider`  
**Injected into views:** View composer for `app-layout`, `layouts.app`, `layouts.guest`, `parts.index`, `parts.show`, `faq-schema`

**Renderer:** `resources/views/components/structured-data.blade.php` — `<script type="application/ld+json">` with `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT`

### 3.2 Schema types implemented

#### Organization (global)

- `@type`: Organization
- `name`, `url`, `logo` (`asset('storage/z2m-logo/fevicon.jpg')`)
- `sameAs`: Facebook, Twitter, LinkedIn URLs
- `contactPoint`: support email `support@zero2maker.com`

#### WebSite + SearchAction (global)

- `potentialAction` → SearchAction
- Target: `{APP_URL}/parts?q={search_term_string}`
- Matches actual search param `q` on parts index — **aligned**

#### BreadcrumbList

- Always includes Home → `config('app.url')`
- **Parts index:** Library → `route('parts.index')`
- **Part show:** Library → category filter URL → part name → `full_url`

#### Product (part detail only)

- `name`, `description` (stripped HTML), `image`, `sku`, `mpn` (part_number)
- `brand`, `category`, `url`, `additionalProperty` (parsed from specification lines `key: value`)
- `offers`: from approved `partVendors` (seller org, product URL, InStock)

**Caveats for validators:**

- Empty description may produce weak Product markup
- Multiple offers vs single offer handled
- Image must be absolute URL for rich results (`primary_image_url` / resolved paths)

#### FAQPage

- `generateFaqSchema($faqs)` implemented
- Component: `resources/views/components/faq-schema.blade.php`
- **Usage:** No Blade view includes `faq-schema` (dead code path today)

### 3.3 Stack extension

Pages push extra schema via `@push('schema')` — used on `parts/index` and `parts/show`.

---

## 4. Analytics & measurement

### 4.1 Google Analytics 4 (gtag.js)

In `app-layout` and `guest` layout:

- Measurement ID: **`G-BPHLZ9CB1S`**
- Async load from `googletagmanager.com`
- `gtag('config', 'G-BPHLZ9CB1S')`

**Note:** Admin/authenticated traffic is also measured unless filtered in GA4 property settings.

### 4.2 No other tags found

- No Google Tag Manager container snippet (direct gtag only)
- No Meta Pixel, Hotjar, etc. in layouts reviewed

---

## 5. Performance & Core Web Vitals (SEO-adjacent)

### 5.1 Spatie Laravel Response Cache

- **Package:** `spatie/laravel-responsecache` ^7.7 (composer)
- **Config:** `config/responsecache.php`
- **Default:** `RESPONSE_CACHE_ENABLED` → **true**
- **Lifetime:** 7 days (`60 * 60 * 24 * 7`)
- **Profile:** `CacheAllSuccessfulGetRequests` (all successful GETs)
- **CSRF replacer** registered for cached HTML

**SEO impact:** Faster TTFB for repeat visitors/crawlers on cache hits. Ensure cache invalidation runs on part publish/update (verify ops run `php artisan responsecache:clear` or equivalent — `public/clear.php` references ResponseCache facade).

### 5.2 Front-end delivery

- Vite bundles: `resources/css/app.css`, `resources/js/app.js`
- `modulepreload` for built JS when manifest exists
- `preconnect` to Google Fonts; Inter + DM Sans loaded from Google CDN (render-blocking CSS — LCP consideration)
- Part show loads Swiper from jsDelivr CDN (extra third-party weight)

### 5.3 Images

- Part show: primary images with `alt="{{ $part->name }}"` — good
- Part cards: `alt` uses part name or `'Part image'` — good
- **Parts index kit thumbnails:** `alt=""` — accessibility/SEO weak
- **Lazy loading:** Used in edit UI; not consistently on public listing images
- Storage route sets long `Cache-Control` for assets — good

### 5.4 Default share image gap

Layouts reference `public/images/default-share.png` for OG/Twitter fallback.

**Repository status:** File **not present** under `public/images/` (only icons/dashboard assets). Social previews and schema fallbacks may break or show broken images until this asset is added.

---

## 6. Social & brand consistency

| Item | Detail |
|------|--------|
| Organization schema `sameAs` | facebook.com/zero2maker, twitter.com/zero2maker, linkedin.com/company/zero2maker |
| Footer social | instagram.com/zero2maker, facebook.com/zero2maker.org, linkedin.com/company/zero2maker |
| **Inconsistency** | Schema Facebook URL differs from footer (`zero2maker` vs `zero2maker.org`) — worth aligning for entity clarity |

---

## 7. Public vs non-public URL inventory

### 7.1 High SEO value (indexed intent)

| URL pattern | Indexable content |
|-------------|-------------------|
| `/` | Parts library home (same as parts index controller) |
| `/parts` | Searchable catalog |
| `/parts/{category}/{name}/{part_number}` | Part detail (primary) |
| `/parts/{part}` | Part detail (duplicate pattern) |
| `/kits`, `/kits/{kit}` | Published kits |
| `/terms-of-use`, `/terms-conditions`, `/privacy-policy` | Legal |
| `/appnotes` | Static view |
| `/contributors/{key}` | Contributor profile |

### 7.2 Low / negative SEO value (should consider `noindex`)

| Area | Examples |
|------|----------|
| Auth | `/login`, `/register`, password reset |
| Dashboards | `/admin/*`, `/vendor/*`, `/reviewer/*`, `/dashboard` |
| Profile | `/profile` |
| Tools | `/sticker/*`, `/sticker2/*` |
| Debug | `/debug/image/*`, `/debug/part/*` (auth middleware) |

None of these emit `noindex` today.

---

## 8. Gaps, risks & recommendations

### 8.1 High priority

1. **301 redirect** simple part URLs (`/parts/{part_number}`) → `$part->full_url` when category/name segments are missing.
2. **Add** `public/images/default-share.png` (recommended 1200×630) for default OG/Twitter/Product fallback.
3. **Expand sitemap** with `/kits` and published kit URLs; optionally add `/parts-sitemap.xml` to `robots.txt` or use sitemap index XML.
4. **`noindex`** on authenticated/admin/sticker routes (middleware or layout meta) to conserve crawl budget.
5. **Set `og:type` to `website`** on home and parts index; keep `product` or `article` on part pages (OG product type is not standard — `article` or dedicated Product schema is already present).

### 8.2 Medium priority

6. **Per-page meta** for `/parts` (keyword-rich description), kits, and top static pages.
7. **Canonical to preferred URL** on part pages: always emit `full_url` in `<link rel="canonical">` even when accessed via simple route.
8. **Wire or remove** FAQ schema component; if you add FAQ content, include `<x-faq-schema :faqs="..." />`.
9. **Expose `keywords` field** in reviewer/admin part forms with guidance (comma-separated terms).
10. **Align** Organization `sameAs` URLs with live social profiles.
11. **Add** `twitter:site` if you have a brand handle.
12. **Google site verification** on `guest` layout for completeness (optional).

### 8.3 Lower priority / ongoing

13. **hreflang** — not needed unless multi-locale launches (`APP_LOCALE` is `en` only).
14. **Pagination SEO** — if parts index paginates, add `rel="prev"` / `rel="next"` (verify pagination in index view).
15. **Image SEO** — fix empty `alt` on kit thumbnails; add `loading="lazy"` on listing grids.
16. **Structured data testing** — validate samples in [Google Rich Results Test](https://search.google.com/test/rich-results).
17. **Automated tests** — no Pest tests for sitemap XML or meta tags; consider feature tests for regression safety.
18. **Sitemap scale** — if part count exceeds ~50k URLs, split sitemaps + sitemap index.

---

## 9. File & code reference map

| Concern | Location |
|---------|----------|
| Main layout / meta / GA / GSC | `resources/views/components/app-layout.blade.php` |
| Guest layout (auth) meta | `resources/views/layouts/guest.blade.php` |
| Legacy app layout | `resources/views/layouts/app.blade.php` |
| JSON-LD partial | `resources/views/components/structured-data.blade.php` |
| FAQ schema (unused) | `resources/views/components/faq-schema.blade.php` |
| Structured data logic | `app/Services/StructuredDataService.php` |
| View composer | `app/Providers/AppServiceProvider.php` |
| Part page SEO | `resources/views/parts/show.blade.php` |
| Parts index schema | `resources/views/parts/index.blade.php` |
| Part URL accessor | `app/Models/Part.php` → `getFullUrlAttribute()` |
| OG image helper | `app/helpers.php` → `resolve_part_image()` |
| Sitemaps | `app/Http/Controllers/SitemapController.php`, `PartsSitemapController.php` |
| Routes | `routes/web.php` |
| robots.txt | `public/robots.txt` |
| Response cache | `config/responsecache.php`, `composer.json` |
| Trailing slash 301 | `public/.htaccess` |

---

## 10. Third-party SEO packages

| Package | Present? | SEO role |
|---------|----------|----------|
| spatie/laravel-sitemap | No | — |
| artesaos/seotools / laravel-meta | No | Custom Blade implementation |
| spatie/laravel-responsecache | **Yes** | Performance / crawl efficiency |
| Google Analytics | gtag inline | Measurement |
| Google Search Console | Meta verification | Indexing ownership |

---

## 11. Pre-launch / production checklist

- [ ] `APP_URL=https://library.zero2maker.com` in production `.env`
- [ ] Submit `https://library.zero2maker.com/sitemap.xml` in Search Console
- [ ] Confirm `default-share.png` exists and previews correctly (Facebook Sharing Debugger, Twitter Card Validator)
- [ ] Test Product + Breadcrumb rich results for a sample part URL
- [ ] Decide crawl policy for `/admin`, `/login`, stickers — add `noindex` if needed
- [ ] Implement 301 from `/parts/{part_number}` → canonical `full_url`
- [ ] After bulk content changes: clear response cache and verify sitemap `lastmod`
- [ ] Filter GA4 to exclude internal/staff traffic if desired

---

## 12. Summary scorecard (qualitative)

| Area | Status | Notes |
|------|--------|-------|
| Meta titles/descriptions | **Partial** | Strong on part pages; generic elsewhere |
| Open Graph / Twitter | **Good** | Missing site name; default image missing file |
| Canonical URLs | **Partial** | Present but duplicate URL patterns |
| Structured data | **Good** | Product + breadcrumbs; FAQ unused |
| Sitemaps | **Good** | Missing kits; secondary sitemap not in robots |
| robots.txt | **Basic** | Allow all; single sitemap line |
| URL structure | **Good** | Semantic slugs + part number |
| Analytics | **Good** | GA4 installed |
| Search Console | **Good** | Verified on main layout |
| Performance cache | **Good** | ResponseCache enabled |
| Indexation hygiene | **Needs work** | No noindex on private areas |
| Image SEO | **Partial** | Part detail good; listings inconsistent |
| Content keywords field | **Underused** | DB only, no admin UI |

---

*This report was generated from static analysis of the repository. Validate behavior on the live deployment (HTTPS, redirects, cache headers, and Search Console coverage) before treating items as production-verified.*
