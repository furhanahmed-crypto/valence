# Valence

Code for the Valence WordPress site (vascricket.com). All sections live in one plugin: `valence-sections/`.
Edit here → test on the local site → upload the plugin zip to live by hand. No CI/CD.

```
valence/
├── valence-sections/                ← the plugin (this is what goes live)
│   ├── valence-sections.php         ← loader + helpers: valence_data(), valence_asset_url(), valence_icon()
│   ├── sections/home-hero.php       ← markup and logic only, one file per section
│   ├── data/home-hero.php           ← that section's text, links and images (edit content here)
│   ├── data/brand.php               ← brand manifest: name, logo, phone, email, address, socials
│   └── assets/
│       ├── valence.css, valence.js  ← shared design system (colours, fonts, buttons, reveal)
│       ├── css/home-hero.css        ← that section's styles
│       ├── js/home-reviews.js       ← that section's script (only where needed)
│       └── images/                  ← web-ready images (logo, hero background)
├── design-source/                   ← original artwork; not uploaded
├── PAGES.md                         ← which page shows which section, cleanup + live checklist
├── zip.sh                           ← builds valence-sections.zip for upload
└── README.md
```

One name ties a section together, taken from its heading on the page:
`home-reviews` → `sections/home-reviews.php`, `data/home-reviews.php`, `assets/css/home-reviews.css`, `assets/js/home-reviews.js`.
Shortcode names never change (pages use them), so a file name can differ from its shortcode.

Section file prefixes: `global-` (every page), `home-`, `shop-`, `account-`, `services-`, `about-`,
`guide-`, `contact-`, `blog-`, `legal-`, `seo-` (Hyderabad landing pages), `unused-` (flagged for removal).

## Local site

- Runs in **LocalWP** at http://valence.local (log in with the live WordPress username and password).
- Restored from the UpdraftPlus backup of 10 Dec 2026 (backups in `~/my-work/backups/valende-10th-dec/`).
- This plugin folder is linked into the local site, so edits show up instantly.
- Turned off on the local site only: LiteSpeed Cache, UpdraftPlus, Hostinger plugins. All 32 WPCode snippets are off locally; the plugin replaces them.
- Razorpay still has the live keys: never pay at checkout locally. Emails are caught by Mailpit (Local → Tools).

## Rule: only code goes live

The plugin zip is the only thing that travels from local to live.
**Never import the local database or a `.wpress` file into live**: it would erase new orders and customers.
Page edits in Elementor (titles, layout, trashing pages) are redone on live by hand.

## Editing a section

1. Edit the file in `valence-sections/sections/`. **Keep shortcode names exactly the same.**
2. Reload the page on http://valence.local.
3. Commit: `git add -A && git commit -m "feat: redesign home hero"` then `git push`.

New section: copy `sections/_template.php`, rename it, then add its shortcode to the page in Elementor.

Styles and scripts live next to the design system, named like the section file, and load automatically:
`sections/home-hero.php` → `assets/css/home-hero.css` (and `assets/js/home-hero.js` if it needs JavaScript).
Shared colours, fonts and buttons are in `assets/valence.css`. Keep `<style>`/`<script>` out of section files.

## Going live

1. Run `./zip.sh`. It creates `valence-sections.zip`.
2. Live WP Admin → Plugins → Add New → Upload Plugin → choose the zip → **Replace current with uploaded**.
3. **First upload only:**
   1. Activate **Valence Sections**. The site keeps working: any file whose WPCode snippet is still on is skipped.
   2. In WPCode, deactivate every published snippet (32: the 30 in the plugin plus #133 and #180, which were removed as unused). The plugin takes over on the next page load.
4. Check the live pages.

Undo: reactivate the WPCode snippets, then deactivate the plugin.
