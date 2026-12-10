<?php
/**
 * Section:   GUIDE – Beginners Bat Guide
 * Shortcode: [valance_bat_guide]
 * Used on:   Beginners Bat Guide (#455)
 * From:      WPCode snippet #454 "Beginners Bat Guide Shortcode"
 */


/**
 * VALANCE Beginners Bat Selection Guide - STATIC EDITORIAL
 * Shortcode: [valance_bat_guide]
 *
 * Features:
 * - Clean responsive editorial layout matching the brand theme
 * - Uses exactly the content provided by the client with zero alterations
 * - Fully responsive grids for weights, pickups, sizes, and grades
 * - Call-to-Action button linked directly to the WooCommerce store
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── SHORTCODE DEFINITION ─────────────────────────────────────────────────────
function vbg_render_shortcode() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return '<p style="padding:40px;text-align:center;color:#999;">WooCommerce is required.</p>';
    }
    ob_start(); ?>

<div class="vbg-g-wrap">

    <!-- HERO SECTION -->
    <div class="vbg-g-hero">
        <p class="vbg-g-hero__tagline">Expert Selection Guide</p>
        <h1 class="vbg-g-hero__title">The Ultimate Guide to<br>Choosing the Right Cricket Bat</h1>
        <p class="vbg-g-hero__desc">Choosing a cricket bat shouldn't be complicated. Whether you're buying your first bat or upgrading to a match-day willow, the right bat can improve your confidence, timing and overall performance at the crease.</p>
        
        <div class="vbg-g-quote">
            <div class="vbg-g-quote__title">The most important thing to remember?</div>
            <p class="vbg-g-quote__text">The best cricket bat isn't necessarily the most expensive one — it's the one that feels right in your hands.</p>
        </div>
    </div>

    <!-- MAIN EDITORIAL CONTENT -->
    <div class="vbg-g-body">

        <!-- ROW 1: S1 & S2 -->
        <div class="vbg-g-row">
            <!-- 1. Focus on Feel -->
            <div class="vbg-g-card">
                <div class="vbg-g-card__num">01</div>
                <h2 class="vbg-g-card__title">Focus on Feel, Not Just Specifications</h2>
                <p class="vbg-g-card__text">Many players get caught up comparing weights, grains and grades. While these factors matter, nothing is more important than how a bat feels when you pick it up.</p>
                
                <div class="vbg-g-subbox">
                    <span class="vbg-g-subbox__title">A quality bat should feel:</span>
                    <ul class="vbg-g-checklist">
                        <li><span class="vbg-g-checklist__icon">✓</span> Balanced and comfortable</li>
                        <li><span class="vbg-g-checklist__icon">✓</span> Easy to swing naturally</li>
                        <li><span class="vbg-g-checklist__icon">✓</span> Responsive when playing shots</li>
                        <li><span class="vbg-g-checklist__icon">✓</span> Confidence-inspiring at the crease</li>
                    </ul>
                </div>
                <p class="vbg-g-card__footer-text">If a bat feels right from the moment you hold it, you're usually on the right track.</p>
            </div>

            <!-- 2. Weight & Pickup -->
            <div class="vbg-g-card">
                <div class="vbg-g-card__num">02</div>
                <h2 class="vbg-g-card__title">Understanding Bat Weight & Pickup</h2>
                <p class="vbg-g-card__text">One of the biggest misconceptions in cricket is that a heavier bat automatically means more power. In reality, two bats with the same weight can feel completely different.</p>
                <p class="vbg-g-card__text"><strong>Pickup</strong> refers to how heavy or light a bat feels during your swing.</p>
                
                <ul class="vbg-g-bullet-list">
                    <li><strong>Light pickup</strong> = faster bat speed and greater control</li>
                    <li><strong>Mid pickup</strong> = ideal balance of power and manoeuvrability</li>
                    <li><strong>Heavy pickup</strong> = more hitting power but requires greater strength</li>
                </ul>
                
                <div class="vbg-g-recbox">
                    <strong>Our recommendation:</strong> Always choose a bat based on pickup rather than the number printed on the label.
                </div>
            </div>
        </div>

        <!-- ROW 2: S3 & S5 -->
        <div class="vbg-g-row">
            <!-- 3. Choosing the Correct Bat Size -->
            <div class="vbg-g-card">
                <div class="vbg-g-card__num">03</div>
                <h2 class="vbg-g-card__title">Choosing the Correct Bat Size</h2>
                <p class="vbg-g-card__text">For most adult cricketers:</p>
                
                <div class="vbg-g-size-block">
                    <h3 class="vbg-g-size-block__name">Short Handle (SH)</h3>
                    <p class="vbg-g-size-block__desc">The most popular and versatile option, suitable for the vast majority of players.</p>
                </div>
                
                <div class="vbg-g-size-block">
                    <h3 class="vbg-g-size-block__name">Long Blade (LB)</h3>
                    <p class="vbg-g-size-block__desc">Designed for taller players who prefer additional reach and a longer blade profile.</p>
                </div>
                
                <p class="vbg-g-card__footer-text" style="margin-top: 20px;">If you're unsure, a Short Handle bat is usually the safest choice.</p>
            </div>

            <!-- 5. Cricket Bat Grades Explained -->
            <div class="vbg-g-card vbg-g-card--grades">
                <div class="vbg-g-card__num">05</div>
                <h2 class="vbg-g-card__title">Cricket Bat Grades Explained</h2>
                <p class="vbg-g-card__text">Bat grades mainly refer to the appearance and quality of the willow. A beautiful bat doesn't always perform better than one with a few visual imperfections.</p>
                
                <div class="vbg-g-priority-callout">
                    <p>Performance should always come before appearance.</p>
                </div>
            </div>
        </div>

        <!-- ROW 3: S4 English Willow (Full Width Highlight Block) -->
        <div class="vbg-g-featured">
            <div class="vbg-g-featured__header">
                <div class="vbg-g-featured__num">04</div>
                <h2 class="vbg-g-featured__title">Why Choose English Willow?</h2>
                <p class="vbg-g-featured__desc">English Willow is the preferred choice for most cricketers, from beginners to professionals, because it offers the ideal combination of performance, feel and responsiveness.</p>
            </div>

            <div class="vbg-g-featured__grid">
                <!-- S4 Left Column -->
                <div class="vbg-g-featured__col">
                    <h3 class="vbg-g-featured__section-title">Key Benefits of English Willow:</h3>
                    
                    <ul class="vbg-g-benefits-list">
                        <li>
                            <span class="vbg-g-benefits-list__icon">🏏</span>
                            <div>
                                <h4>Superior Performance</h4>
                                <p>English Willow is softer and more fibrous than other types of willow, allowing the bat to generate excellent power and ball rebound.</p>
                            </div>
                        </li>
                        <li>
                            <span class="vbg-g-benefits-list__icon">🏏</span>
                            <div>
                                <h4>Lighter Pick-Up</h4>
                                <p>Despite having substantial profiles, English Willow bats often feel lighter in the hands, helping players play shots more comfortably and react quicker.</p>
                            </div>
                        </li>
                        <li>
                            <span class="vbg-g-benefits-list__icon">🏏</span>
                            <div>
                                <h4>Better Stroke Play</h4>
                                <p>The natural grain structure provides a larger sweet spot and improved ping, making timing and shot-making easier.</p>
                            </div>
                        </li>
                        <li>
                            <span class="vbg-g-benefits-list__icon">🏏</span>
                            <div>
                                <h4>Used by Professionals</h4>
                                <p>Most international cricketers use English Willow bats because of their high performance and consistency at the highest level.</p>
                            </div>
                        </li>
                        <li>
                            <span class="vbg-g-benefits-list__icon">🏏</span>
                            <div>
                                <h4>Wide Range of Grades</h4>
                                <p>Available in multiple grades, English Willow offers options for every budget—from entry-level players to elite professionals.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- S4 Right Column -->
                <div class="vbg-g-featured__col">
                    <div class="vbg-g-suitability-card">
                        <h3 class="vbg-g-suitability-card__title">Is English Willow Right for You?</h3>
                        <p class="vbg-g-suitability-card__text">Choose an English Willow bat if you:</p>
                        
                        <ul class="vbg-g-suitability-card__list">
                            <li><span>•</span> Play regularly with a leather cricket ball.</li>
                            <li><span>•</span> Want better performance and feel.</li>
                            <li><span>•</span> Are looking to improve your stroke play.</li>
                            <li><span>•</span> Value a bat that can be prepared and maintained for long-term use.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 4: S6 Expert Advice -->
        <div class="vbg-g-advice">
            <div class="vbg-g-advice__header">
                <div class="vbg-g-card__num" style="position: static; margin-bottom: 10px;">06</div>
                <h2 class="vbg-g-card__title" style="text-align: center;">Our Expert Advice</h2>
                <p class="vbg-g-card__text" style="text-align: center; max-width: 700px; margin: 0 auto;">After helping hundreds of cricketers choose the right bat, we consistently give the same advice:</p>
            </div>

            <div class="vbg-g-advice__grid">
                <div class="vbg-g-advice__item">
                    <span class="vbg-g-advice__check">✔</span>
                    <span class="vbg-g-advice__text">Choose the bat that feels natural in your hands</span>
                </div>
                <div class="vbg-g-advice__item">
                    <span class="vbg-g-advice__check">✔</span>
                    <span class="vbg-g-advice__text">Don't automatically buy the heaviest bat available</span>
                </div>
                <div class="vbg-g-advice__item">
                    <span class="vbg-g-advice__check">✔</span>
                    <span class="vbg-g-advice__text">Prioritise balance and pickup over appearance</span>
                </div>
                <div class="vbg-g-advice__item">
                    <span class="vbg-g-advice__check">✔</span>
                    <span class="vbg-g-advice__text">Buy a bat that suits your current level of cricket</span>
                </div>
            </div>

            <p class="vbg-g-advice__footer-p">The right cricket bat should feel like an extension of your game, allowing you to play with confidence from the very first innings.</p>
        </div>

        <!-- ROW 5: Shop CTA Footer -->
        <div class="vbg-g-cta">
            <h2 class="vbg-g-cta__title">Find Your Perfect Bat</h2>
            <p class="vbg-g-cta__desc">Explore our full collection of cricket bats and discover the bat that's right for your game.</p>
            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="vbg-g-cta__button">👉 Shop Cricket Bats</a>
        </div>

    </div>
</div>

    <?php
    return ob_get_clean();
}
add_shortcode( 'valance_bat_guide', 'vbg_render_shortcode' );


// ── STYLES ───────────────────────────────────────────────────────────────────
add_action( 'wp_enqueue_scripts', function() {
    if ( is_admin() ) return;

    $css = '
.vbg-g-wrap {
    width: 100%;
    font-family: "Montserrat", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #333;
    background: #fff;
    max-width: 1200px;
    margin: 20px auto;
    padding: 0 20px;
    box-sizing: border-box;
}

/* HERO SECTION */
.vbg-g-hero {
    background: #111;
    color: #fff;
    padding: clamp(40px, 8vw, 80px) clamp(20px, 5vw, 60px);
    border-left: 5px solid #d4af37;
    border-radius: 8px;
    margin-bottom: 50px;
    box-sizing: border-box;
}
.vbg-g-hero__tagline {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: #d4af37;
    margin: 0 0 15px;
}
.vbg-g-hero__title {
    font-size: clamp(26px, 4.5vw, 48px);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.01em;
    text-transform: uppercase;
    margin: 0 0 20px;
}
.vbg-g-hero__title span {
    -webkit-text-stroke: 1px #fff;
    color: transparent;
}
.vbg-g-hero__desc {
    font-size: clamp(14px, 1.5vw, 17px);
    color: #ccc;
    max-width: 800px;
    margin: 0 0 35px;
    line-height: 1.6;
}
.vbg-g-quote {
    background: rgba(255, 255, 255, 0.05);
    border-left: 3px solid #d4af37;
    padding: 20px;
    border-radius: 4px;
}
.vbg-g-quote__title {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #d4af37;
    margin-bottom: 8px;
}
.vbg-g-quote__text {
    font-size: 15px;
    font-style: italic;
    color: #fff;
    margin: 0;
    line-height: 1.5;
}

