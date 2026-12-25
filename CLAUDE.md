# FAB Aesthetics — Design 5/6 ("Atelier", brand edition) — project notes for Claude

**This is the live codebase** (client approved demo/design-6 and it went live on 29 Nov 2026). Built Nov 2026 from a copy of design1 after the client rejected designs 1/2/4 and asked for the
layout pattern of queensbydrumaira.com plus her handwritten section order: clinic logo → clinic picture → meet the
founder → clinic pics → Skin Booster / Anti-Wrinkle / Dermal Filler / Thread Lift → "Our services: Skin tightening,
face lift & beyond". Only this folder matters now. The old design1–5 Laravel folders were deleted on 25 Dec 2026;
the design options survive as static HTML in `E:\Project\Fabaesthetics\new\client-preview` (designs 1, 2, 4, 5, 5b, 6),
and Design 3 (never in client-preview) as source in `E:\Project\Fabaesthetics\website\archive\design3-skin-science-source.zip`.

- Client's treatment list lives in `config/menu.php` (items with a `slug` link to DB service pages, the rest open the
  booking pop-up). Parts: `site/parts/menu-grid.blade.php`, `site/parts/book-modal.blade.php`,
  `site/parts/hero-illustration.blade.php`.
- Local dev runs from this clone: start PostgreSQL 17 (`pg_ctl -D "C:/Program Files/PostgreSQL/17/data" start`), then
  `php artisan serve --port=8105`. `.env` (gitignored) points at local Postgres `u885799198_fabaesthetics`.
