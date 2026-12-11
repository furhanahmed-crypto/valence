# Tasks

## Done

- [x] Audit of all WPCode snippets and pages; backups (All-in-One WP Migration + UpdraftPlus), 10 Dec 2026
- [x] Local site in LocalWP (http://valence.local) restored from backup
- [x] All 32 active WPCode snippets moved into the `valence-sections` plugin; 2 unused removed
- [x] Cleanup on local: 12 unused pages + 1 template trashed, 14 page titles renamed (see [pages.md](pages.md))
- [x] Design system: tokens, two dark surfaces, Young Serif + Merriweather, elevated 3D buttons
- [x] Content separated into `data/` files with a brand manifest (`data/brand.php`)
- [x] Redesigned: header, footer, Home (hero, the craft, shop by grade, happy customers, reviews), About Us
- [x] Shared page banner component; reusable reveal animations (no library)
- [x] Floating cricket icons; transparent bat cutouts in product cards; reviews autoplay (3 s)
- [x] Docs: architecture, design, rules, tasks, pages

## In progress

- [ ] Home reels section: code and homepage placement done; needs the 4 remaining reel videos in
      `assets/videos/reels/` (named by reel code, see data/home-reels.php)

## Next: redesign remaining pages

Follow [rules.md](rules.md): page banner, data file, per-section CSS, reveal attributes.

- [ ] Services (`services-overview`) and the three service pages (bat repair, handle replacement, weight balancing)
- [ ] English Willow Bats page (#164): page banner above the shop-by-grade grid
- [ ] Custom Bat Builder (`shop-custom-bat-builder`, large: split into logical sections)
- [ ] Product page (`shop-product-page`, large: split into logical sections)
- [ ] Contact Us (`contact-form`)
- [ ] Beginners Bat Guide (`guide-beginners-bat`)
- [ ] Blog (`blog-section`)
- [ ] My Account (`account-page`, ~100 KB: split into logical sections)
- [ ] Legal pages (privacy, terms, shipping and returns)
- [ ] Hyderabad SEO landing pages (4 `seo-*` sections)
- [ ] Cart styling (`shop-cart-styles`) to match the design system
- [ ] Our Story (#83, not linked): decide keep (redesign) or trash
- [ ] Decide on possible duplicate pages listed in [pages.md](pages.md)

## Go live (first time)

- [ ] Fresh live backup (All-in-One WP Migration + UpdraftPlus)
- [ ] `./zip.sh` → upload and activate the plugin ([architecture.md](architecture.md#deploying-manual-no-ci))
- [ ] Work through the live checklist in [pages.md](pages.md)
- [ ] Remove the 2 empty Elementor banner carousels above the homepage hero, if they show on live
- [ ] Check every page on desktop and phone; check a test order flow without paying

## Known limitations

- Reviews slider: on desktop the first and last review can't reach the middle, so they are never the "active" card.
- Old (not yet redesigned) sections still carry their own inline styles and fonts.
