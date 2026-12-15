# Rules

Working rules for anyone (person or AI agent) changing this site. Read [architecture.md](architecture.md)
and [design.md](design.md) first.

## Principles

- **KISS and YAGNI.** The simplest thing that works. No libraries, no build step, no speculative options.
- **Reuse before writing.** Check `valence.css`, `components/` and the helpers before adding a new pattern.
  If a pattern appears in two sections, move it to `valence.css` or `components/`.
- **Local first.** Every change is made and checked on http://valence.local before it goes live.

## Structure

1. One section = `sections/<name>.php` + `data/<name>.php` + `assets/css/<name>.css`
   (+ `assets/js/<name>.js` only if it needs JavaScript). `<name>` comes from the section's heading.
2. **Content lives in `data/`**: text, links, image paths, labels. Section files contain no copy.
   Business details (phone, email, address, socials, logo) come from `data/brand.php` only.
3. **No `<style>` or `<script>` in section files.** No inline `style=""` except a one-off `--reveal-delay` and the photo wheel's starting `--s`/`--d`/`z-index`.
4. **Never rename a shortcode tag.** Live pages use it. Every shortcode also has a clean `va_` name
   (`data/shortcodes.php`); new pages use that. A new section adds its `va_` name there. Keep the original callback function name too
   (the loader uses it to detect a still-active WPCode snippet).
5. Shared building blocks go in `components/<name>.php` with styles in `assets/css/<name>.css`.
6. New inner pages open with `valence_page_banner()`.
7. Start a new section from `sections/_template.php`.
8. Keep files under about 400 lines. A section that grows past that is split into numbered parts in
   `sections/<name>/NN-<part>.php`, loaded by `sections/<name>.php` (see `account-page.php`).

## Styling

- Use tokens (`var(--vx-…)`); never hard-code colours, fonts or radii.
- Scope every selector under `.vx` or a `vx-` class. Never style bare elements globally (exceptions are
  documented in `valence.css`: page canvas, body font, heading font, form text).
- **Form text is global.** Every input, select and textarea on the site gets light text, muted placeholders,
  dark native dropdowns and a held-off autofill background from `valence.css` ("Form text, site-wide").
  New forms need no colour rules of their own; check a new form's typed text, placeholder and autofill on dark.
- **Elementor beats plain selectors** like `.vx-hero__bg` (e.g. `.elementor img { height: auto }`).
  If a style is ignored, raise specificity with a `.vx` prefix (`.vx .vx-hero__bg`); never `!important`
  unless overriding Elementor's container padding.
- Dark areas: `surface-1` by default; the smaller of two touching dark areas gets `surface-2` + hairline.
- Every section ends with a 1px bottom border (automatic for `.vx-section`).
- Buttons: use a `vx-btn--*` variant; don't invent new button styles.
- Fixed things stay fixed: decorative elements (like the hero badge) use fixed px sizes and offsets,
  not `vw`/`vh`, so they don't jump in full-screen.
- Check desktop (1440×900, 1280×680, 1920×1080) and phone (375×812). No sideways scroll.

## Motion

- Every section uses the reveal attributes from [design.md](design.md#motion-assetsmotioncss--motionjs):
  eyebrow `blur`, title `data-reveal-text`, lead `blur`, groups `data-reveal-stagger`, cards/photos `card`.
- Don't put `data-reveal` and `data-reveal-text` on the same element.

## PHP

- Escape everything: `esc_html`, `esc_attr`, `esc_url`, `wp_kses_post` for WooCommerce price HTML.
- Every file starts with the doc header (Section, Shortcode, Used on, Content, Styles, From) and the
  `ABSPATH` guard.
- Functions under 50 lines, early returns, descriptive names, named constants for magic numbers.
- **Never trust a price from the browser.** Anything that sets a cart price (the custom bat builder) works it
  out on the server from the data file and checks every submitted value against it.
- Front-end AJAX uses WooCommerce's endpoint (`add_action( 'wc_ajax_<name>', … )`, URL from
  `WC_AJAX::get_endpoint( '<name>' )`), not `admin-ajax.php`. Check a nonce; reply with `wp_send_json_*`.
- Run `php -l` on changed files and keep the PHP error log empty
  (`~/Local Sites/valence/logs/php/error.log`).

## Live site

- **Only the plugin zip goes live.** Never import the local database or a `.wpress` into live.
- Database changes (titles, trashing pages, Customizer, Elementor layout) are added to the live
  checklist in [pages.md](pages.md) and done by hand.
- Back up live (All-in-One WP Migration + UpdraftPlus) before the first upload and before big changes.

## Git

- Commit format: `<type>: <description>` (feat, fix, refactor, docs, style, chore, perf).
- No secrets, backups (`.wpress`, `.sql`, `.gz`) or zips in the repo (`.gitignore` blocks them).
- Update [tasks.md](tasks.md) and, when pages change, [pages.md](pages.md) in the same commit.
