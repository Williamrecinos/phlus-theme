# phlus-theme

Version 2.0 is a server-rendered, dependency-free business theme for Phlus, the
parent company of PTOspace.

## Architecture

- `front-page.php` — premium corporate landing page and structured content
- `header.php` / `footer.php` — shared site shell and WordPress/plugin hooks
- `index.php` — accessible fallback for standard WordPress content
- `functions.php` — theme supports, navigation, asset loading, and LCP preload
- `style.css` — theme metadata and responsive design system
- `assets/js/site.js` — navigation, video controls, and reveal enhancement
- `assets/images` / `assets/videos` — optimized first-party media

The page is rendered in PHP, so primary content is available to browsers,
crawlers, and assistive technology before JavaScript runs. JavaScript is only
used as progressive enhancement and has no runtime dependencies or build step.

## WordPress setup

1. Activate **Phlus** under Appearance → Themes.
2. Set the homepage to a static page under Settings → Reading if desired.
3. Optionally assign a menu to **Primary navigation**. The theme provides a
   section-aware fallback menu when no WordPress menu is assigned.
4. Set the WordPress site title to `Phlus`; it is used by the header, footer,
   document title, and accessible labels.

## Development

No Node or bundler is required. Edit the PHP templates, CSS, or the small
JavaScript file directly. Asset versions use `filemtime()`, so browser caches
invalidate automatically when CSS or JavaScript changes.

Before release, run:

```sh
php -l functions.php
php -l header.php
php -l footer.php
php -l front-page.php
php -l index.php
node --check assets/js/site.js
```

Production deployment is automated through GitHub Actions. See
[`DEPLOYMENT.md`](DEPLOYMENT.md) for the required EC2 and repository setup.

## Performance notes

- The hero poster is preloaded as the expected LCP image.
- The hero video uses `preload="metadata"`; non-critical images are lazy-loaded.
- Explicit image dimensions reduce layout shift.
- Motion respects `prefers-reduced-motion`.
- There are no external fonts, frameworks, or third-party render blockers.
