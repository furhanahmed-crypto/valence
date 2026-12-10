<?php
/**
 * Section:   ABOUT – Our Story
 * Shortcode: [vas_our_story]
 * Used on:   Our Story (#83)
 * From:      WPCode snippet #82 "Our Story Page"
 */

function vas_our_story_shortcode($atts) {

    $atts = shortcode_atts(array(
        'hero_image'    => '',
        'story_image'   => '',
        'craft_image'   => '',
    ), $atts);

    ob_start(); ?>

    <section class="vas-our-story">

        <!-- HERO -->
        <div class="vas-hero" style="background-image:url('<?php echo esc_url($atts['hero_image']); ?>');">
            <div class="vas-overlay">
                <h1>Our Story</h1>
                <p>Hyderabad. Cricket. Brotherhood.</p>
            </div>
        </div>

        <!-- STORY INTRO -->
        <div class="vas-section vas-split">
            <div class="vas-image">
                <img src="<?php echo esc_url($atts['story_image']); ?>" alt="Hyderabad Cricket Roots">
            </div>
            <div class="vas-content">
                <h2>Hyderabad, Cricket, and a Brotherhood of 38 Years</h2>

                <p>
                    Valence Asta Sports (VAS) was not born in a boardroom; it was born on the streets of Hyderabad,
                    nurtured through a friendship that spans nearly four decades.
                </p>

                <p>
                    Our story belongs to two friends—Aditya and Ananth—who grew up in a city that taught them two
                    fundamental things: an undying love for Hyderabad, and a reverence for the game of cricket.
                    Over 38 years, this bond was cemented.
                </p>

                <p>
                    From studying side-by-side to traveling the world together, we discovered that while our paths
                    might vary, our values remained identical.
                </p>
            </div>
        </div>

        <!-- GLOBAL INSPIRATION -->
        <div class="vas-section vas-center">
            <h2>Learning From the World</h2>

            <p>
                During our international travels, we witnessed something profound.
                We saw how the world’s greatest cricketing nations nurture their talent
                not just through coaching, but through the precise art of custom bat making.
            </p>

            <p>
                We realised that to produce great players for our nation, we needed to bring
                that level of craftsmanship home.
            </p>
        </div>

        <!-- CRAFT & VALUES -->
        <div class="vas-section vas-split">
            <div class="vas-content">
                <h2>The Soul of Valence Asta Sports</h2>

                <p>
                    VAS is the realization of that dream. It is a milestone in our journey,
                    an amalgamation of our distinct personalities glued together by passion.
                </p>

                <p>
                    <strong>Aditya</strong> represents the pursuit of the perfect willow —
                    standing for great bats and uncompromising quality.
                </p>

                <p>
                    <strong>Ananth</strong> represents the heart of the game —
                    standing for the community and the belief that business is about people first.
                </p>
            </div>

            <div class="vas-image">
                <img src="<?php echo esc_url($atts['craft_image']); ?>" alt="Bat Craftsmanship">
            </div>
        </div>

        <!-- CLOSING STATEMENT -->
        <div class="vas-values">
            <p>Valence Asta Sports is not just a business.</p>
            <p>It is a representation of what we stand for.</p>
            <p>We are here to bring world-class custom manufacturing to Hyderabad,</p>
            <p>serving the community that raised us.</p>

            <div class="vas-tagline">
                <span>Community First.</span>
                <span>Great Products.</span>
                <span>Built in Hyderabad.</span>
            </div>
        </div>

    </section>

    <?php
    return ob_get_clean();
}

add_shortcode('vas_our_story', 'vas_our_story_shortcode');
