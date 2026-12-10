<?php
/**
 * Section:   GLOBAL – Footer
 * Shortcode: [valence_footer]
 * Used on:   Elementor Footer template #266 (every page)
 * From:      WPCode snippet #279 "Footer shortcode"
 */

if ( ! function_exists( 'valence_custom_footer_shortcode' ) ) {
    function valence_custom_footer_shortcode() {
        ob_start();
        $uid = 'vft-' . uniqid();
        ?>

        <footer class="vft-footer" id="<?php echo esc_attr($uid); ?>">
            <!-- TOP SECTION -->
            <div class="vft-top">
                <div class="vft-container">
                    <!-- BRAND COL -->
                    <div class="vft-col vft-brand-col">
                        <a href="/" class="vft-logo-link">
                            <img
                                src="/wp-content/uploads/2026/04/Valence-Asta-LOGO-and-Icon-01-scaled-removebg-preview-e1776130212698.png"
                                alt="Valence Logo"
                                class="vft-logo"
                            />
                        </a>
                        <p class="vft-brand-desc">
                            Handcrafted cricket bats built for players who demand precision, power, and performance at every level of the game.
                        </p>
                        <div class="vft-socials">
                            <a href="https://www.instagram.com/valenceastasports?igsh=MWY2aXR2OTN6dnYxOA==" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="vft-social-link">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                            </a>
                            <a href="https://www.facebook.com/valenceastasports/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="vft-social-link">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                            </a>
                            <a href="#" aria-label="YouTube" class="vft-social-link">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.96-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="currentColor" stroke="none"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- PRODUCTS COL -->
                    <div class="vft-col">
                        <h4 class="vft-col-title">Our Bats</h4>
                        <ul class="vft-list">
                            <li><a href="/product/valence-viceroy/">Valence Viceroy</a></li>
                            <li><a href="/product/valence-aura/">Valence Aura</a></li>
                            <li><a href="/product/valence-spectre/">Valence Spectre</a></li>
                            <li><a href="/product/valence-sirius/">Valence Sirius</a></li>
                            <li><a href="/product/valence-alpha/">Valence Alpha</a></li>
                            <li><a href="/product/valence-soar/">Valence Soar</a></li>
                            <li><a href="/custom-bat/">Custom Bat</a></li>
                        </ul>
                    </div>

                    <!-- QUICK LINKS COL -->
                    <div class="vft-col">
                        <h4 class="vft-col-title">Quick Links</h4>
                        <ul class="vft-list">
                            <li><a href="/home-updated/">Home</a></li>
							<li><a href="/about-us/">About Us</a></li>
							<li><a href="/services/">Services</a></li>
							<li><a href="/handle-replacement/">Handle Replacement</a></li>
							<li><a href="/cricket-bat-repair-hyderabad">Bat Repair & Weight Tuning</a></li>
							<li><a href="/weight-balancing/">Weight Balancing</a></li>
							<li><a href="/english-willow-cricket-bat-hyderabad">English Willow</a></li>
							<li><a href="/custom-cricket-bat-hyderabad">Custom Bat</a></li>
							<li><a href="/cart/">Cart</a></li>
                        </ul>
                    </div>

                    <div class="vft-col">
                        <h4 class="vft-col-title">Contact Us</h4>
                        <ul class="vft-contact-list">
                            <li>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Valence Asta Sports Private Limited<br>
									1st Floor, TreeInn<br>
									Road No. 63 & 63A, Plot 1274<br>
									Jubilee Hills Check Post Rd,<br> 
									Jubilee Hills, Hyderabad<br>
									Telangana 500033</span>
                            </li>
                            <li>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <a href="tel:+919849476365">+91 9849476365</a>
                            </li>
                            <li>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <a href="mailto:ananthvss@gmail.com">ananthvss@gmail.com</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- BOTTOM BAR -->
            <div class="vft-bottom">
                <div class="vft-container vft-bottom-inner">
                    <span class="vft-copy">&copy; <?php echo date('Y'); ?> Valence Asta. All rights reserved.</span>
                    <div class="vft-legal">
                        <a href="/privacy-policy/">Privacy Policy</a>
                        <a href="/terms-and-conditions/">Terms & Conditions</a>
                        <a href="/shipping-and-returns/">Shipping & Returns</a>
                    </div>
                </div>
            </div>
        </footer>

        <style>
            .vft-footer { background: #0a0a0a; color: #888; font-family: -apple-system, BlinkMacSystemFont, "Inter", sans-serif; }
            .vft-container { max-width: 1240px; margin: 0 auto; padding: 0 24px; }
            .vft-top { padding: 64px 0 48px; border-bottom: 1px solid #1e1e1e; }
            .vft-top .vft-container { display: grid; grid-template-columns: 1.6fr 1fr 1fr 1.2fr; gap: 48px; }
            .vft-logo { height: 48px; width: auto; display: block; margin-bottom: 18px; filter: brightness(0) invert(1); }
            .vft-brand-desc { font-size: 13.5px; line-height: 1.7; color: #666; margin: 0 0 22px 0; max-width: 260px; }
            .vft-socials { display: flex; gap: 10px; }
            .vft-social-link { width: 36px; height: 36px; border-radius: 50%; border: 1px solid #2a2a2a; display: flex; align-items: center; justify-content: center; color: #666; text-decoration: none; transition: all 0.2s ease; }
            .vft-social-link:hover { border-color: #c8a96e; color: #c8a96e; }
            .vft-col-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #fff; margin: 0 0 20px 0; }
            .vft-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 11px; }
            .vft-list a { font-size: 14px; color: #666; text-decoration: none; transition: color 0.2s ease; }
            .vft-list a:hover { color: #c8a96e; }
            .vft-contact-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 14px; }
            .vft-contact-list li { display: flex; align-items: flex-start; gap: 10px; font-size: 13.5px; color: #666; }
            .vft-contact-list svg { flex-shrink: 0; margin-top: 2px; color: #c8a96e; }
            .vft-contact-list a { color: #666; text-decoration: none; transition: color 0.2s ease; }
            .vft-contact-list a:hover { color: #c8a96e; }
            .vft-bottom { padding: 20px 0; background: #060606; }
            .vft-bottom-inner { display: flex; justify-content: space-between; align-items: center; }
            .vft-copy { font-size: 12px; color: #3a3a3a; }
            .vft-legal { display: flex; gap: 20px; }
            .vft-legal a { font-size: 12px; color: #888; text-decoration: none; transition: color 0.2s ease; }
            .vft-legal a:hover { color: #ffffff; }
            
            .policy-page { max-width: 800px; margin: 40px auto; line-height: 1.6; font-family: "Inter", sans-serif; color: #333; }
            .policy-page h1 { font-size: 32px; border-bottom: 2px solid #c8a96e; padding-bottom: 10px; margin-bottom: 20px; }
            .policy-page h2 { font-size: 20px; margin-top: 30px; color: #000; }

            @media (max-width: 1024px) { .vft-top .vft-container { grid-template-columns: 1fr 1fr; gap: 40px; } }
            @media (max-width: 600px) { .vft-top .vft-container { grid-template-columns: 1fr; gap: 36px; } .vft-bottom-inner { flex-direction: column; align-items: flex-start; gap: 12px; } }
        </style>

        <?php
        return ob_get_clean();
    }
}
add_shortcode('valence_footer', 'valence_custom_footer_shortcode');


// Inject the Booking Modal globally into the footer of all pages
add_action('wp_footer', function() {
    if ( shortcode_exists('valance_contact_form') ) {
        echo do_shortcode('[valance_contact_form]');
    }
});
