<?php
/**
 * Section:   SHOP – Custom Bat Builder
 * Shortcode: [valance_custom_bat]
 * Used on:   Custom Bat Builder (#57)
 * From:      WPCode snippet #56 "Custom Bat Page"
 */

/**
 * VALANCE Custom Bat Builder - UPDATED
 * Shortcode: [valance_custom_bat]
 *
 * CHANGES FROM ORIGINAL:
 * 1. VCB_MAIL_TO → itz.me.farhan6710@gmail.com
 * 2. Email sending removed — handled by WooCommerce + Razorpay plugin natively
 * 3. Button text changed to "PAY NOW" (no cart emoji)
 * 4. validate() fixed — removed vcb-grip (doesn't exist), added vcb-handle (the select that does)
 * 5. handle_size field added throughout (AJAX, order meta, email)
 * 6. Step 11 heading updated to "REDIRECTING TO PAYMENT"
 * 7. total() in JS cleaned up (removed skip of step 9 that was causing engraving price to be missed)
 *
 * BEFORE ACTIVATING:
 * 1. Go to WooCommerce → Products → Add New
 * 2. Title: "Custom Cricket Bat", Price: 1, Simple / Virtual / In Stock → Publish
 *    (The snippet finds this product automatically — no ID needed in the code)
 * 3. DEACTIVATE any previous custom bat snippet before activating this one.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── CONFIG ───────────────────────────────────────────────────────────────────
if ( ! defined( 'VCB_MAIL_TO' ) ) define( 'VCB_MAIL_TO', 'itz.me.farhan6710@gmail.com' );

/**
 * Auto-resolve the cart product ID.
 * Priority order:
 *   1. A product whose title contains "Custom Cricket Bat" (case-insensitive)
 *   2. A product whose title contains "Custom Bat"
 *   3. The lowest-priced published product (the ₹1 placeholder)
 * Returns 0 if WooCommerce is not active or no products exist.
 */
function vcb_get_product_id() {
    static $cached_id = null;
    if ( $cached_id !== null ) return $cached_id;

    if ( ! class_exists( 'WooCommerce' ) ) { $cached_id = 0; return 0; }

    // Try by title keywords first
    foreach ( array( 'Custom Cricket Bat', 'Custom Bat' ) as $keyword ) {
        $found = get_posts( array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            's'              => $keyword,
            'fields'         => 'ids',
        ) );
        if ( ! empty( $found ) ) {
            $cached_id = (int) $found[0];
            return $cached_id;
        }
    }

    // Fall back to the cheapest product (the ₹1 placeholder)
    $found = get_posts( array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'meta_key'       => '_price',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
        'fields'         => 'ids',
    ) );

    $cached_id = ! empty( $found ) ? (int) $found[0] : 0;
    return $cached_id;
}

// ── MODEL DATA (DYNAMIC FROM WOOCOMMERCE) ────────────────────────────────────
function vcb_models() {
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_key'       => '_price',
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
    );
    $query  = new WP_Query( $args );
    $models = array();
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            global $product;
            $models[] = array(
                'id'    => $product->get_id(),
                'name'  => get_the_title(),
                'price' => (float) $product->get_price(),
                'desc'  => get_the_excerpt() ? get_the_excerpt() : 'Handcrafted premium willow.',
                'grade' => 'Premium English Willow',
                'img'   => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
            );
        }
        wp_reset_postdata();
    }
    return $models;
}

// ── SHORTCODE ─────────────────────────────────────────────────────────────────
function vcb_render_shortcode() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return '<p style="padding:40px;text-align:center;color:#999;">WooCommerce is required.</p>';
    }
    ob_start(); ?>

