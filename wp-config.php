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
define( 'DB_NAME', 'testrown' );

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
define( 'AUTH_KEY',         'C+~_s+mw;2@I/*{{tLa#hpu5Q34%*oF($RE]5/1=^%z&b;F:K9Rczq1-qpW!]qM]' );
define( 'SECURE_AUTH_KEY',  'e2t8r,v@r?(o@+c}=aZiP8)+ibp5aF7Bx(6dXX?e5d/(]Joy,~+Mx7>Me+#xtyn#' );
define( 'LOGGED_IN_KEY',    '^L/8(/wY%GIgaC=?9{Z[c9SE*R|xa-a4dA:5.7c>/~xjl@|rAUinhMV),X[p>#aj' );
define( 'NONCE_KEY',        'G Q{$rJG&Qer-_R,FB@eS&^6vY5E>;8HXej,JDWd-Ho58Y*CxUhAa6h=+Wq45ao,' );
define( 'AUTH_SALT',        'l8`CkPcLeaQPE&>S|*Ubhkpi!$;/6GPT*8&KnoZDKCw8DBM7gJ-G2q4uS|=xfI5,' );
define( 'SECURE_AUTH_SALT', '4%p<6m{U$4ZRM**[~,|Z8(+!BR_jAdG&!,&;cQkA:aa5`9_f yO2tY*OZ5?(.h&6' );
define( 'LOGGED_IN_SALT',   '&ztR7oUB/x&31d9]sZ/WnA:qG52G,@PbLq2 (*%h(#FsK*Ja4QNnI)o(9 M3cl.V' );
define( 'NONCE_SALT',       '.t=b`;*+}E.`3o;(RW-B ,vD<Cg2R m+YMcOtCML)R9fsB,uf8;XJcRY}Iu=H`_x' );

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
