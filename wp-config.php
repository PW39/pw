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
define( 'DB_NAME', 'pw' );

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
define( 'AUTH_KEY',         '0_i686VkB=H>.?mO^>e~y[QUGlE,A1j<y{hS3CVpWcd~J7lL}m!^M.SK|Bli3s?(' );
define( 'SECURE_AUTH_KEY',  'StVxx(oYKbI2P`N~oU/=^mF3$102@[3Zmo~s~]tf d3:@Q#Y/K!!w0Kz&RkTan`F' );
define( 'LOGGED_IN_KEY',    'nrav-$!LaQ+& UF8OzXdNzrhbBYMp_h$2[S?jydo#$Jur0X:O.90{19RU}HIEzl{' );
define( 'NONCE_KEY',        'Op)](vt:`r/igCtXm67qH3vXLqIg& xAkL/QIH(YY|q*>$UZ;,kw|hRh}(>^HH:f' );
define( 'AUTH_SALT',        'Ke=&v^2Gyd79(p=D=6_MNS[:;NOGw^<-Hb^Hh-i`D`D![,Njbsc?f_Sb|Whh_Lk3' );
define( 'SECURE_AUTH_SALT', 'Q,Nj5KhOBa!!9j5>>TW6TDm8mh?QJg4:FJw$@@ya@%^a|gf<*AEb3*N%z~6=~I`&' );
define( 'LOGGED_IN_SALT',   '&c`zT(^6R}= +MXIYGkF-VC+0u3@l|&%wv[ms:e?<~ 1l0IC@aJ-,c `d>FaT?;6' );
define( 'NONCE_SALT',       '7^~`GHygU2p2wACj2bf9?q>jvtX8jOg^_P(>)0wptkg.7aQ+y0:WEkK,S^+GLeEG' );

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
