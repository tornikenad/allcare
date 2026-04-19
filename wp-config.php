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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',          'a@FMghVu}JoVy)uo/7HyMdN?1e+&$b<By7#IWN_Wp5i}HmG|*Vz-tdl@lO7{@5?h' );
define( 'SECURE_AUTH_KEY',   'r^TB@wGh>B1:DpRPR_)eJ%{iHQe~Ax64+ZI!BK:JNIPvq3(A>wMM0AJ%oB?JS*`)' );
define( 'LOGGED_IN_KEY',     'C@ZY7G$7!z++~$$:qUUszcOkktIW!F9pXoKY0V7q$Y1U3d`w5XdCFQBJ~g{:X5/S' );
define( 'NONCE_KEY',         'amk75Lp=@Q>2%#d2zOLU(Z7T)%=~j}U&D8}%yN%UDOs2As{M/ (JJ2wT?x[ZR$7t' );
define( 'AUTH_SALT',         'hA=V^|QCtJBQWI_6~G_U|id/nn/ iv*Q$`zr:xEHrh>+?EEmp=JU$YV]/ SNhv,f' );
define( 'SECURE_AUTH_SALT',  '{^jw^ryD,vm47|QK!,w<0iS8/:${~B}@Cep@E6shLR ,XzD:++y>|^V>9Oh`1}=~' );
define( 'LOGGED_IN_SALT',    'U?MQ<b Ox=2tt8|O{Tv*j;6FH*gb}F9hgyq&[fQumlWw/^=z``-VC=NrAs`>Q5R^' );
define( 'NONCE_SALT',        'dZvektY8 H ]h`46bGi?o?5]&xY>*RBt&r, sPs)4o{TQv{/7x.+Oe[nxaBolT/v' );
define( 'WP_CACHE_KEY_SALT', 'eB(&{dk-9&s|Ef3)iAD8g}pYPFZj9d#63,5~$V(|$:$.r YvOJ,-|KB0})ZD@9U#' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
