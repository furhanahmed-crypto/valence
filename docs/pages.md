# Pages map

Which WordPress page shows which section. Pages live in WordPress; each one is a short list of
shortcodes in Elementor. The code for every shortcode is in `valence-sections/sections/`.

Front page: **Home (#95)** (was titled "Home Updated"), served at `/`.

## Site-wide (Elementor templates)

| Template | Shortcode | Section file |
|---|---|---|
| Header #66 | `[vas_header_nav]` | `global-header.php` |
| Footer #266 | `[valence_footer]` | `global-footer.php` |
| Single Product #39 (every product) | `[a2_woo_product_page]` | `shop-product-page.php` |
| (no shortcode, runs on every page) | – | `global-meta-pixel.php` |
| (no shortcode, every page: booking popup) | – | `contact.php` |
| (no shortcode, every page except cart/checkout/My Account: promo popup) | – | `global-promo-popup.php` |
| (no shortcode, product pages) | – | `shop-product-seo.php` |
| (no shortcode, cart, checkout, order received) | – | `shop-cart-checkout.php` |

## Pages

| ID | Page | Address | Sections, in order | Section files |
|---|---|---|---|---|
| 95 | Home | `/` | `[valence_hero_section]` `[vas_home_intro]` `[valence_home_marquee]` `[valence_home_reels]` `[product_list_shortcode]` `[happy_customers]` `[testimonials_section]` `[valence_philosophy]` + 2 Elementor image carousels | `home-hero`, `home-craft`, `home-marquee`, `home-reels`, `shop-by-grade`, `home-happy-customers`, `home-reviews`, `about-us` |
| 33 | Shop | `/shop/` | WooCommerce | – |
| 604 | Bats | `/shop/bats/` | empty (parent of English Willow Bats) | – |
| 164 | English Willow Bats | `/shop/bats/english-willow/` | `[product_list_shortcode]` (banner, then the grade grid) | `shop-by-grade` |
| 76 | All Products | `/all-products/` | `[all_products]` (banner, every bat as a card) | `shop-all-products` |
| 57 | Custom Bat Builder | `/custom-bat/` | `[valance_custom_bat]` (banner, 10-step builder + live summary) | `shop-custom-bat-builder` |
| 34 | Cart | `/cart/` | WooCommerce cart block (page banner + styles added by hooks) | `shop-cart-checkout` |
| 35 | Checkout | `/checkout/` | WooCommerce checkout block (page banner + styles added by hooks) | `shop-cart-checkout` |
| 36 | My account | `/my-account/` | `[valance_account]` (banner, sign-in or customer area) | `account-page` |
| 370 | Services | `/services/` | `[premium_bat_services]` (banner, service cards, closing band) | `services` |
| 380 | Bat Repair | `/bat-repair/` | `[service_bat_repairs]` (banner, process + pricing, more services) | `services` |
| 385 | Handle Replacement | `/handle-replacement/` | `[service_handle_replacement]` (same layout) | `services` |
| 366 | Weight Balancing | `/weight-balancing/` | `[service_weight_balancing]` (same layout) | `services` |
| 357 | About Us | `/about-us/` | `[premium_bat_about]` (banner, story, journey, philosophy) | `about-us` |
| 83 | Our Story | `/our-story/` | `[vas_our_story]` (article page; not in the menu) | `about-our-story` |
| 455 | Beginners Bat Guide | `/beginners-bat-guide/` | `[valance_bat_guide]` (article page) | `guide-beginners-bat` |
| 477 | Contact Us | `/contact-us/` | `[valance_contact_form]` (banner, details, form) | `contact` |
| 614 | Blog | `/blog/` and `/blog/<article>/` | `[vas_blog_section]` (banner, article cards, closing band; or one article) | `blog` |
| 291 | Privacy Policy | `/privacy-policy/` | `[privacy_policy]` (article page) | `legal` |
| 300 | Terms and Conditions | `/terms-and-conditions/` | `[terms_conditions]` (article page) | `legal` |
| 305 | Shipping and Returns | `/shipping-and-returns/` | `[shipping_policy]` (article page) | `legal` |
| 556 | Custom Cricket Bat Hyderabad | `/custom-cricket-bat-hyderabad/` | `[vas_custom_bat_content]` (article page) | `seo-landing` |
| 571 | English Willow Cricket Bat Hyderabad | `/english-willow-cricket-bat-hyderabad/` | `[vas_english_willow_content]` (article page) | `seo-landing` |
| 576 | Cricket Bat Repair Hyderabad | `/cricket-bat-repair-hyderabad/` | `[vas_repair_page_content]` (article page) | `seo-landing` |
| 581 | English Willow vs Kashmir Willow | `/english-willow-vs-kashmir-willow/` | `[vas_willow_comparison_content]` (article page) | `seo-landing` |

## Page titles (renamed locally on 10 Dec 2026, repeat on live)

Only titles changed. Addresses (slugs) are the same, so links and SEO are safe.
Pages with their own Yoast SEO title keep it; the others now show the cleaner title in the browser tab.

| ID | Old title | New title |
|---|---|---|
| 95 | Home Updated | Home |
| 57 | Custom Bat Builder Page | Custom Bat Builder |
| 357 | About Us Page | About Us |
| 366 | Weight Balancing Page | Weight Balancing |
| 385 | Handle Replacement Page | Handle Replacement |
| 380 | Bat Repair Page | Bat Repair |
| 370 | Services Page | Services |
| 604 | Bats Page | Bats |
| 614 | Blog Page | Blog |
| 556 | custom-cricket-bat-hyderabad | Custom Cricket Bat Hyderabad |
| 571 | english-willow-cricket-bat-hyderabad | English Willow Cricket Bat Hyderabad |
| 576 | cricket-bat-repair-hyderabad | Cricket Bat Repair Hyderabad |
| 581 | english-willow-vs-kashmir-willow | English Willow vs Kashmir Willow |
| 305 | Shipping and returns | Shipping and Returns |

On live: Pages → hover the page → **Quick Edit** → change **Title** only (leave **Slug** as it is) → **Update**.

## Cleanup (done locally on 10 Dec 2026, repeat on live)

Removed from the plugin (code that nothing used):
- Snippet #133 Video Showcase `[valance_video_carousel]` (loaded about 14 KB of CSS/JS on every page)
- Snippet #180 English Willow Bats `[english_willow_bats]`
- `[all_products_filtered]` and its `filter_products` AJAX handler, from `shop-all-products.php`

Moved to Trash (can be restored from Pages → Trash):
- Page #24 "Home" (`/home/`): old homepage, showed broken shortcode text. `/home/` now redirects to `/`.
- Page #37 Refund and Returns Policy: WooCommerce sample text. Real policy is Shipping and returns (#305).
- Page #619 Blog Details Page: empty.
- Pages #253, 258, 282, 287, 313, 321, 324, 345, 542: empty Elementor drafts.
- Template #64 Header (draft): unused, live header is #66.

The steps to repeat these on live are in [go-live.md](go-live.md).

Possible duplicates (probably separate SEO pages on purpose, keep unless decided otherwise):
Bat Repair (#380) vs cricket-bat-repair-hyderabad (#576), Custom Bat Builder (#57) vs custom-cricket-bat-hyderabad (#556),
English Willow Bats (#164) vs english-willow-cricket-bat-hyderabad (#571), About Us (#357) vs Our Story (#83, not linked).
