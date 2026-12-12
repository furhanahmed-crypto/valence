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

## After go-live

See [tasks.md](tasks.md) for follow-ups (decisions on duplicate pages, Our Story).
After a week with no problems, delete the deactivated WPCode snippets and the WPCode plugin.
