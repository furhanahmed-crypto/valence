# Design system

Everything here is defined in `valence-sections/assets/valence.css` (tokens, type, buttons, shared pieces)
and `assets/motion.css` (animations). Use these; never hard-code a colour, font or spacing in a section.
All classes are prefixed `vx-` and scoped under `.vx`, so they never touch Elementor or WooCommerce.

## Colour tokens

| Token | Value | Use |
|---|---|---|
| `--vx-surface-1` | `#000000` | **Default dark background** (hero, dark sections, footer, chips, dark buttons) |
| `--vx-surface-2` | `#111113` | The **smaller** of two touching dark areas (header, dropdowns, phone menu, the closing band above the footer) |
| `--vx-hairline` | grey, 1px | Line between dark areas and under dark sections |
| `--vx-hover-on-dark` | white 6% | Hover tint on dark (not a new colour) |
| `--vx-paper` / `--vx-ivory` | `#111113` / warm off-white | `paper` = card and panel fill (same as surface-2); `ivory` = light backdrop behind product images only |
| `--vx-gold` / `--vx-gold-light` | brand gold | Eyebrows, accents, main buttons, focus |
| `--vx-text` / `--vx-muted` / `--vx-ink` | light / warm grey / dark ink | Text on dark; `--vx-ink` only on light image backdrops and gold |
| `--vx-muted-on-dark` | warm grey | Secondary text on dark |
| `--vx-line` / `--vx-line-on-dark` | 12% white | Borders inside sections |

**Dark surface rule:** use `surface-1` everywhere. When two dark areas touch, the smaller one takes
`surface-2` and a 1px `--vx-hairline` separates them (`.vx-section--dark-2` for a section).

## Typography

- **Headings: Cormorant Garamond italic** (`--vx-font-heading`), every h1–h6, in the style of
  audemarspiguet.com's italic headings (they use the licensed Times Now; Cormorant Garamond is their own
  fallback). `font-size-adjust: 0.48` keeps it as large as the old heading font. Main headings stay weight 600.
- **Display (non-heading) text: Inter** (`--vx-font-display`): stats, prices, the marquee, step numbers.
- **Body: Merriweather** (`--vx-font-body`), weights 400–700 (variable font).
- **One `<h1>` per page.** Section titles are `<h2>`.
- `.vx-eyebrow` small gold caps label with a leading line, above every section title.
- `.vx-h1`, `.vx-h2` fluid title sizes. `.vx-lead` intro paragraph (muted).
- Title Case for hero headlines; sentence case for section titles and body.

## Layout

- `.vx-container` max 1240px, side gutter `--vx-gutter`. `.vx-section` vertical rhythm `--vx-section-y`.
- `.vx-bleed` makes a section full width even inside a boxed Elementor container.
- The page canvas (`<html>`) is `surface-1` so the overscroll bounce above the header and below the
  footer is black, and so is `<body>`: **the site is dark only**. White or light gold appears only behind product images, on the marquee and on bat cards.
- **Every section ends with a 1px bottom border** (`--vx-line-on-dark`).
- Section backgrounds alternate `surface-1` / `surface-2` (`.vx-section--dark`, `.vx-section--paper` = surface-2).
  Cards on a section use `surface-2` with a 12% white border.
- Homepage order: hero (surface-1) · marquee (gold wash) · the craft (surface-1) · reels (surface-2) · shop by grade
  (surface-1) · happy customers (surface-2) · reviews (surface-1) · philosophy (surface-2) · footer (surface-1). The footer's "Made for you" band shows on every page except Home.
- `.vx-head` section header: title block on the left, an action (link or buttons) on the right.
- Breakpoints in use: 1200, 1024 (header switches to phone menu), 1000, 900 (two columns stack),
  640, 560 (phone). Short laptops: `max-height: 780px`.

## Shared pieces

