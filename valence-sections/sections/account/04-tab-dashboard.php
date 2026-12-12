<?php
/**
 * ACCOUNT – My Account, part 04: Dashboard tab.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// DASHBOARD TAB
// ============================================

function valance_tab_dashboard() {
    $user = wp_get_current_user();
    $orders = wc_get_orders(['customer_id' => $user->ID, 'limit' => 3, 'orderby' => 'date', 'order' => 'DESC']);
    $total_orders = wc_get_customer_order_count($user->ID);
    $total_spent = wc_get_customer_total_spent($user->ID);
    $pending = wc_get_orders(['customer_id' => $user->ID, 'status' => ['processing'], 'limit' => -1]);

    $show_onboarding = false;
    if ( get_user_meta( $user->ID, 'vac_show_welcome_onboarding', true ) || isset( $_GET['vac_welcome'] ) ) {
        $show_onboarding = true;
        delete_user_meta( $user->ID, 'vac_show_welcome_onboarding' );
    }

    ob_start();
    ?>
    <div class="vac-dashboard">
        <?php if ( $show_onboarding ) : ?>
        <div class="vac-onboarding" role="status">
            <div class="vac-onboarding-inner">
                <div class="vac-onboarding-text">
                    <strong><?php echo esc_html( __( 'Welcome to your account', 'woocommerce' ) ); ?></strong>
                    <p><?php echo esc_html( __( 'Track orders, manage addresses, and shop faster next time. Use the shortcuts below to get started.', 'woocommerce' ) ); ?></p>
                </div>
                <a class="vac-onboarding-dismiss" href="<?php echo esc_url( remove_query_arg( 'vac_welcome' ) ); ?>"><?php echo esc_html( __( 'Dismiss', 'woocommerce' ) ); ?></a>
            </div>
        </div>
        <?php endif; ?>
        <div class="vac-welcome">
            <div class="vac-welcome-text">
                <span class="vac-greeting"><?php echo valance_get_greeting(); ?></span>
                <h2><?php echo esc_html($user->first_name ?: $user->display_name); ?></h2>
                <p>Here's what's happening with your account today.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="vac-stats">
            <div class="vac-stat">
                <div class="vac-stat-icon" style="--c:#6366f1">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
                </div>
                <div class="vac-stat-content">
                    <span class="vac-stat-value"><?php echo $total_orders; ?></span>
                    <span class="vac-stat-label">Total Orders</span>
                </div>
            </div>
            <div class="vac-stat">
                <div class="vac-stat-icon" style="--c:#f59e0b">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="vac-stat-content">
                    <span class="vac-stat-value"><?php echo count($pending); ?></span>
                    <span class="vac-stat-label">In Progress</span>
                </div>
            </div>
            <div class="vac-stat">
                <div class="vac-stat-icon" style="--c:#10b981">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
                <div class="vac-stat-content">
                    <span class="vac-stat-value"><?php echo wc_price($total_spent); ?></span>
                    <span class="vac-stat-label">Total Spent</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="vac-quick-actions">
            <a href="?tab=tracking" class="vac-quick-action">
                <div class="vac-qa-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <span>Track Order</span>
            </a>
            <a href="?tab=addresses" class="vac-quick-action">
                <div class="vac-qa-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <span>Addresses</span>
            </a>
            <a href="?tab=wishlist" class="vac-quick-action">
                <div class="vac-qa-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                </div>
                <span>Wishlist</span>
            </a>
            <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="vac-quick-action">
                <div class="vac-qa-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
                </div>
                <span>Shop Now</span>
            </a>
        </div>

        <!-- Recent Orders -->
        <div class="vac-section">
            <div class="vac-section-header">
                <h2>Recent Orders</h2>
                <a href="?tab=orders" class="vac-view-all">View All →</a>
            </div>
            
            <?php if (!empty($orders)) : ?>
                <div class="vac-orders-mini">
                    <?php foreach ($orders as $order) : 
                        $items = $order->get_items();
                        $first_item = reset($items);
                        $product = $first_item ? $first_item->get_product() : null;
                    ?>
                        <div class="vac-order-mini">
                            <div class="vac-order-mini-img">
                                <?php 
                                if ($product) {
                                    echo $product->get_image('thumbnail');
                                } else {
                                    echo wc_placeholder_img('thumbnail');
                                }
                                ?>
                                <?php if (count($items) > 1) : ?>
                                    <span class="vac-order-mini-more">+<?php echo count($items) - 1; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="vac-order-mini-info">
                                <span class="vac-order-mini-id">#<?php echo $order->get_order_number(); ?></span>
                                <span class="vac-order-mini-date"><?php echo wc_format_datetime($order->get_date_created(), 'M j, Y'); ?></span>
                            </div>
                            <div class="vac-order-mini-status">
                                <span class="vac-status vac-status--<?php echo $order->get_status(); ?>">
                                    <?php echo wc_get_order_status_name($order->get_status()); ?>
                                </span>
                            </div>
                            <div class="vac-order-mini-total">
                                <?php echo $order->get_formatted_order_total(); ?>
                            </div>
                            <a href="?tab=orders&view=<?php echo $order->get_id(); ?>" class="vac-order-mini-action">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="vac-empty-state">
                    <div class="vac-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
                    </div>
                    <h3>No orders yet</h3>
                    <p>When you place orders, they'll appear here</p>
                    <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="vac-btn vac-btn-primary">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

function valance_get_greeting() {
    $hour = current_time('G');
    if ($hour < 12) return 'Good morning,';
    if ($hour < 17) return 'Good afternoon,';
    return 'Good evening,';
}
