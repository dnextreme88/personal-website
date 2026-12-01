# KD circuit-hex logo

> **Outcome (executed 2026-11-29).** Done as planned, with these differences:
>
> - The KD letters are **stroked** paths (`stroke-width` 5, 6 in the favicon), so the nav uses
>   `stroke-fuchsia-600 dark:stroke-neon-magenta`, not `fill-*`. The K leg is a separate butt-capped path,
>   so no step shows where it meets the arm.
> - Raster exports use **headless Microsoft Edge** (SVG → PNG) and the local **Pillow 12.3**
>   (WebP, AVIF, ICO 16/32/48, 180 px touch icon on `#070b1f`). No `npx` download, no `package.json` change.
> - The `Neon Retro` `@font-face` was removed with the `logo` utility, because nothing else used it.
>   `resources/fonts/Neonblitz.ttf` stays in the repo but is now unused.
> - Under reduced motion the trace also drops its dash, so the full hexagon shows.
>
> Verified: `AppLogoTest` + `CyberComponentsTest` pass (57 tests), Pint passes. In the browser: light and dark
> nav logo, 3 s trace and inner pulse, 1.2 s trace on hover, the reduced-motion rule is in the built CSS,
> and all 8 logo files return 200 with the correct content type.

## Context

The site logo is now the text "KD" in the `Neon Retro` font, in
`resources/views/components/app-logo.blade.php`. The favicon is `public/images/logo.ico`.
The user wants a new logo that uses the hexagon idea from a sample logo (a honeycomb cluster).
The user picked **option E, "Circuit hex badge"**, from 5 previewed concepts:

- One pointy-top hexagon outline in neon cyan, with a faint inner hexagon.
- 4 circuit traces leave the hexagon corners and end in small filled hexagons (cyan, magenta, purple).
- "KD" in the centre, in magenta, as **hand-drawn SVG paths in the Audiowide style**
  (Audiowide is `--font-heading`). Paths keep every export the same with no font file.

Extra request: the hexagon borders of the **nav logo** must animate.

Outputs: nav logo (inline SVG), standalone SVG, favicon (SVG + .ico fallback), PNG, WebP, AVIF.

## Branch and plan doc

1. `git pull` on `master`, then `git checkout -b feature/20261129-kd-hex-logo`.
2. Copy this plan to `docs/plans/20261129-kd-hex-logo.md`, and add an index entry in
   `docs/plans/README.md` with the date in bold.

## Files

### 1. `public/images/logo.svg` (new): master artwork

- `viewBox="0 0 200 140"` geometry from the approved preview (hex centre 100,70, r 42).
  Trim the viewBox to the art bounds.
- Hard-coded dark-palette colours: `#00f0ff`, `#ff00e5`, `#9d4edd`.
  This file is for external use (social, README), so it does not follow the site theme.
- K and D as `<path>` shapes: wide, geometric, rounded outer corners, like Audiowide.

### 2. `public/images/logo-icon.svg` (new): favicon artwork

- Square crop: hexagon and KD only. Traces are too thin at 16 px, so leave them out.
- Contains `@media (prefers-color-scheme: light)` inside the SVG, which swaps to the light colours
  (`#0e7490`, `#c026d3`), so the favicon reads on light browser tabs.

### 3. `resources/views/components/app-logo.blade.php`: inline SVG in the nav

- Keep the `<a>` with its `route('home')`, `title` and `aria-label`.
- Replace the "KD" text with the inline SVG (`h-10 w-auto`, `aria-hidden="true"`).
- Colours by Tailwind classes, light and dark:
  - outer hex and cyan traces: `stroke-cyan-700 dark:stroke-neon-cyan`
  - KD paths and magenta node: `fill-fuchsia-600 dark:fill-neon-magenta`
  - purple nodes: `fill-purple-700 dark:fill-neon-purple`
  - inner hex: `stroke-purple-700/20 dark:stroke-neon-purple/30`
  - glow in dark mode only: `dark:drop-shadow-[0_0_4px_var(--color-neon-cyan)]`
- Add class `logo-hex-trace` on a copy of the outer hex polygon (with `pathLength="100"`),
  and class `logo-hex-inner` on the inner hex.

### 4. `resources/css/effects.css`: border animation

Follow the existing `marching-border` pattern (`@utility` + top-level `@keyframes`, `pathLength="100"`):

- `@utility logo-hex-trace`: a short bright dash (`stroke-dasharray: 18 82`) that runs around
  the outer hexagon. Keyframe `logo-hex-trace` animates `stroke-dashoffset` 0 → -100, 3s linear infinite.
  The full hexagon outline stays visible under it at lower opacity.
- `@utility logo-hex-inner`: slow opacity pulse on the inner hexagon (keyframe `logo-hex-pulse`, 2.4s).
- On `group-hover` of the logo link: the trace runs faster (1.2s).
- Add `.logo-hex-trace` and `.logo-hex-inner` to the `prefers-reduced-motion` block at the end of
  the file. Under reduced motion the logo is static and complete.

### 5. `app.css`: remove the `@utility logo` block (Neon Retro text style)

Only `app-logo.blade.php` uses it. Leave the `Neon Retro` `@font-face` alone if anything else uses it;
grep first and remove it only if nothing else does.

### 6. Favicon links: `resources/views/livewire/app-layout.blade.php` and `resources/views/errors/404.blade.php`

```html
<link rel="icon" href="{{ asset('images/logo-icon.svg') }}" type="image/svg+xml" />
<link rel="icon" href="{{ asset('images/logo.ico') }}" sizes="any" />
<link rel="apple-touch-icon" href="{{ asset('images/logo-180.png') }}" />
```

### 7. Raster exports into `public/images/`

- `logo.png` (1024 px wide), `logo.webp`, `logo.avif` from `logo.svg`.
- `logo-180.png` (apple-touch-icon) and a new `logo.ico` (16/32/48) from `logo-icon.svg`.
  Replace `public/favicon.ico` with the same `.ico`.
- Tooling: the repo has no image library (only PHP `gd`, which does not render SVG).
  Use one-off `npx sharp-cli` for PNG/WebP/AVIF and `npx png-to-ico` for the .ico.
  No `package.json` change. Ask the user before the `npx` downloads.

## Test

New `tests/Feature/AppLogoTest.php` (Pest, no DB), same style as `CyberComponentsTest.php`:
`Blade::render('<x-app-logo />')` contains `<svg`, `logo-hex-trace`, `logo-hex-inner`,
`aria-label="Kevin Decena site logo"`, and the home route href. Assert it does not contain the old `>KD<` text.

## Verification

1. `vendor/bin/pest tests/Feature/AppLogoTest.php` (only this file: the full suite wipes the dev DB).
2. `vendor/bin/pint`.
3. `composer run dev`, then open the site in the browser pane:
   - nav logo in light and dark mode (toggle the site dark mode), screenshot both;
   - the trace animation runs, and runs faster on hover;
   - with reduced motion emulated, the logo is static;
   - favicon shows in the tab; `/images/logo.svg`, `.webp`, `.avif` load.
4. Commit with lowercase imperative subjects; open the PR with `--assignee dnextreme88`.
