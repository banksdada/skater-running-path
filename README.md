# Stride & Glide Microsite — WordPress Theme

Premium skating & running routes association microsite theme built on the Magic UI design system. Cinematic video, moving images, interactive maps, animated dashboards, graphics and cartoon layers.

## What's included

- `style.css` — theme header + design tokens
- `functions.php` — theme setup, custom post types, block registration, asset enqueueing
- `inc/theme-setup.php` — theme supports & nav menus
- `inc/custom-post-types.php` — `skating_route` and `running_route` CPTs
- `inc/demo-content.php` — optional demo-content importer (guarded by `STRIDE_GLIDE_DEMO_CONTENT`)
- `demo-content.json` — 3 sample skating routes + 4 sample running routes in Bexleyheath & Dartford (filler content)
- `blocks/register-blocks.php` — Gutenberg blocks: hero-video, moving-marquee, route-map, stats-dashboard, cartoon-illustrations
- `templates/page-microsite.php` — full-width microsite page template
- `header.php`, `footer.php`
- `assets/css/microsite.css`, `assets/js/microsite.js`
- `preview/index.html` — standalone premium preview (open in browser, no install needed)
- `docs/view-in-dashboard.md` — step-by-step dashboard viewing guide

## Installation

1. Copy the theme folder into `wp-content/themes/stride-glide/` (or upload `stride-glide-theme.zip` via Appearance → Themes → Add New).
2. Activate in WordPress Admin → Appearance → Themes.
3. Create a page, set template to **Microsite (full width)**, add the Gutenberg blocks, publish.
4. (Optional staging only) Add `define( 'STRIDE_GLIDE_DEMO_CONTENT', true );` to `wp-config.php` to import filler content, then remove it.

## Requirements

- WordPress 6.5+
- PHP 7.4+ (8.1+ recommended)
- Gutenberg block editor
- Leaflet map tiles (CDN) — configured via Customizer → Stride & Glide

## Preview

Open `wordpress/preview/index.html` in any browser. It is a complete standalone microsite demonstrating every required feature.

## Repo

https://github.com/banksdada/skater-running-path

## Routes covered

- **Roller skating:** Bexleyheath Park Smooth Loop, Danson Park Skate Circuit, Dartford Central Skate Plaza
- **Running:** Bexleyheath 5K Loop, Danson Park Running Circuit, Dartford Riverside Trail, Lesnes Abbey Woods Trail