/* CARDS ROW GRID */
.vbg-g-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    margin-bottom: 40px;
}
@media (max-width: 768px) {
    .vbg-g-row {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}

/* GENERAL CARD LAYOUT */
.vbg-g-card {
    position: relative;
    background: #fafafa;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 35px 30px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
}
.vbg-g-card__num {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 36px;
    font-weight: 900;
    color: rgba(0,0,0,0.05);
    line-height: 1;
    user-select: none;
}
.vbg-g-card__title {
    font-size: clamp(18px, 2vw, 22px);
    font-weight: 800;
    text-transform: uppercase;
    color: #111;
    margin: 0 0 15px 0;
    letter-spacing: -0.01em;
    padding-right: 40px;
}
.vbg-g-card__text {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
    margin: 0 0 15px 0;
}

/* CHECKLIST & OPTION BOXES */
.vbg-g-subbox {
    background: #fff;
    border: 1px solid #eef;
    border-radius: 8px;
    padding: 20px;
    margin: 15px 0;
}
.vbg-g-subbox__title {
    display: block;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #111;
    margin-bottom: 12px;
}
.vbg-g-checklist {
    list-style: none;
    padding: 0;
    margin: 0;
}
.vbg-g-checklist li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 600;
    color: #444;
    margin-bottom: 10px;
}
.vbg-g-checklist li:last-child {
    margin-bottom: 0;
}
.vbg-g-checklist__icon {
    color: #d4af37;
    font-weight: bold;
}
.vbg-g-card__footer-text {
    font-size: 13.5px;
    font-style: italic;
    font-weight: 500;
    color: #666;
    margin-top: auto;
}

