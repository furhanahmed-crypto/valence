# Go live

Everything needed to put the redesign on vascricket.com. The whole site ships as **one plugin**,
`valence-sections` (all sections as shortcodes, replacing the WPCode snippets). Pages, products, orders
and customers stay in the live database: nothing is imported, and every shortcode name is unchanged,
so the live pages pick up the new design as soon as the plugin is active.

Allow about an hour, at a quiet time. Steps 3 and 4 go back to back.

## Before you start: things only the owner can decide

- [ ] **Legal pages: email and domain.** Privacy, Terms and Shipping say `hello@valenceasta.com` and
      `valenceasta.com`; the site is vascricket.com and the business email elsewhere is
      `ananthvss@gmail.com`. Confirm the right ones, then change them in `valence-sections/data/legal.php`.
- [ ] **Outgoing email.** Contact form, booking popup, "Ask a question" and order emails use `wp_mail`,
      sent from `info@vascricket.com`. If test emails do not arrive (step 9), install an SMTP plugin
      (e.g. WP Mail SMTP) with a real mailbox.
- [ ] **Prices.** Extra grip in the custom bat builder is ₹300 (it showed ₹300 but used to charge ₹200).
      Handle Replacement shows "From ₹300" (the grip). Both are in `data/`; change if needed.

## Steps

1. **Back up live.** All-in-One WP Migration export and UpdraftPlus backup; download both.
2. **Build the zip** on this Mac: `./zip.sh` → `valence-sections.zip` (about 14 MB, mostly the 5 reel videos).
   If the upload is refused for size, raise the limit (Hostinger hPanel → PHP Configuration →
   `upload_max_filesize` and `post_max_size` to 64M) or upload the unzipped folder to
   `wp-content/plugins/` with the File Manager / SFTP.
3. **Upload and activate.** WP Admin → Plugins → Add New → Upload Plugin → choose the zip → Install →
   **Activate**. (Later updates: same, then **Replace current with uploaded**.)
   Nothing crashes while the old snippets are still on (a clashing file is skipped and logged), but some
   pages can show old and new pieces side by side until step 4, so do step 4 straight away.
4. **Turn off every WPCode snippet.** Code Snippets → select all → Bulk actions → Deactivate.
   Leave the WPCode plugin installed for now (an easy undo). #133 and #180 are not in the plugin on purpose.
5. **Clear the old global CSS.** Appearance → Customize → Additional CSS → delete everything → Publish.
   (It forced Cinzel capitals on every heading.)
