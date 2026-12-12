<?php
/**
 * ACCOUNT – My Account, part 05: Orders tab and single order view.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// ORDERS TAB
// ============================================

function valance_tab_orders() {
    $user = wp_get_current_user();
    
    // Single order view
    if (isset($_GET['view'])) {
        return valance_single_order(intval($_GET['view']));
    }
    
    $page = max(1, isset($_GET['pg']) ? intval($_GET['pg']) : 1);
    $per_page = 8;
    $orders = wc_get_orders([
        'customer_id' => $user->ID,
        'limit' => $per_page,
        'offset' => ($page - 1) * $per_page,
        'orderby' => 'date',
        'order' => 'DESC',
    ]);
    $total = wc_get_customer_order_count($user->ID);
    $pages = ceil($total / $per_page);

    ob_start();
    ?>
    <div class="vac-orders">
        <div class="vac-page-header">
            <h2>My Orders</h2>
            <p><?php echo $total; ?> order<?php echo $total !== 1 ? 's' : ''; ?> placed</p>
        </div>

        <?php if (!empty($orders)) : ?>
            <div class="vac-orders-list">
                <?php foreach ($orders as $order) : 
                    $items = $order->get_items();
                ?>
                    <div class="vac-order-card">
                        <div class="vac-order-card-header">
                            <div class="vac-order-card-meta">
                                <span class="vac-order-id">Order #<?php echo $order->get_order_number(); ?></span>
                                <span class="vac-order-date"><?php echo wc_format_datetime($order->get_date_created(), 'F j, Y'); ?></span>
                            </div>
                            <span class="vac-status vac-status--<?php echo $order->get_status(); ?>">
                                <?php echo wc_get_order_status_name($order->get_status()); ?>
                            </span>
                        </div>
                        
                        <div class="vac-order-card-items">
                            <?php 
                            $count = 0;
                            foreach ($items as $item) : 
                                if ($count >= 4) break;
                                $product = $item->get_product();
                                $count++;
                            ?>
                                <div class="vac-order-item-thumb" title="<?php echo esc_attr($item->get_name()); ?>">
                                    <?php echo $product ? $product->get_image('thumbnail') : wc_placeholder_img('thumbnail'); ?>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($items) > 4) : ?>
                                <div class="vac-order-item-more">+<?php echo count($items) - 4; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="vac-order-card-footer">
                            <div class="vac-order-total">
                                <span>Total</span>
                                <strong><?php echo $order->get_formatted_order_total(); ?></strong>
                            </div>
                            <div class="vac-order-actions">
                                <?php if (in_array($order->get_status(), ['processing', 'completed', 'shipped'])) : ?>
                                    <a href="?tab=tracking&order=<?php echo $order->get_id(); ?>" class="vac-btn vac-btn-outline vac-btn-sm">Track</a>
                                <?php endif; ?>
                                <a href="?tab=orders&view=<?php echo $order->get_id(); ?>" class="vac-btn vac-btn-primary vac-btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($pages > 1) : ?>
                <div class="vac-pagination">
                    <?php if ($page > 1) : ?>
                        <a href="?tab=orders&pg=<?php echo $page - 1; ?>" class="vac-page-btn">← Previous</a>
                    <?php endif; ?>
                    <span class="vac-page-info">Page <?php echo $page; ?> of <?php echo $pages; ?></span>
                    <?php if ($page < $pages) : ?>
                        <a href="?tab=orders&pg=<?php echo $page + 1; ?>" class="vac-page-btn">Next →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
        <?php else : ?>
            <div class="vac-empty-state">
                <div class="vac-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
                </div>
                <h3>No orders yet</h3>
                <p>Your order history will appear here</p>
                <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="vac-btn vac-btn-primary">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

function valance_single_order($order_id) {
    $order = wc_get_order($order_id);
    $user = wp_get_current_user();
    
    if (!$order || $order->get_customer_id() !== $user->ID) {
        return '<div class="vac-error">Order not found.</div>';
    }

    ob_start();
    ?>
    <div class="vac-order-detail">
        <a href="?tab=orders" class="vac-back-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Orders
        </a>

        <div class="vac-order-detail-header">
            <div>
                <h2>Order #<?php echo $order->get_order_number(); ?></h2>
                <p>Placed on <?php echo wc_format_datetime($order->get_date_created(), 'F j, Y \a\t g:i A'); ?></p>
            </div>
            <span class="vac-status vac-status--<?php echo $order->get_status(); ?> vac-status--lg">
                <?php echo wc_get_order_status_name($order->get_status()); ?>
            </span>
        </div>

        <!-- Progress -->
        <div class="vac-order-progress">
            <?php
            $steps = [
                ['id' => 'placed', 'label' => 'Order Placed', 'done' => true],
                ['id' => 'confirmed', 'label' => 'Confirmed', 'done' => in_array($order->get_status(), ['processing', 'completed', 'shipped'])],
                ['id' => 'shipped', 'label' => 'Shipped', 'done' => in_array($order->get_status(), ['completed', 'shipped'])],
                ['id' => 'delivered', 'label' => 'Delivered', 'done' => $order->get_status() === 'completed'],
            ];
            foreach ($steps as $i => $step) :
            ?>
                <div class="vac-progress-step <?php echo $step['done'] ? 'done' : ''; ?>">
                    <div class="vac-progress-dot"><?php echo $step['done'] ? '✓' : ($i + 1); ?></div>
                    <span><?php echo $step['label']; ?></span>
                </div>
                <?php if ($i < count($steps) - 1) : ?>
                    <div class="vac-progress-line <?php echo $step['done'] && $steps[$i+1]['done'] ? 'done' : ($step['done'] ? 'active' : ''); ?>"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Items -->
        <div class="vac-card">
            <h3>Items Ordered</h3>
            <div class="vac-order-items">
                <?php foreach ($order->get_items() as $item) : 
                    $product = $item->get_product();
                ?>
                    <div class="vac-order-item">
                        <div class="vac-order-item-img">
                            <?php echo $product ? $product->get_image('thumbnail') : wc_placeholder_img('thumbnail'); ?>
                        </div>
                        <div class="vac-order-item-info">
                            <h4><?php echo $item->get_name(); ?></h4>
                            <span class="vac-order-item-qty">Qty: <?php echo $item->get_quantity(); ?></span>
                        </div>
                        <div class="vac-order-item-price">
                            <?php echo $order->get_formatted_line_subtotal($item); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Summary Grid -->
        <div class="vac-order-grid">
            <div class="vac-card">
                <h3>Shipping Address</h3>
                <address><?php echo $order->get_formatted_shipping_address() ?: $order->get_formatted_billing_address(); ?></address>
            </div>
            <div class="vac-card">
                <h3>Payment Method</h3>
                <p><?php echo $order->get_payment_method_title(); ?></p>
            </div>
            <div class="vac-card">
                <h3>Order Summary</h3>
                <div class="vac-summary">
                    <div class="vac-summary-row">
                        <span>Subtotal</span>
                        <span><?php echo wc_price($order->get_subtotal()); ?></span>
                    </div>
                    <?php if ($order->get_shipping_total() > 0) : ?>
                        <div class="vac-summary-row">
                            <span>Shipping</span>
                            <span><?php echo wc_price($order->get_shipping_total()); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($order->get_total_discount() > 0) : ?>
                        <div class="vac-summary-row vac-discount">
                            <span>Discount</span>
                            <span>-<?php echo wc_price($order->get_total_discount()); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="vac-summary-row vac-total">
                        <span>Total</span>
                        <span><?php echo $order->get_formatted_order_total(); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="vac-order-detail-actions">
            <?php if (in_array($order->get_status(), ['processing', 'completed', 'shipped'])) : ?>
                <a href="?tab=tracking&order=<?php echo $order->get_id(); ?>" class="vac-btn vac-btn-primary">Track Shipment</a>
            <?php endif; ?>
            <a href="mailto:support@valance.com?subject=Order%20<?php echo $order->get_order_number(); ?>" class="vac-btn vac-btn-outline">Need Help?</a>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
