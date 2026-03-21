<?php
/**
 * Media & Upload Support
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   MEDIA
======================== */

/* Allow SVG uploads */
function sognos_allow_svg_upload( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'sognos_allow_svg_upload' );