<div class="vcb-wrap" id="vcb-wrap">

    <!-- HERO -->
    <div class="vcb-hero">
        <p class="vcb-hero__eye">Handcrafted for Champions</p>
        <h1 class="vcb-hero__h1">Build Your Custom <br><span>English Willow Cricket Bat</span></h1>
        <p class="vcb-hero__sub">Every bat is made to order — your weight, your profile, your identity.</p>
        <button class="vcb-cta" onclick="vcbScrollTo(document.getElementById('vcb-builder'))">START BUILDING →</button>
    </div>

    <!-- STICKY TICKER -->
    <div class="vcb-ticker" id="vcb-ticker">
        <div class="vcb-ticker__row">
            <div>
                <div class="vcb-ticker__tag">YOUR BUILD</div>
                <div class="vcb-ticker__model" id="vcb-t-model">Select a model to begin</div>
            </div>
            <div style="text-align:right">
                <div class="vcb-ticker__tag">TOTAL</div>
                <div class="vcb-ticker__price" id="vcb-t-price">₹0</div>
            </div>
        </div>
        <div class="vcb-ticker__bar"><div class="vcb-ticker__fill" id="vcb-t-fill"></div></div>
        <div class="vcb-ticker__steps" id="vcb-t-steps"></div>
    </div>

    <!-- BUILDER -->
    <div class="vcb-builder" id="vcb-builder">

        <!-- STEP 1 · Model -->
        <div class="vcb-step vcb-active" data-step="1">
            <div class="vcb-hdr">
                <span class="vcb-num">01 / 10</span>
                <h2 class="vcb-title">Choose Your Model</h2>
                <p class="vcb-desc">Select the bat model you'd like to base your custom build on.</p>
            </div>
            <div class="vcb-models">
                <?php foreach ( vcb_models() as $m ) : ?>
                <div class="vcb-mc"
                     data-val="<?php echo esc_attr( $m['id'] ); ?>"
                     data-lbl="<?php echo esc_attr( $m['name'] ); ?>"
                     data-price="<?php echo $m['price']; ?>"
                     onclick="vcbModel(this)">
                    <div class="vcb-mc__img"><img src="<?php echo esc_url( $m['img'] ); ?>" alt="<?php echo esc_attr( $m['name'] ); ?>" loading="lazy"></div>
                    <div class="vcb-mc__body">
                        <p class="vcb-mc__grade"><?php echo esc_html( $m['grade'] ); ?></p>
                        <h3 class="vcb-mc__name"><?php echo esc_html( $m['name'] ); ?></h3>
                        <p class="vcb-mc__desc"><?php echo esc_html( $m['desc'] ); ?></p>
                        <p class="vcb-mc__price">₹<?php echo number_format( $m['price'] ); ?></p>
                    </div>
                    <span class="vcb-chk">✓</span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-next" id="vcb-n1" onclick="vcbNext(1)" disabled>NEXT: HANDLE TYPE →</button>
            </div>
        </div>

        <!-- STEP 2 · Handle -->
        <div class="vcb-step" data-step="2">
            <div class="vcb-hdr">
                <span class="vcb-num">02 / 10</span>
                <h2 class="vcb-title">Handle Type</h2>
                <p class="vcb-desc">Choose how the handle feels in your hands.</p>
            </div>
            <div class="vcb-opts vcb-opts--3">
                <?php
                $handles = array(
                    array( 'v' => 'round',     'l' => 'Round',     'd' => 'Traditional feel. Most widely used by professional players.',    'i' => '⬤', 'p' => 0 ),
                    array( 'v' => 'oval',      'l' => 'Oval',      'd' => 'Improved grip orientation. Great for top-hand dominance.',       'i' => '⬭', 'p' => 0 ),
                    array( 'v' => 'semi-oval', 'l' => 'Semi-Oval', 'd' => 'Blend of round and oval. Versatile for all batting styles.',     'i' => '◐', 'p' => 0 ),
                );
                foreach ( $handles as $h ) : ?>
                <div class="vcb-oc" data-val="<?php echo $h['v']; ?>" data-lbl="<?php echo $h['l']; ?>" data-price="<?php echo $h['p']; ?>" onclick="vcbPick(this,2)">
                    <div class="vcb-oc__icon"><?php echo $h['i']; ?></div>
                    <h3 class="vcb-oc__lbl"><?php echo $h['l']; ?></h3>
                    <p class="vcb-oc__desc"><?php echo $h['d']; ?></p>
                    <span class="vcb-chk">✓</span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-back" onclick="vcbBack(2)">← BACK</button>
                <button class="vcb-btn-next" id="vcb-n2" onclick="vcbNext(2)" disabled>NEXT: BAT PROFILE →</button>
            </div>
        </div>

        <!-- STEP 3 · Profile -->
        <div class="vcb-step" data-step="3">
            <div class="vcb-hdr">
                <span class="vcb-num">03 / 10</span>
                <h2 class="vcb-title">Bat Profile</h2>
                <p class="vcb-desc">The profile determines how weight is distributed across the blade and where the "sweet spot" sits.</p>
            </div>
            <div class="vcb-opts vcb-opts--3">
                <?php
                $profiles = array(
                    array( 'v' => 'duck-bill',      'l' => 'Duck Bill',      'd' => 'Features a high spine that tapers sharply toward the toe. This removes weight from the bottom for an exceptionally light pick-up while keeping a massive middle.', 'i' => '▅▅▂', 'p' => 0 ),
                    array( 'v' => 'semi-duck-bill', 'l' => 'Semi Duck Bill', 'd' => 'A versatile hybrid taper. It offers a slightly more traditional look than a full duck-bill, providing a balance between a powerful hitting zone and a comfortable pick-up.', 'i' => '▅▅▃', 'p' => 0 ),
                    array( 'v' => 'mid-to-low',     'l' => 'Mid to Low',     'd' => 'The sweet spot is positioned lower down the blade. This creates maximum power for front-foot shots and is ideal for playing on slower, lower-bouncing wickets.', 'i' => '▃▅▅', 'p' => 0 ),
                );
                foreach ( $profiles as $p ) : ?>
                <div class="vcb-oc" data-val="<?php echo $p['v']; ?>" data-lbl="<?php echo $p['l']; ?>" data-price="<?php echo $p['p']; ?>" onclick="vcbPick(this,3)">
                    <div class="vcb-oc__icon vcb-icon-profile"><?php echo $p['i']; ?></div>
                    <h3 class="vcb-oc__lbl"><?php echo $p['l']; ?></h3>
                    <p class="vcb-oc__desc"><?php echo $p['d']; ?></p>
                    <span class="vcb-chk">✓</span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-back" onclick="vcbBack(3)">← BACK</button>
                <button class="vcb-btn-next" id="vcb-n3" onclick="vcbNext(3)" disabled>NEXT: TOE SHAPE →</button>
            </div>
        </div>

        <!-- STEP 4 · Toe -->
        <div class="vcb-step" data-step="4">
            <div class="vcb-hdr">
                <span class="vcb-num">04 / 10</span>
                <h2 class="vcb-title">Toe Shape</h2>
                <p class="vcb-desc">The toe shape affects look, weight distribution, and durability.</p>
            </div>
            <div class="vcb-opts vcb-opts--2">
                <?php
                $toes = array(
                    array( 'v' => 'round-toe',  'l' => 'Round Toe',  'd' => 'Traditional rounded toe. Classic look with even weight balance.', 'i' => '⌒', 'p' => 0 ),
                    array( 'v' => 'square-toe', 'l' => 'Square Toe', 'd' => 'Modern squared toe. More wood at the bottom for extra power.',    'i' => '▬', 'p' => 0 ),
                );
                foreach ( $toes as $t ) : ?>
                <div class="vcb-oc" data-val="<?php echo $t['v']; ?>" data-lbl="<?php echo $t['l']; ?>" data-price="<?php echo $t['p']; ?>" onclick="vcbPick(this,4)">
                    <div class="vcb-oc__icon"><?php echo $t['i']; ?></div>
                    <h3 class="vcb-oc__lbl"><?php echo $t['l']; ?></h3>
                    <p class="vcb-oc__desc"><?php echo $t['d']; ?></p>
                    <span class="vcb-chk">✓</span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-back" onclick="vcbBack(4)">← BACK</button>
                <button class="vcb-btn-next" id="vcb-n4" onclick="vcbNext(4)" disabled>NEXT: SPINE →</button>
            </div>
        </div>

        <!-- STEP 5 · Spine -->
        <div class="vcb-step" data-step="5">
            <div class="vcb-hdr">
                <span class="vcb-num">05 / 10</span>
                <h2 class="vcb-title">Spine Profile</h2>
                <p class="vcb-desc">The spine height impacts pick-up feel and depth of the sweet spot.</p>
            </div>
            <div class="vcb-opts vcb-opts--3">
                <?php
                $spines = array(
                    array( 'v' => 'thin',   'l' => 'Thin Spine',   'd' => 'Lighter pick-up. Better for bat speed and timing-focused players.', 'i' => '─', 'p' => 0 ),
                    array( 'v' => 'medium', 'l' => 'Medium Spine', 'd' => 'Best all-round spine. Popular with most professional batters.',     'i' => '═', 'p' => 0 ),
                    array( 'v' => 'thick',  'l' => 'Thick Spine',  'd' => 'Maximum power. For players who hit through the ball hard.',        'i' => '▬', 'p' => 0 ),
                );
                foreach ( $spines as $s ) : ?>
                <div class="vcb-oc" data-val="<?php echo $s['v']; ?>" data-lbl="<?php echo $s['l']; ?>" data-price="<?php echo $s['p']; ?>" onclick="vcbPick(this,5)">
                    <div class="vcb-oc__icon"><?php echo $s['i']; ?></div>
                    <h3 class="vcb-oc__lbl"><?php echo $s['l']; ?></h3>
                    <p class="vcb-oc__desc"><?php echo $s['d']; ?></p>
                    <span class="vcb-chk">✓</span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-back" onclick="vcbBack(5)">← BACK</button>
                <button class="vcb-btn-next" id="vcb-n5" onclick="vcbNext(5)" disabled>NEXT: KNOCKING →</button>
            </div>
        </div>

        <!-- STEP 6 · Oiling & Knocking -->
        <div class="vcb-step" data-step="6">
            <div class="vcb-hdr">
                <span class="vcb-num">06 / 10</span>
                <h2 class="vcb-title">Oiling & Knocking Service</h2>
                <p class="vcb-desc">Proper oiling nourishes the willow and prevents cracking, while professional knocking prepares your bat for play and significantly extends its life.</p>
            </div>
            <div class="vcb-opts vcb-opts--3">
                <div class="vcb-oc vcb-oc--priced" data-val="oiling-knocking" data-lbl="Oiling & Knocking Service" data-price="1300" onclick="vcbPick(this,6)">
                    <div class="vcb-oc__icon">🏏</div>
                    <h3 class="vcb-oc__lbl">Oiling & Knocking</h3>
                    <p class="vcb-oc__desc">Full preparation — bat is hand oiled and machine & hand knocked by our craftsmen. Arrives completely ready to play.</p>
                    <p class="vcb-oc__price">+ ₹1,300</p>
                    <span class="vcb-chk">✓</span>
                </div>
                <div class="vcb-oc vcb-oc--priced" data-val="knocking-only" data-lbl="Knocking Only" data-price="1000" onclick="vcbPick(this,6)">
                    <div class="vcb-oc__icon">🔨</div>
                    <h3 class="vcb-oc__lbl">Knocking Only</h3>
                    <p class="vcb-oc__desc">Machine and hand knocked by our craftsmen. Bat arrives ready to play. Oiling to be done by you.</p>
                    <p class="vcb-oc__price">+ ₹1,000</p>
                    <span class="vcb-chk">✓</span>
                </div>
                <div class="vcb-oc" data-val="knocking-no" data-lbl="No Oiling & Knocking" data-price="0" onclick="vcbPick(this,6)">
                    <div class="vcb-oc__icon">✕</div>
                    <h3 class="vcb-oc__lbl">Skip — Do It Myself</h3>
                    <p class="vcb-oc__desc">Bat dispatched without oiling or knocking. You'll need to oil and knock it in yourself before play.</p>
                    <p class="vcb-oc__price">No charge</p>
                    <span class="vcb-chk">✓</span>
                </div>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-back" onclick="vcbBack(6)">← BACK</button>
                <button class="vcb-btn-next" id="vcb-n6" onclick="vcbNext(6)" disabled>NEXT: SCUFF SHEET →</button>
            </div>
        </div>

        <!-- STEP 7 · Scuff Sheet -->
        <div class="vcb-step" data-step="7">
            <div class="vcb-hdr">
                <span class="vcb-num">07 / 10</span>
                <h2 class="vcb-title">Scuff Sheet</h2>
                <p class="vcb-desc">A protective facing applied to the bat face to extend its lifespan.</p>
            </div>
            <div class="vcb-opts vcb-opts--3">
                <div class="vcb-oc vcb-oc--img vcb-oc--priced" data-val="scuff-full" data-lbl="Scuff Sheet — Full Fibre" data-price="300" onclick="vcbPick(this,7)">
                    <img src="https://floralwhite-caribou-640067.hostingersite.com/wp-content/uploads/2026/06/full-fiber-scuff-sheet.jpg" class="vcb-ph-img">
                    <h3 class="vcb-oc__lbl">Full Fibre</h3>
                    <p class="vcb-oc__desc">Full fibre glass protection across the entire bat face.</p>
                    <p class="vcb-oc__price">+ ₹300</p>
                    <span class="vcb-chk">✓</span>
                </div>
                <div class="vcb-oc vcb-oc--img vcb-oc--priced" data-val="scuff-clear" data-lbl="Scuff Sheet — Clear + Fibre Edge" data-price="300" onclick="vcbPick(this,7)">
                    <img src="https://floralwhite-caribou-640067.hostingersite.com/wp-content/uploads/2026/06/clear-plus-fibre-scuff-sheet.jpg" class="vcb-ph-img">
                    <h3 class="vcb-oc__lbl">Clear + Fibre Edge</h3>
                    <p class="vcb-oc__desc">Clear face protection with reinforced fibre along the edges.</p>
                    <p class="vcb-oc__price">+ ₹300</p>
                    <span class="vcb-chk">✓</span>
                </div>
                <div class="vcb-oc" data-val="scuff-none" data-lbl="No Scuff Sheet" data-price="0" onclick="vcbPick(this,7)">
                    <div class="vcb-oc__icon">✕</div>
                    <h3 class="vcb-oc__lbl">No</h3>
                    <p class="vcb-oc__desc">No scuff sheet applied. Natural blade face.</p>
                    <p class="vcb-oc__price">No charge</p>
                    <span class="vcb-chk">✓</span>
                </div>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-back" onclick="vcbBack(7)">← BACK</button>
                <button class="vcb-btn-next" id="vcb-n7" onclick="vcbNext(7)" disabled>NEXT: EXTRA GRIP →</button>
            </div>
        </div>

        <!-- STEP 8 · Extra Grip -->
        <div class="vcb-step" data-step="8">
            <div class="vcb-hdr">
                <span class="vcb-num">08 / 10</span>
                <h2 class="vcb-title">Extra Grip</h2>
                <p class="vcb-desc">An additional grip fitted on top for a thicker, more cushioned handle feel.</p>
            </div>
            <div class="vcb-opts vcb-opts--2">
                <div class="vcb-oc vcb-oc--priced" data-val="grip-yes" data-lbl="Extra Grip" data-price="200" onclick="vcbPick(this,8)">
                    <div class="vcb-oc__icon">✓</div>
                    <h3 class="vcb-oc__lbl">YES — Add Extra Grip</h3>
                    <p class="vcb-oc__desc">Extra grip fitted on top. Thicker, more cushioned feel.</p>
                    <p class="vcb-oc__price">+ ₹300</p>
                    <span class="vcb-chk">✓</span>
                </div>
                <div class="vcb-oc" data-val="grip-no" data-lbl="No Extra Grip" data-price="0" onclick="vcbPick(this,8)">
                    <div class="vcb-oc__icon">✕</div>
                    <h3 class="vcb-oc__lbl">NO — Standard Grip</h3>
                    <p class="vcb-oc__desc">Standard single grip applied as usual.</p>
                    <p class="vcb-oc__price">No charge</p>
                    <span class="vcb-chk">✓</span>
                </div>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-back" onclick="vcbBack(8)">← BACK</button>
                <button class="vcb-btn-next" id="vcb-n8" onclick="vcbNext(8)" disabled>NEXT: ADD-ONS →</button>
            </div>
        </div>

        <!-- STEP 9 · Name Engraving -->
        <div class="vcb-step" data-step="9">
            <div class="vcb-hdr">
                <span class="vcb-num">09 / 10</span>
                <h2 class="vcb-title">Name Engraving</h2>
                <p class="vcb-desc">Choose whether you'd like to add custom name engraving to your bat.</p>
            </div>
            <div class="vcb-opts vcb-opts--2">
                <?php
                $extras = array(
                    array( 'v' => 'name-engraving', 'l' => 'Add Name Engraving', 'd' => 'Your name laser-engraved on the blade face.', 'i' => '✍', 'p' => 1000 ),
                    array( 'v' => 'skip-engraving', 'l' => 'Skip Engraving',     'd' => 'Continue without name engraving.',           'i' => '➜', 'p' => 0   ),
                );
                foreach ( $extras as $e ) : ?>
                <div class="vcb-oc"
                     data-val="<?php echo $e['v']; ?>"
                     data-lbl="<?php echo $e['l']; ?>"
                     data-price="<?php echo $e['p']; ?>"
                     onclick="vcbPick(this,9)">
                    <div class="vcb-oc__icon"><?php echo $e['i']; ?></div>
                    <h3 class="vcb-oc__lbl"><?php echo $e['l']; ?></h3>
                    <p class="vcb-oc__price"><?php echo $e['p'] > 0 ? '+ ₹' . number_format( $e['p'] ) : 'No Charge'; ?></p>
                    <p class="vcb-oc__desc"><?php echo $e['d']; ?></p>
                    <span class="vcb-chk">✓</span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="vcb-nav">
                <button class="vcb-btn-back" onclick="vcbBack(9)">← BACK</button>
                <button class="vcb-btn-next" id="vcb-n9" onclick="vcbNext(9)" disabled>NEXT: YOUR DETAILS →</button>
            </div>
        </div>

        <!-- STEP 10 · Details + Pay -->
        <div class="vcb-step" data-step="10">
            <div class="vcb-hdr">
                <span class="vcb-num">10 / 10</span>
                <h2 class="vcb-title">Your Details</h2>
                <p class="vcb-desc">Almost done — fill in your details and proceed to payment.</p>
            </div>

            <div class="vcb-final">

                <!-- Summary panel -->
                <div class="vcb-summary">
                    <p class="vcb-summary__hd">ORDER SUMMARY</p>
                    <ul class="vcb-summary__list" id="vcb-sumlist"></ul>
                    <div class="vcb-summary__divider"></div>
                    <div class="vcb-summary__total">
                        <span>TOTAL</span>
                        <span id="vcb-sum-total">₹0</span>
                    </div>
                    <p class="vcb-summary__note">Inclusive of taxes. Shipping calculated at checkout.</p>
                </div>

                <!-- Form -->
                <div class="vcb-form">

                    <div class="vcb-row2">
                        <div class="vcb-fg">
                            <label class="vcb-lbl">First Name *</label>
                            <input class="vcb-in" id="vcb-fname" type="text" placeholder="Rahul">
                        </div>
                        <div class="vcb-fg">
                            <label class="vcb-lbl">Last Name *</label>
                            <input class="vcb-in" id="vcb-lname" type="text" placeholder="Sharma">
                        </div>
                    </div>

                    <div class="vcb-fg">
                        <label class="vcb-lbl">Email *</label>
                        <input class="vcb-in" id="vcb-email" type="email" placeholder="you@email.com">
                    </div>

                    <div class="vcb-fg">
                        <label class="vcb-lbl">Phone *</label>
                        <input class="vcb-in" id="vcb-phone" type="tel" placeholder="+91 98765 43210">
                    </div>

                    <div class="vcb-row3">
                        <div class="vcb-fg">
                            <label class="vcb-lbl">Bat Weight *</label>
                            <select class="vcb-in" id="vcb-weight">
                                <option value="">Select</option>
                                <?php foreach ( array( '2lb 7oz','2lb 8oz','2lb 9oz','2lb 10oz','2lb 11oz','2lb 12oz','2lb 13oz','2lb 14oz','3lb+' ) as $w ) : ?>
                                <option><?php echo $w; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="vcb-fg">
                            <label class="vcb-lbl">Bat Size *</label>
                            <select class="vcb-in" id="vcb-size">
                                <option value="">Select</option>
                                <?php foreach ( array( 'Size 4','Size 5','Size 6','Harrow','Full Size' ) as $s ) : ?>
                                <option><?php echo $s; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="vcb-fg">
                            <label class="vcb-lbl">Handle Size *</label>
                            <select class="vcb-in" id="vcb-handle">
                                <option value="">Select</option>
                                <?php foreach ( array( 'Short Handle','Long Handle' ) as $h ) : ?>
                                <option><?php echo $h; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="vcb-fg">
                        <label class="vcb-lbl">Notes / Special Requests</label>
                        <textarea class="vcb-in vcb-ta" id="vcb-notes" placeholder="Any specific requirements..."></textarea>
                    </div>

                </div>
            </div>

            <!-- Checkout / pay bar -->
            <div class="vcb-paybar">
                <div>
                    <div class="vcb-paybar__lbl">YOUR TOTAL</div>
                    <div class="vcb-paybar__amt" id="vcb-pay-total">₹0</div>
                </div>
                <div class="vcb-paybar__btns">
                    <button class="vcb-btn-back vcb-btn-back--inv" onclick="vcbBack(10)">← BACK</button>
                    <!-- CHANGED: button text is now simply "PAY NOW" -->
                    <button class="vcb-btn-pay" id="vcb-paybtn" onclick="vcbPay()">
                        <span id="vcb-pay-txt">PAY NOW</span>
                        <span id="vcb-pay-spin" style="display:none">PROCESSING...</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 11 · Redirecting to Razorpay via WooCommerce checkout -->
        <div class="vcb-step" data-step="11">
            <div class="vcb-ty">
                <div class="vcb-ty__icon">✓</div>
                <h2 class="vcb-ty__h">REDIRECTING TO PAYMENT</h2>
                <p class="vcb-ty__p">Your order has been confirmed. Taking you to the payment page now...</p>
                <div class="vcb-spinner"></div>
            </div>
        </div>

    </div><!-- .vcb-builder -->

    <input type="hidden" id="vcb-nonce"  value="<?php echo wp_create_nonce( 'vcb_nonce' ); ?>">
    <input type="hidden" id="vcb-ajax"   value="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
    <input type="hidden" id="vcb-pid"    value="<?php echo vcb_get_product_id(); ?>">
    <input type="hidden" id="vcb-chkurl" value="<?php echo esc_url( wc_get_checkout_url() ); ?>">

