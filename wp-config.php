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

// Load environment variables
$env = [];
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Split the line by the first equals sign
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value, " \t\n\r\0\x0B'\"");
            $env[$name] = $value;
            
            // Also set in environment for compatibility
            putenv("$name=$value");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// ** Database settings - Using direct values from .env ** //
/** The name of the database for WordPress */
define('DB_NAME', $env['DB_NAME'] ?? 'old-realfollowers-wordpress');

/** Database username */
define('DB_USER', $env['DB_USER'] ?? 'root');

/** Database password */
define('DB_PASSWORD', $env['DB_PASSWORD'] ?? 'QWER$4qwer');

/** Database hostname */
define('DB_HOST', $env['DB_HOST'] ?? 'localhost');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', $env['DB_CHARSET'] ?? 'utf8mb4');

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', $env['DB_COLLATE'] ?? '');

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
define('AUTH_KEY', $env['AUTH_KEY'] ?? '');
define('SECURE_AUTH_KEY', $env['SECURE_AUTH_KEY'] ?? '');
define('LOGGED_IN_KEY', $env['LOGGED_IN_KEY'] ?? '');
define('NONCE_KEY', $env['NONCE_KEY'] ?? '');
define('AUTH_SALT', $env['AUTH_SALT'] ?? '');
define('SECURE_AUTH_SALT', $env['SECURE_AUTH_SALT'] ?? '');
define('LOGGED_IN_SALT', $env['LOGGED_IN_SALT'] ?? '');
define('NONCE_SALT', $env['NONCE_SALT'] ?? '');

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
$table_prefix = $env['DB_PREFIX'] ?? 'wp_';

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

define('WP_DEBUG', isset($env['WP_DEBUG']) ? filter_var($env['WP_DEBUG'], FILTER_VALIDATE_BOOLEAN) : false);
define('WP_DEBUG_LOG', isset($env['WP_DEBUG_LOG']) ? filter_var($env['WP_DEBUG_LOG'], FILTER_VALIDATE_BOOLEAN) : false);
define('WP_DEBUG_DISPLAY', isset($env['WP_DEBUG_DISPLAY']) ? filter_var($env['WP_DEBUG_DISPLAY'], FILTER_VALIDATE_BOOLEAN) : false);
@ini_set( 'display_errors', 0 );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
