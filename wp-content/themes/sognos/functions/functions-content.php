<?php
/**
 * Content Management (Custom Post Types)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   CONTENT MANAGEMENT
======================== */

add_action(
	'init',
	function() {
		$common_args = array(
			'public'       => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ),
			'has_archive'  => false,
		);

		register_post_type(
			'product',
			array_merge(
				$common_args,
				array(
					'labels'  => array(
						'name'          => 'Products',
						'singular_name' => 'Product',
						'menu_name'     => 'Products',
						'add_new'       => 'Add New',
						'add_new_item'  => 'Add New Product',
						'edit_item'     => 'Edit Product',
						'new_item'      => 'New Product',
						'view_item'     => 'View Product',
						'search_items'  => 'Search Products',
						'not_found'     => 'No products found',
					),
					'menu_icon' => 'dashicons-grid-view',
					'rewrite'   => array( 'slug' => 'product' ),
				)
			)
		);

		register_post_type(
			'solution',
			array_merge(
				$common_args,
				array(
					'labels'  => array(
						'name'          => 'Solutions',
						'singular_name' => 'Solution',
						'menu_name'     => 'Solutions',
						'add_new'       => 'Add New',
						'add_new_item'  => 'Add New Solution',
						'edit_item'     => 'Edit Solution',
						'new_item'      => 'New Solution',
						'view_item'     => 'View Solution',
						'search_items'  => 'Search Solutions',
						'not_found'     => 'No solutions found',
					),
					'menu_icon' => 'dashicons-admin-tools',
					'rewrite'   => array( 'slug' => 'solution' ),
				)
			)
		);

		register_post_type(
			'industry',
			array_merge(
				$common_args,
				array(
					'labels'  => array(
						'name'          => 'Industries',
						'singular_name' => 'Industry',
						'menu_name'     => 'Industries',
						'add_new'       => 'Add New',
						'add_new_item'  => 'Add New Industry',
						'edit_item'     => 'Edit Industry',
						'new_item'      => 'New Industry',
						'view_item'     => 'View Industry',
						'search_items'  => 'Search Industries',
						'not_found'     => 'No industries found',
					),
					'menu_icon' => 'dashicons-groups',
					'rewrite'   => array( 'slug' => 'industry' ),
				)
			)
		);
	}
);


