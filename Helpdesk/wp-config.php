<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'Helpdesk' );

/** Database username */
define( 'DB_USER', 'Helpdesk' );

/** Database password */
define( 'DB_PASSWORD', 'Upyog-Helpdesk@123' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '7iP5Lq0%`qv]-ss({&jT~#ec(brs>zwm1X1TnDd+ P)hx,?]>rgXRM-C;i?rjWR@' );
define( 'SECURE_AUTH_KEY',  'vNU~mq4?64#%{=3P@jYt4C*#a}LEj%^z7,>AN^afa,~P]:1Kc0~k:_>QD<o%:)&`' );
define( 'LOGGED_IN_KEY',    '+*qnuiN1fZ,qj>,P)!WY8Vg7O^H,6FwUcpXP=]J8iuykk3Kn-:n>eS+fTk`:owgS' );
define( 'NONCE_KEY',        'D?<uJ81[.r7)udF;h@{/+H&gjG4<;+I/Zts!3B)6~O2*Uq7Wy8Rf(& 77n9Z:&T6' );
define( 'AUTH_SALT',        'J*WI!KhI]g/{-Hk+&4Q>b0e1!k)EyT|tFsYCKgAeF Y1xsCs1@q}(zPCk@7#~B&C' );
define( 'SECURE_AUTH_SALT', 'Oo>9 po(EF^sX`byypR+K7+I?lTcIYSd1J0H-IpW/#AsON398$k5XGqJ}ph)e)(K' );
define( 'LOGGED_IN_SALT',   '2kWKT5W!25a8(o0vm>{YNKT&J12`zU(6.nA<`/t_r k&[#e.v/u|OQVi86-*G8J ' );
define( 'NONCE_SALT',       ':uDLlg,jhPHc#l6S^em /:duVRS.%D~i[~6#>PRU*)q ^?C0ukWj?AsGCFm<D_)8' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
/* Debug settings */
/* Debug */
define('WP_DEBUG', false);
define('WP_DEBUG_LOG', false);
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);

/* File system */
define('FS_METHOD', 'direct');

/* Security */
define('DISALLOW_UNFILTERED_HTML', true);

define('FORCE_SSL_ADMIN', true);
define('FORCE_SSL_LOGIN', true);

define('COOKIE_SECURE', true);
define('COOKIE_HTTPONLY', true);
define('COOKIE_SAMESITE', 'Lax');

define('COOKIEPATH', '/');
define('SITECOOKIEPATH', '/');



/*
 * WordPress compatible SameSite
 * STRICT breaks wp-login redirect
 */
define('COOKIE_SAMESITE', 'Lax');

/* Cookie Path */
define('COOKIEPATH', '/');
define('SITECOOKIEPATH', '/');

/* HTTPS fix for proxy / load balancer */
if (
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'
) {
    $_SERVER['HTTPS'] = 'on';
}




/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
