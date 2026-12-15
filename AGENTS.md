# AGENTS.md — CompresslyPro Codebase Guide

## Project Overview
Laravel 12 / PHP 8.2+ site for **CompresslyPro**. All image and PDF processing runs **client-side in the browser** — files are never uploaded. Laravel serves Blade pages, the blog and the admin panel. SQLite by default.

## Architecture

### Client-side tools (no server processing)
- `public/js/studio.worker.js` — Web Worker: decode, crop/rotate/resize, adjustments, watermark, JPEG/WebP/AVIF/PNG encode (own palette-PNG encoder). A dedicated worker serves live previews.
- `public/js/studio.js` — Alpine `studio()` component (settings, worker pool, live preview, ZIP). Needs `public/js/cp-utils.js`.
- `public/js/pdf-tools.js` — `imgToPdf()` (hand-written PDF writer) and `pdfToImg()` (self-hosted pdf.js in `public/vendor/pdfjs`).
- Blade: `partials/studio.blade.php` (params: `tab`, `url`, `format`, `resize`, `wm`), `partials/img2pdf`, `partials/pdf2img`, `partials/studio-runtime` (script tags; pass `pdf => true` for PDF pages).
- Every landing page in `resources/views/tools/` embeds the matching tool; the home page uses tabs plus a "More Tools" popup.
- There are no image-processing routes. Do not add server upload endpoints.

### Middleware Stack
| Alias | Class | Purpose |
|---|---|---|
| `admin.auth` | `AdminAuth` | Checks `Auth::user()->is_admin` |
| `SecurityHeaders` | (global web) | Adds hardening headers and `X-Robots-Tag` on admin/auth and 4xx responses |
| `CanonicalUrl` | (global web) | In production, 301-redirects GET/HEAD requests to canonical scheme/host/path from `APP_URL` |

### Frontend Stack
- **Tailwind CSS** loaded via CDN in `layouts/page.blade.php` (not the Vite build) with an inline `tailwind.config` block for brand/accent color extensions
- **Vite** bundles `resources/css/app.css` + `resources/js/app.js`; currently only the default `welcome.blade.php` uses `@vite`, while routed tool/marketing pages use Blade + CDN assets
- **Alpine.js** for reactive UI on the tool pages — plain scripts in `public/js`, no separate JS build

## Developer Workflows

### Full Dev Start (all services)
```bash
composer run dev
# Starts: php artisan serve, queue:listen, pail (log viewer), vite — concurrently
```

### First-time Setup
```bash
composer run setup  # installs deps, copies .env, migrates, builds assets
php artisan db:seed --class=AdminSeeder  # creates admin@imagecompressor.com / admin123
```

### Tests
```bash
composer run test  # clears config cache, then runs phpunit
php artisan test --filter SomeTest
```

## Key Conventions

### Admin Panel
- Login URL: `/authorize` (not `/login` — intentional obfuscation)
- Guard: `is_admin` boolean on `users` table; `User::isAdmin()` method
- Protected routes prefixed `/admin/*` under `admin.auth` middleware

### Blog / Tool Landing Pages
Static Blade views only — no DB queries. Blog slugs are allowlisted in `routes/web.php`; adding a new post requires both a new view in `resources/views/blog/` and an entry in the `$blogSlugs` array.

### SEO / Layout
Most public-facing marketing/tool/blog pages extend `layouts/page.blade.php`. Override `@section('title')`, `@section('description')`, `@section('canonical')`, `@section('og_title')` etc. `home.blade.php` and legal pages are standalone templates. AdSense script is only injected in `app()->isProduction()`.

## Key Files
| Path | Purpose |
|---|---|
| `public/js/studio.worker.js` / `studio.js` | Image engine (worker) and Studio UI controller |
| `public/js/pdf-tools.js` | Image→PDF and PDF→Image |
| `resources/views/partials/studio.blade.php` | Studio UI shared by home and all tool pages |
| `routes/web.php` | Page, blog and admin routes |
| `resources/views/layouts/page.blade.php` | Master layout (SEO, nav, footer, Tailwind CDN) |
