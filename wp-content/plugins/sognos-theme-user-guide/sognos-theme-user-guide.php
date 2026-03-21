<?php
/**
 * Plugin Name: Sognos Theme User Guide
 * Plugin URI: https://www.brokenpony.club
 * Description: Structured admin guide hub for Sognos with capability-based edit controls and source-of-truth guide sync for seeded system documentation.
 * Version: 1.6.2
 * Author: Broken Pony Club
 * Author URI: https://www.brokenpony.club
 * Text Domain: sognos-theme-user-guide
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   CONSTANTS
======================== */

define( 'SOGNOS_THEME_USER_GUIDE_VERSION', '1.6.1' );
define( 'SOGNOS_THEME_USER_GUIDE_FILE', __FILE__ );
define( 'SOGNOS_THEME_USER_GUIDE_PATH', plugin_dir_path( __FILE__ ) );
define( 'SOGNOS_THEME_USER_GUIDE_URL', plugin_dir_url( __FILE__ ) );

/* ========================
   CLASS LOADERS
======================== */

require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-admin-page.php';
require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-dashboard.php';
require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-guide-sync.php';
require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-meta-boxes.php';
require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-permissions.php';
require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-post-type.php';
require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-search-page.php';
require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-viewer.php';
require_once SOGNOS_THEME_USER_GUIDE_PATH . 'includes/class-stug-plugin.php';

/* ========================
   LIFECYCLE
======================== */

register_activation_hook( SOGNOS_THEME_USER_GUIDE_FILE, array( 'STUG_Plugin', 'activate' ) );
register_deactivation_hook( SOGNOS_THEME_USER_GUIDE_FILE, array( 'STUG_Plugin', 'deactivate' ) );

STUG_Plugin::instance();