/* BULLET LIST */
.vbg-g-bullet-list {
    list-style: none;
    padding: 0;
    margin: 15px 0;
}
.vbg-g-bullet-list li {
    position: relative;
    padding-left: 15px;
    font-size: 13.5px;
    line-height: 1.6;
    color: #555;
    margin-bottom: 8px;
}
.vbg-g-bullet-list li::before {
    content: "•";
    position: absolute;
    left: 0;
    color: #d4af37;
    font-weight: bold;
}

/* RECOMMENDATION BOX */
.vbg-g-recbox {
    background: #fffdf6;
    border-left: 3px solid #d4af37;
    padding: 15px 20px;
    border-radius: 4px;
    font-size: 13px;
    line-height: 1.6;
    color: #555;
    margin-top: auto;
}

/* SIZE CONFIGURATION BLOCKS */
.vbg-g-size-block {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 8px;
    padding: 15px 20px;
    margin-bottom: 12px;
}
.vbg-g-size-block:last-of-type {
    margin-bottom: 0;
}
.vbg-g-size-block__name {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    color: #111;
    margin: 0 0 6px 0;
}
.vbg-g-size-block__desc {
    font-size: 12.5px;
    color: #666;
    line-height: 1.5;
    margin: 0;
}

/* GRADES EXPLAINED CALLOUT */
.vbg-g-card--grades {
    background: #fffdf5;
    border-color: #f7ebc6;
}
.vbg-g-priority-callout {
    background: #111;
    color: #fff;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    margin-top: auto;
}
.vbg-g-priority-callout p {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #d4af37;
    margin: 0;
}

