<?php
defined( 'ABSPATH' ) || exit;

define( 'JSD_THEME_VERSION', '2.1.1' );
define( 'JSD_THEME_DIR', get_template_directory() );
define( 'JSD_THEME_URI', get_template_directory_uri() );

require_once JSD_THEME_DIR . '/inc/helpers.php';
require_once JSD_THEME_DIR . '/inc/shop.php';
require_once JSD_THEME_DIR . '/inc/setup.php';
require_once JSD_THEME_DIR . '/inc/settings.php';
require_once JSD_THEME_DIR . '/inc/woocommerce.php';
require_once JSD_THEME_DIR . '/inc/shipping.php';
require_once JSD_THEME_DIR . '/inc/shortcodes.php';
require_once JSD_THEME_DIR . '/inc/analytics.php';
require_once JSD_THEME_DIR . '/inc/seo.php';
require_once JSD_THEME_DIR . '/inc/maintenance.php';
