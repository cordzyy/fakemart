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
define( 'AUTH_KEY',          '<}!dgL)[bwvF+vj@d^5o-[&C*8K/FYCS=[hrD3H&60HyvP}CtL}?DB1j;SY)L<xI' );
define( 'SECURE_AUTH_KEY',   'UU+H avk(w)J}]hZ~Oyq]e}gfF4rTYlF_d]#j;YqL1_0D+@SDhh~<MUfopkwP`!h' );
define( 'LOGGED_IN_KEY',     'wJ0,[<G4Ye%}Do{{2KYIz&iO.4ClK;FZWLqEZzTun:5TgZ^{+pbg_Jq%{v:kX])m' );
define( 'NONCE_KEY',         '`i.6s$#Fa}?`}:p&67<co^76X^-3ce@f@D>v+KTtQ9pSGiz-d%%h[vkH^FwLq={V' );
define( 'AUTH_SALT',         'KKG5]3)f/s3PB/<pzn1L^lJxzFde|jDe}KD+vweh6|LwiH-mFoyn5QLM{um$@4YS' );
define( 'SECURE_AUTH_SALT',  'rB pQOTgD/dA~Pn@2%P<jHmnN.:5Ar-+=G`B{m.9Wi;GG}]EMCWC`iNBSwoYb#nd' );
define( 'LOGGED_IN_SALT',    ' M69P+Zi,f|OLCVP$CtC;lh o8tmed!^W=R|O[ L.5A^~%o~+9e!962&u[]_RB7.' );
define( 'NONCE_SALT',        '|d 83 (;8;O&#Yl3W]M{xvWu(_I@8o)X/6e-d4m:h`Gc?TyF66X?g$SvXMo/y/&c' );
define( 'WP_CACHE_KEY_SALT', 'AFO/%H+9~x,Q~oDl|RFs%aabO&?&m#ts7rL!hjicC7^$6x| KE@E#;!&En%kVZQx' );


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
