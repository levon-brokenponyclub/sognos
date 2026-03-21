<?php
/* ========================
   TAXONOMY: PRODUCT CATEGORY
======================== */

add_action( 'init', 'sognos_register_taxonomy_product_cat' );

function sognos_register_taxonomy_product_cat() {

	$labels = [
		'name'              => 'Product Categories',
		'singular_name'     => 'Product Category',
		'search_items'      => 'Search Categories',
		'all_items'         => 'All Categories',
		'parent_item'       => 'Parent Category',
		'parent_item_colon' => 'Parent Category:',
		'edit_item'         => 'Edit Category',
		'update_item'       => 'Update Category',
		'add_new_item'      => 'Add New Category',
		'new_item_name'     => 'New Category Name',
		'menu_name'         => 'Categories',
	];

	register_taxonomy( 'sognos_product_cat', [ 'sognos_product' ], [
		'labels'       => $labels,
		'hierarchical' => true,
		'public'       => true,
		'rewrite'      => [ 'slug' => 'product-category' ],
		'show_in_rest' => true,
	] );

}