/* S4 ENGLISH WILLOW HIGHLIGHT BLOCK */
.vbg-g-featured {
    background: #111;
    color: #fff;
    border-radius: 12px;
    padding: 40px clamp(20px, 5vw, 60px);
    margin-bottom: 40px;
    box-sizing: border-box;
}
.vbg-g-featured__header {
    position: relative;
    border-bottom: 1px solid #222;
    padding-bottom: 30px;
    margin-bottom: 40px;
}
.vbg-g-featured__num {
    position: absolute;
    top: 0;
    right: 0;
    font-size: 48px;
    font-weight: 900;
    color: rgba(255,255,255,0.05);
    line-height: 1;
}
.vbg-g-featured__title {
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 800;
    text-transform: uppercase;
    color: #d4af37;
    margin: 0 0 10px 0;
}
.vbg-g-featured__desc {
    font-size: 15px;
    color: #ccc;
    line-height: 1.6;
    max-width: 900px;
    margin: 0;
}
.vbg-g-featured__grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 50px;
    align-items: start;
}
@media (max-width: 900px) {
    .vbg-g-featured__grid {
        grid-template-columns: 1fr;
        gap: 35px;
    }
}
.vbg-g-featured__section-title {
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #fff;
    margin: 0 0 25px 0;
    border-bottom: 2px solid #222;
    padding-bottom: 8px;
}

