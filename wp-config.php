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
define( 'AUTH_KEY',          ':n.vn* D2udNHoGSk5-<}j4mb_T{ml`v@4LK*?lt`d)a6H@ n<olsV[RLUnLLI?5' );
define( 'SECURE_AUTH_KEY',   'fmIs](.3WA~D|2162<f=l}%5]ZL#26=nEM3~ C)4/jJ#*&JfFYl9@jDd.&rKP4$g' );
define( 'LOGGED_IN_KEY',     '+8Via:^7Jj|Y$^~b @(cY12uesz<!Qn-9wr 6~rx4.)HLJs,[TMRH5! xoZZj ~b' );
define( 'NONCE_KEY',         'Yu`<(ad<$rnEc-({GbP$elh_]RK( =fD;DM)nB.XQg$`qsVfvP+.%RM2@r&ldWWz' );
define( 'AUTH_SALT',         'F~HBV/d}j%N#7/wXDh7ERCa{@^!No{<SbN>uP!eQ3 ^u.g#$r|m|ru@?ERJ};qy:' );
define( 'SECURE_AUTH_SALT',  'b5M%{jxy^xi[au6{mz:]6i<~9ye5%IcGc#Aj?i]6:J_-&VzO!(t!%ax<QnbMf%x?' );
define( 'LOGGED_IN_SALT',    '7!v+U:nO/*TS,n|Fl[L)SCP[X<P`;-|kW0Y5!@*}yu Z2T !et.A/$gwRvfzcwdr' );
define( 'NONCE_SALT',        'I:HMlq&nY|e%0q{?k>RV&;xjr!Yh8WgU=p{W/~+dvyIE(=QS1lTrsk.N_ P_i*[o' );
define( 'WP_CACHE_KEY_SALT', 'G|GymyN%zv[-d[f33~8l(_)4z2IYspU-,=,!e=zV$Yq`+kc6]S9!J?CzMnOBNUGz' );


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
