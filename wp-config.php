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
define( 'DB_NAME', 'Cambridge_school' );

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
define( 'AUTH_KEY',         'E5<fQ;8H)~Gui2RegF)O5xPcuj88L/<Im{|b9xPb.}JM/eKj-w{6J7P8XXW)jCgH' );
define( 'SECURE_AUTH_KEY',  'PL[VU`U9#*ed8&+EyndZp.vS+Y1.S8y3|tz;S? .6mL;[5zigIFg8~[&RR$7|&}{' );
define( 'LOGGED_IN_KEY',    'Tv1lI|#2|XjPE2^]}l^@mSN]Y[]C/2Mjy1 Z^)d-IK0mLd0_5RtoDO<I6uav-PNi' );
define( 'NONCE_KEY',        '52kuvf_o!__KNiU@_;H{x7]|,.4K<hBUWTbeJ2T}]_yOXx^rD]}rp;)6.YIl`kv^' );
define( 'AUTH_SALT',        'q[OEjo8aLKcPp]ap54(#_R=g235ze~n?mk;h{m:#O:JO3[$mFl:w@IqIuCrZ-{7G' );
define( 'SECURE_AUTH_SALT', '7F6jxUEVYz,26k7Wk)R>Qmak&pOwsKU:z=*S9oBbIrsEZY1I}bK7S!0B0E-L0w}G' );
define( 'LOGGED_IN_SALT',   'EfvpJVq;I)vX1vL>.jGr@6Z@81gx]4fke2j&S!k1Q@@TVTY;sr_@#<_ejxk~3n}I' );
define( 'NONCE_SALT',       'I0S>5Y2Py>r|C<V2Cu[d.%?^n60]z[W6Gwfp74uA}gT=hD:Xtqc5Mr@snFJ*flH9' );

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
