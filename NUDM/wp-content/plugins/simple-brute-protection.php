<?php
/*
Plugin Name: Simple Brute Force Protection
Description: Blocks IP after 5 failed login attempts.
Version: 1.0
Author: Motshin Khan
*/

if (!defined('ABSPATH')) exit;

define('SBP_MAX_ATTEMPTS', 5);
define('SBP_BLOCK_TIME', 15 * 60); // 15 minutes

function sbp_get_ip() {
    return $_SERVER['REMOTE_ADDR'];
}

function sbp_failed_login($username) {
    $ip = sbp_get_ip();
    $attempts = get_transient('sbp_attempts_' . $ip);
    $attempts = $attempts ? $attempts + 1 : 1;

    set_transient('sbp_attempts_' . $ip, $attempts, SBP_BLOCK_TIME);

    if ($attempts >= SBP_MAX_ATTEMPTS) {
        set_transient('sbp_blocked_' . $ip, time(), SBP_BLOCK_TIME);
    }

    // Log failed login attempt
    error_log("Failed login from IP: $ip | Username: $username");
}
add_action('wp_login_failed', 'sbp_failed_login');

function sbp_check_block() {
    $ip = sbp_get_ip();
    $blocked = get_transient('sbp_blocked_' . $ip);

    if ($blocked) {
        wp_die('Too many failed attempts. Try again after 15 minutes.');
    }
}
add_action('login_init', 'sbp_check_block');

function sbp_success_login($user_login, $user) {
    $ip = sbp_get_ip();
    delete_transient('sbp_attempts_' . $ip);
}
add_action('wp_login', 'sbp_success_login', 10, 2);
