# Adv. Jwalin J. Desai — Website

A public, informational website for **Adv. Jwalin J. Desai, Advocate & Legal Advisor (Ahmedabad)**.
It is built with core PHP, HTML5, CSS3 and vanilla JavaScript, using GSAP and ScrollTrigger for animation.
It needs no database, CMS, Node.js, npm or build step: copy the files to an Apache server with PHP and it runs.

---

## 1. Requirements

| Component | Version / notes |
|---|---|
| Apache | 2.4+ with `mod_rewrite` (required) and `AllowOverride All` for the site directory |
| PHP | 7.4 or newer (tested on PHP 8.3) |
| Optional Apache modules | `mod_headers`, `mod_expires`, `mod_deflate` / `mod_brotli`, `mod_mime` (all used through `<IfModule>`, so the site still runs without them) |

## 2. Deployment

1. Upload **all** files, including the hidden `.htaccess` files, to the web root, e.g. `public_html/`.
2. Check that `mod_rewrite` is enabled and that the virtual host allows `.htaccess` overrides (`AllowOverride All`).
3. Open `includes/config.php` and confirm `site_url` (`https://advjwalindesai.com`). It is used for canonical URLs, Open Graph tags and structured data.
4. Visit the site and check the following:
   - `/about`, `/practice-areas/banking-finance` and `/sector-expertise/fintech` load.
   - `/includes/config.php` returns the 404 page.
   - An unknown URL shows the custom 404 page.
5. Once HTTPS works, uncomment the `Strict-Transport-Security` line in `.htaccess`.
6. Submit `https://advjwalindesai.com/sitemap.xml` in Google Search Console.

**Sub-directory installs** (e.g. `example.com/site/`) work: PHP links adapt automatically. You also need to make three changes:

- set `RewriteBase /site/` in `.htaccess`
- update the two `ErrorDocument` paths
- update the icon paths in `site.webmanifest`

**Local preview without Apache.** From the project folder, run `php -S localhost:8000 router.php` and open http://localhost:8000. `router.php` mirrors the `.htaccess` clean-URL rules for PHP's built-in server. It does nothing under Apache.

**Temporary preview on Vercel or Netlify.** These hosts do not run PHP. Generate a static snapshot with `php includes/export-static.php dist`, then deploy the `dist` folder. For Vercel, `main` already includes a pre-built snapshot in `vercel-preview/`, and `vercel.json` tells Vercel to serve that folder. Apache blocks the folder, so it never appears on the production site. A GitHub Action (`.github/workflows/build-preview.yml`) regenerates the snapshot automatically whenever content changes on `main`, including edits made directly on GitHub. To regenerate it by hand instead:

```bash
php includes/build-css.php
php includes/export-static.php vercel-preview
```

## 3. Clean URLs

| URL | File |
|---|---|
| `/` | `index.php` |
| `/about` | `about.php` |
| `/practice-areas` | `practice-areas.php` |
| `/practice-areas/{slug}` | `practice-area.php?slug={slug}` (reusable template) |
| `/sector-expertise` | `sector-expertise.php` |
| `/sector-expertise/{slug}` | `sector.php?slug={slug}` (reusable template) |
| `/contact`, `/disclaimer`, `/privacy-policy`, `/terms-of-use` | matching `.php` files |
| anything else | `404.php` (returns HTTP 404) |

Requests for `*.php`, `index.php`, URLs with a trailing slash and the legacy `?slug=` URLs are 301-redirected to the clean form.
Requests to `includes/`, `data/` and dot-files are blocked. They are blocked in the root `.htaccess`, again in a `.htaccess` inside each of those directories, and by a PHP guard in every include.

## 4. Project structure

```
/
├── index.php, about.php, practice-areas.php, practice-area.php,
│   sector-expertise.php, sector.php, contact.php, disclaimer.php,
│   privacy-policy.php, terms-of-use.php, 404.php
├── sitemap.xml, robots.txt, site.webmanifest, favicon.ico, .htaccess
├── includes/
│   ├── config.php            ← site-wide settings (identity, SEO, disclaimer)
│   ├── functions.php         ← helpers (url, icon, picture, breadcrumbs, page_hero…)
│   ├── header.php, footer.php, navigation.php, seo.php, disclaimer-modal.php
│   └── build-css.php         ← optional CLI CSS bundler (see §7)
├── data/
│   ├── practice-areas.php    ← all ten practice areas (single source of truth)
│   ├── sectors.php           ← the three sectors
│   └── office-information.php← address, phones, email, hours
└── assets/
    ├── css/   variables · reset · style · components · animations · responsive (+ site.min.css bundle)
    ├── js/    main.js · animations.js · vendor/gsap.min.js · vendor/ScrollTrigger.min.js
    ├── fonts/ Cormorant Garamond & Inter (self-hosted WOFF2, SIL OFL)
    ├── icons/ Lucide SVG icons (ISC licence)
    └── images/ branding · hero · profiles · practice-areas · sectors
```

