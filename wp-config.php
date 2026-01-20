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
define( 'DB_NAME', 'social_media' );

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
define( 'AUTH_KEY',         'A6a6f$XYn*m% x<zN_O8%g]S2x^>vyW=O&+`tDTCC~z+XK8odtPERf9ntGv_galq' );
define( 'SECURE_AUTH_KEY',  '|tb`I?X?RXwxurf!E?;Q?4,08mI6CBlu@bk.||,[@*5a2JxWI^<gmP55_AGO^yN3' );
define( 'LOGGED_IN_KEY',    'eZ[we=IJU:i!9tR(}>fzn;^m`.zcKLWZ-9AepMiPUDa/!nXCKQj?H>@Ud0GMl*+e' );
define( 'NONCE_KEY',        '?C|/~FV9mu&%;d}Bm@Ic1:!0OvrMTRlhH@=P^~L{o@6ltE 48|9+;jp$#eP262}P' );
define( 'AUTH_SALT',        'so$Q$*N_I=X1!HZ0&l/{@k=ZM>ih~H~i,A!QTUfU+oZ,~`!J_e&<XLT2^+,|KdUW' );
define( 'SECURE_AUTH_SALT', '[>t#VitOsuUC;bxxeVI?/B|8WB4maQWW?:J`8&9_lXP]WbWL<}Y]=_!2w76zqoJ.' );
define( 'LOGGED_IN_SALT',   'JRJ>f)G&eMNr<&do_a#<lH)@>3QM2 T+c/7-=n-`X+we@C=#*Z!5fpUqNKp-Pp]/' );
define( 'NONCE_SALT',       '>fVEy)^p1#I^G3obY>*.ca,#h~Q#-X~*iax}4;+DHUJDN_T]:E@[8yOll7JeXQ0.' );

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
