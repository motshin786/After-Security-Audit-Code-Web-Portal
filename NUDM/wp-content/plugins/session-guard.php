<?php
/*
Plugin Name: Session Guard – Cookie Copy Protection (FINAL)
Description: Allows first device login, blocks cookie-import login on other browsers
Author: Motshin Khan
Version: 1.0
*/

if (!defined('ABSPATH')) exit;

/**
 * Create device fingerprint (browser based)
 * ❗ IP intentionally NOT used (to avoid logout on refresh / network change)
 */
function sg_device_fingerprint() {
    return hash(
        'sha256',
        ($_SERVER['HTTP_USER_AGENT'] ?? '') .
        ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')
    );
}

/**
 * 1️⃣ FIRST LOGIN → register primary device
 */
add_action('wp_login', function ($login, $user) {

    // Already registered → DO NOTHING
    if (get_user_meta($user->ID, '_sg_primary_fp', true)) {
        return;
    }

    update_user_meta(
        $user->ID,
        '_sg_primary_fp',
        sg_device_fingerprint()
    );

}, 10, 2);

/**
 * 2️⃣ BLOCK cookie-import login (CORE FIX)
 */
add_action('init', function () {

    if (!is_user_logged_in()) return;

    // wp-login redirect safety
    if (isset($_GET['reauth']) || defined('DOING_AJAX')) return;

    $uid = get_current_user_id();

    $saved_fp   = get_user_meta($uid, '_sg_primary_fp', true);
    $current_fp = sg_device_fingerprint();

    // 🔥 Cookie copied to another browser
    if ($saved_fp && $saved_fp !== $current_fp) {

        // Destroy ONLY current (new) session
        wp_destroy_current_session();
        wp_clear_auth_cookie();

        wp_redirect(
            wp_login_url() . '?session=already-in-use'
        );
        exit;
    }
});