- Look: defaults are now `D5_THEME=brand` + `D5_HERO=illustration` (= design 6) in `config/menu.php`; the old
  `atelier` theme (espresso & bronze) and `photo` hero still exist behind those switches. Brand theme =
  `public/d5/css/brand.css` (Deep Blush #671c32, Cashmere #e8a2af, Rich Wood #3f2120, Dust #eac9ba, Olive #797056,
  Concrete #e2d4d3; Gambetta + Inter self-hosted in `public/d5/fonts/brand`), official logos in `public/d5/img/brand`
  (per placement in `config/menu.php` → `logos`). Brand assets source: `E:/Project/Fabaesthetics/assets`.
- "Lumi Naju" in the menu is a best-guess reading of the client's handwriting — confirm the name.

## SEO index controls (Admin → SEO: Dashboard, `/admin/seo`)

- `app/Support/SeoPages.php` = registry of fixed pages (main pages, treatment groups, blog categories) with built-in
  default title/description and default index state: pages that existed on the old live site default to **indexed**
  (so launch keeps their rankings), new pages (groups, blog categories) default to **hidden** until SEO is done.
- Per-page "Show in Google" switch (seo_pages.noindex null = default; services/blogs.noindex), "SEO done" date
  (`seo_reviewed_at`), share image (`og_image`) + alt, canonical, focus keyword. New treatments/blogs start hidden.
- Site-wide switch (`site_settings.site_noindex`, `App\Support\SiteSettings`) — typing HIDE required; red banner in admin.
- Hidden = `<meta robots noindex, follow>` + `X-Robots-Tag` (`AddRobotsHeader` middleware) + left out of the sitemap.
  robots.txt never blocks hidden pages (Google must see the noindex). Admin pages always send noindex.
- Tests: `tests/Feature/SeoIndexControlsTest.php`, `tests/Feature/ComplianceTest.php` (`vendor/bin/phpunit`,
  DB changes are rolled back).

## Medical advertising compliance — NO drug brand names (very important)

The word "Botox" (and Dysport/Xeomin) must never appear on the site (medical council guideline). Use "anti-wrinkle
injections / treatment". `config/compliance.php` holds the banned list + rewrite rules; the admin refuses to save them
(`Compliance::error`), the SEO dashboard flags them, and `php artisan content:compliance` scans the DB and every
rendered page (`--fix` rewrites content, renames slugs and adds 301s). The Botox page is now
`/services/skin-treatment/anti-wrinkle-treatment` (301 from botox-treatment); the before/after image was cropped
(caption removed) to `assets/images/before-after/anti-wrinkle.jpg`; original was in design5's `storage/app/retired-assets` (deleted with that folder; never put it back).
The "Botox Magic" YouTube video and the patient review that named the product were removed from `config/clinic.php`.
Local content backup from before the rewrite: `E:\Project\Fabaesthetics\website\archive\content-before-compliance-2026-11-29.sql`.

## Live since 29 Nov 2026 — deploying changes

Deploys go through git (see DEPLOYMENT.md): commit to `main` of `bedang23/fabaesthetics`, then `git pull` on the server.
The local clone is `E:\Project\Fabaesthetics\website\website` (`git config core.longpaths true` is needed on Windows:
ckfinder has very long thumbnail paths). Edit, test and commit here directly (the old design5 working copy is gone).
The local `vendor/` is built on PHP 8.4 — never commit a `composer.lock` regenerated locally.

Server gotchas learned at launch:
- Web PHP is **8.1** (alt-php81 handler in the root `.htaccess`), CLI is 8.2 — keep code 8.1-compatible
  (`/opt/alt/php81/usr/bin/php -l` on the server to lint).
- `vendor/` on the server includes dev packages: run `composer dump-autoload -o`, **not** `--no-dev`
  (that breaks package discovery: "Class Laravel\Sail\SailServiceProvider not found").
- The live MySQL `services`/`blogs` columns `seo_title`/`seo_description` are NOT NULL (empty = default, stored as '').
- `php artisan tinker` fails on the server (PsySH runtime dir); use a small PHP script that boots the app instead.
- Backups from launch day are in `~/backups` on the server (DB dump, code tarball, old `.env`, previous commit
  `1448fc5`) and the DB dump also in `E:\Project\Fabaesthetics\website\live-db`. Rollback: `git reset --hard 1448fc5`
  on the server + restore the DB dump.

After content changes: `php artisan content:compliance` (must report "Clean").

Admin panel notes:
- `admin/template.blade.php` loads jQuery, Bootstrap and DataTables at the *bottom* of the page, after
  `@yield('content')`. Inline scripts inside views/partials must not call `$` directly; wrap them in
  `document.addEventListener('DOMContentLoaded', ...)` (see `admin/partials/detail-modal.blade.php`).
- Don't call `$('.ckeditor').ckeditor()`: the jQuery adapter isn't loaded; `ckeditor.js` already turns
  every `<textarea class="ckeditor">` into an editor. A JS error in the template's ready handler stops DataTables.
- List tables use DataTables responsive: give always-visible columns (name, actions) the class `all`.
- Favicon links live in `partials/favicons.blade.php` (used by the site and admin); bump `?v=` when icons change.
- Every admin route except `/admin` and `/admin/login` sits in the `admin.auth` middleware group (routes/web.php).
- Roles (`admin.role`, put in the session at login, `App\Support\AdminRole`): `admin`/`editor` = everything;
  `seo` (login `seo`, for the SEO person) = SEO dashboard, redirects, landing pages, edit treatments/blogs (no delete),
  own password — never enquiries/exports/dashboard/celebrities. New admin sections are blocked for `seo` unless added
  to `AdminRole::SEO_ALLOWED`.
  Deletes are POST + CSRF, never GET links.
- Enquiries: `contacts` (contact form) and `forms` (landing page) share `LeadAdminController`, `admin/leads.blade.php`
  and `partials/leads-table.blade.php`; statuses live in `App\Support\Leads::STATUSES`. NULL status = enquiries from
  before statuses existed ("Not set"); new ones default to 'new'. `created_at` has a DB default so it is never empty.
- Timestamps are stored in UTC (server and DB sessions are UTC). Show them with `Leads::at()` (India time,
  `config('clinic.timezone')`), never a bare `Carbon::parse()`.
- forms #15-38 have no date (old site); the list shows the closest range from neighbouring dated rows.

---
(Original design1 notes below; paths now use `public/d5/` instead of `public/d1/`.)

# FAB Aesthetics — Design 1 ("Maison") — project notes for Claude

Redesigned Laravel site for the FAB Aesthetics (Dr. Samreen Khan) skin & hair clinic.
Same backend, database and admin panel as the live site (`E:\Project\Fabaesthetics\website\website`),
with SEO fields added; the public frontend is completely new. A sibling redesign lives in `..\design2`
and shares the identical backend code (design1–4 are now retired; only design5 is maintained).

## Local dev

- Run: `php artisan serve --port=8101` (PHP 8.4). `.env` points at local PostgreSQL
  `u885799198_fabaesthetics` (shared with design2 and the old site).
- First run / after deploy: `php artisan migrate` (additive, guarded) then `php artisan images:optimize`
  (pre-builds WebP variants into `public/cache/img`, gitignored).

## Pillar landing pages (Google Ads) — Admin → Landing pages (`/admin/landing-pages`)

- 5 pages from the SEO team's doc, content **verbatim** in `config/landing.php` (`**bold**` = their keywords,
  rendered as `<strong>` by `LandingPages::md()`). Don't reword it; regenerate from their doc if they send changes.
