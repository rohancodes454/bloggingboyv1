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
define( 'DB_NAME', 'bloggingboy' );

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
define( 'AUTH_KEY',         'Y@_6[wnb}E1{Rm@WnJ0IjFCM`[%#y|psMrd(jrk/vw!5,n<2oTQD!}~Mk N-)-)h' );
define( 'SECURE_AUTH_KEY',  'Pp0D($?&<S#zz~]R K/|{PQuE3?~G.`9s8?3RR{?Mk+z7&flu]2UUFoPi:=X|w&]' );
define( 'LOGGED_IN_KEY',    'v*OE_-^I3B;1[P[yP(#6Wk|PxieQ9r;b|x;P8lAan<I8VWSB&p/Ghf1nq{%/Wi4J' );
define( 'NONCE_KEY',        'rw-!]%aIXA32lqyy| $ -;i_[WI>|,s^aH+Th]Ya$0iIQ).DNW.._ ,d_|w/ACX_' );
define( 'AUTH_SALT',        ' )rdsy?&{HSU/tQ%*P73%BE&O2TdJEJu`6bUT_|x&?26n$JeM$x5_ftL?i|)aF==' );
define( 'SECURE_AUTH_SALT', 'JJ;DY8M~R1D&!]&bnZPfv>aA/,BAsowuM6b5s~Kj, Qk.TM_-e]c)$2(L#`[Gto[' );
define( 'LOGGED_IN_SALT',   'P)5=@xiI+iNpE2b3@zfq#ff3_NO=GT>BTo=[7!ZmDRr=I`2tG|~Sk_<_HoCDogc#' );
define( 'NONCE_SALT',       'oge%YP=P)}2,3j:ht~Y=ue+.LVGV0&^=gK.gJBU<`V#%+:;i&sv~cY$X1_iO*9py' );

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
