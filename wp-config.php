<?php
define('WP_CACHE', true);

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
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'apss_database');

/** Database username */
define('DB_USER', 'root');

/** Database password */
define('DB_PASSWORD', 'ssingh84');

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');
/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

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
define('AUTH_KEY', 'VYygmK<CA{@-1saP0?0{La+nt09&$Y1i`ITGR69+gzNCnt|1&wSuIq%viE X/V{I');
define('SECURE_AUTH_KEY', '^!#`%Tahv4ttRZJ>nl-~eQFxt!LqJHvLL3P4tDFZ`I4(*hI99ra<z?=-V[4w]wU ');
define('LOGGED_IN_KEY', '&m[GSymy.CWSIJ*9iK8f2WVeM=zNio03g>;uMt(oh-;sP`a<eIv!ENL@|*FTr5=:');
define('NONCE_KEY', '>2[bX+%$YKElIe@}qe%*2Ogpdfa:^csGCQQv7lM;jj-!Rd?jv=h~i(sB3a1@aL9L');
define('AUTH_SALT', '@R:o:qx05&{c2`!7YAH#*C-&rrV2RC8m&u#ZRU;E,=T,g>RmV#W[_h*H&e_AVEH+');
define('SECURE_AUTH_SALT', 'fd$~{)L&s6.95dnxixE2{b>@%H-g#0)_Lvc0V)axims(X`AeUL1f,IhXu2!Tk:re');
define('LOGGED_IN_SALT', ';85JzEB;/_vSg6t-Ayi_f>/6fKs@84SCp8.o]&nZr+K}D73s!v-j{FRh~OUVf).`');
define('NONCE_SALT', '(IviD2YN~D0EuF=5<AK$q1@XfSYx.@MiL&vB(!fD]uMG_jT2#JBucc<nc}aD$%VC');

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
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if (!defined('ABSPATH')) {
	define('ABSPATH', __DIR__ . '/');
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