</div><!-- .vcb-wrap -->

    <?php
    return ob_get_clean();
}
add_shortcode( 'valance_custom_bat', 'vcb_render_shortcode' );


// ── AJAX: ADD TO CART ─────────────────────────────────────────────────────────
add_action( 'wp_ajax_vcb_cart',        'vcb_ajax_cart' );
add_action( 'wp_ajax_nopriv_vcb_cart', 'vcb_ajax_cart' );

function vcb_ajax_cart() {
    if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'vcb_nonce' ) ) {
        wp_send_json_error( array( 'msg' => 'Security check failed.' ) );
    }

    $pid = vcb_get_product_id();
    if ( ! $pid ) {
        wp_send_json_error( array( 'msg' => 'No product found. Please create a "Custom Cricket Bat" product in WooCommerce (price ₹1, simple, virtual, in stock) and publish it.' ) );
    }

    $total = floatval( $_POST['total'] ?? 0 );
    if ( $total <= 0 ) {
        wp_send_json_error( array( 'msg' => 'Invalid price.' ) );
    }

    // Sanitise every field we expect
    $fields = array( 'model','handle','profile','toe','spine','knocking','scuff',
                     'grip_ex','extras','weight','size','handle_size',
                     'fname','lname','email','phone','notes' );
    $spec = array();
    foreach ( $fields as $f ) {
        $spec[ $f ] = ( $f === 'notes' )
            ? sanitize_textarea_field( $_POST[ $f ] ?? '' )
            : sanitize_text_field( $_POST[ $f ] ?? '' );
    }

    // Remove any existing custom bat from cart (prevents duplicates)
    foreach ( WC()->cart->get_cart() as $key => $item ) {
        if ( (int) $item['product_id'] === $pid ) {
            WC()->cart->remove_cart_item( $key );
        }
    }

    $key = WC()->cart->add_to_cart( $pid, 1, 0, array(), array(
        'vcb_price' => $total,
        'vcb_spec'  => $spec,
    ) );

    if ( ! $key ) {
        wp_send_json_error( array( 'msg' => 'Could not add to cart. Check product ID and that the product is in stock.' ) );
    }

    // WooCommerce + Razorpay plugin handles payment confirmation and emails natively.

    // Return the WooCommerce checkout URL — Razorpay will fire there automatically
    wp_send_json_success( array(
        'msg' => 'Added.',
        'url' => wc_get_checkout_url(),
    ) );
}

