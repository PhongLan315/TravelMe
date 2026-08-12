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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'Ir;+Y@JOaS0ktc<LEbn2g7n<1,$>yqfw]}7^$D,1i3++g+;f#[fbJsNA)%2PdOSW' );
define( 'SECURE_AUTH_KEY',   '4xuilNcxbP=gWF ogmdwKY<!Vr#!8)T!~X-[y*c$+o.:gj.K9!:3j*djGr;ImFyP' );
define( 'LOGGED_IN_KEY',     '0|=J<!mO?<-_nc%@1AZbu]B.w9M`D%+>o$*)P96xT]G$_XDAIjCMpK2D&!khjv{w' );
define( 'NONCE_KEY',         'i2<deOE4#Vje3 2mGaE<_H2 TkUZJ7a_Y&9Ov$.Z_]+(L~FgP:e9f)LSykmrkX@#' );
define( 'AUTH_SALT',         '+]Bhyuvm)}kgCp0Rl9Jb~8f|1*5DU_CwSuO[HL,OGSSr}]-EoaD2c2e(aH^je8_P' );
define( 'SECURE_AUTH_SALT',  'YchpN5F$9N74sBmmgol#gOdawn:P|.tg:OtCo?l`p<gfTM?Rjjtg(b.<eR^*ks/J' );
define( 'LOGGED_IN_SALT',    'JKfKZ5od;Nw88Ohciatr@I*Aty8et FMQ<c(0a?wh=H $m=V_1NnnaMqnD539lr6' );
define( 'NONCE_SALT',        '8.r{YVLxFK4]u8D0@FL.8F GtoYjX0+6S9&Q6NV;igsFc%`*_A!BPHvnk8V$IR$R' );
define( 'WP_CACHE_KEY_SALT', '5^dMY@w5fU2 MYkd}}qkE{$=ISk]zr~$gze5:ulLw5h]iIA}9+96jJ{.`aE><_i!' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
