<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'jddevelopment');

/** MySQL database username */
define('DB_USER', 'root');

/** MySQL database password */
define('DB_PASSWORD', '123456');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'P<G11U29q0?k5w^gV%67b NT@[iJ4OD|WETSx0XIk9OmA>bEAWP!xh0WT@ >>UMk');
define('SECURE_AUTH_KEY',  'gXD5n:I .?/404k$!e_P`Ae,daal|pRkl[pD:nCob!RBn ~Au>2|Z9Qr6cKQ,*-/');
define('LOGGED_IN_KEY',    '5$u|m|j!Fs,<_%}{<ew[@uoYP7JkNvuvv8CF;qeMlG6|:/8!U$SrxK<_@+hXA7u!');
define('NONCE_KEY',        'TOc%pvX:Z@BEuevO<&JrUa/Y+jRn}<X^EB90sOnsge[`$A($J]UjOd`se#-C+p%l');
define('AUTH_SALT',        'spD9lhytc#*]Y=bNv7!X]n?V=R#lhQ4Uj3v%rVtSB_0:Q|Xmp%Dsd%?W8`KfGWDo');
define('SECURE_AUTH_SALT', 'E$(VNp=~.FJu`^FX%%HDv@SCnv1Z*-le`20)qf#[4Gl:E+fY72A2%z!E[j9,YF!G');
define('LOGGED_IN_SALT',   '4YkP:)p;)(%&BwMOCP4gT!Vb97pr&uz=H.s13oB$Y?[(%meG]%YNpLhZ;IVtNH Y');
define('NONCE_SALT',       'B<`S6eBr]nttk@lQGM,R9.1#z6aG?mUCFS%ftZ|W/Ohlm3<`y8U[o`0LI89jT;4~');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
