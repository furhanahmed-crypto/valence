<?php
/**
 * Section:   SEO – Bat Repair Hyderabad
 * Shortcode: [vas_repair_page_content]
 * Used on:   cricket-bat-repair-hyderabad (#576)
 * From:      WPCode snippet #577 "VAS Cricket Bat Repair Hyderabad Page Content"
 */

function vas_repair_page_content_func() {
    // Start buffering output
    ob_start();
    ?>
    <div class="vas-custom-landing-content" style="max-width: 900px; margin: 0 auto; padding: 40px 0px; font-family: inherit; line-height: 1.7; color: #333;">
        
        <!-- Hero / Intro Section -->
        <div style="background: #f8f9fa; padding: 30px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid #111;">
            <h1 style="font-size: 28px; margin-top: 0; color: #111;">Cricket Bat Repair & Weight Tuning Hyderabad</h1>
            <p style="font-size: 16px;">A good bat is expensive enough that it's worth repairing rather than replacing — and most of what goes wrong with a cricket bat is fixable in the right hands. Our Jubilee Hills workshop offers three core services, done by the same craftsmen who build our bats from scratch[cite: 3].</p>
        </div>

        <!-- Service 1: Handle Replacement -->
        <h2 style="font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 8px; margin-top: 30px;">Handle replacement</h2>
        <p>A loose or dead-feeling handle is one of the most common reasons a good blade starts to feel like a bad bat. We install multi-piece cane handles, bound with premium thread, to restore the bat's original flex and comfortable feel — a proper handle replacement can make an older bat feel new again[cite: 3].</p>

        <!-- Service 2: Weight & Pickup Balancing -->
        <h2 style="font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 8px; margin-top: 30px;">Weight & pickup balancing</h2>
        <p>A heavy bat doesn't have to feel heavy. Our craftsmen shave and contour the blade to reduce physical weight while preserving the sweet spot and pickup — useful for players whose bat has picked up moisture weight over a season, or juniors who've outgrown their original pickup preference but not the bat itself[cite: 3].</p>

        <!-- Service 3: Repairs & Refurbishment -->
        <h2 style="font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 8px; margin-top: 30px;">Repairs & refurbishment</h2>
        <p>From surface cracks and toe splits to oiling, sanding and applying professional-grade anti-scuff sheeting, we bring tired blades back to a usable, protected finish — extending the life of a bat well past its first signs of wear[cite: 3].</p>

        <!-- Location & Workshop Section -->
        <h2 style="font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 8px; margin-top: 30px;">Cricket bat repair near me — Jubilee Hills</h2>
        <p>We're based at TreeInn, Road No. 63 & 63A, Jubilee Hills Check Post Rd, Hyderabad[cite: 3]. Drop your bat in for an assessment, or message us on WhatsApp with photos of the damage and we'll tell you honestly whether it's repairable and roughly what it'll cost before you bring it in[cite: 3].</p>
        <p>If a bat is genuinely beyond saving, we'll say so and can talk you through a replacement or custom rebuild instead[cite: 3].</p>

        <!-- Call to Action Box -->
        <div style="background: #111; color: #fff; padding: 25px; border-radius: 8px; text-align: center; margin-top: 40px;">
            <h3 style="margin-top: 0; color: #fff; font-size: 20px;">Need Your Bat Serviced?</h3>
            <p style="margin-bottom: 20px; color: #ccc;">Bring it into our Jubilee Hills workshop or check out our full range of manufacturing services.</p>
            <a href="/services" style="background: #e63946; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; margin-right: 10px;">View All Services →</a>
            <a href="/custom-bat" style="background: #333; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; border: 1px solid #555;">Custom Rebuild Builder →</a>
        </div>

    </div>
    <?php
    // Return the buffered content
    return ob_get_clean();
}
add_shortcode('vas_repair_page_content', 'vas_repair_page_content_func');
