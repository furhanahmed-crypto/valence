<?php
/**
 * Section:   SEO – Custom Bat Hyderabad
 * Shortcode: [vas_custom_bat_content]
 * Used on:   custom-cricket-bat-hyderabad (#556)
 * From:      WPCode snippet #555 "VAS Custom Bat Page Content"
 */

function vas_custom_bat_page_content_func() {
    // Start buffering output
    ob_start();
    ?>
    <div class="vas-custom-landing-content" style="max-width: 900px; margin: 0 auto; padding: 40px 0px; font-family: inherit; line-height: 1.7; color: #333;">
        
        <!-- Hero / Intro Section -->
        <div style="background: #f8f9fa; padding: 30px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid #111;">
            <h1 style="font-size: 28px; margin-top: 0; color: #111;">Custom Cricket Bat Hyderabad</h1>
            <p style="font-size: 16px;">If you've searched for a custom cricket bat in Hyderabad, you already know the problem: most sellers offer a handful of fixed sizes, and "custom" means picking a sticker off a shelf. Valence Asta Sports builds every custom bat from scratch, in our own workshop in Jubilee Hills — not imported, not assembled from someone else's blanks.</p>
        </div>

        <!-- What Custom Means Section -->
        <h2 style="font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 8px; margin-top: 30px;">What "custom" actually means here</h2>
        <p>Every custom bat starts with genuine English willow, sourced as clefts directly from England and hand-selected by our team before they ever reach Hyderabad. From there, you choose the specification that matches how you actually play:</p>
        
        <ul style="list-style-type: disc; padding-left: 20px; margin-bottom: 25px;">
            <li><strong>Grade:</strong> From Grade 5 (Valence Soar) through Player Edition (Valence Sirius), so your budget decides the grain quality, not a generic "custom" markup.</li>
            <li><strong>Handle type:</strong> Round, Oval, or Semi-Oval, in Short or Long.</li>
            <li><strong>Bat profile:</strong> Duck Bill, Semi Duck Bill, or Mid-to-Low, to place the sweet spot where you want it.</li>
            <li><strong>Toe shape:</strong> Round or Square.</li>
            <li><strong>Spine height:</strong> Thin, Medium, or Thick, trading faster pickup for more power.</li>
            <li><strong>Weight:</strong> 2lb 7oz through 3lb+.</li>
            <li><strong>Size:</strong> Size 4, 5, 6, Harrow, or Full Size.</li>
        </ul>
        <p>Add-ons include professional oiling and knocking-in, anti-scuff sheeting, extra grip, and name engraving on the blade — all done in-house before the bat ships.</p>

        <!-- Location & Workshop Section -->
        <h2 style="font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 8px; margin-top: 30px;">Built in Hyderabad, not shipped from a catalogue</h2>
        <p>Our workshop is at TreeInn, Road No. 63 & 63A, Jubilee Hills — walk-ins are welcome if you want to see the willow and talk through your profile in person before you order. If you're ordering online from elsewhere in Hyderabad or further afield, our team will confirm your specification over WhatsApp before we start shaping the blade.</p>

        <!-- Target Audience Section -->
        <h2 style="font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 8px; margin-top: 30px;">Who a custom bat is for</h2>
        <p>A custom bat makes the most difference for two kinds of buyers: players who already know their preferred pickup and profile and want it built exactly to spec, and parents buying for a growing junior player who needs a specific size and weight that off-the-shelf bats don't cover well.</p> 
        <p>If you're not sure what profile or spine height suits your game, message us — we build custom bats every week and can recommend a starting spec based on your grade, batting position, and current bat.</p>

        <!-- Call to Action Box -->
        <div style="background: #111; color: #fff; padding: 25px; border-radius: 8px; text-align: center; margin-top: 40px;">
            <h3 style="margin-top: 0; color: #fff; font-size: 20px;">Ready to Design Your Blade?</h3>
            <p style="margin-bottom: 20px; color: #ccc;">Start building your custom bat right now or talk to us on WhatsApp for expert recommendations.</p>
            <a href="/custom-bat" style="background: #e63946; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block;">Start Building Your Custom Bat →</a>
        </div>

    </div>
    <?php
    // Return the buffered content
    return ob_get_clean();
}
add_shortcode('vas_custom_bat_content', 'vas_custom_bat_page_content_func');
