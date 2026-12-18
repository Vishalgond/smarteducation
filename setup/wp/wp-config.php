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
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'VFelZgiIjRHaZk' );

/** Database username */
define( 'DB_USER', 'VFelZgiIjRHaZk' );

/** Database password */
define( 'DB_PASSWORD', 'AKtwzyw20Xcc72' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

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
define( 'AUTH_KEY',         'Xp7Ar%dC*vqH_{:Bk66W0Pn~go98<-7+|=kjGQ`Q5E0.UZt+ 9Juc;vKt@%CvMlC' );
define( 'SECURE_AUTH_KEY',  'm4~&9GukN{K0|BHpqX9t2 6}6J,`UAjCo=0QR!ja23H?aaw&t!2fGNF/84S|#TRY' );
define( 'LOGGED_IN_KEY',    'YLm>M|7$0((qXH,{)r0nV@Etx H|mvMO(}C}(2U[]$Tqi%m4D1x|V1r<?xx0Mjw8' );
define( 'NONCE_KEY',        '?b%(g*ZW`0QhzQlylk}44g4OJAD=COAXkR 9={$FZ4@ErvB&<HbOX{^d0SXdloKl' );
define( 'AUTH_SALT',        '|-t!E$K],>1asjQ|~WV6@%S49+$RuIYL1V3Kq,RVu!E6!G|vZ;+fQfhgta_Ipy8>' );
define( 'SECURE_AUTH_SALT', ']z;6dMt6%V=A[0<_^=1jVO1_{^i:YIrt_c0YRcM<x-1[OeHT>?~m;z.5&N3nP7e[' );
define( 'LOGGED_IN_SALT',   'Z$Qla2Y{(>]ff{mnUf_ &-fsNg|JGVfkq^_62^v8oSQj!q7C.7LI&/.NV#YjJy!H' );
define( 'NONCE_SALT',       'Ohe!s2{w%5*eANJc;K5BDBwSlu#bH=^iNj[7S7_>L3yB5BrjI8y;;hGu39g@g`a)' );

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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
