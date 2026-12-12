<?php
/**
 * ACCOUNT – My Account, part 07: Wishlist tab.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// WISHLIST TAB
// ============================================

function valance_tab_wishlist() {
    $user_id = get_current_user_id();
    $wishlist = get_user_meta($user_id, 'valance_wishlist', true) ?: [];

    ob_start();
    ?>
    <div class="vac-wishlist">
        <div class="vac-page-header">
            <h2>My Wishlist</h2>
            <p><?php echo count($wishlist); ?> item<?php echo count($wishlist) !== 1 ? 's' : ''; ?> saved</p>
        </div>

        <?php if (!empty($wishlist)) : ?>
            <div class="vac-wishlist-grid">
                <?php foreach ($wishlist as $pid) : 
                    $product = wc_get_product($pid);
                    if (!$product || !$product->is_visible()) continue;
                ?>
                    <div class="vac-wishlist-item" data-id="<?php echo $pid; ?>">
                        <button class="vac-wishlist-remove" data-id="<?php echo $pid; ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                        <a href="<?php echo $product->get_permalink(); ?>" class="vac-wishlist-img">
                            <?php echo $product->get_image('woocommerce_thumbnail'); ?>
                        </a>
                        <div class="vac-wishlist-info">
                            <h3><a href="<?php echo $product->get_permalink(); ?>"><?php echo $product->get_name(); ?></a></h3>
                            <div class="vac-wishlist-price"><?php echo $product->get_price_html(); ?></div>
                            <?php if ($product->is_in_stock()) : ?>
                                <button class="vac-btn vac-btn-primary vac-btn-sm vac-add-cart" data-id="<?php echo $pid; ?>">Add to Cart</button>
                            <?php else : ?>
                                <span class="vac-out-stock">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="vac-empty-state">
                <div class="vac-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                </div>
                <h3>Your wishlist is empty</h3>
                <p>Save items you love for later</p>
                <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="vac-btn vac-btn-primary">Explore Products</a>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
