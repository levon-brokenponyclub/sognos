<?php
/**
 * Cleanup & Disable Unwanted Features
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   DISABLE COMMENTS
======================== */

/* Disable comments completely */
function sognos_disable_comments_everywhere() {

	// Close comments on the front-end
	add_filter( 'comments_open', '__return_false', 20, 2 );
	add_filter( 'pings_open', '__return_false', 20, 2 );

	// Hide existing comments
	add_filter( 'comments_array', '__return_empty_array', 10, 2 );

}
add_action( 'init', 'sognos_disable_comments_everywhere' );


/* Remove comments menu + admin UI */
function sognos_disable_comments_admin() {
	remove_menu_page( 'edit-comments.php' );

	// Remove from admin bar
	add_action( 'admin_bar_menu', function( $wp_admin_bar ) {
		$wp_admin_bar->remove_node( 'comments' );
	}, 999 );
}
add_action( 'admin_menu', 'sognos_disable_comments_admin' );


/* Remove comment support from post types */
function sognos_remove_comment_support() {
	$post_types = get_post_types();

	foreach ( $post_types as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}
add_action( 'init', 'sognos_remove_comment_support', 100 );
