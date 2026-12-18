# MNR Computación — custom WordPress theme

A hand-built classic WordPress theme for **MNR Computación**, a computer and phone repair shop in Paraná, Argentina.

**Live site:** <https://mnrcomputacion.com.ar>

The theme has no page builder, no parent theme and no front-end dependencies. Everything the owner edits lives in the WordPress admin: services, portfolio photos, reviews, FAQs, contact details, opening hours, and the price list that feeds an on-page quote calculator.

The site scores 100 in all four Lighthouse categories (Performance, Accessibility, Best Practices, SEO) on PageSpeed Insights, on mobile and desktop.

> All code (identifiers, stored keys, comments, build tooling) is in English. The visible site text and the admin labels are in Spanish, because the client and the visitors are Spanish-speaking. Public URLs (`/servicios/…`, `?equipo=…`) also stay in Spanish.

---

## Features

### Content model (admin)

- **4 custom post types:**
  - `mnr_service`: services, public, URLs at `/servicios/<slug>/`.
  - `mnr_work`: portfolio photos, with a hierarchical `mnr_work_category` taxonomy.
  - `mnr_review`: reviews.
  - `mnr_faq`: FAQs.
- **Custom meta boxes, no ACF.** Each post type and each page template has its own field set, defined once as data in `inc/fields.php` (`mnr_field_groups()`). The same definition drives both rendering and sanitizing. Field types include text, textarea, image picker, select, checkbox and repeatable lists.
- **Settings page ("Ajustes de MNR"):** contact details, opening hours, service terms, Google rating, home-page photos and before/after pairs. It is built with the Settings API and stored in a single option, `mnr_settings`, with validation and admin error messages.
- **Prices page ("Precios del cotizador"):** editable price tables per device type. Rows can be added, removed and reordered, and each row has an icon picker. Saving goes through `admin-post.php` with a nonce, a capability check and full validation (for example, min ≤ max). If any row is invalid, nothing is saved and the owner sees which row to fix.
- **Seed importer:** loads the initial content (8 services, 32 portfolio photos, reviews, FAQs, pages, settings, prices) in small AJAX steps, so it survives shared-hosting time limits. The same steps also run from WP-CLI with `wp mnr import`.

### Front end

- **Quote calculator** (`page-quote.php`, `src/js/quote.js`): the visitor picks a device and a problem and gets an estimated price range, plus a pre-filled WhatsApp message. Prices come from the admin page as inline JSON, so a price change applies immediately.
- **Portfolio gallery** (`src/js/works.js`): category filters and an accessible lightbox. The lightbox shows the already-loaded thumbnail instantly and swaps to the large image once it has decoded. The large image is preloaded on hover and on `pointerdown`.
- **Before/after image comparators** built on a native `<input type="range">`, so they work with keyboard and screen readers.
- **"Open now / Closed" badge and opening-hours tables**, calculated in the browser from the admin hours in Argentina's time zone.
- **Click-to-load map** on the contact page: a static image with a button. Google Maps only loads when the visitor asks for it.
- **Privacy by design (Argentina, Ley 25.326):** no cookies are set for visitors and there is no analytics or tracking. The contact form and the quote calculator store nothing on the server: they build a WhatsApp message that the visitor chooses to send. Short notices with a link to the privacy policy appear where data is entered and on the click-to-load map.
- **Legal pages kept in sync with the settings** (`inc/legal.php`): the privacy policy and terms are regular pages, but the business data (holder, CUIT, address, contact) and the service terms come from shortcodes (`[mnr_business_data]`, `[mnr_service_terms]`), so the owner edits them in one place. The footer links to both pages and shows ARCA's "Data Fiscal" badge (a local copy, served over HTTPS) once its link is set.
- **Mobile menu** with focus trap, `inert`, Escape to close and `aria-expanded`. Respects `prefers-reduced-motion`.

### Performance

- **Per-template critical CSS.** `tools/build.py` purges `src/css/*.css` against the PHP and JS each template actually uses, minifies it, and writes one stylesheet per template to `dist/css/`. The theme inlines it in `<head>` in blocks of up to 32 KB, so there is no render-blocking CSS request.
- **Self-hosted WOFF2 fonts, inlined as base64 and loaded through the FontFace API.** Text renders in the final font from the first paint, with no visible font swap.
- **JavaScript** is minified with esbuild, loaded with `defer`, and only enqueued on the templates that need it. jQuery is removed from the front end for logged-out visitors.
- **Images:**
  - custom image sizes (240 to 1448 px);
  - uploaded JPGs are converted to WebP;
  - each generated size is recompressed if it exceeds 0.15 bytes per pixel;
  - every image has a hand-tuned `sizes` attribute matching its real CSS layout;
  - the hero image is preloaded with `fetchpriority="high"`.
- **WordPress cleanup:** removes emoji scripts, block-library CSS, global styles, oEmbed, XML-RPC, comments and other unused `wp_head` output (`inc/cleanup.php`).
- **Page cache** (`inc/cache.php`): sends LiteSpeed cache headers for logged-out visitors and purges the whole cache whenever content, settings or prices change. If the LiteSpeed Cache plugin is active, the theme leaves caching to the plugin and only asks it to purge. In production, the LiteSpeed Cache plugin also provides a Memcached object cache, and static assets go through Hostinger's CDN.
- **Cache busting:** asset URLs carry `?ver=<md5 of the file>`, so CSS, JS and fonts can be cached for a year.

### SEO

Each page gets a title, meta description, canonical URL, Open Graph and Twitter tags, all editable per page. The theme outputs JSON-LD (`LocalBusiness` with opening hours, and `FAQPage`) and full favicon / app icon markup (`inc/seo.php`).