## 5. Editing content

You do not need to touch the page templates for routine edits.

| To change… | Edit |
|---|---|
| Name, designation, qualifications, enrolment, memberships, courts, portrait | `includes/config.php` → `advocate` |
| Logo (instead of the typographic wordmark) | `includes/config.php` → `brand.logo_image` |
| Address, phone numbers, email, office hours, map link | `data/office-information.php` |
| Practice-area text, scope, statutes, related areas | `data/practice-areas.php` |
| Sector text, focus areas, regulatory considerations | `data/sectors.php` |
| Disclaimer modal behaviour (on/off, days remembered, decline URL, version) | `includes/config.php` → `disclaimer` |
| Colours, fonts, spacing | `assets/css/variables.css` (CSS custom properties) |

Profile fields that are empty in `config.php` (`qualifications`, `enrolment`, `memberships`, `courts`, `portrait`) are hidden. Once you fill them in, they appear automatically on the homepage profile and on the About page.

**Adding a practice area or sector.**
1. Add an entry to the data file.
2. Add images named `assets/images/practice-areas/{slug}-{640|1280|1600}.webp` (or `sectors/{slug}-…`).
3. Add the new URL to `sitemap.xml`.

Navigation, footer and related links update themselves.

**After you change the disclaimer text,** bump `disclaimer.version` in `config.php` so that returning visitors are asked to acknowledge it again.

## 6. Images

The previous website contained no photography. All imagery in this build is **original, procedurally rendered architectural artwork** made for this project: colonnades, arcades, façade fins, stairs, and abstract sector scenes. It carries no third-party licence obligations.

To use real photography, replace the files and keep the same names and widths. Use licensed or owner-supplied images only.

| Set | Files | Widths |
|---|---|---|
| Home hero | `hero/colonnade-{w}.webp` | 640, 1280, 1920 (16:10) |
| Editorial image | `hero/arcade-{w}.webp` | 600, 900, 1200 (4:5) |
| Profile backdrop | `profiles/steps-{w}.webp` | 600, 900, 1200 (4:5) |
| Practice areas | `practice-areas/{slug}-{w}.webp` | 640, 1280, 1600 (16:10) |
| Sectors | `sectors/{slug}-{w}.webp` | 640, 1280, 1600 (≈ 16:11) |

**Professional portrait.** Save the image as e.g. `assets/images/profiles/portrait.webp` (about 1200×1500) and set `'portrait' => 'profiles/portrait.webp'` in `config.php`. It replaces the monogram panel on the homepage and the About page.

**Social image.** The sharing image is `assets/images/branding/og-image.jpg` (1200×630).

## 7. Performance

The following are already in place:

- WebP images in responsive `srcset` sizes, with lazy loading below the fold.
- The hero image is preloaded with `fetchpriority="high"`.
- Fonts are self-hosted WOFF2 with `font-display: swap`. The two primary fonts are preloaded, and metric-adjusted fallbacks prevent layout shift.
- All scripts are deferred.
- `.htaccess` sets long-term caching for versioned assets, and gzip/Brotli compression.

**CSS bundle.** The six source stylesheets are combined into `assets/css/site.min.css`. When that bundle is newer than every source file, it is inlined into each page (`inline_css` in `config.php`), which removes render-blocking requests. When a source file is newer than the bundle (for example, right after you edit it), the site automatically links the individual source files instead. Nothing breaks if you skip the bundle step. To refresh the bundle:

```bash
php includes/build-css.php
```

After editing JavaScript, bump `asset_version` in `config.php`.

**Lighthouse (lab, local Apache, before production hosting).**

| | Performance | Accessibility | Best practices | SEO |
|---|---|---|---|---|
| Desktop | 99–100 | 100 | 100 | 100 |
| Mobile (simulated slow 4G) | 93–97 | 100 | 100 | 100 |

## 8. Accessibility and interaction

- Includes a skip link, semantic landmarks, a logical heading order and breadcrumbs (also as JSON-LD).
- `aria-current` marks the active page; focus is visible in gold.
- **Dropdowns** open on hover or keyboard focus. The chevron buttons toggle them and keep `aria-expanded` in sync. `Esc` closes a dropdown and returns focus.
- **Mobile menu** is full-screen, traps focus, closes on `Esc` and uses accordion sub-menus.
- **Disclaimer modal** traps focus and makes the rest of the page `inert`. It requires an explicit choice, so `Esc` does not dismiss it. The acknowledgement is stored in `localStorage` for `remember_days` (default 30) and per `version`. "Decline & Leave" navigates to `decline_url`. The modal is not shown on `/disclaimer`.
- **Motion.** `prefers-reduced-motion` disables animation. Without JavaScript, or if GSAP fails to load, all content stays visible (CSS fallback).
- **Responsive testing.** Tested at 320, 375, 480, 768, 1024, 1440 and 1920 px with no horizontal scrolling.