// ── Override cart price with the custom build total ───────────────────────────
add_action( 'woocommerce_before_calculate_totals', function ( $cart ) {
    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
    foreach ( $cart->get_cart() as $item ) {
        if ( isset( $item['vcb_price'] ) ) {
            $item['data']->set_price( floatval( $item['vcb_price'] ) );
        }
    }
}, 10 );

// ── Display spec on cart / checkout page ─────────────────────────────────────
add_filter( 'woocommerce_get_item_data', function ( $data, $item ) {
    if ( ! isset( $item['vcb_spec'] ) ) return $data;
    $s   = $item['vcb_spec'];
    $map = array(
        'Model'       => 'model',
        'Handle Type' => 'handle',
        'Profile'     => 'profile',
        'Toe'         => 'toe',
        'Spine'       => 'spine',
        'Knocking'    => 'knocking',
        'Scuff Sheet' => 'scuff',
        'Extra Grip'  => 'grip_ex',
        'Add-ons'     => 'extras',
        'Weight'      => 'weight',
        'Bat Size'    => 'size',
        'Handle Size' => 'handle_size',
    );
    foreach ( $map as $label => $key ) {
        if ( ! empty( $s[ $key ] ) ) {
            $data[] = array( 'key' => $label, 'value' => $s[ $key ] );
        }
    }
    return $data;
}, 10, 2 );

