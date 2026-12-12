<?php
/**
 * ACCOUNT – My Account, part 10: Security (password) tab.
 * Loaded by sections/account-page.php (the [valance_account] section); see that file for the overview.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// SECURITY TAB
// ============================================

function valance_tab_security() {
    $user = wp_get_current_user();
    $error = $success = '';
    
    if (isset($_POST['change_pw']) && wp_verify_nonce($_POST['pw_nonce'], 'change_pw')) {
        if (!wp_check_password($_POST['current_pw'], $user->user_pass, $user->ID)) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($_POST['new_pw']) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($_POST['new_pw'] !== $_POST['confirm_pw']) {
            $error = 'Passwords do not match.';
        } else {
            wp_set_password($_POST['new_pw'], $user->ID);
            wp_logout();
            wp_redirect(add_query_arg('pw_changed', '1', wp_login_url()));
            exit;
        }
    }

    ob_start();
    ?>
    <div class="vac-security">
        <div class="vac-page-header">
            <h2>Security</h2>
            <p>Keep your account secure</p>
        </div>

        <?php if ($error) : ?>
            <div class="vac-notice vac-notice-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="vac-card">
            <h2>Change Password</h2>
            <form method="post" class="vac-form">
                <?php wp_nonce_field('change_pw', 'pw_nonce'); ?>
                
                <div class="vac-field">
                    <label>Current Password</label>
                    <div class="vac-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <input type="password" name="current_pw" required>
                    </div>
                </div>
                
                <div class="vac-field">
                    <label>New Password</label>
                    <div class="vac-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <input type="password" name="new_pw" id="newPw" required minlength="8">
                    </div>
                    <div class="vac-pw-strength"><div class="vac-pw-bar"></div></div>
                </div>
                
                <div class="vac-field">
                    <label>Confirm New Password</label>
                    <div class="vac-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <input type="password" name="confirm_pw" required>
                    </div>
                </div>

                <div class="vac-pw-hints">
                    <span>Password must contain:</span>
                    <ul>
                        <li>At least 8 characters</li>
                        <li>Mix of letters and numbers</li>
                    </ul>
                </div>
                
                <button type="submit" name="change_pw" class="vac-btn vac-btn-primary">Update Password</button>
            </form>
        </div>

        <div class="vac-card">
            <h2>Account Activity</h2>
            <p class="vac-activity-info">
                <strong>Last login:</strong> <?php echo date('F j, Y \a\t g:i A'); ?><br>
                <strong>Member since:</strong> <?php echo date('F j, Y', strtotime($user->user_registered)); ?>
            </p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
