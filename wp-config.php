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
define( 'DB_NAME', 'internetMagazin' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', '12345' );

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
define( 'AUTH_KEY',         'q{_L)nO-=@z/zoYiXyOwE)`<r.`vV3YH<|jH c.97l-EY>G54:;:Se|a!RpCvLFd' );
define( 'SECURE_AUTH_KEY',  'kCR*;38NFX&i1St$:#xEdD|o~t`|Ko_1oCw`L=&]:wtr]kj;DP]C6{@-1=`u*bt:' );
define( 'LOGGED_IN_KEY',    'w^m[{w;BriHTvj:P-4vfH~Fy(pV%ebs|.iAe<z=tz=;{o*FuJq8V|Zf/=*4*{T/)' );
define( 'NONCE_KEY',        'tf{1exmm^6i88^hKPHWPcf{MTude2ULiw&`F@zfU=^lR8Wh*H3I+=qmZk{<&`nh&' );
define( 'AUTH_SALT',        'U G6H+U$-_ga=hYDk-NJ~H(y8}p$TL)5.U-DKQ~uQ:|0ChYGDpAF|ExPD4).f*#^' );
define( 'SECURE_AUTH_SALT', 'JR8&V_V.l|vv PLj+d3{HFlFhmwh(gzF[vSU0?g!Hd>w@F-^[{ZJHf^GSgKx:fcT' );
define( 'LOGGED_IN_SALT',   'jLh^yjG^~sX0nC~KU.YH4tF[#Ii[T@$Dio*=,rYp*1PA/i10VWk%YUA27wwO_pMl' );
define( 'NONCE_SALT',       'O6N+fWUn@]ch^E[OmtRi00V#b^N}_L?V:6#P$&d&L{t}%.w#$&8VSkuq:*[=KDUU' );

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