/* S4 LIST & BENEFITS */
.vbg-g-benefits-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.vbg-g-benefits-list li {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 25px;
}
.vbg-g-benefits-list li:last-child {
    margin-bottom: 0;
}
.vbg-g-benefits-list__icon {
    font-size: 20px;
    line-height: 1;
    margin-top: 2px;
}
.vbg-g-benefits-list h4 {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    color: #d4af37;
    margin: 0 0 4px 0;
}
.vbg-g-benefits-list p {
    font-size: 13px;
    color: #aaa;
    line-height: 1.6;
    margin: 0;
}

/* S4 SUITABILITY BOX */
.vbg-g-suitability-card {
    background: rgba(255,255,255,0.03);
    border: 1px solid #222;
    border-radius: 8px;
    padding: 30px;
}
.vbg-g-suitability-card__title {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #d4af37;
    margin: 0 0 15px 0;
}
.vbg-g-suitability-card__text {
    font-size: 13px;
    color: #ccc;
    margin: 0 0 12px 0;
}
.vbg-g-suitability-card__list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.vbg-g-suitability-card__list li {
    display: flex;
    gap: 10px;
    font-size: 13px;
    line-height: 1.6;
    color: #bbb;
    margin-bottom: 10px;
}
.vbg-g-suitability-card__list li:last-child {
    margin-bottom: 0;
}
.vbg-g-suitability-card__list li span {
    color: #d4af37;
    font-weight: bold;
}

/* S6 EXPERT ADVICE BOARD */
.vbg-g-advice {
    background: #fafafa;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 40px;
    margin-bottom: 45px;
    box-sizing: border-box;
}
.vbg-g-advice__header {
    text-align: center;
    margin-bottom: 30px;
}
.vbg-g-advice__grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 900px;
    margin: 0 auto 30px;
}
@media (max-width: 768px) {
    .vbg-g-advice__grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
}
.vbg-g-advice__item {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 8px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
}
.vbg-g-advice__check {
    color: #d4af37;
    font-size: 16px;
    font-weight: bold;
    flex-shrink: 0;
}
.vbg-g-advice__text {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    color: #111;
    letter-spacing: 0.02em;
    line-height: 1.4;
}
.vbg-g-advice__footer-p {
    font-size: 14px;
    font-weight: 500;
    font-style: italic;
    color: #666;
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

/* FINAL BANNER CALL TO ACTION */
.vbg-g-cta {
    background: #111;
    color: #fff;
    border-radius: 12px;
    padding: 50px 30px;
    text-align: center;
    margin-bottom: 20px;
}
.vbg-g-cta__title {
    font-size: clamp(22px, 3.5vw, 32px);
    font-weight: 800;
    text-transform: uppercase;
    color: #d4af37;
    margin: 0 0 10px 0;
    letter-spacing: -0.01em;
}
.vbg-g-cta__desc {
    font-size: 15px;
    color: #ccc;
    max-width: 600px;
    margin: 0 auto 30px;
    line-height: 1.6;
}
.vbg-g-cta__button {
    display: inline-block;
    padding: 16px 45px;
    background: #d4af37;
    color: #111;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 4px;
    transition: background 0.3s, transform 0.2s;
}
.vbg-g-cta__button:hover {
    background: #fff;
    color: #111;
    transform: translateY(-2px);
}
';

    wp_register_style( 'vbg', false );
    wp_enqueue_style( 'vbg' );
    wp_add_inline_style( 'vbg', $css );
} );