| Class / component | What |
|---|---|
| **Page banner** `valence_page_banner()` | **Standard opening for every inner page.** Dark band with a soft gold glow: eyebrow, the page's `<h1>` (smaller than the home hero), an italic one-line lead, optional stats row. Used on About, Services, service pages, Cart, Checkout. The product page opens with its gallery instead. |
| `.vx-stats` | Row of value-over-label stats with thin dividers (hero, page banner) |
| `.vx-mat` | Photo in a dark "print mat": surface-2 frame, hairline, deep shadow, caption with a gold dot |
| `.vx-reviews__card.is-active` | The active review's border is the same travelling gold ring as The Craft (`--vx-ring`, defined in `home-craft.css` for both) |
| `.vx-craft__frame` (The Craft) | The main product image: a 2px gold ring with two soft streaks and glows, half a lap apart (same ring on the active review and bat cards), travelling one way around it (`@property` + `conic-gradient`, 6 s), caption as a dark-glass badge with a gold dot on the bottom-left; behind the cut-out bats, on `--vx-ivory`, a fine gold star sky ported from the essentia hero (tiny painted stars drifting slowly, 24 tiny stars twinkling by opacity only, 6 rare glints with a hairline cross in the margins); ring and stars stay still for reduced motion |
| `.vx-link` | Text link in caps with a gold underline |
| **Floating icons** `valence_floats()` | Faint bat, ball and wicket outlines drifting behind a section (desktop only); ink on light, gold on dark |
| **Bat card** `valence_bat_card( $product )` in a `.vx-bat-grid` | Product card in two tones: the bat on warm ivory with a soft gold glow, name and price on paper (Shop by grade, All Products, You may also like) |
| `.vx-choice` (custom bat builder) | A radio button styled as a card: title, text, price, gold tick when chosen |
| **Article page** `valence_article( $page )` | Banner + one readable `.vx-prose` column (720px, `<h2>` titles, lists, tables) + optional closing band. Guide, legal, SEO landing, Our Story; the blog uses `.vx-prose` too |
| `valence_closing( $cta )` | The `.vx-closing` band with two links (article pages, blog) |
| Form text (site-wide, `valence.css`) | Every input, select and textarea: text `--vx-text`, placeholder `--vx-muted`, gold caret, dark native dropdowns (`color-scheme: dark`), browser autofill kept dark. Uses `!important` because WooCommerce blocks ship near-black text for white fields |
| **Promo popup** `sections/global-promo-popup.php` | Site-wide offer popup (not on cart, checkout, My Account): a `<dialog>` with the 3:4 poster left and the offer right (eyebrow, italic title, lead, dashed gold code "ticket" with Copy (Clipboard API on https, older copy route otherwise; shows a "Promo code copied" toast), note, gold button, "Maybe later"). Opens 3 s after load, once per browser session (`sessionStorage`); hides itself after `ends_at`. Two layouts, `layout` in `data/global-promo-popup.php`: `image` (default: the poster alone, as large as the screen allows, clicking it opens the English willow bats page) or `split` (poster + text, above). Content and switch in `data/global-promo-popup.php`; stacks poster over text on phones |
| `.vx-field` | Form field: label above input/select/textarea; `--wide` spans the row, `.is-invalid` flags it (builder, contact) |
| `.vx-closing` | Centred closing band on surface-2 right above the black footer (whose top is the "Made for you" band): eyebrow, `__title` (h2 or quote), `__actions`. Our Philosophy is one: `[valence_philosophy]` (Home, About) |
| **Marquee** `[valence_home_marquee]` | Gold phrases sliding right to left on a light gold band (`--vx-gold-light` mixed into paper) with gold lines above and below; pauses on hover, still for reduced motion |

## Buttons (elevated 3D, ported from eatrrite)

**No pink, ever.** The Hello Elementor theme's reset colours every link and every `<button>` `#c36`
(pink) and fills buttons pink on hover and focus. `valence.css` overrides it site-wide: links are ink
with a gold hover; a plain button has an ink outline and fills with `surface-1` on hover/focus. Any
button we style uses the `.vx-btn` variants below.

Base `.vx-btn` (pill, caps, lifts 1px on hover, presses on click) plus one variant:

| Variant | Use |
|---|---|
| `vx-btn--gold` | The main call to action, on any background |
| `vx-btn--ghost-light` | Second action on dark sections (clear face, real 1px border) |
| `vx-btn--outline` | Second action on light sections |
| `vx-btn--icon` | Add to make a round icon-only button (e.g. slider arrows) |

At most one gold button per group. A clear-faced variant must use a real border, not gradient
layers (they show through and tint the button grey).

## Motion (assets/motion.css + motion.js)

Content reveals once as it scrolls into view. Add attributes in markup; no JavaScript per section.

