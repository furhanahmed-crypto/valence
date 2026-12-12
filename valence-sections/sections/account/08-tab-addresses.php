<?php
/**
 * ACCOUNT – My Account, part 08: Addresses tab.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// ADDRESSES TAB
// ============================================

function valance_tab_addresses() {
    $user_id = get_current_user_id();
    
    // Handle save
    if (isset($_POST['save_address']) && wp_verify_nonce($_POST['addr_nonce'], 'save_addr')) {
        $type = sanitize_text_field($_POST['addr_type']);
        foreach (['first_name', 'last_name', 'company', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country', 'phone'] as $f) {
            update_user_meta($user_id, $type . '_' . $f, sanitize_text_field($_POST[$f] ?? ''));
        }
        echo '<div class="vac-notice vac-notice-success">Address saved successfully!</div>';
    }

    $editing = isset($_GET['edit']) ? sanitize_text_field($_GET['edit']) : '';
    
    ob_start();
    ?>
    <div class="vac-addresses">
        <div class="vac-page-header">
            <h2>My Addresses</h2>
            <p>Manage your shipping and billing addresses</p>
        </div>

        <?php if ($editing) : 
            $fields = [];
            foreach (['first_name', 'last_name', 'company', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country', 'phone'] as $f) {
                $fields[$f] = get_user_meta($user_id, $editing . '_' . $f, true);
            }
            $countries = WC()->countries->get_countries();
        ?>
            <a href="?tab=addresses" class="vac-back-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                Back
            </a>
            
            <div class="vac-card">
                <h2>Edit <?php echo ucfirst($editing); ?> Address</h2>
                <form method="post" class="vac-form">
                    <?php wp_nonce_field('save_addr', 'addr_nonce'); ?>
                    <input type="hidden" name="addr_type" value="<?php echo $editing; ?>">
                    
                    <div class="vac-field-grid">
                        <div class="vac-field">
                            <label>First Name *</label>
                            <input type="text" name="first_name" value="<?php echo esc_attr($fields['first_name']); ?>" required>
                        </div>
                        <div class="vac-field">
                            <label>Last Name *</label>
                            <input type="text" name="last_name" value="<?php echo esc_attr($fields['last_name']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="vac-field">
                        <label>Company (Optional)</label>
                        <input type="text" name="company" value="<?php echo esc_attr($fields['company']); ?>">
                    </div>
                    
                    <div class="vac-field">
                        <label>Phone *</label>
                        <input type="tel" name="phone" value="<?php echo esc_attr($fields['phone']); ?>" required>
                    </div>
                    
                    <div class="vac-field">
                        <label>Address Line 1 *</label>
                        <input type="text" name="address_1" value="<?php echo esc_attr($fields['address_1']); ?>" required>
                    </div>
                    
                    <div class="vac-field">
                        <label>Address Line 2</label>
                        <input type="text" name="address_2" value="<?php echo esc_attr($fields['address_2']); ?>">
                    </div>
                    
                    <div class="vac-field-grid">
                        <div class="vac-field">
                            <label>City *</label>
                            <input type="text" name="city" value="<?php echo esc_attr($fields['city']); ?>" required>
                        </div>
                        <div class="vac-field">
                            <label>State *</label>
                            <input type="text" name="state" value="<?php echo esc_attr($fields['state']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="vac-field-grid">
                        <div class="vac-field">
                            <label>Postcode *</label>
                            <input type="text" name="postcode" value="<?php echo esc_attr($fields['postcode']); ?>" required>
                        </div>
                        <div class="vac-field">
                            <label>Country *</label>
                            <select name="country" required>
                                <?php foreach ($countries as $code => $name) : ?>
                                    <option value="<?php echo $code; ?>" <?php selected($fields['country'], $code); ?>><?php echo $name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" name="save_address" class="vac-btn vac-btn-primary">Save Address</button>
                </form>
            </div>
        <?php else : ?>
            <div class="vac-address-grid">
                <?php foreach (['billing' => 'Billing Address', 'shipping' => 'Shipping Address'] as $type => $label) : 
                    $addr = [];
                    foreach (['first_name', 'last_name', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country'] as $f) {
                        $addr[$f] = get_user_meta($user_id, $type . '_' . $f, true);
                    }
                    $formatted = WC()->countries->get_formatted_address($addr);
                ?>
                    <div class="vac-card vac-address-card">
                        <div class="vac-address-header">
                            <h3><?php echo $label; ?></h3>
                            <a href="?tab=addresses&edit=<?php echo $type; ?>" class="vac-edit-btn">Edit</a>
                        </div>
                        <address>
                            <?php echo $formatted ?: '<span class="vac-no-addr">No address set</span>'; ?>
                        </address>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
