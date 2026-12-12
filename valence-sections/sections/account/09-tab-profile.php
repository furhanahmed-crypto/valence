<?php
/**
 * ACCOUNT – My Account, part 09: Profile settings tab.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// PROFILE TAB
// ============================================

function valance_tab_profile() {
    $user = wp_get_current_user();
    $user_id = $user->ID;
    
    // Handle save
    if (isset($_POST['save_profile']) && wp_verify_nonce($_POST['profile_nonce'], 'save_profile')) {
        wp_update_user([
            'ID' => $user_id,
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'display_name' => sanitize_text_field($_POST['display_name']),
        ]);
        update_user_meta($user_id, 'billing_phone', sanitize_text_field($_POST['phone']));
        $user = wp_get_current_user();
        echo '<div class="vac-notice vac-notice-success">Profile updated!</div>';
    }

    ob_start();
    ?>
    <div class="vac-profile">
        <div class="vac-page-header">
            <h2>Profile Settings</h2>
            <p>Manage your account information</p>
        </div>

        <div class="vac-card">
            <div class="vac-profile-header">
                <div class="vac-profile-avatar">
                    <?php echo get_avatar($user_id, 100); ?>
                </div>
                <div class="vac-profile-avatar-info">
                    <h3><?php echo esc_html( $user->display_name ); ?></h3>
                </div>
            </div>

            <form method="post" class="vac-form">
                <?php wp_nonce_field('save_profile', 'profile_nonce'); ?>
                
                <div class="vac-field-grid">
                    <div class="vac-field">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="<?php echo esc_attr($user->first_name); ?>" required>
                    </div>
                    <div class="vac-field">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="<?php echo esc_attr($user->last_name); ?>" required>
                    </div>
                </div>
                
                <div class="vac-field">
                    <label>Display Name</label>
                    <input type="text" name="display_name" value="<?php echo esc_attr($user->display_name); ?>" required>
                </div>
                
                <div class="vac-field">
                    <label>Email Address</label>
                    <input type="email" value="<?php echo esc_attr($user->user_email); ?>" disabled>
                    <span class="vac-field-hint">Contact support to change email</span>
                </div>
                
                <div class="vac-field">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" value="<?php echo esc_attr(get_user_meta($user_id, 'billing_phone', true)); ?>">
                </div>
                
                <button type="submit" name="save_profile" class="vac-btn vac-btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
