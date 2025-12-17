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
define( 'DB_NAME', 'palaiscongresarles' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'O_M*LiSM0qYXmv;6jGD.^+%x54v+8-W{+gl,ky:LPgj@m+.*jE7l`d%6|cVu1{hQ' );
define( 'SECURE_AUTH_KEY',  'SYG,CUfv,)QJUQ},9cRs]ELAwZKD(oP=>3/bONu8~_kJD&^6TA,F0G{L$PDy#<;d' );
define( 'LOGGED_IN_KEY',    '?^DA}mPR_l@NIrQssyXJq6H^kw>^{_TTv;QHSszfd?bn>}]A^*Ny.J]F^;S|10,l' );
define( 'NONCE_KEY',        ' aF9=qV@aYV=zK^&X]?#S=e`eg/`F^#)a:2A:hVK&fKre ,~Uf9yW,L/]Q&($vE8' );
define( 'AUTH_SALT',        '-3weoImC8F3T%g^)Z)PU$NXdWfy6>82D,4ntr)Tfc2T_z?4(9I.)3 zF,PMq@%$Z' );
define( 'SECURE_AUTH_SALT', ';cibu67ZNzWAvE|o:!?{b}{FgZEZ2e.ez9(*iUbr 8i^54)X^=Gk4+fcusc`;0nx' );
define( 'LOGGED_IN_SALT',   'y899&R>YU,pC,n2cl).uFq,<$oOp sHtD!HQ%<*utP;Fz{nO{!pvK{0az+O`;=m;' );
define( 'NONCE_SALT',       '9hT%>5~(Y)DmY=nCx;bYI]&Z#/1P4jSsod^d@7E:y{&jZ.R_6n0rZ;}Tkq#6-;C8' );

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
$table_prefix = 'paco2342_';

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
