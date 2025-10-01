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
define( 'DB_NAME', 'mysite_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'QWER$4qwer' );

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
define( 'AUTH_KEY',         '[>!CLq8P2&u|Mk%H|1Rw5Ow!e{!jf2|tnkg,,vODL&,1tDS&>.y?OTJ&eM}cXQ=z' );
define( 'SECURE_AUTH_KEY',  '0f%.j3u[db+x:w.q9CI, z)-V%Q*tn%})QbjNs;94F>b)y4$M>?j*f!tf^R3`46*' );
define( 'LOGGED_IN_KEY',    '4v#AxiTnl]N11C/DGd&(O#j.iAp+n)OaKB8TR##C&<:q^Cp;<1vM3s fT_++qex}' );
define( 'NONCE_KEY',        'B(eaQX=X#<f4-h^^3KPIb~F~-evsUDA>|$#caiCmYNh+ID;%mV(F^{|e!%,yc/F+' );
define( 'AUTH_SALT',        '/X1<][!`-2biHR%Y_Txe3{GP1I]4XPz?{A(WcH[LqSv {O1/n0im/B{n38[<-f V' );
define( 'SECURE_AUTH_SALT', 'wL@xDN-+Zu0c{+ Fu(EmPw[yPHJ1|Oydfo%~4u1@^J9l8~F561Su]%_tWDH@JO`%' );
define( 'LOGGED_IN_SALT',   'ey0?^C/z&@<C(p?d9.%6JC<W[|~QP=5Cy^*svMd}wRNIIJV BmXDq.fL#iA-c<3#' );
define( 'NONCE_SALT',       'v<9xktuj(qcVc)jy5UU6F)g^]D2JA*-Al=xa9Xy?tTYe(@1T[=Mqt6*Mmiw;3AIA' );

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
