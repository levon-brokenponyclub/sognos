<?php
/* ========================
   CPT: SOGNOS PRODUCT
======================== */

add_action( 'init', 'sognos_register_cpt_product' );

function sognos_register_cpt_product() {

	$labels = [
		'name'               => 'Products',
		'singular_name'      => 'Product',
		'add_new'            => 'Add New',
		'add_new_item'       => 'Add New Product',
		'edit_item'          => 'Edit Product',
		'new_item'           => 'New Product',
		'view_item'          => 'View Product',
		'search_items'       => 'Search Products',
		'not_found'          => 'No products found',
		'not_found_in_trash' => 'No products found in Trash',
		'menu_name'          => 'Products',
	];

	register_post_type( 'sognos_product', [
		'labels'        => $labels,
		'public'        => true,
		'has_archive'   => true,
		'rewrite'       => [ 'slug' => 'products' ],
		'menu_icon'     => 'dashicons-products',
		'menu_position' => 20,
		'show_in_menu'  => true,
		'supports'      => [ 'title', 'thumbnail' ],
		'show_in_rest'  => true,
	] );

}
