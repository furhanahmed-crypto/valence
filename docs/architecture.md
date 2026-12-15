# Architecture

How the Valence site (vascricket.com) is built and where everything lives.

## Stack

- **WordPress** with the **Hello Elementor** theme, **Elementor Pro** (page layout, header/footer templates)
  and **WooCommerce** (bats, cart, checkout, Razorpay).
- **All custom code is one plugin: `valence-sections/`.** Elementor pages only place shortcodes;
  everything you see in a section is rendered by the plugin.
- No build step, no npm, no libraries. Plain PHP, CSS and vanilla JavaScript.

## Where things live

| Lives in | What |
|---|---|
| **Code (this repo, the plugin)** | Section markup, content (`data/`), styles, scripts, images, animations |
| **WordPress database** | Pages and their shortcode order (Elementor), page titles/slugs, products, orders, customers, Yoast SEO fields, settings |

Only the plugin travels to live. Database changes (titles, trashing pages, Customizer settings)
are done by hand on live, from the checklist in [pages.md](pages.md).

## Plugin layout

```
valence-sections/
├── valence-sections.php        loader + shared helpers + asset loading
├── sections/<name>.php         one file per section: markup and logic only
├── sections/account/NN-*.php   My Account split into numbered parts (loaded by sections/account-page.php)
├── data/<name>.php             that section's text, links and images (returns an array)
├── data/brand.php              brand manifest: name, logo, phone, email, address, socials
├── components/<name>.php       shared building blocks: page-banner, floating-icons, bat-card, article
└── assets/
    ├── valence.css             design system: tokens, type, buttons, layout, shared pieces
    ├── motion.css / motion.js  reusable reveal animations
    ├── css/<name>.css          one stylesheet per section or component
    ├── js/<name>.js            one script per section, only where needed
    ├── images/                 web-ready images (logo, hero background, transparent bat photos)
    └── videos/                 short videos (homepage reels)
```

**One name ties a section together**, taken from its heading on the page:
`home-reviews` → `sections/home-reviews.php`, `data/home-reviews.php`, `assets/css/home-reviews.css`,
`assets/js/home-reviews.js`. Prefixes: `global-`, `home-`, `about-`, `shop-`, `services-`, `account-`,
`guide-`, `contact-`, `blog-`, `legal-`, `seo-`.

**Shortcode names never change.** Live pages use them. A file can be renamed; its `add_shortcode()` tag cannot.
Each shortcode also answers to a clean `va_` name (e.g. `[va_home_hero]`), mapped in `data/shortcodes.php`
and registered on `init`; use the `va_` names on new pages.

## Loading order

1. **`plugins_loaded`, priority 6:** components load first, then every `sections/*.php` (files starting
   with `_` are skipped). Priority 6 runs right after WPCode (5), so a WPCode snippet that is still
   active wins and the matching section file is **skipped and logged** instead of crashing the site
   with "Cannot redeclare".
2. **Each file loads inside its own function** so its variables never leak into WordPress globals.
3. **`wp_head`, priority 1:** a tiny inline script adds `vx-motion` to `<html>` (reveal animations on)
   unless the visitor prefers reduced motion. Fail-safe: removed after 3 s if `motion.js` never loads.
4. **`wp_enqueue_scripts`, priority 999:** fonts, `valence.css`, `motion.css`, then every
   `assets/css/*.css` and `assets/js/*.js` (picked up by file name). Late priority so our styles load
   after the theme, Elementor and WooCommerce and win equal-specificity ties.
   Each file's modified time is its version, so browsers fetch edits immediately.

## Shared helpers (valence-sections.php)

| Helper | Does |
|---|---|
| `valence_data( 'home-hero' )` | Returns the array from `data/home-hero.php` (cached per request) |
| `valence_asset_url( 'images/logo-white.png' )` | URL of a file in `assets/` |
| `valence_icon( 'arrow' \| 'chevron' \| 'chevron-down', $class )` | Inline SVG icon |
| `valence_split_bat_name( $name )` | "VALENCE VICEROY (Grade 1)" → model "Viceroy", grade "Grade 1" |
| `valence_page_banner( $banner )` | Component: the dark page banner (see [design.md](design.md)) |
| `valence_floats( 'home-craft' )` | Component: drifting bat/ball/wicket icons for a section, set in `data/floating-icons.php` |

## Local development

- **LocalWP** site at http://valence.local, restored from the UpdraftPlus backup of 10 Dec 2026
  (`~/my-work/backups/valende-10th-dec/`). Log in with the live WordPress credentials.
- The plugin folder is **symlinked** into the local site, so edits show on reload.
- Off on the local site only: LiteSpeed Cache, UpdraftPlus, Hostinger plugins, Customizer "Additional CSS".
  All WPCode snippets are off locally (the plugin replaces them).
- Razorpay has the live keys: never pay at checkout locally. Emails go to Mailpit (Local → Tools).
- WP-CLI: Local → right-click site → Open site shell, then `wp ...`.

## Deploying (manual, no CI)

`./zip.sh` builds `valence-sections.zip`; upload it in WP Admin → Plugins. The full first-time
runbook (snippets off, page tidy-up, checks, undo) is [go-live.md](go-live.md).
Later updates: see [go-live.md → Updating the live plugin](go-live.md#updating-the-live-plugin). Bump `Version:` in
`valence-sections.php` with every release so WP Admin shows which one is live.

A section or data file with a PHP error is skipped and logged (`Valence Sections: skipped …`),
never fatal. **Never import the local database or a `.wpress` file into live**: it would erase new orders and customers.
