<?php
/**
 * Section:   SHOP – Shop by Grade
 * Shortcode: [product_list_shortcode]
 * Used on:   Home (#95), English Willow Bats (#164)
 * From:      WPCode snippet #108 "English Willow Cricket Bats Shop by Grade"
 */

/**
 * VALANCE - PRODUCT LIST Section
 * Shortcode: [product_list_shortcode]
 * 
 * Features:
 * - Clean responsive 3-column grid layout
 * - Products sorted by price (Lowest to Highest)
 * - Entire card redirects to product page
 * - Dynamic description and anchor link to the selection guide
 */

if (!defined('ABSPATH')) exit;

// ============================================
// PRODUCT LIST SHORTCODE
// ============================================

function valance_product_list_shortcode_fn($atts) {
    
    if (!class_exists('WooCommerce')) {
        return '<p style="text-align:center;padding:40px;color:#999;">WooCommerce is required.</p>';
    }

    $atts = shortcode_atts(array(
        'count' => 9, // Defaults to 9 products
        'title' => 'English Willow Cricket Bats Shop by Grade',
        'order' => 'DESC', // Default "DESC" (highest to lowest). Use "ASC" for lowest to highest.
    ), $atts);

    // Query standard published products sorted by price
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => intval($atts['count']),
        'post_status'    => 'publish',
        'meta_key'       => '_price',
        'orderby'        => 'meta_value_num',
        'order'          => strtoupper($atts['order']) === 'DESC' ? 'DESC' : 'ASC',
    );

    $products = new WP_Query($args);

    ob_start();
    ?>

    <section class="vpl">
        <?php if (!empty($atts['title'])) : ?>
            <h1 class="vpl__title"><?php echo esc_html($atts['title']); ?></h1>
        <?php endif; ?>

        <p class="vpl__subtitle">
			Explore our professional bats to level up your game. Confused which bat suits you? <span> Have a look at our <a href="/beginners-bat-guide">beginner's guide</a> </span>.
        </p>

        <div class="vpl__grid">
            <?php 
            if ($products->have_posts()) :
                while ($products->have_posts()) : $products->the_post();
                    global $product;
                    if (!$product || !$product->is_visible()) continue;
                    
                    $is_on_sale = $product->is_on_sale();
                    $regular = floatval($product->get_regular_price());
                    $sale = $is_on_sale ? floatval($product->get_sale_price()) : 0;
                    $savings = $is_on_sale ? ($regular - $sale) : 0;
                    $current = $is_on_sale ? $sale : floatval($product->get_price());
            ?>
                <a href="<?php the_permalink(); ?>" class="vpl__card">
                    <?php if ($is_on_sale) : ?>
                        <span class="vpl__badge">Sale</span>
                    <?php endif; ?>

                    <div class="vpl__img">
                        <?php 
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('woocommerce_thumbnail');
                        } else {
                            echo wc_placeholder_img();
                        }
                        ?>
                    </div>

                    <div class="vpl__info">
                        <h3 class="vpl__name">
                            <?php the_title(); ?>
                        </h3>

                        <div class="vpl__price">
                            <span class="vpl__mrp">MRP</span>
                            <div class="vpl__price-row">
                                <span class="vpl__current"><?php echo wc_price($current); ?></span>
                                <?php if ($is_on_sale && $regular > 0) : ?>
                                    <span class="vpl__original"><?php echo wc_price($regular); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if ($savings > 0) : ?>
                                <span class="vpl__save">Save <?php echo wc_price($savings); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php 
                endwhile;
                wp_reset_postdata();
            endif; 
            ?>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('product_list_shortcode', 'valance_product_list_shortcode_fn');


// ============================================
// STYLES
// ============================================

add_action('wp_enqueue_scripts', function() {
    if (is_admin()) return;

    $css = '
/* PRODUCT LIST SECTION */
.vpl {
    width: 100%;
	background-color: #f5f5f5;
	padding: 40px;
	display: flex;
	flex-direction: column;
	justify-content: center;
	align-items: center;
}

.vpl__title {
    font-size: clamp(22px, 4vw, 32px);
    font-weight: 700;
    text-align: center;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: #111;
    margin: 0 0 15px;
    padding: 0 20px;
}

.vpl__subtitle {
    font-size: 15px;
    color: #666;
    text-align: center;
    max-width: 650px;
    margin: 0 auto 40px;
    line-height: 1.6;
    padding: 0 20px;
}

.vpl__subtitle span {
	font-size: 18px;
	font-weight: 600;
}

.vpl__subtitle a {
    color: #1935B3;
    font-weight: 600;
    text-decoration: underline;
    transition: color 0.2s;
}

.vpl__subtitle a:hover {
    color: #111;
}

/* 3-COLUMN PRODUCT GRID */
.vpl__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 30px;
    padding: 10px 20px;
    max-width: 1160px;
}

/* TABLET: 2 columns */
@media (max-width: 991px) {
    .vpl__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }
}

/* MOBILE: 1 column */
@media (max-width: 575px) {
    .vpl {
        padding: 0px 0;
    }
    .vpl__title {
        margin-bottom: 12px;
    }
    .vpl__subtitle {
        margin-bottom: 30px;
        font-size: 14px;
    }
    .vpl__grid {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 10px 16px;
    }
}

/* PRODUCT CARD (Entirely Clickable) */
.vpl__card {
    position: relative;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    transition: transform 300ms ease, box-shadow 300ms ease, border-color 300ms ease;
    display: flex;
    flex-direction: column;
    text-decoration: none; /* Removes link underline */
	border: 1px solid #e5e7eb;
}

.vpl__card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.1);
    border-color: #ddd;
}

.vpl__badge {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 2;
    background: #1a1a1a;
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 6px;
    text-transform: uppercase;
}

.vpl__img {
    display: block;
    aspect-ratio: 1 / 1;
    background: #f5f5f5;
    overflow: hidden;
	border-bottom: 1px solid #e5e7eb;
}

.vpl__img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 0;
    transition: transform 300ms ease;
}

.vpl__card:hover .vpl__img img {
    transform: scale(1.05);
}

.vpl__info {
    padding: 18px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.vpl__name {
    font-size: 14px;
    font-weight: 600;
    line-height: 1.4;
    margin: 0 0 10px;
    color: #222;
    min-height: 40px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.vpl__price {
    margin-bottom: 0;
}

.vpl__mrp {
    display: block;
    font-size: 11px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 3px;
}

.vpl__price-row {
    display: flex;
    align-items: baseline;
    gap: 8px;
    flex-wrap: wrap;
}

.vpl__current {
    font-size: 18px;
    font-weight: 700;
    color: #111;
}

.vpl__original {
    font-size: 13px;
    color: #999;
    text-decoration: line-through;
}

.vpl__save {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #c41e3a;
    margin-top: 3px;
}
';

    wp_register_style('vpl-grid-css', false);
    wp_enqueue_style('vpl-grid-css');
    wp_add_inline_style('vpl-grid-css', $css);
});
