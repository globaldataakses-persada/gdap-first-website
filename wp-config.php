<?php
define( 'WP_CACHE', true );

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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'glob_globald2_wp589' );

/** Database username */
define( 'DB_USER', 'glob_globald2_wp589' );

/** Database password */
define( 'DB_PASSWORD', '84S4p8L@!4' );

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
define( 'AUTH_KEY',         'qvn1qm72kx0rgoc3pzszhdslbrh7fczhjjtsvcv7uburlgr9civhgu0gusmupnof' );
define( 'SECURE_AUTH_KEY',  'ilywkjh5rrs5bvyyymu2tztfhvu5ahlnqszczx1jz8n1q98ehuakzn9sdgioo3s3' );
define( 'LOGGED_IN_KEY',    'sqpduarkjggadyegndawtwarzleffmvw5sbpvbgdz0so0atxktjx7sxrborbiqte' );
define( 'NONCE_KEY',        '1kxfeqgyvh66eemlypvz9s9w5dtepdectqvn8wc2axrefocxe8kefgfelqulwrtg' );
define( 'AUTH_SALT',        'rxbxpkv5r9pur5felsquyd7dpeqii2or1udsgfupypioh6lgmfshty0tc9erwcce' );
define( 'SECURE_AUTH_SALT', '1v1qoue8peuzmukk3ytmrf1mbyljwxilbnfxtq07dd699jlotqzvijk9igffgnt5' );
define( 'LOGGED_IN_SALT',   'zlqwptxl8phvz8qx2v9d4pvwzfn3ww87hgheb6zpgpyczkbtkk6iyc9utypzasqm' );
define( 'NONCE_SALT',       '7xmadt5zicilp1kjqhnwnb9q2iqva2uzu8dxs8kgfzgxo2ukvrlykjzdashjqyfc' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp59_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
