<?php
/**
 * Plugin Name: NIUA Security Hardening
 * Description: Input sanitization and output escaping for Awesome Support
Version: 1.0.0
Author: Motshin Khan
Author URI: https://upyog-helpdesk.niua.org
License: GPLv2 or later
 */

// Sanitize ticket input
add_filter('wpas_open_ticket_data', 'secure_wpas_ticket_data');
function secure_wpas_ticket_data($data) {

    if (isset($data['title'])) {
        $data['title'] = sanitize_text_field($data['title']);
    }

    if (isset($data['message'])) {
        $data['message'] = sanitize_textarea_field($data['message']);
    }

    if (isset($data['client_email'])) {
        $data['client_email'] = sanitize_email($data['client_email']);
    }

    return $data;
}

// Escape output
add_filter('the_content', 'wpas_escape_ticket_output', 1);
function wpas_escape_ticket_output($content) {
    if (is_singular('ticket')) {
        return wp_kses_post($content);
    }
    return $content;
}
