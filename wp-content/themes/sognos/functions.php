<?php
/**
 * Theme functions for the Sognos child theme.
 * 
 * Modular architecture - loads features from /functions folder
 */

/* ========================
   MODULE LOADER
======================== */

require_once get_stylesheet_directory() . '/functions/functions-setup.php';
require_once get_stylesheet_directory() . '/functions/functions-assets.php';
require_once get_stylesheet_directory() . '/functions/functions-content.php';
require_once get_stylesheet_directory() . '/functions/functions-mega-menu.php';
require_once get_stylesheet_directory() . '/functions/functions-admin.php';
require_once get_stylesheet_directory() . '/functions/functions-media.php';
require_once get_stylesheet_directory() . '/functions/functions-cleanup.php';
require_once get_stylesheet_directory() . '/functions/functions-site-options.php';

/* ========================
   CMS DATA LAYER
======================== */

require_once get_stylesheet_directory() . '/inc/post-types/cpt-products.php';
require_once get_stylesheet_directory() . '/inc/post-types/taxonomies.php';
require_once get_stylesheet_directory() . '/inc/acf/fields-products.php';
require_once get_stylesheet_directory() . '/inc/acf/fields-flexible-content.php';

