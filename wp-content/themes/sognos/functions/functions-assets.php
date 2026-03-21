<?php
/**
 * Asset Enqueue (Styles & Scripts)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   ASSET ENQUEUE
======================== */

function sognos_enqueue_styles() {
	$parent_theme = wp_get_theme( 'hello-elementor' );

	wp_enqueue_style(
		'hello-elementor-theme-style',
		get_template_directory_uri() . '/style.css',
		array(),
		$parent_theme->get( 'Version' )
	);

	wp_enqueue_style(
		'sognos-theme-style',
		get_stylesheet_uri(),
		array( 'hello-elementor-theme-style' ),
		wp_get_theme()->get( 'Version' )
	);

	$script_files = array(
		'sognos-script-helpers'      => '/js/core/script-helpers.js',
		'sognos-script-utils'        => '/js/mega-menu/script-utils.js',
		'sognos-script-animations'   => '/js/ui/script-animations.js',
		'sognos-script-header'       => '/js/ui/script-header.js',
		'sognos-script-mega-core'    => '/js/mega-menu/script-core.js',
		'sognos-script-mega-about'   => '/js/mega-menu/script-about.js',
		'sognos-script-mega-what'          => '/js/mega-menu/script-what.js',
		'sognos-script-mega-knowledge-hub' => '/js/mega-menu/script-knowledge-hub.js',
		'sognos-script-loader'             => '/js/scripts.js',
		'sognos-script-init'         => '/js/core/script-init.js',
	);

	$script_dependencies = array(
		'sognos-script-helpers'    => array(),
		'sognos-script-utils'      => array( 'sognos-script-helpers' ),
		'sognos-script-animations' => array( 'sognos-script-helpers' ),
		'sognos-script-header'     => array( 'sognos-script-helpers' ),
		'sognos-script-mega-core'  => array( 'sognos-script-utils', 'sognos-script-helpers' ),
		'sognos-script-mega-about' => array( 'sognos-script-mega-core', 'sognos-script-utils', 'sognos-script-helpers' ),
		'sognos-script-mega-what'          => array( 'sognos-script-mega-core', 'sognos-script-utils', 'sognos-script-helpers' ),
		'sognos-script-mega-knowledge-hub' => array( 'sognos-script-mega-core', 'sognos-script-utils', 'sognos-script-helpers' ),
		'sognos-script-loader'             => array(
			'sognos-script-helpers',
			'sognos-script-utils',
			'sognos-script-animations',
			'sognos-script-header',
			'sognos-script-mega-core',
			'sognos-script-mega-about',
			'sognos-script-mega-what',
			'sognos-script-mega-knowledge-hub',
		),
		'sognos-script-init'       => array(
			'sognos-script-loader',
			'sognos-script-helpers',
			'sognos-script-utils',
			'sognos-script-animations',
			'sognos-script-header',
			'sognos-script-mega-core',
			'sognos-script-mega-about',
			'sognos-script-mega-what',
			'sognos-script-mega-knowledge-hub',
		),
	);

	foreach ( $script_files as $handle => $relative_path ) {
		$full_path = get_stylesheet_directory() . $relative_path;

		if ( ! file_exists( $full_path ) ) {
			continue;
		}

		wp_enqueue_script(
			$handle,
			get_stylesheet_directory_uri() . $relative_path,
			$script_dependencies[ $handle ],
			(string) filemtime( $full_path ),
			true
		);
	}

	if ( function_exists( 'sognos_get_mega_menu_data' ) ) {
		wp_localize_script(
			'sognos-script-init',
			'sognosMegaMenu',
			sognos_get_mega_menu_data()
		);
	}
}

add_action( 'wp_enqueue_scripts', 'sognos_enqueue_styles' );
