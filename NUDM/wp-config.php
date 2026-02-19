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
define( 'DB_NAME', 'nudmwp_new' );

/** Database username */
define( 'DB_USER', 'NUDM' );

/** Database password */
define( 'DB_PASSWORD', 'nudm@123' );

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
define( 'AUTH_KEY',         '@ ()ff.uwX(dIP-tb:D^@ &n95^he/zEz&Jjz$d&c{EH+V-H%[Ydnd6[[,?bPh_:' );
define( 'SECURE_AUTH_KEY',  'M;b!&&U&+JWh>@|J,g6~*`FW=-5zFU)]-Z`6[<Y!~qj/ww|vtPwJup:9@@OTeDE@' );
define( 'LOGGED_IN_KEY',    'SR(qCBfK`l-z~hTSp+RIiSWok=l06$U@{?p{L<_E24yi3sg#rvWyZ`mQr)*}QA3>' );
define( 'NONCE_KEY',        '%ZKcU/qpa#K8[S0Ml>V%my&gaj,IsBCtHlgN|vv?$=mJLAm}~?$:o&hb&&U#X0NS' );
define( 'AUTH_SALT',        'r8%:.|urP9mMD;`ijE@T?dbyqfZ<)92-zWympbt2njtX_n=wK3!68GGuONe4/L6w' );
define( 'SECURE_AUTH_SALT', 'vHvhachOYmRTE5D$]8B=*.5Xm!=9F]K3j(he_.P%_oR(gh7F>3[*<|wuIgUh,Xe!' );
define( 'LOGGED_IN_SALT',   ':;55(v*(Su6s`efyA:aZXChJ`sCCe.kvdD%}1E*E,ZVlQmMoCVc#6glVZl<(#6Sc' );
define( 'NONCE_SALT',       '1iN7ps/T:joXamqr8B[M%/?p)z9/K3oz6j.eT`#.GnE#5&5Ub^{Pa,lJqgd/u,k#' );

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

define('WP_MEMORY_LIMIT', '512M');
define( 'WP_DEBUG', false );
define('WP_HTTP_BLOCK_EXTERNAL', false);
define( 'FS_METHOD', 'direct' );
define('FORCE_SSL_ADMIN', true);
define('DISALLOW_UNFILTERED_HTML', true);
define('COOKIE_SECURE', true);
define('COOKIE_HTTPONLY', true);
define('COOKIE_SAMESITE', 'Strict');


// Force SameSite cookie attribute
if (PHP_VERSION_ID >= 70300) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

/* Add any custom values between this line and the "stop editing" line. */



//define( 'DUPLICATOR_AUTH_KEY', 'X$ZaiLt%OuIa%~mx2<wYE<Va0oefa}uq?:LbIBZKljq_ra1U3XzR}cRI_(pD;%p}');
///define( 'DUPLICATOR_AUTH_KEY', 'K6mrOESg{=pNZ/%prifUD0-[-FF9-M$<)pb Q8;5J*Bfk+ w`6BqKZ|W3k[v)lU;' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
define( 'ABSPATH', __DIR__ . '/' );
}
 ///define( 'UPLOADS', 'wp-content/uploads' );
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
define('WP_HOME', 'https://www.nudm.mohua.gov.in');
define('WP_SITEURL', 'https://www.nudm.mohua.gov.in');
