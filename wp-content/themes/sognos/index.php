<?php
/**
 * Main fallback template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   FALLBACK TEMPLATE
======================== */

get_header();

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		the_content();
	}
}

get_footer();