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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u945065100_3ZCN1' );

/** Database username */
define( 'DB_USER', 'u945065100_Gtzm5' );

/** Database password */
define( 'DB_PASSWORD', 'RQRMRBXLcs' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'if=(IplW5(B{N?/g^hP>YaWjtnPIkSJVd@l8YIvYlSfMqRDU$:1u5u6d^<{N7~$:' );
define( 'SECURE_AUTH_KEY',   'gErM{*IgKHEflr_q,U[s6R6%c/gqs/UVaiFvl8}Jt`-P/Cox~kDX.5BCW}u^= ^)' );
define( 'LOGGED_IN_KEY',     ';)gdl!ldSv8D$wh}C@v6yLFxT||4vUC.8,U*Rlia-FOVQWYLr jmb*1HHGOG,@YU' );
define( 'NONCE_KEY',         'wUI5Z Qf4N[Z=n%b]66}9C:Wy#@fi=L23pr5#< CdD->M*]iY>16>Di^OLn$81YO' );
define( 'AUTH_SALT',         '@W:0Kdd.qFKdSi%{Px+0<[XG:H#a#JVp]Pko4$F`Pg3%!zU<e3b.t05d#hjf~c|#' );
define( 'SECURE_AUTH_SALT',  'u*C8tr^IkPPbLm1;`|Tf@BjzAdVix$MB9/4nP(bzek7rHh<Eks5%!eUG{Jg=94xy' );
define( 'LOGGED_IN_SALT',    'F:dXy&snE~r>3~QsnjzFgokUbBb8%of(u&9(N j0D1_b_Z@w9Y/[jc`|md,PACGW' );
define( 'NONCE_SALT',        'T.DCb*]Wp[cCd];VeVLGCp>`LNS$1;iqRc%o,*3u0Sa1ONArtqG?pH|EGRHOk7E6' );
define( 'WP_CACHE_KEY_SALT', '9+<Ju+8{S;~{mkarU;7..h0b]MfHnkF[0__*lqHbw4d2rzm7~r?BW[-D{KD}n%eD' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '29c8fa4f9c43072820c6fb7a10f7f206' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