---

## Theme structure

```
mnr/
├── style.css               Theme header
├── screenshot.jpg          Theme image shown in Appearance → Themes
├── functions.php           Bootstrap: loads inc/*.php
├── header.php, footer.php
├── front-page.php          Home
├── page-services.php       Services list
├── single-mnr_service.php  Single service
├── page-quote.php          Quote calculator
├── page-works.php          Portfolio gallery
├── page-contact.php        Contact (hours, map facade)
├── page.php, index.php, 404.php
├── inc/
│   ├── setup.php           Theme support, image sizes, WebP quality, adaptive recompression
│   ├── migrations.php      Versioned data migrations (mnr_schema_version)
│   ├── cleanup.php         Removes unused WordPress output
│   ├── post-types.php      Custom post types, taxonomy, admin columns
│   ├── fields.php          Meta boxes: field definitions, rendering, sanitizing, saving
│   ├── settings.php        Settings page (Settings API)
│   ├── legal.php           Privacy/terms links, Data Fiscal badge, legal shortcodes
│   ├── prices.php          Price list admin page and validation
│   ├── template-tags.php   Template helpers: images, icons, hours, links
│   ├── head.php            Inline CSS and fonts, script enqueueing, hero preload
│   ├── seo.php             Meta tags, canonical, Open Graph, JSON-LD
│   ├── cache.php           LiteSpeed page cache headers and purge hooks
│   ├── importer.php        Seed importer (admin AJAX and WP-CLI)
│   └── icons.json          Lucide icon paths used by PHP and the admin
├── admin/                  Admin CSS/JS (repeatable rows, icon picker, media picker)
├── src/                    Editable sources
│   ├── css/site.css, home.css
│   └── js/site.js, quote.js, works.js, icons.js
├── dist/                   Build output, committed so the theme works without a build step
│   ├── css/<template>.css
│   ├── js/*.min.js
│   └── fonts.html          Inline font loader
├── assets/                 Fonts, icons, static images
├── seed/                   Seed content for the importer (JSON, photos, PDFs)
└── tools/
    ├── build.py            CSS purge and minify, font inlining, esbuild
    └── zip.sh              Packages the theme (without src/ and tools/)
```

---

## Installation

Requirements: WordPress 6.5+ and PHP 7.4+. Tested on WordPress 7.1 and PHP 8.3 on LiteSpeed.

1. Download the theme ZIP, or run `tools/zip.sh`.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, upload `mnr-theme.zip` and activate it.
3. Go to **Tools → Importar contenido inicial** and run the importer. If it stops halfway, run it again: it skips what was already imported. With SSH access you can use `wp mnr import` instead (`--force` overwrites existing content).
4. In **Settings → Permalinks**, choose "Post name" and save.
5. Optional: activate the LiteSpeed Cache plugin. The theme detects it and leaves page caching to the plugin.

### Development

The PHP templates are used as they are. CSS and JS are edited in `src/` and then built:

```bash
cd mnr
python3 tools/build.py
```

The build needs Python 3 and `npx esbuild` (Node). It regenerates `dist/` and is safe to run repeatedly.

---

## Key technical decisions

- **Native meta boxes instead of ACF.** The site needed about 30 fields across 4 post types and a few templates. One field definition array (`mnr_field_groups()`) drives rendering and sanitizing, so the theme has no plugin dependency for its own content. The same structure maps directly to ACF field groups if a project already uses ACF.
- **Sanitize on save, escape on output.** Every field type has its own sanitizer, and every save checks a nonce and a capability. Output goes through `esc_html`, `esc_attr`, `esc_url` or `wp_kses`. Helpers that return markup (`mnr_img()`, `mnr_icon()`) escape internally.
- **Inline per-template CSS over one shared stylesheet.** The full stylesheet is about 70 KB. Each template only needs part of it, and inlining that part removes the render-blocking request that kept mobile FCP from reaching 100.
- **Fonts as base64 through the FontFace API.** With `@font-face` and `font-display: swap`, headings visibly changed weight on first load. Loading the font data before first paint removes that shift, and the cost (about 47 KB inline) still keeps every page at 100.
- **Images sized for their layout.** The `sizes` attributes match the real CSS breakpoints. This fixed blurry cards on wide screens without making phones download larger files.
- **Versioned data migrations.** Version 1 stored everything under Spanish names. When the code moved to English, `inc/migrations.php` renamed the stored post types, taxonomy, meta keys, options and page-template references once, guarded by a `mnr_schema_version` option and a lock, then flushed the object cache and rewrite rules. Existing content kept working without any manual step.
- **Inline JSON is safe inside `<script>`.** Data passed to scripts (`window.MNR_SITE`, `MNR_PRICES`, `MNR_WORKS`) and JSON-LD is encoded with `JSON_HEX_TAG`, so a `</script>` typed into a field can't break out of the tag.
- **Cache purge on every save.** The site is small, so purging everything when the owner saves is cheap, and it means the owner never has to think about the cache.

---

## Seed content and privacy

`seed/content.json` holds the demo content the importer loads. Contact details are sample values (`Calle Ejemplo 123`, `hola@example.com`, `+54 9 343 000-0000`) and the reviews are fictional samples. The real shop data lives only in the production database. The photos and PDF brochures in `seed/` are the client's own material, included as demo content only; they are not licensed for reuse.

---

## Credits

- Design and development: Jeremias Hilt Peletti ([@JeremiasHiltPeletti](https://github.com/JeremiasHiltPeletti))
- Icons: [Lucide](https://lucide.dev) (ISC license)
- Map image: © [OpenStreetMap](https://www.openstreetmap.org/copyright) contributors