- URLs (their target slugs, root level): `/hair-restoration-regrowth-mumbai`, `/body-contouring-fillers-tightening-mumbai`,
  `/skin-rejuvenation-anti-aging-mumbai`, `/acne-scar-pigmentation-treatment-mumbai`, `/regenerative-medicine-skin-repair-mumbai`.
- **OFF by default** (`site_settings` key `landing_live.lp-…`). Off = 404 for visitors and Google, not in the sitemap;
  a logged-in admin sees a preview with a yellow banner + noindex. On = indexable (SEO dashboard key `lp-…`) + sitemap.
- View `site/pillar.blade.php` + `public/d5/css/pillar.css` (loaded via `@stack('styles')`); forms post to
  `landingpageform.submit`, so leads land in Landing Page Enquiries (page_url tells you which page).
- Old `/landing-page` (noindex) is untouched.

## Home page extras

- Hero = the clinic reception drawn from the client's photo (`site/parts/hero-reception.blade.php`, one SVG):
  three lit arches (gold monogram · glass door · wide main "FAB AESTHETICS" sign), crystal chandeliers, marble mural,
  fluted plum desk, shell chair, sofa, table, rug. Textures in `public/d5/img/hero/` (arch-damask.webp,
  mural-marble.webp, monogram-mask.png) + `d5/img/brand/sign-lettering.png`. `D5_HERO=arch|photo|illustration`
  switches to the older options.
- Celebrities: `celebrities` table, Admin → Celebrities (add/edit/hide/order/delete, uploads resized to
  `public/images/celebs`). Photos are never cropped (each keeps its aspect ratio) and open in the lightbox.

## Where things are

- Public views: `resources/views/layouts/site.blade.php`, `resources/views/site/*.blade.php`,
  design parts in `resources/views/site/parts/`, 404 in `resources/views/errors/404.blade.php`.
- Design assets: `public/d1/css/site.css`, `public/d1/css/fonts.css` (self-hosted fonts in `public/d1/fonts`),
  `public/d1/js/site.js`. No build step, no CDNs, no jQuery on the public site.
- Shared (identical in design1/design2):
  - `config/clinic.php` — NAP, tracking IDs, videos, reviews, before/after, FAQs (single source of truth).
  - `app/Support/Catalog.php` — groups treatments by concern (hub pages `/services/{group}`); service URLs
    still use the legacy `category` column so existing rankings are kept.
  - `app/Support/Seo.php` — titles/meta/canonical/OG + JSON-LD graph (MedicalClinic, Physician, FAQPage,
    MedicalProcedure, BlogPosting, VideoObject, BreadcrumbList, ItemList).
  - `app/Support/ContentHtml.php` — cleans CKEditor HTML, first `<h1>` becomes the page H1, TOC ids, FAQ extraction.
  - `app/Support/Img.php` — responsive WebP `<img>` with width/height (use `Img::tag()` for every image).
  - `partials/seo|tracking|lead-hidden|conversion|antispam`, `site/sitemap`, admin views & controllers.
- Admin additions: SEO card + FAQ editor on service/blog forms, `/admin/seo/pages` (static page meta),
  `/admin/seo/redirects` (301 manager), lead source/UTM in the enquiry modal and Excel export.

## URLs (unchanged from the old site, plus new hubs)

`/`, `/about`, `/contact-us`, `/services`, `/services/{group}`, `/services/{category}/{slug}`, `/blogs`,
`/blogs/{category}`, `/blogs/{category}/{slug}` (legacy title-style slugs 301 to clean slugs),
`/landing-page` (Google Ads, noindex), `/form-success`, `/sitemap.xml`, `/robots.txt` (dynamic; blocks
everything unless APP_URL is the real domain or APP_ENV=production).

## Going live (not done yet)

This folder is not a git repo and is not deployed. To launch it, replace the live site's code with this
folder's code (keep the server's `.env` and `public/images`), then on the server: `composer install --no-dev`,
`php artisan migrate --force`, `php artisan images:optimize`, `php artisan config:clear && php artisan view:clear`.
Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://fabaesthetics.in`, and optionally
`GOOGLE_ADS_CONVERSION_LABEL`. Never commit `.env`; the server uses MySQL, local uses PostgreSQL.