6. **Tidy pages** (all recoverable from Trash):
   - Pages → Trash: **Home** (the one at `/home/`, NOT "Home Updated"), **Refund and Returns Policy**,
     **Blog Details Page**, and the 9 drafts **Elementor #253, #258, #282, #287, #313, #321, #324, #345, #542**.
   - Templates → Saved Templates → Header → trash the **draft** "Elementor Header #64" (keep #66).
   - Rename the page titles in [pages.md](pages.md#page-titles-renamed-locally-on-10-dec-2026-repeat-on-live)
     (Quick Edit → Title only, never the slug). Do this after the trash step so the two "Home" pages are not confused.
7. **Homepage: 3 new sections.** Pages → Home Updated → Edit with Elementor. For each, duplicate the
   container holding `[vas_home_intro]` (right-click → Duplicate), change its Shortcode widget, and drag it into place:
   - `[va_home_marquee]` right below `[vas_home_intro]`
   - `[va_home_reels]` right below the marquee
   - `[va_philosophy]` at the very end, below `[testimonials_section]`

   New sections use the clean `va_` names (all listed in `valence-sections/data/shortcodes.php`).
   The shortcodes already on live pages keep their old names; both names work.

   Then **Update**. If two empty image carousels show above the hero, delete them too.
8. **Refresh caches.** Elementor → Tools → **Regenerate Files & Data**. Settings → Permalinks → **Save**
   (refreshes the `/blog/<article>/` addresses). Purge any cache plugin (Hostinger / LiteSpeed) and the browser.
9. **Check the site** on desktop and phone (a private window, not logged in):
   - Every page in [pages.md](pages.md): banner, one heading, no pink, no sideways scroll, footer.
   - Add a bat to the cart from a product page; the cart count updates; the cart and checkout look right.
   - Custom bat: complete all 10 steps → it lands on checkout with the full spec and the right total.
     **Do not pay** unless you mean to (Razorpay is live); empty the cart after.
   - Contact Us form, a "Book this service" popup and a product "Ask a question": send one each and
     check the emails arrive (to `ananthvss@gmail.com`, and the confirmation to the sender).
   - My account: sign in and register forms show; signed in, the dashboard and orders tabs look right.
   - `/blog/` and one article; `/blog/anything-wrong/` gives a 404.
10. **Search engines.** Yoast titles are unchanged. Optionally submit the sitemap again in Search Console.

## If something goes wrong

- **One section looks broken:** reactivate just its WPCode snippet; the plugin skips that section
  automatically (logged in the PHP error log).
- **Everything:** Plugins → deactivate **Valence Sections**, reactivate all WPCode snippets.
  The site is exactly as before (the page tidy-up in step 6 can be restored from Trash).
- A broken file in the plugin never takes the site down: it is skipped and logged
  (`Valence Sections: skipped …` in the PHP error log).
- **Never import the local database or a `.wpress` into live**: it would erase new orders and customers.

## Updating the live plugin

For every change after go-live (the plugin is already active on live; WPCode snippets stay off).
The code lives on GitHub (`origin`, branch `main`); every release that goes live is a git tag `vX.Y.Z`,
matching `Version:` in `valence-sections/valence-sections.php`.

1. **Check locally** on http://valence.local (Local app running): the changed pages, desktop and phone.
   Database things made on live (coupons, products, pages) do not exist locally: create them on local too to test.
2. **Bump the version** in `valence-sections/valence-sections.php` (`Version:`), e.g. 1.1.0 → 1.2.0.
3. **Commit, push and tag** (the tag marks exactly what went live):
   `git push origin main`, then `git tag v1.2.0 && git push origin v1.2.0`.
4. **Build the zip:** `./zip.sh` → `valence-sections.zip`.
5. **Upload:** WP Admin → Plugins → Add New → Upload Plugin → choose the zip → Install Now →
   **Replace current with uploaded**. Do not deactivate or delete the plugin first (the site would show
   raw shortcodes meanwhile).
6. **Check** Plugins shows Valence Sections with the new version, still Active.
7. **Purge caches:** LiteSpeed Cache → Purge All (or Hostinger → Clear cache), then a hard refresh / private window.
   CSS and JS carry their file time as version, so browsers fetch the new files once the page cache is cleared.
8. **Check live** in a private window (the release's checks below).
9. **Log it** in the release table below.

**Backups.** A plugin upload never touches the database (orders, customers, products, coupons, settings), and
GitHub holds every version of the code, so a plugin release needs no backup. Back up live (UpdraftPlus →
Backup Now) only before database-affecting work: WooCommerce/WordPress/plugin updates, imports, bulk edits.
Keep UpdraftPlus on a schedule (database daily, files weekly) for everything else.

**Undo a release:** rebuild the previous tag's zip and upload it the same way (Replace current with uploaded):
`git checkout v1.1.0 -- valence-sections && ./zip.sh`, then put the working copy back with
`git checkout main -- valence-sections`.

### Releases

| Tag | Date | What |
|---|---|---|
| (none) | 12 Dec 2026 | 1.0.0: first go-live, commit `1a71c83` (not tagged) |
| `v1.1.0` | 15 Dec 2026 | Form text visible on dark (checkout), Year End promo popup with copy + toast |
| `v1.1.1` | 15 Dec 2026 | Header promo bar: VAS10 (10%) replaced by Year End Sale, code WRAP2026, till 31 Dec 2026 (built, never uploaded: shipped in 1.1.2) |
| `v1.1.2` | 15 Dec 2026 | Promo popup image only (poster links to English willow bats), dark-glass close button; includes 1.1.1 |
| `v1.1.3` | not uploaded yet | WRAP2026 applied automatically on cart and checkout (`auto_coupon` in `data/shop-cart-checkout.php`) |

### Release 1.1.0 (15 Dec 2026): form text fix + Year End promo popup

- Checkout (and every other form): typed values, the country/state dropdowns and autofilled fields were
  near-black on black; now light. Error labels stay red.
- New promo popup: 3 s after landing, once per browser session, on every page except cart, checkout and
  My Account; poster left, "Grab 20% off" with code **WRAP2026** right. Hides itself after 31 Dec 2026, 23:59.
- **Before uploading:** WooCommerce → Marketing → Coupons: the coupon `WRAP2026` must exist on live
  (20% percentage discount, expiry 31 Dec 2026, restricted to bats if needed), or the code shown will not work.
- **Checks after upload:** checkout as a guest: type in every field, the text is clearly visible, also after
  browser autofill; apply `WRAP2026` → 20% off. Home in a new private window: popup at 3 s;
  tap **Copy**: "Promo code copied" toast shows and pasting gives `WRAP2026`; close it,
  go to another page: no popup; new private window: it shows again. Phone: poster above the offer, all visible.
- To switch the popup off early: set `'enabled' => false` in `data/global-promo-popup.php` and release again.

## After go-live

See [tasks.md](tasks.md) for follow-ups (decisions on duplicate pages, Our Story).
After a week with no problems, delete the deactivated WPCode snippets and the WPCode plugin.