// ── Save spec as order meta so it appears in WooCommerce orders ───────────────
add_action( 'woocommerce_checkout_create_order_line_item', function ( $item, $cart_key, $values ) {
    if ( ! isset( $values['vcb_spec'] ) ) return;
    $s   = $values['vcb_spec'];
    $map = array(
        'model'       => 'Model',
        'handle'      => 'Handle Type',
        'profile'     => 'Profile',
        'toe'         => 'Toe',
        'spine'       => 'Spine',
        'knocking'    => 'Knocking',
        'scuff'       => 'Scuff Sheet',
        'grip_ex'     => 'Extra Grip',
        'extras'      => 'Add-ons',
        'weight'      => 'Weight',
        'size'        => 'Bat Size',
        'handle_size' => 'Handle Size',
        'fname'       => 'First Name',
        'lname'       => 'Last Name',
        'email'       => 'Email',
        'phone'       => 'Phone',
        'notes'       => 'Notes',
    );
    foreach ( $map as $key => $label ) {
        if ( ! empty( $s[ $key ] ) ) {
            $item->add_meta_data( $label, $s[ $key ], true );
        }
    }
    if ( isset( $values['vcb_price'] ) ) {
        $item->add_meta_data( 'Build Price', '₹' . number_format( $values['vcb_price'] ), true );
    }
}, 10, 4 );




