<?php
define('FS_METHOD', 'direct');

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database setti ngs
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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         '&v7xgd1v9,L%?FPGZpeY bK!{oYF[1fE<8DI1t]9Z,8paO%,2qnzDJJih?{g~7Xe' );
define( 'SECURE_AUTH_KEY',  'k>|lbplD?Z}z+v_]]l?J!j!?=+PL+|#{!7_BR;(le `-KM,+GLzpw8,EXt0z)PCP' );
define( 'LOGGED_IN_KEY',    '~LW7aE;ok#rzleAT}rblIG##dr-=q*hg_<,)er8te>!m|FswrR%UVX)jNUN([{cW' );
define( 'NONCE_KEY',        'EF!zH=*/L@+7m^ut7iN7s/O8Eh)Lfc:KD}^,*t>yE2ELqoXtZL(9X>t)/Hfudd:>' );
define( 'AUTH_SALT',        'rPe;?y/!n,vV?j=tBE65yFYtb-LGD?$R7>~)R- awB/6FNIK6DUYz-eNX*rQ06Xv' );
define( 'SECURE_AUTH_SALT', ' $9}7g+viTKx&es=n1T$^eFA`:;9y&*fss,2n2WN#Zi|d/&tp)7AE-)B!!VB%B;+' );
define( 'LOGGED_IN_SALT',   'XP7X2?BBkD/ah7!9#`rC:~WLNY!hy4(1P50Po-&R9V$uF;0G4``{s_5Tfk4#NvfA' );
define( 'NONCE_SALT',       't!o:AZ>~0O|A0SY|-8qMB5ZsNk#QA;inK~>wGmZT}a_>fAj#+f0#_?{9%0&;Q+2S' );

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
