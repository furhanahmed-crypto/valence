# Tasks

## Done
- [x] Stadium photo backgrounds (page banners, happy customers, closing bands); the hero's ball badge is now a component, also on The Craft image and product photos
- [x] Home: happy customers is a fanned card stack with a 3 s intro spin (essentia style, plain JS)
- [x] Home: hero accent font (Brier on two key words), happy customers as a no-gap 6-column grid under "Delivered over 5000 smiles across India", reviews and reels on dark surfaces, active review uses The Craft ring

- [x] Audit of all WPCode snippets and pages; backups (All-in-One WP Migration + UpdraftPlus), 10 Dec 2026
- [x] Local site in LocalWP (http://valence.local) restored from backup
- [x] All 32 active WPCode snippets moved into the `valence-sections` plugin; 2 unused removed
- [x] Cleanup on local: 12 unused pages + 1 template trashed, 14 page titles renamed (see [pages.md](pages.md))
- [x] Design system: tokens, two dark surfaces, Young Serif + Merriweather, elevated 3D buttons
- [x] Content separated into `data/` files with a brand manifest (`data/brand.php`)
- [x] Redesigned: header, footer, Home (hero, the craft, shop by grade, happy customers, reviews), About Us
- [x] Shared page banner component; reusable reveal animations (no library)
- [x] Floating cricket icons; transparent bat cutouts in product cards; reviews autoplay (3 s)
- [x] Redesigned: Services + 3 service pages (one data file), product page, cart and checkout (block styling)
- [x] Shared bat card component; shared closing band (`.vx-closing`); slimmer page banner
- [x] Redesigned: Custom Bat Builder (server-side pricing), Blog (articles in `data/blog.php`), My Account (banner + design tokens)
- [x] Redesigned: Contact Us (page + site-wide booking popup), Beginners Guide, legal pages, 4 SEO landing pages, Our Story (shared article component), All Products and English Willow Bats (banner + bat cards)
- [x] Theme pink (#c36) removed site-wide; plugin skips a broken file instead of crashing
- [x] Docs: architecture, design, rules, tasks, pages
- [x] Home: three rotating hero headlines (3 s each, letters write in and leave in reverse);
      gold marquee above the reels; Our Philosophy band above the footer; new section colours (see design.md);
      two-tone bat cards; The Craft image is now a 4:5 cut-out of the six bats on their stone plinth (`assets/images/craft-bats.webp`, from the hero
      image) on ivory with a fine gold star sky, in a travelling gold ring; the dark cinematic version is kept as `craft-bats-cinematic.jpg` (switch in `data/home-craft.php`)
- [x] Home reels section: all 5 videos in `assets/videos/reels/` (15 s, 720p, cover image). Sources:
      1. https://www.instagram.com/reel/DfuMjUTTMXs/
      2. https://www.instagram.com/reel/DgKcSrmTTRL/
      3. https://www.instagram.com/reel/DgfYfpjT0i-/
      4. https://www.instagram.com/reel/Df7NMyJTVCI/
      5. https://www.instagram.com/reel/DfSMSOAzThm/

## Done (1.1.0, 15 Dec 2026)
- [x] Form text visible everywhere: global dark form baseline in `valence.css` (checkout values were near-black on black)
- [x] Year End Sale promo popup (`global-promo-popup`), code WRAP2026, auto-off after 31 Dec 2026
- [x] 1.1.1: header promo bar shows WRAP2026 instead of VAS10
- [x] 1.1.2: promo popup shows the poster only (click opens English willow bats); `'layout' => 'split'` brings back the text version
- [x] 1.1.3: WRAP2026 applied automatically on cart and checkout, unless another coupon is in use
- [ ] After 31 Dec 2026: change the header promo bar's first message in `data/global-header.php` (it does not switch off by itself)

## Next

- [ ] Release 1.1.0 to live: [go-live.md → Updating the live plugin](go-live.md#updating-the-live-plugin) (create coupon WRAP2026 first)
- [x] Go live (plugin active on live, WPCode snippets off): followed [go-live.md](go-live.md) (owner decisions first: legal email/domain, outgoing email)
- [ ] Our Story (#83, not in the menu): link it from About Us, or trash it (About Us tells the same story)
- [ ] Decide on possible duplicate pages listed in [pages.md](pages.md)
- [ ] My Account: move the remaining inline JS to `assets/js/` and split the tabs into smaller files
- [ ] Elementor → Site Settings → Global Colors still has Elementor's defaults (blue, green); set them to the
      brand tokens if any Elementor widget starts using them

## Known limitations

- Reviews slider: on desktop the first and last review can't reach the middle, so they are never the "active" card.
- Local only: Local's PHP-FPM aborts on every `admin-ajax.php` request (macOS fork safety, `SIGABRT` in
  `logs/php/php-fpm.log`). New code uses WooCommerce's `?wc-ajax=` endpoints instead. The account wishlist still uses
  admin-ajax, so it cannot be tested locally until this is fixed.
- Cart and checkout are WooCommerce blocks: their CSS targets WooCommerce class names, so re-check them after a WooCommerce update.

## Next
- [ ] More customer photos in `data/home-happy-customers.php` make the stack feel bigger (12 now)
- [ ] Dark-only surfaces on inner pages (white `#fff` and `vx-section--paper` sections on Services, Blog, Contact, Product, Cart, Builder, About)
