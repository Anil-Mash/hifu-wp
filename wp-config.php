<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'hifu' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '256M');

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
define( 'AUTH_KEY',         'YIM]Bvv).8;5w_ e,K6MB`{p#qzWI]f;[zc#A@)]WuDLnppH>(q4Tcb*$^U;sQMm' );
define( 'SECURE_AUTH_KEY',  'Ue#Clbe|&_1LQZ4Tb?PwG8%3ZKvWvo9lXO)ly=Oi,E,>=0dwn9r9trl-5_b_)#+F' );
define( 'LOGGED_IN_KEY',    'aF[L;,aRF6&Y@RQ]jW&C6d{dQIO72HLm;bBk0gbrQES]1/dQSYmoH*/GvOGP`=DA' );
define( 'NONCE_KEY',        ',kq.|L-W]}HfpDQD$eoK(sG _Wxr52(lo^Ydw&PduGQ)YLyM{bq+x7wz,9,cNGP}' );
define( 'AUTH_SALT',        'piM>6;.?,7<DPOTz Lj4QI5S?PZCp/BU5L6qy3[/H@zp@[_uUq=J]dEqql0iMuHE' );
define( 'SECURE_AUTH_SALT', '=vf2(}qAWMBDy~U7H6i8NG!Hb863i<$o=~qqw>o:ky]2eDGfV!OA;Z&.gmfmZj9N' );
define( 'LOGGED_IN_SALT',   'X$E8>monZ/<s_jD)l!-<:)+BQY~TB]SrO7M1^zh9+~]8e#;M~&L~*]Cm74lQoQPj' );
define( 'NONCE_SALT',       '7ODJLG_l)>-WVq&v/%:gFm`1sW3o^.3:Tsk,3(#{Y-rP$#);Edc,D9K}YoixGbBm' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
