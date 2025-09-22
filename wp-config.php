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
define( 'DB_NAME', 'onlinestore' );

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
define( 'AUTH_KEY',         '+9p_duv8dJHYfu8OvchDM(89L[a;mlj%K8}{CSS8rseXC=MD=`+V.bqE^7W11l*8' );
define( 'SECURE_AUTH_KEY',  'G,iD+`@Qs-*a(qmE-7w{ulpehi.U#o`ka,Y6c~MXK3t9=A0@_V].,>V5Vy<``%Rz' );
define( 'LOGGED_IN_KEY',    ' ]cQI<$;en#p+s-Cz!jH&}zJ~4vcCuFvkI[/NpVexxxny!1Q73P-q]AUX6GRj!G`' );
define( 'NONCE_KEY',        '|~vpP8(KgemWW~fl6=hDdC!##Sl#]R,/]tN4DdQ^T(ZvJjcqSRL3NMPfM,`(L)u`' );
define( 'AUTH_SALT',        'T?[,8-HZQs}_~6o`WPKH[(og8t8~.9~YO%;@V.JQOs pp;@puumure=S1iK$X_E{' );
define( 'SECURE_AUTH_SALT', '7_=+uN?hAsOr=J&i;)ZHDds@Yke}Q[0wE|{-4OKV$VXyxak3>aP.yp1psLmW7#ee' );
define( 'LOGGED_IN_SALT',   'LY=W8S5dX74T2MomV,nJldC[3oz?8*[qJ#9V1X-u(Z@2-;WU1+q1 =]ZGr<$A4Gz' );
define( 'NONCE_SALT',       'Y{:*Te9I.o3q+$Dc]/rK6}aHq4K{4tH?C+Ylh^1l,bOY}pHCn}-XfMb de3Y9ZO0' );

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