// ── STYLES + SCRIPTS ──────────────────────────────────────────────────────────
add_action( 'wp_enqueue_scripts', function () {
    if ( is_admin() ) return;

    $css = '
*,*::before,*::after{box-sizing:border-box}
.vcb-wrap{width:100%;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:#111;overflow-x:hidden}

/* HERO */
.vcb-hero{background:#111;color:#fff;text-align:center;padding:clamp(80px,12vw,160px) clamp(24px,5vw,80px)}
.vcb-hero__eye{font-size:11px;font-weight:600;letter-spacing:.3em;text-transform:uppercase;color:#888;margin:0 0 20px}
.vcb-hero__h1{font-size:clamp(40px,7vw,96px);font-weight:800;line-height:1;letter-spacing:-.02em;text-transform:uppercase;margin:0 0 24px}
.vcb-hero__h1 span{-webkit-text-stroke:2px #fff;color:transparent}
.vcb-hero__sub{font-size:clamp(15px,1.8vw,18px);color:#999;max-width:560px;margin:0 auto 40px;line-height:1.7}
.vcb-cta{display:inline-block;padding:18px 48px;background:#fff;color:#111;font-size:12px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;border:none;border-radius:4px;cursor:pointer;transition:background .3s,color .3s}
.vcb-cta:hover{background:#e53935;color:#fff}

/* TICKER */
.vcb-ticker{position:sticky;top:0;z-index:200;background:#fff;border-bottom:1px solid #eee;padding:12px clamp(24px,5vw,80px) 0;box-shadow:0 2px 12px rgba(0,0,0,.06)}
.vcb-ticker__row{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.vcb-ticker__tag{font-size:10px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#bbb;display:block}
.vcb-ticker__model{font-size:14px;font-weight:600;color:#111}
.vcb-ticker__price{font-size:24px;font-weight:800;color:#111;letter-spacing:-.02em}
.vcb-ticker__bar{height:3px;background:#eee;margin:0 -80px;overflow:hidden}
.vcb-ticker__fill{height:100%;background:#111;transition:width .5s ease;width:0}
.vcb-ticker__steps{display:flex;overflow-x:auto;scrollbar-width:none;padding:8px 0;gap:0}
.vcb-ticker__steps::-webkit-scrollbar{display:none}
.vcb-t-step{display:flex;align-items:center;gap:6px;white-space:nowrap;font-size:10px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#ccc;padding-right:16px;transition:color .3s}
.vcb-t-step.done,.vcb-t-step.active{color:#111}
.vcb-t-dot{width:18px;height:18px;border-radius:50%;border:2px solid #ddd;display:flex;align-items:center;justify-content:center;font-size:8px;font-weight:800;flex-shrink:0;transition:all .3s}
.vcb-t-step.done .vcb-t-dot{background:#111;border-color:#111;color:#fff}
.vcb-t-step.active .vcb-t-dot{border-color:#111;color:#111}

/* BUILDER */
.vcb-builder{max-width:1400px;margin:0 auto;padding:clamp(48px,6vw,96px) clamp(24px,5vw,80px)}

/* STEP */
.vcb-step{display:none;animation:vcbFade .4s ease forwards}
.vcb-active{display:block}
@keyframes vcbFade{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
.vcb-hdr{margin-bottom:48px}
.vcb-num{display:inline-block;font-size:11px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#999;margin-bottom:12px}
.vcb-title{font-size:clamp(28px,4vw,48px);font-weight:800;letter-spacing:-.02em;text-transform:uppercase;margin:0 0 12px;line-height:1.1}
.vcb-desc{font-size:16px;color:#666;margin:0;max-width:560px;line-height:1.6}

/* MODEL CARDS */
.vcb-models{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:48px}
@media(max-width:900px){.vcb-models{grid-template-columns:repeat(2,1fr)}}
@media(max-width:560px){.vcb-models{grid-template-columns:1fr}}
.vcb-mc{position:relative;background:#fff;border:2px solid #e8e8e8;border-radius:12px;overflow:hidden;cursor:pointer;transition:border-color .3s,box-shadow .3s,transform .3s;display:flex;flex-direction:column}
.vcb-mc:hover{border-color:#bbb;box-shadow:0 8px 32px rgba(0,0,0,.08);transform:translateY(-4px)}
.vcb-mc.vcb-sel{border-color:#111;box-shadow:0 8px 32px rgba(0,0,0,.12)}
.vcb-mc__img{background:#f5f5f5;aspect-ratio:3/4;display:flex;align-items:center;justify-content:center;overflow:hidden;padding:16px}
.vcb-mc__img img{max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;transition:transform .5s}
.vcb-mc:hover .vcb-mc__img img{transform:scale(1.05)}
.vcb-mc__body{padding:20px}
.vcb-mc__grade{font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#e53935;margin:0 0 6px}
.vcb-mc__name{font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin:0 0 6px}
.vcb-mc__desc{font-size:12px;color:#666;margin:0 0 12px;line-height:1.5}
.vcb-mc__price{font-size:20px;font-weight:800;color:#111}

/* OPTION CARDS */
.vcb-opts{display:grid;gap:20px;margin-bottom:48px}
.vcb-opts--3{grid-template-columns:repeat(3,1fr)}
.vcb-opts--2{grid-template-columns:repeat(2,1fr)}
@media(max-width:768px){.vcb-opts--3,.vcb-opts--2{grid-template-columns:1fr}}
.vcb-oc{position:relative;background:#fff;border:2px solid #e8e8e8;border-radius:12px;padding:32px 28px;cursor:pointer;transition:border-color .3s,box-shadow .3s,transform .3s;text-align:center;display:flex;flex-direction:column;align-items:center}
.vcb-oc:hover{border-color:#bbb;box-shadow:0 8px 32px rgba(0,0,0,.07);transform:translateY(-4px)}
.vcb-oc.vcb-sel{border-color:#111;background:#fafafa}
.vcb-oc__icon{font-size:36px;margin-bottom:16px;display:block;line-height:1}
.vcb-icon-profile{font-size:20px;letter-spacing:4px}
.vcb-oc__lbl{font-size:15px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin:0 0 10px}
.vcb-oc__desc{font-size:13px;color:#666;margin:0 0 16px;line-height:1.6}
.vcb-oc__price{font-size:18px;font-weight:800;color:#111;margin:0}
.vcb-oc--priced .vcb-oc__price{color:#e53935}
.vcb-oc--img{padding-top:0}
.vcb-ph-img{width:100%;height:100%;object-fit:contain;padding:12px}

/* CHECK BADGE */
.vcb-chk{position:absolute;top:12px;right:12px;width:26px;height:26px;background:#111;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;opacity:0;transition:opacity .3s}
.vcb-sel .vcb-chk{opacity:1}

/* STEP 10 FINAL */
.vcb-final{display:grid;grid-template-columns:1fr 2fr;gap:40px;margin-bottom:32px;align-items:start}
@media(max-width:900px){.vcb-final{grid-template-columns:1fr}}
.vcb-summary{background:#111;color:#fff;border-radius:16px;padding:28px;position:sticky;top:100px}
.vcb-summary__hd{font-size:10px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#666;margin:0 0 20px;padding-bottom:16px;border-bottom:1px solid #222}
.vcb-summary__list{list-style:none;padding:0;margin:0 0 16px}
.vcb-summary__list li{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid #1e1e1e;font-size:12px}
.vcb-summary__list li:last-child{border-bottom:none}
.vcb-sl{color:#666;text-transform:uppercase;letter-spacing:.05em;font-size:10px;font-weight:600;white-space:nowrap}
.vcb-sv{color:#fff;font-weight:600;text-align:right;font-size:12px}
.vcb-summary__divider{height:1px;background:#333;margin:4px 0 16px}
.vcb-summary__total{display:flex;justify-content:space-between;font-size:20px;font-weight:800;color:#fff;margin-bottom:12px}
.vcb-summary__note{font-size:11px;color:#555;margin:0;line-height:1.5}

/* FORM */
.vcb-row2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.vcb-row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px}
@media(max-width:600px){.vcb-row2,.vcb-row3{grid-template-columns:1fr}}
.vcb-fg{display:flex;flex-direction:column;gap:8px;margin-bottom:20px}
.vcb-lbl{font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#555}
.vcb-in{width:100%;padding:14px 16px;font-size:15px;font-family:inherit;border:2px solid #e8e8e8;border-radius:8px;background:#fff;color:#111;transition:border-color .3s;appearance:none;outline:none}
.vcb-in:focus{border-color:#111}
.vcb-ta{min-height:120px;resize:vertical}
.vcb-in.vcb-err{border-color:#e53935}

/* PAY BAR */
.vcb-paybar{display:flex;align-items:center;justify-content:space-between;gap:24px;background:#111;border-radius:16px;padding:24px 32px;flex-wrap:wrap}
.vcb-paybar__lbl{font-size:11px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#666}
.vcb-paybar__amt{font-size:32px;font-weight:800;color:#fff;letter-spacing:-.02em}
.vcb-paybar__btns{display:flex;align-items:center;gap:12px;flex-wrap:wrap}

/* BUTTONS */
.vcb-nav{display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-top:48px}
.vcb-btn-next,.vcb-btn-back,.vcb-btn-back--inv,.vcb-btn-pay{display:inline-flex;align-items:center;justify-content:center;padding:16px 36px;font-family:inherit;font-size:12px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;border-radius:8px;cursor:pointer;border:2px solid transparent;transition:all .25s;text-decoration:none;white-space:nowrap}
.vcb-btn-next{background:#111;color:#fff;border-color:#111}
.vcb-btn-next:hover:not(:disabled){background:#333;border-color:#333}
.vcb-btn-next:disabled{background:#ccc;border-color:#ccc;cursor:not-allowed}
.vcb-btn-back{background:transparent;color:#111;border-color:#ddd}
.vcb-btn-back:hover{border-color:#111}
.vcb-btn-back--inv{background:transparent;color:#fff;border-color:#444}
.vcb-btn-back--inv:hover{border-color:#fff}
.vcb-btn-pay{background:#e53935;color:#fff;border-color:#e53935;padding:18px 48px;font-size:13px}
.vcb-btn-pay:hover{background:#c62828;border-color:#c62828}
.vcb-btn-pay:disabled{background:#aaa;border-color:#aaa;cursor:not-allowed}
@media(max-width:560px){
    .vcb-nav{flex-direction:column;align-items:stretch}
    .vcb-btn-next,.vcb-btn-back{width:100%}
    .vcb-paybar{flex-direction:column;align-items:stretch}
    .vcb-paybar__btns{flex-direction:column}
    .vcb-btn-pay,.vcb-btn-back--inv{width:100%}
}

/* REDIRECT SCREEN */
.vcb-ty{text-align:center;padding:80px 24px;max-width:480px;margin:0 auto}
.vcb-ty__icon{width:72px;height:72px;background:#111;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;margin:0 auto 28px}
.vcb-ty__h{font-size:clamp(22px,4vw,32px);font-weight:800;text-transform:uppercase;margin:0 0 16px}
.vcb-ty__p{font-size:16px;color:#555;line-height:1.7;margin:0 0 32px}
.vcb-spinner{width:40px;height:40px;border:3px solid #eee;border-top-color:#111;border-radius:50%;animation:vcbSpin .7s linear infinite;margin:0 auto}
@keyframes vcbSpin{to{transform:rotate(360deg)}}
';

    wp_register_style( 'vcb', false );
    wp_enqueue_style( 'vcb' );
    wp_add_inline_style( 'vcb', $css );

    $steps_json = json_encode( array( 'Model','Handle','Profile','Toe','Spine','Knocking','Scuff','Grip','Extras','Details' ) );

    $js = '
(function(){
"use strict";
var CUR=1, TOTAL=10;
var LABELS=' . $steps_json . ';
var state={model:"",modelPrice:0,picks:{},extras:[]};

/* ── Helpers ── */
function fmt(n){return "₹"+Number(n).toLocaleString("en-IN");}

function vcbScrollTo(el){
    if(!el)return;
    var offset=185;
    var top=el.getBoundingClientRect().top+(window.pageYOffset||document.documentElement.scrollTop)-offset;
    window.scrollTo({top:top,behavior:"smooth"});
}
window.vcbScrollTo=vcbScrollTo;

/* Total includes model price + all step picks (steps 2-9) */
function total(){
    var t=state.modelPrice;
    for(var i=2;i<=9;i++){
        var p=state.picks["s"+i];
        if(p) t+=p.price||0;
    }
    return t;
}

function tick(){
    var t=total();
    var el; 
    el=document.getElementById("vcb-t-price");   if(el) el.textContent=fmt(t);
    el=document.getElementById("vcb-t-model");   if(el) el.textContent=state.model||"Select a model to begin";
    el=document.getElementById("vcb-t-fill");    if(el) el.style.width=(((CUR-1)/TOTAL)*100)+"%";
    el=document.getElementById("vcb-sum-total"); if(el) el.textContent=fmt(t);
    el=document.getElementById("vcb-pay-total"); if(el) el.textContent=fmt(t);
    tickSteps();
}

function tickSteps(){
    for(var i=1;i<=TOTAL;i++){
        var el=document.getElementById("vcb-ts"+i);
        if(!el) continue;
        el.classList.remove("done","active");
        if(i<CUR)  el.classList.add("done");
        else if(i===CUR) el.classList.add("active");
        var dot=el.querySelector(".vcb-t-dot");
        if(dot) dot.textContent=(i<CUR)?"✓":i;
    }
}

function buildSteps(){
    var c=document.getElementById("vcb-t-steps");
    if(!c) return;
    LABELS.forEach(function(l,i){
        var n=i+1, d=document.createElement("div");
        d.className="vcb-t-step"; d.id="vcb-ts"+n;
        d.innerHTML="<div class=\"vcb-t-dot\">"+n+"</div><span>"+l+"</span>";
        c.appendChild(d);
    });
    tick();
}

/* ── Step handlers ── */
window.vcbModel=function(el){
    document.querySelectorAll(".vcb-mc").forEach(function(c){c.classList.remove("vcb-sel");});
    el.classList.add("vcb-sel");
    var pr=parseInt(el.dataset.price,10)||0;
    state.modelPrice=pr;
    state.model=el.dataset.lbl;
    state.picks.s1={value:el.dataset.val,label:el.dataset.lbl,price:pr};
    tick();
    var b=document.getElementById("vcb-n1"); if(b) b.disabled=false;
};

window.vcbPick=function(el,step){
    el.parentElement.querySelectorAll(".vcb-oc").forEach(function(c){c.classList.remove("vcb-sel");});
    el.classList.add("vcb-sel");
    var pr=parseInt(el.dataset.price,10)||0;
    state.picks["s"+step]={value:el.dataset.val,label:el.dataset.lbl,price:pr};
    // Step 9 (engraving) also mirrors into extras for the summary display
    if(step===9){
        state.extras=[{value:el.dataset.val,label:el.dataset.lbl,price:pr}];
    }
    tick();
    var b=document.getElementById("vcb-n"+step); if(b) b.disabled=false;
};

window.vcbNext=function(step){
    document.querySelector("[data-step=\""+step+"\"]").classList.remove("vcb-active");
    CUR=step+1;
    var n=document.querySelector("[data-step=\""+CUR+"\"]");
    if(n){n.classList.add("vcb-active"); vcbScrollTo(n);}
    tick();
    if(CUR===10) renderSum();
};

window.vcbBack=function(step){
    document.querySelector("[data-step=\""+step+"\"]").classList.remove("vcb-active");
    CUR=step-1;
    var p=document.querySelector("[data-step=\""+CUR+"\"]");
    if(p){p.classList.add("vcb-active"); vcbScrollTo(p);}
    tick();
};

function renderSum(){
    var list=document.getElementById("vcb-sumlist");
    if(!list) return;
    list.innerHTML="";
    var rows=[
        {l:"Model",  s:1, isModel:true},
        {l:"Handle", s:2},{l:"Profile",s:3},
        {l:"Toe",    s:4},{l:"Spine",  s:5},
        {l:"Knocking",s:6},{l:"Scuff", s:7},{l:"Grip",s:8}
    ];
    rows.forEach(function(r){
        var sel=state.picks["s"+r.s]; if(!sel) return;
        var li=document.createElement("li");
        var ps=r.isModel?fmt(sel.price):(sel.price>0?"+"+fmt(sel.price):"Included");
        li.innerHTML="<span class=\"vcb-sl\">"+r.l+"</span><span class=\"vcb-sv\">"+sel.label+
            " <small style=\"color:#555;font-weight:400;\">"+ps+"</small></span>";
        list.appendChild(li);
    });
    if(state.extras.length){
        var li2=document.createElement("li");
        var et=state.extras.reduce(function(a,e){return a+e.price;},0);
        li2.innerHTML="<span class=\"vcb-sl\">Add-ons</span><span class=\"vcb-sv\">"+
            state.extras.map(function(e){return e.label;}).join(", ")+
            " <small style=\"color:#555;font-weight:400;\">"+(et>0?"+"+fmt(et):"Included")+"</small></span>";
        list.appendChild(li2);
    }
    tick();
}

/* ── Validate required form fields ──
   Checks fname, lname, email, phone, weight, size, handle (the select).
   NOTE: vcb-grip was removed — it does not exist in the HTML.            */
function validate(){
    var ids=["vcb-fname","vcb-lname","vcb-email","vcb-phone","vcb-weight","vcb-size","vcb-handle"];
    var ok=true;
    ids.forEach(function(id){
        var el=document.getElementById(id);
        if(!el) return;
        if(!el.value.trim()){el.classList.add("vcb-err"); ok=false;}
        else el.classList.remove("vcb-err");
    });
    return ok;
}

/* ── PAY NOW handler ──
   1. Validates form fields
   2. AJAX → vcb_ajax_cart (adds to WooCommerce cart with custom price + spec)
   3. On success: shows redirect step, then sends user to WooCommerce checkout
   4. WooCommerce checkout → Razorpay fires automatically (no extra code needed) */
window.vcbPay=function(){
    if(!validate()){alert("Please fill in all required fields."); return;}
    var pid=document.getElementById("vcb-pid").value;
    if(!pid||pid==="0"){alert("Setup: please create a product titled \"Custom Cricket Bat\" in WooCommerce (price ₹1, simple, virtual, in stock) and publish it."); return;}

    var btn=document.getElementById("vcb-paybtn");
    document.getElementById("vcb-pay-txt").style.display="none";
    document.getElementById("vcb-pay-spin").style.display="inline";
    btn.disabled=true;

    var t=total();
    var fd=new FormData();
    fd.append("action",      "vcb_cart");
    fd.append("nonce",       document.getElementById("vcb-nonce").value);
    fd.append("total",       t);
    fd.append("model",       (state.picks.s1||{}).label||"");
    fd.append("handle",      (state.picks.s2||{}).label||"");
    fd.append("profile",     (state.picks.s3||{}).label||"");
    fd.append("toe",         (state.picks.s4||{}).label||"");
    fd.append("spine",       (state.picks.s5||{}).label||"");
    fd.append("knocking",    (state.picks.s6||{}).label||"");
    fd.append("scuff",       (state.picks.s7||{}).label||"");
    fd.append("grip_ex",     (state.picks.s8||{}).label||"");
    fd.append("extras",      state.extras.map(function(e){return e.label;}).join(", ")||"None");
    fd.append("weight",      document.getElementById("vcb-weight").value);
    fd.append("size",        document.getElementById("vcb-size").value);
    fd.append("handle_size", document.getElementById("vcb-handle").value);
    fd.append("fname",       document.getElementById("vcb-fname").value);
    fd.append("lname",       document.getElementById("vcb-lname").value);
    fd.append("email",       document.getElementById("vcb-email").value);
    fd.append("phone",       document.getElementById("vcb-phone").value);
    fd.append("notes",       document.getElementById("vcb-notes").value);

    fetch(document.getElementById("vcb-ajax").value,{method:"POST",body:fd,credentials:"same-origin"})
    .then(function(r){return r.json();})
    .then(function(res){
        if(res.success){
            // Show the redirect/spinner screen
            document.querySelector("[data-step=\"10\"]").classList.remove("vcb-active");
            CUR=11;
            var ty=document.querySelector("[data-step=\"11\"]");
            ty.classList.add("vcb-active");
            vcbScrollTo(ty);
            // Brief pause so user sees the confirmation screen, then go to checkout
            // Razorpay will launch automatically on the WooCommerce checkout page
            setTimeout(function(){window.location.href=res.data.url;},1000);
        }else{
            alert("Error: "+(res.data?res.data.msg:"Something went wrong. Please try again."));
            document.getElementById("vcb-pay-txt").style.display="inline";
            document.getElementById("vcb-pay-spin").style.display="none";
            btn.disabled=false;
        }
    })
    .catch(function(){
        alert("Network error. Please try again.");
        document.getElementById("vcb-pay-txt").style.display="inline";
        document.getElementById("vcb-pay-spin").style.display="none";
        btn.disabled=false;
    });
};

document.addEventListener("DOMContentLoaded",function(){buildSteps();});
})();
';

    wp_register_script( 'vcb', '', array(), '', true );
    wp_enqueue_script( 'vcb' );
    wp_add_inline_script( 'vcb', $js );
} );
