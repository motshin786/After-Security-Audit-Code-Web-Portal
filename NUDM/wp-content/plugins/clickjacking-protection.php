<?php
/**
 * Plugin Name: Clickjacking Protection
 * Description: Adds X-Frame-Options header to prevent clickjacking attacks.
 * Version: 1.0
 * Author: Security Team
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('send_headers', function () {

    // Prevent framing completely
    header('X-Frame-Options: SAMEORIGIN');

    // Extra modern protection (optional but recommended)
    header("Content-Security-Policy: frame-ancestors 'self'");
});
