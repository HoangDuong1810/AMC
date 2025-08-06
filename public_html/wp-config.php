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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'amcjsced_wp_ggdhy' );

/** Database username */
define( 'DB_USER', 'amcjsced_wp_pg1tz' );

/** Database password */
define( 'DB_PASSWORD', '2x^fSYU5G92akbH?' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define('AUTH_KEY', '&5Fh1!-0ZxrmBy&V+1!wGbQaT(9cF6b2&7:3PD(ySiAP4B5z_n0837*ge#0(0AV+');
define('SECURE_AUTH_KEY', '_%[akK73vi74uZ/hMMI5g2x27/+8r+ne1R~f!fB2ST8s%bBVKyw1v*VghxU[QucJ');
define('LOGGED_IN_KEY', 'cNK#4&lu321-L+1;H3F_%1(xm1B6TI%*p3aF*p92H[tbn8fJX9qF:iM59[A:#z1~');
define('NONCE_KEY', '@Y6z80+3254O:&Si**n%2@T1!Hf:[]6Z;*@Ch48W@8;&Gs@Y~B)#0hKTs:~0t;*C');
define('AUTH_SALT', '0-cW3Y|#8Ii&D/C63hm/1:/s6Qq3;|)vV#7*dkKT:00zg1jD8t01byKBW63k16_#');
define('SECURE_AUTH_SALT', '2@W70!W7Pqz:OEM7I8ae+;(44u[7+2!_[0hKD3VQvBaqM/%a&s4Y(N[#[tz2XHU@');
define('LOGGED_IN_SALT', ';L]bO67Pl9U264:22lnfX~X-mTGH(7U74a3US(48!|~@FR|8]Oq3nrM+253BhDc+');
define('NONCE_SALT', 'X7eG5d5]1shZwyd|#7:7u38|_326l2V*__572!+5m5(O876E!q44/[1_05XR34SJ');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = '21u0WX3_';


/* Add any custom values between this line and the "stop editing" line. */

define('WP_ALLOW_MULTISITE', true);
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
