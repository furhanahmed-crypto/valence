# Valence

Code for the Valence WordPress site. All sections live in one plugin: `valence-sections/`.
Edit here → test locally → upload to Hostinger by hand. No CI/CD.

```
valence/
├── valence-sections/            ← the plugin (this is what goes live)
│   ├── valence-sections.php     ← loads every file in sections/ automatically
│   └── sections/
│       ├── _template.php        ← copy this to start a new section
│       └── home-hero.php        ← one file per section, named page-section
├── zip.sh                       ← builds valence-sections.zip for upload
└── README.md
```

## One-time setup

1. **Back up the live site.** WP Admin → All-in-One WP Migration → Export → File. Save the `.wpress` file in Downloads.
2. **Install LocalWP** from https://localwp.com. Create a site called `valence`.
3. **Import the backup into Local.** In the Local site's WP Admin, install All-in-One WP Migration → Import → upload the `.wpress` file.
4. **Link this plugin into the Local site** (one command; edits here show up there instantly):
   ```bash
   ln -s ~/my-work/digi-carotene/valence/valence-sections ~/"Local Sites"/valence/app/public/wp-content/plugins/valence-sections
   ```
5. In the Local site: Plugins → activate **Valence Sections**.

## Moving a snippet out of WPCode (one at a time)

1. Copy `sections/_template.php` to `sections/<page>-<section>.php` (e.g. `home-hero.php`).
2. Paste the snippet's code in. **Keep the shortcode name exactly the same.**
3. In WPCode (Local site), **deactivate** that snippet. Two copies of one shortcode will clash.
4. Open the page in the Local site and check it looks the same.
5. Commit: `git add -A && git commit -m "feat: move home hero to plugin"`.

Snippets that are not sections (Meta Pixel, Product SEO, cart tweaks) go in `sections/global-<name>.php` the same way.

## Going live (manual)

1. Run `./zip.sh`. It creates `valence-sections.zip`.
2. Live WP Admin → Plugins → Add New → Upload Plugin → choose the zip → **Replace current with uploaded**.
3. First upload only: activate the plugin.
4. In live WPCode, deactivate the snippets you moved in this batch.
5. Check the live pages.

Undo: reactivate the WPCode snippets, deactivate the plugin.
