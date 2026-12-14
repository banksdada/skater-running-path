# Viewing Stride & Glide in the WordPress dashboard

Because this is a WordPress **theme** (not a hosted site), you view it inside your own WordPress install. I can't log into your staging dashboard for you (no credentials, and I won't touch your database), but here are the exact steps.

## 1. Install the theme

Download or clone the repo into your themes folder:

```bash
# In your WordPress install
cd wp-content/themes
git clone https://github.com/banksdada/skater-running-path.git stride_glide
```

Or download the ZIP from GitHub → Code → Download ZIP, then upload via **Appearance → Themes → Add New → Upload Theme**.

## 2. Activate

**Appearance → Themes → Stride & Glide Microsite → Activate.**

## 3. (Optional) Import filler/demo content

The theme includes `demo-content.json` with 3 sample skating routes and 4 sample running routes (Bexleyheath & Dartford). It does **not** import automatically on production.

To import on staging, add this to your `wp-config.php` (above `/* That's all, stop editing! */`):

```php
define( 'STRIDE_GLIDE_DEMO_CONTENT', true );
```

Then load any admin page. The skating and running routes will be created once (existing titles are skipped if re-run), and a flag (`stride_glide_demo_content_imported_v2`) prevents re-imports.

Remove the line from `wp-config.php` after importing if you don't want the importer active.

## 4. Create the microsite page

**Pages → Add New.**
- Title: `Home` (or whatever you want)
- In the **Template** dropdown (right sidebar), choose **Microsite (full width)**
- Publish

## 5. Add the content blocks

In the block editor, add these blocks in order:

| Block | What it shows |
|---|---|
| **Hero Video** | Cinematic full-bleed video with title/subtitle/CTA |
| **Moving Marquee** | Infinite scrolling skater & runner images |
| **Stats Dashboard** | Animated number tickers, circular progress, bento stats |
| **Route Map** | Interactive Leaflet skating-running-route map |
| **Cartoon Illustrations** | Route illustrations + "every detail matters" section |
| **Join CTA** | Interactive form with moving photos (menu Join link target) |

> Tip: if the page is empty, the template automatically shows all sections in order — blocks are only needed to edit or reorder them.

Each block has editable fields in the block inspector sidebar.

## 6. Set as homepage

**Settings → Reading → Your homepage displays → A static page → Homepage: Home.**

Visit your site — you'll see the full microsite with all features.

## What you'll see in the dashboard

- **Posts → Skating Routes** — sample skating routes (after demo import)
- **Posts → Running Routes** — sample routes with distances/durations (after demo import)
- **Appearance → Customize → Stride & Glide Brand** — accent colour + map tile URL
- **Appearance → Editor** — the microsite page with all blocks

## Preview without WordPress

Open `preview/index.html` directly in a browser — it's a standalone copy of the microsite with all features, no install needed.
