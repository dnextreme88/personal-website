# Plans

Implementation and upgrade plans for this repo — the reasoning and step-by-step behind larger
changes, kept alongside the code so the "why" survives.

Each plan is a single Markdown file. When a plan has been carried out, it gets an **outcome
banner** at the top recording what was actually done (which may differ from the original plan) and
how it was verified.

## Index

- [20260712-laravel-13-upgrade.md](20260712-laravel-13-upgrade.md) — Laravel 12 → 13 upgrade (executed **2026-07-12** as
  a three-way Laravel 13 + Filament 5 + Livewire 4 upgrade).
- [20260712-steam-achievements.md](20260712-steam-achievements.md) — Steam Achievements table, model, seeder,
  Livewire `/archive` page & Filament resource (executed **2026-07-12**).
- [20260720-sold-items-enhancements.md](20260720-sold-items-enhancements.md) — Sold Items page summary stats, server-side
  sorting, hot-item badge & Chart.js sales chart (executed **2026-07-20**).
- [20260722-blog-enhancements.md](20260722-blog-enhancements.md) — Blog draft/publish status, curated related posts,
  reading-time badge, prev/next navigation & admin tabs (executed **2026-07-22**).
- [20260725-cyberpunk-design.md](20260725-cyberpunk-design.md) — Site-wide cyberpunk/retro-futuristic design layer:
  neon glow, glitch/typewriter/decode text, HUD-framed cards, scanline + grid ambient & cyber
  loaders (executed **2026-07-25**).
- [20260822-on-demand-release-script.md](20260822-on-demand-release-script.md) — On-demand `create-release.sh`
  that tags `V{major}.{minor}` (Manila-day rollover) and publishes a GitHub Release listing PRs
  merged since the last release (executed **2026-08-22**).
- [20260906-sold-item-detail-pages.md](20260906-sold-item-detail-pages.md) — Sold Item detail subpages at
  `/archive/sold-items/{id}-{brand}-{type}`, a new `description` field, and list-card links to the
  detail page (executed **2026-09-06**).
- [20261010-sold-items-name-sort.md](20261010-sold-items-name-sort.md) — Sold Items "Name" sort
  orders by brand, then name, then type (null name falls back to type) (executed **2026-10-10**).
- [20261011-css-effects-split.md](20261011-css-effects-split.md) — CSS split phase 1: keyframe
  animations move from `app.css` to `resources/css/effects.css` (executed **2026-10-11**).
- [20261029-game-screenshots-filmstrip.md](20261029-game-screenshots-filmstrip.md) — Game Screenshots page as a
  filmstrip gallery: glitch swap, decoding HUD readout, neon thumbnails, progress rail, keyboard
  browsing and ambient glow (executed **2026-10-29**).
- [20261029-dropping-areas-transit-route.md](20261029-dropping-areas-transit-route.md) — Dropping Areas page as a
  transit route map: a scroll-filled rail, lit stations, a LIVE beacon on the newest location, greyed
  decommissioned stations and transfer markers between buildings (executed **2026-10-29**).
- [20261029-dropping-areas-table.md](20261029-dropping-areas-table.md) — `dropping_areas` table and Filament
  resource with image upload; the transit route page reads the table instead of the filenames, with free-text hours
  and a per-row "Current" flag (executed **2026-10-29**).
- [20261128-homepage-identity.md](20261128-homepage-identity.md) — Full-screen homepage identity hero with a
  black-and-white portrait and a rotating 3D photo ring, a scrollspy section nav that appears after the hero,
  About facts panel, Geist Mono for subtext and buttons, and removal of the cyber reticle cursor
  (executed **2026-11-28**).
- [20261129-package-updates.md](20261129-package-updates.md) — npm and Composer package updates
  (tailwindcss-intersect 3, Filament 5.12, Laravel 13.44, Livewire 4.4) and the move of custom CSS
  classes from `@layer utilities` to Tailwind v4 `@utility` / `@layer components` (executed **2026-11-29**).
- [20261129-kd-hex-logo.md](20261129-kd-hex-logo.md) — KD circuit-hex logo: animated inline SVG in the nav,
  standalone SVG, SVG favicon with .ico fallback, and PNG/WebP/AVIF exports (executed **2026-11-29**).
- [20261224-contact-form-honeypot.md](20261224-contact-form-honeypot.md) — Spam protection for the contact form with
  `spatie/laravel-honeypot`: hidden honeypot field, minimum submit time, and tests. Also installs
  `resend/resend-laravel` for later use (executed **2026-12-24**).

## Conventions

- One file per plan, named `{YYYYMMDD}-kebab-case-topic.md` (date the plan was executed).
- Lead with a **Context** section (why the change is happening).
- Once executed, prepend a dated outcome banner: files changed, what was skipped, verification.
