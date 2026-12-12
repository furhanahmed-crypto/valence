<?php
/**
 * ACCOUNT – My Account, part 06: Order tracking tab.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// TRACKING TAB
// ============================================

function valance_tab_tracking() {
    $user = wp_get_current_user();
    $order_id = isset($_GET['order']) ? intval($_GET['order']) : 0;
    $recent = wc_get_orders(['customer_id' => $user->ID, 'status' => ['processing', 'on-hold', 'shipped'], 'limit' => 5]);

    ob_start();
    ?>
    <div class="vac-tracking">
        <div class="vac-page-header">
            <h2>Track Your Order</h2>
            <p>Enter your order number to track your shipment</p>
        </div>

        <div class="vac-tracking-search">
            <div class="vac-input-wrap vac-input-lg">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="vacTrackInput" placeholder="Enter Order ID (e.g., 12345)" value="<?php echo $order_id; ?>">
                <button type="button" id="vacTrackBtn" class="vac-btn vac-btn-primary">Track</button>
            </div>
        </div>

        <div id="vacTrackResult">
            <?php if ($order_id) : 
                $order = wc_get_order($order_id);
                if ($order && $order->get_customer_id() === $user->ID) :
                    $tracking = get_post_meta($order_id, '_tracking_number', true);
                    $carrier = get_post_meta($order_id, '_shipping_carrier', true);
            ?>
                <div class="vac-tracking-result">
                    <div class="vac-tracking-header">
                        <div>
                            <h2>Order #<?php echo $order->get_order_number(); ?></h2>
                            <p><?php echo wc_format_datetime($order->get_date_created(), 'F j, Y'); ?></p>
                        </div>
                        <span class="vac-status vac-status--<?php echo $order->get_status(); ?>">
                            <?php echo wc_get_order_status_name($order->get_status()); ?>
                        </span>
                    </div>

                    <?php if ($tracking) : ?>
                        <div class="vac-tracking-info">
                            <div class="vac-tracking-info-item">
                                <span class="vac-label">Carrier</span>
                                <span class="vac-value"><?php echo $carrier ?: 'Standard Shipping'; ?></span>
                            </div>
                            <div class="vac-tracking-info-item">
                                <span class="vac-label">Tracking Number</span>
                                <span class="vac-value"><?php echo $tracking; ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="vac-timeline">
                        <div class="vac-timeline-item done">
                            <div class="vac-timeline-dot">✓</div>
                            <div class="vac-timeline-content">
                                <strong>Order Placed</strong>
                                <span><?php echo wc_format_datetime($order->get_date_created(), 'M j, Y - g:i A'); ?></span>
                            </div>
                        </div>
                        <div class="vac-timeline-item <?php echo in_array($order->get_status(), ['processing', 'completed']) ? 'done' : ''; ?>">
                            <div class="vac-timeline-dot"><?php echo in_array($order->get_status(), ['processing', 'completed']) ? '✓' : ''; ?></div>
                            <div class="vac-timeline-content">
                                <strong>Order Confirmed</strong>
                                <span>Your order is being prepared</span>
                            </div>
                        </div>
                        <div class="vac-timeline-item <?php echo $order->get_status() === 'completed' ? 'done' : ''; ?>">
                            <div class="vac-timeline-dot"><?php echo $order->get_status() === 'completed' ? '✓' : ''; ?></div>
                            <div class="vac-timeline-content">
                                <strong>Shipped</strong>
                                <span>On its way to you</span>
                            </div>
                        </div>
                        <div class="vac-timeline-item <?php echo $order->get_status() === 'completed' ? 'done' : ''; ?>">
                            <div class="vac-timeline-dot"><?php echo $order->get_status() === 'completed' ? '✓' : ''; ?></div>
                            <div class="vac-timeline-content">
                                <strong>Delivered</strong>
                                <span>Package delivered</span>
                            </div>
                        </div>
                    </div>

                    <div class="vac-tracking-address">
                        <strong>Delivering to:</strong>
                        <address><?php echo $order->get_formatted_shipping_address() ?: $order->get_formatted_billing_address(); ?></address>
                    </div>
                </div>
            <?php else : ?>
                <div class="vac-error-msg">Order not found or you don't have access.</div>
            <?php endif; endif; ?>
        </div>

        <?php if (!empty($recent) && !$order_id) : ?>
            <div class="vac-section">
                <h2>Orders In Transit</h2>
                <div class="vac-transit-list">
                    <?php foreach ($recent as $o) : ?>
                        <a href="?tab=tracking&order=<?php echo $o->get_id(); ?>" class="vac-transit-item">
                            <div class="vac-transit-info">
                                <span class="vac-transit-id">#<?php echo $o->get_order_number(); ?></span>
                                <span class="vac-transit-date"><?php echo wc_format_datetime($o->get_date_created(), 'M j'); ?></span>
                            </div>
                            <span class="vac-status vac-status--<?php echo $o->get_status(); ?>">
                                <?php echo wc_get_order_status_name($o->get_status()); ?>
                            </span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