| Attribute | Effect | Use for |
|---|---|---|
| `data-reveal` | Rise and fade in | Button groups, stats, lists |
| `data-reveal="blur"` | Rise, fade, blur clears | Eyebrows, leads, paragraphs |
| `data-reveal="card"` | Deeper, slower rise | Cards, photos, sliders |
| `data-reveal="fade"` | Fade only | Wide strips, footer bar |
| `data-reveal="down"` | Drop in from above | Header |
| `data-reveal-text` | Letters write in one by one | Every `h1`/`h2` section title |
| `data-reveal-text="words"` | Words write in one by one | Long statements (quotes) |
| `data-reveal-stagger` (on a parent) | Children follow one another (90ms apart) | Section heads, grids, step lists |
| `.vx-marquee` | Gold wash (`--vx-gold-wash`), deep gold text (`--vx-gold-ink`), top and bottom gold lines with travelling streaks |
| `.vx-bat-card` | Bat on a gold-wash stage with its model name as a large faint italic watermark behind it; dark band below with a gold brand line, the name large in Cormorant italic, then price and a round gold arrow; 2px travelling gold ring. WooCommerce's product grid blocks (the empty cart's “New in store”) render this card too (`woocommerce_blocks_product_grid_item_html`) |
| `.vx-reels__row` | Reels: 5 in a row on desktop; on tablet and phone they wrap (3+2, then 2-2-1) with the last row centred, never a sideways scroll |
| `.vx-stadium` + `--evening` / `--floodlights` / `--night` | Stadium photo behind a section with a reverse vignette: near black in the middle where the content sits, the photo showing faintly towards the edges. Rule: every page banner and every closing band (Our Philosophy, services and article CTAs) use floodlights (the clearest at low strength; closing bands extra faint, `--vx-stadium-veil: 72%`), plus one or two showcase sections per page: Home The Craft (night), Inside the workshop (evening), happy customers (floodlights); Services the service cards and “more services” (floodlights); Shop by grade (inner page) and All products grids (floodlights); product “You may also like” (night); Blog article cards (night). Not on forms (contact, builder, cart, checkout, account) or plain text, so they stay easy to read. Paper/dark-2 sections use surface-2 as the vignette base. Photos are muted and warm-graded webp in `assets/images/stadium/`. Credits (Unsplash License, free for commercial use, no attribution required): [Aditya Chandegara](https://unsplash.com/photos/K3cI9zl79Bg) (evening), [Zoshua Colah](https://unsplash.com/photos/uplPFLDsn84) (floodlights), [Zoshua Colah](https://unsplash.com/photos/Npp5wwx_xCs) (night) |
| `valence_ball_badge()` (`components/ball-badge.php`) | The round black emblem with gold text circling its edge and a label + value in the middle (`--ball-size`). Used on the hero (cheapest price, a link), The Craft image (“The range · 6 bats”, bottom-left, overlapping the frame) and the product page's main photo (model name, grade in the ring, bottom-left) |
| `.vx-stack` (`data-vx-stack`) | Happy customers: photo wheel that never stops. Cards on a wide arc (`--fan-step` 10°, `--fan-radius` 4.2 card widths), overlapping a little; z-index = 1000 + 100 × `--s`, so the right-hand card is always on top; cards past 3.2 steps fade, past 4.5 hide. The PHP prints each card's starting `--s`/`--d`/z-index so the arc is laid out on first paint. Hidden (`.is-waiting`) until 20% is in view, then fades in already spinning: starts very fast and slows over 3 s (about 24 photos, cubic) to a steady cruise of 2.2× the home marquee's speed (measured in px at the front of the wheel), and keeps turning. No controls; pauses on hover and off screen; still for reduced motion. `assets/js/home-happy-customers.js` |
| `data-hero-titles` (hero `<h1>` only) | Headlines take turns every 3 s: each writes in letter by letter, holds, then leaves in reverse (last letter first); the heading keeps the tallest one's height | The homepage hero (`assets/js/home-hero.js`, headlines in `data/home-hero.php`) |

Optional `style="--reveal-delay: 700ms"` for a one-off delay. Put reveals on wrappers, not on
elements whose own hover changes `filter`. Reduced-motion visitors see everything at once.

## Imagery

- Web-ready copies only (JPEG/WebP ~1600px max, PNG for the logo) in `assets/images/`; keep large originals out of the repo.
- Product photos in cards use transparent cutouts (`assets/images/bats/<product-slug>.webp`); the card supplies the background.
- Videos: short loops in `assets/videos/`, 720p, about 15 s, each with a `.jpg` poster frame; play only while on screen.
  They start muted; each has a sound button (volume slider once on, where the device allows) and only one plays sound at a time.
- Every image has `width`, `height` and a descriptive `alt`. Below-the-fold images use `loading="lazy"`.
- Photos that must show whole use `object-fit: contain`. Elementor's `.elementor img { height: auto }`
  overrides plain image sizing: prefix such rules with `.vx` (see rules.md).

## Accessibility

- One `<h1>` per page; headings in order. Split headings keep the full text in `aria-label`.
- Visible focus (gold outline) on buttons. Icon buttons have `aria-label`.
- Animations, auto-scrolling strips, video autoplay and slider autoplay stop for `prefers-reduced-motion`.
