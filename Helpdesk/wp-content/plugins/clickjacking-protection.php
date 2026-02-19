<?php
/**
 * Plugin Name: Clickjacking Protection
 * Description: Adds X-Frame-Options header to prevent clickjacking attacks.
Version: 1.0.0
Author: Motshin Khan
Author URI: https://upyog-helpdesk.niua.org
License: GPLv2 or later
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
