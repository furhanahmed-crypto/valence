<?php
/**
 * ACCOUNT – My Account, part 11: AJAX handlers: wishlist toggle, login, register.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// AJAX HANDLERS
// ============================================

// Wishlist toggle
add_action('wp_ajax_vac_wishlist', function() {
    $pid = intval($_POST['product_id']);
    $uid = get_current_user_id();
    if (!$uid || !$pid) wp_send_json_error();
    
    $list = get_user_meta($uid, 'valance_wishlist', true) ?: [];
    
    if (in_array($pid, $list)) {
        $list = array_diff($list, [$pid]);
        $action = 'removed';
    } else {
        $list[] = $pid;
        $action = 'added';
    }
    
    update_user_meta($uid, 'valance_wishlist', array_values($list));
    wp_send_json_success(['action' => $action, 'count' => count($list)]);
});

// Login
add_action('wp_ajax_nopriv_vac_login', function() {
    check_ajax_referer('vac_login', 'vac_login_nonce');
    
    $user = wp_signon([
        'user_login' => sanitize_text_field($_POST['user_login']),
        'user_password' => $_POST['user_password'],
        'remember' => !empty($_POST['remember']),
    ], is_ssl());
    
    if (is_wp_error($user)) {
        wp_send_json_error($user->get_error_message());
    }
    wp_send_json_success(['redirect' => valance_vac_myaccount_url(false)]);
});

// Register
add_action('wp_ajax_nopriv_vac_register', function() {
    check_ajax_referer('vac_register', 'vac_register_nonce');
    
    $email = sanitize_email($_POST['user_email']);
    if (!is_email($email)) wp_send_json_error('Invalid email');
    if (email_exists($email)) wp_send_json_error('Email already registered');
    
    $uid = wp_create_user($email, $_POST['user_password'], $email);
    if (is_wp_error($uid)) wp_send_json_error($uid->get_error_message());
    
    wp_update_user([
        'ID' => $uid,
        'first_name' => sanitize_text_field($_POST['first_name']),
        'last_name' => sanitize_text_field($_POST['last_name']),
        'display_name' => sanitize_text_field($_POST['first_name'] . ' ' . $_POST['last_name']),
    ]);
    
    update_user_meta($uid, 'billing_phone', sanitize_text_field($_POST['phone']));
    update_user_meta($uid, 'billing_email', $email);
    
    wp_set_auth_cookie($uid);
    valance_vac_flag_welcome_banner($uid);
    wp_send_json_success(['redirect' => valance_vac_myaccount_url(true)]);
});
