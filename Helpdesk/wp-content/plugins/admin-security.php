<?php
/**
 * Plugin Name: Admin Security Hardening
 * Description: Forces logout on browser back/refresh and prevents reuse of cached wp-admin pages.
 * Version: 1.0.0
 *Author: Motshin Khan
 * Author URI: https://upyog-helpdesk.niua.org
 * License: GPLv2 or later
 */

if (!defined('ABSPATH')) {
    exit;
}

/* --------------------------------------------------
 * 1. Disable ALL caching for wp-admin
 * -------------------------------------------------- */
add_action('init', function () {
    if (is_admin()) {
        nocache_headers();
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
});

/* --------------------------------------------------
 * 2. Enforce login + admin-only access
 * -------------------------------------------------- */
add_action('admin_init', function () {

    if (!is_user_logged_in()) {
        wp_safe_redirect(wp_login_url());
        exit;
    }

    if (!current_user_can('administrator')) {
        wp_logout();
        wp_die(
            'Sorry, you are not allowed to access this page.',
            'Unauthorized',
            ['response' => 403]
        );
    }
});

/* --------------------------------------------------
 * 3. AJAX logout handler
 * -------------------------------------------------- */
add_action('wp_ajax_force_admin_logout', function () {
    wp_logout();
    wp_send_json_success();
});

/* --------------------------------------------------
 * 4. Kill BACK / refresh reuse (ALL admin URLs)
 * -------------------------------------------------- */
add_action('admin_footer', function () {
    ?>
    <script>
        (function () {

            function forceLogout() {
                fetch(ajaxurl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'action=force_admin_logout'
                }).finally(function () {
                    window.location.replace('<?php echo esc_url(wp_login_url()); ?>');
                });
            }

            // Back button / BFCache detection
            window.addEventListener('pageshow', function (e) {
                if (e.persisted) {
                    forceLogout();
                }
            });

            // Hard refresh detection
            if (performance && performance.navigation.type === 2) {
                forceLogout();
            }

        })();
    </script>
    <?php
});
