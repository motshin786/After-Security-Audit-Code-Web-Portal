<?php
/**
 * Plugin Name: Security Headers Hardening
 * Description: Adds essential HTTP security headers to mitigate XSS, Clickjacking, MIME sniffing and related attacks.
Version: 1.0.0
Author: Motshin Khan
Author URI: https://upyog-helpdesk.niua.org
License: GPLv2 or later
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('send_headers', function () {

    /* 🔐 Prevent MIME sniffing */
    header('X-Content-Type-Options: nosniff');

    /* 🛡️ XSS Protection */
    header('X-XSS-Protection: 1; mode=block');

    /* 🧱 Clickjacking Protection */
    header('X-Frame-Options: SAMEORIGIN');

    /* 🧠 Modern Security */
    header("Content-Security-Policy: frame-ancestors 'self'");

});