## 9. SEO

- Every page has a unique title and meta description, a canonical URL, Open Graph and Twitter tags, and a sharing image.
- Structured data uses JSON-LD: `WebSite`, `LegalService`, `Person` and `BreadcrumbList`. It holds factual fields only — no ratings, reviews or claims.
- Also included: `sitemap.xml` (21 URLs), `robots.txt`, favicon (ICO and SVG), touch icons and a web manifest.

## 10. Professional-conduct compliance (Bar Council of India)

> **Important:** Before launch, have a qualified person review all public content against the Bar Council of India Rules, particularly **Rule 36** (prohibition on solicitation and advertising) and its permitted-information guidelines. The disclaimer modal does not, by itself, establish compliance.

Steps taken in this build:

- **Removed from the previous site:**
  - "Schedule Consultation", "Free Consultation" and "Accepting new clients" calls to action.
  - The AI "Ask a legal question" chat widget.
  - "Why Choose Us" comparative claims.
  - "Strategic legal partner", "high-stakes", "assertive" and "forceful advocacy" language.
  - Promotional trust badges ("Rapid Response", "Global Capabilities").
- **No content invented.** There are no testimonials, client names, statistics, awards, success claims, rankings or outcome guarantees.
- **Contact page is informational only.** It has no enquiry form, booking system or data capture.
- **Legal-information notes.** Practice and sector pages include statute lists and sector notes, each with a "general information only" notice.

## 11. Content handover — items needing the owner's input or verification

### Missing information (kept unpublished until supplied)

These fields exist in `config.php` or the data files and appear automatically once you fill them in.

1. **Academic qualifications:** degree(s), institution(s), year(s).
2. **Bar Council enrolment:** State Bar Council, enrolment number and year.
3. **Professional memberships:** bar associations and professional bodies.
4. **Courts and jurisdictions** where the advocate regularly appears.
5. **Professional photograph** of Adv. Jwalin J. Desai.
6. **Office timings.** These were not published on the previous site.
7. **Exact Google Maps link** for the chambers. The Directions links currently use an address search.
8. **Year of establishment or years of practice.** Not published.
9. **Verified logo.** See below.

### Verify before launch

- **Email address.** The previous site's address is published: `zerohourlegal@gmail.com`. Confirm that it is the intended professional contact.
- **Telephone numbers.** `+91 94295 19002` (mobile) and `079 3589 4403` (office) are taken from the previous site.
- **Logo.** The previous site used a purple infinity-style mark, kept as `assets/images/branding/logo-mark-original.png`. Its provenance is unconfirmed, because the same template also carried another brand's name (see below). The typographic wordmark is shown by default and the file has not been deleted. To use it, or a replacement, set `brand.logo_image`.
- **Written content.** Text was rewritten from the previous site for clarity and a non-promotional tone. Please review:
  - practice and sector overviews
  - the five "Approach" principles
  - the philosophy line ("Sound legal advice anticipates problems…")
  - the statute lists
  - the Privacy Policy and Terms of Use
  - the legal-pages governing-law clause (Ahmedabad courts)
- **Updated references.**
  - "PDPB" (a withdrawn bill) is now referred to as the *Digital Personal Data Protection Act, 2023*.
  - Criminal-law references use the *Bharatiya Nyaya Sanhita / Nagarik Suraksha Sanhita / Sakshya Adhiniyam, 2023* (in force from 1 July 2024).
  - Sports pages mention the *Promotion and Regulation of Online Gaming Act, 2025*.
  - Please confirm these reflect the position you want to publish.

### Removed or not carried over from the previous site

- **References to "LexNova Advisors"**, an unrelated brand name left in the previous site's template ("…trust LexNova Advisors with their most important legal matters").
- **Unverified figures:**
  - "15+ Team Members"
  - "Court Presence: District / High / Supreme / Tribunals"
  - "City Presence: Ahmedabad, GIFT City, Delhi, Mumbai" (only the Ahmedabad address is verified)
  - "10+ practice areas"
  - "Pan-India Practice"
- **Additional sectors.** These were present in the old site's code but not displayed: Fashion & Luxury, AI & Technology Law, Agritech, Aviation & Drones, Cybersecurity, Startup & Venture Advisory. Any of them can be added to `data/sectors.php` if wanted.
- **Original disclaimer wording.** The old site referred to "the Firm, its advocates and solicitors". It has been adapted to an individual advocate's practice.

## 12. Third-party components and licences

- **GSAP 3.15.1** and **ScrollTrigger**, self-hosted in `assets/js/vendor/`. GSAP is free to use under its standard licence.
- **Cormorant Garamond** and **Inter**, under the SIL Open Font License. Licence files are in `assets/fonts/`.
- **Lucide** icons, under the ISC licence.
