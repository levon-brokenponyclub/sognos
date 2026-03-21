<?php
// NOTE:
// If stricter validation is required later,
// use acf/validate_value hook.
// Not implemented intentionally to keep system simple.

/* ========================
   PRODUCT FIELDS
======================== */

add_action( 'acf/include_fields', function () {

	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( [
		'key'                   => 'group_sognos_product_fields',
		'title'                 => 'Product Fields',
		'fields'                => [

			[
				'key'      => 'field_sognos_product_tagline',
				'label'    => 'Tagline',
				'name'     => 'sognos_product_tagline',
				'type'     => 'text',
				'required' => 1,
			],

			[
				'key'           => 'field_sognos_product_icon',
				'label'         => 'Icon',
				'name'          => 'sognos_product_icon',
				'type'          => 'image',
				'required'      => 1,
				'return_format' => 'id',
				'preview_size'  => 'thumbnail',
			],

			[
				'key'      => 'field_sognos_product_colour',
				'label'    => 'Brand Colour',
				'name'     => 'sognos_product_colour',
				'type'     => 'color_picker',
				'required' => 1,
			],

			// CTA Label — always visible. Instructions guide editor to complete the pair.
			[
				'key'          => 'field_sognos_product_cta_label',
				'label'        => 'CTA Label',
				'name'         => 'sognos_product_cta_label',
				'type'         => 'text',
				'required'     => 0,
				'instructions' => 'Label and URL must be used together.',
			],

			// CTA URL — shown once a label is entered. Symmetric: label is always visible,
			// so if URL is filled, label is already present and visible above it.
			[
				'key'               => 'field_sognos_product_cta_url',
				'label'             => 'CTA URL',
				'name'              => 'sognos_product_cta_url',
				'type'              => 'url',
				'required'          => 0,
				'instructions'      => 'Label and URL must be used together.',
				'conditional_logic' => [
					[
						[
							'field'    => 'field_sognos_product_cta_label',
							'operator' => '!=',
							'value'    => '',
						],
					],
				],
			],

			[
				'key'           => 'field_sognos_product_featured',
				'label'         => 'Featured Product',
				'name'          => 'sognos_product_featured',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 0,
				'instructions'  => 'Featured products are promoted in the first slot of a featured-style grid.',
			],

		],
		'location'              => [
			[
				[
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'sognos_product',
				],
			],
		],
		'menu_order'            => 0,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
	] );

} );
