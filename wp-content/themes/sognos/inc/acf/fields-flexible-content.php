<?php
/* ========================
   FLEXIBLE CONTENT FIELDS
======================== */

add_action( 'acf/include_fields', function () {

	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( [
		'key'                   => 'group_page_flexible_content',
		'title'                 => 'Page Content',
		'fields'                => [
			[
				'key'          => 'field_page_flexible_content',
				'label'        => 'Page Content',
				'name'         => 'page_flexible_content',
				'type'         => 'flexible_content',
				'button_label' => 'Add Component',
				'min'          => 0,
				'max'          => 0,
				'layouts'      => [
					sognos_fc_layout_hero(),
					sognos_fc_layout_feature_grid(),
					sognos_fc_layout_content_image(),
					sognos_fc_layout_cta_band(),
					sognos_fc_layout_testimonials(),
					sognos_fc_layout_product_grid(),
					sognos_fc_layout_logo_strip(),
					sognos_fc_layout_stats(),
					sognos_fc_layout_faq(),
					sognos_fc_layout_video(),
					sognos_fc_layout_steps(),
					sognos_fc_layout_team_grid(),
					sognos_fc_layout_icon_row(),
					sognos_fc_layout_text_block(),
					sognos_fc_layout_spacer(),
				],
			],
		],
		'location'              => [
			[
				[
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'page',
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


/* ========================
   LAYOUT: HERO
======================== */

function sognos_fc_layout_hero() {
	return [
		'key'        => 'layout_fc_hero',
		'name'       => 'fc_hero',
		'label'      => 'Hero',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'           => 'field_fc_hero_layout_style',
				'label'         => 'Layout Style',
				'name'          => 'fc_hero_layout_style',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'centered'      => 'Centered',
					'split-left'    => 'Split – Image Left',
					'split-right'   => 'Split – Image Right',
					'split-product' => 'Split – Product Card',
					'minimal'       => 'Minimal',
				],
				'default_value' => 'centered',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_hero_theme',
				'label'         => 'Theme',
				'name'          => 'fc_hero_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'      => 'field_fc_hero_eyebrow',
				'label'    => 'Eyebrow Label',
				'name'     => 'fc_hero_eyebrow',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_hero_headline',
				'label'    => 'Headline',
				'name'     => 'fc_hero_headline',
				'type'     => 'text',
				'required' => 1,
			],

			[
				'key'      => 'field_fc_hero_subheadline',
				'label'    => 'Subheadline',
				'name'     => 'fc_hero_subheadline',
				'type'     => 'textarea',
				'required' => 0,
				'rows'     => 3,
			],

			[
				'key'      => 'field_fc_hero_cta_primary_label',
				'label'    => 'Primary CTA Label',
				'name'     => 'fc_hero_cta_primary_label',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_hero_cta_primary_url',
				'label'    => 'Primary CTA URL',
				'name'     => 'fc_hero_cta_primary_url',
				'type'     => 'url',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_hero_cta_secondary_label',
				'label'    => 'Secondary CTA Label',
				'name'     => 'fc_hero_cta_secondary_label',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_hero_cta_secondary_url',
				'label'    => 'Secondary CTA URL',
				'name'     => 'fc_hero_cta_secondary_url',
				'type'     => 'url',
				'required' => 0,
			],

			// Shown for split-left and split-right only
			[
				'key'               => 'field_fc_hero_image',
				'label'             => 'Image',
				'name'              => 'fc_hero_image',
				'type'              => 'image',
				'required'          => 0,
				'return_format'     => 'id',
				'preview_size'      => 'medium',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_hero_layout_style', 'operator' => '==', 'value' => 'split-left' ] ],
					[ [ 'field' => 'field_fc_hero_layout_style', 'operator' => '==', 'value' => 'split-right' ] ],
				],
			],

			// Shown for split-product only
			[
				'key'               => 'field_fc_hero_product',
				'label'             => 'Product',
				'name'              => 'fc_hero_product',
				'type'              => 'post_object',
				'required'          => 0,
				'post_type'         => [ 'sognos_product' ],
				'multiple'          => 0,
				'return_format'     => 'id',
				'instructions'      => 'Select the product to display as a card in this hero.',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_hero_layout_style', 'operator' => '==', 'value' => 'split-product' ] ],
				],
			],

			// Background type — shown for centered and minimal only
			[
				'key'               => 'field_fc_hero_bg_type',
				'label'             => 'Background Type',
				'name'              => 'fc_hero_bg_type',
				'type'              => 'select',
				'required'          => 0,
				'choices'           => [
					'none'   => 'None',
					'colour' => 'Colour',
					'image'  => 'Image',
					'video'  => 'Video',
				],
				'default_value'     => 'none',
				'return_format'     => 'value',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_hero_layout_style', 'operator' => '==', 'value' => 'centered' ] ],
					[ [ 'field' => 'field_fc_hero_layout_style', 'operator' => '==', 'value' => 'minimal' ] ],
				],
			],

			[
				'key'               => 'field_fc_hero_bg_colour',
				'label'             => 'Background Colour',
				'name'              => 'fc_hero_bg_colour',
				'type'              => 'color_picker',
				'required'          => 0,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_hero_bg_type', 'operator' => '==', 'value' => 'colour' ] ],
				],
			],

			[
				'key'               => 'field_fc_hero_bg_image',
				'label'             => 'Background Image',
				'name'              => 'fc_hero_bg_image',
				'type'              => 'image',
				'required'          => 0,
				'return_format'     => 'id',
				'preview_size'      => 'medium',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_hero_bg_type', 'operator' => '==', 'value' => 'image' ] ],
				],
			],

			[
				'key'               => 'field_fc_hero_bg_video_url',
				'label'             => 'Background Video URL',
				'name'              => 'fc_hero_bg_video_url',
				'type'              => 'url',
				'required'          => 0,
				'instructions'      => 'Link to a self-hosted MP4 file. YouTube and Vimeo are not supported for background video.',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_hero_bg_type', 'operator' => '==', 'value' => 'video' ] ],
				],
			],

			[
				'key'           => 'field_fc_hero_show_scroll',
				'label'         => 'Show Scroll Indicator',
				'name'          => 'fc_hero_show_scroll',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 0,
			],

		],
	];
}


/* ========================
   LAYOUT: FEATURE GRID
======================== */

function sognos_fc_layout_feature_grid() {
	return [
		'key'        => 'layout_fc_feature_grid',
		'name'       => 'fc_feature_grid',
		'label'      => 'Feature Grid',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_feature_grid_eyebrow',
				'label'    => 'Eyebrow Label',
				'name'     => 'fc_feature_grid_eyebrow',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_feature_grid_headline',
				'label'    => 'Headline',
				'name'     => 'fc_feature_grid_headline',
				'type'     => 'text',
				'required' => 1,
			],

			[
				'key'      => 'field_fc_feature_grid_subheadline',
				'label'    => 'Subheadline',
				'name'     => 'fc_feature_grid_subheadline',
				'type'     => 'textarea',
				'required' => 0,
				'rows'     => 3,
			],

			[
				'key'           => 'field_fc_feature_grid_columns',
				'label'         => 'Columns',
				'name'          => 'fc_feature_grid_columns',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'2' => '2 Columns',
					'3' => '3 Columns',
					'4' => '4 Columns',
				],
				'default_value' => '3',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_feature_grid_theme',
				'label'         => 'Theme',
				'name'          => 'fc_feature_grid_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'          => 'field_fc_feature_grid_items',
				'label'        => 'Features',
				'name'         => 'fc_feature_grid_items',
				'type'         => 'repeater',
				'required'     => 1,
				'min'          => 2,
				'max'          => 0,
				'layout'       => 'block',
				'button_label' => 'Add Feature',
				'sub_fields'   => [
					[
						'key'           => 'field_fc_feature_grid_item_icon',
						'label'         => 'Icon',
						'name'          => 'item_icon',
						'type'          => 'image',
						'required'      => 1,
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
					],
					[
						'key'      => 'field_fc_feature_grid_item_label',
						'label'    => 'Label',
						'name'     => 'item_label',
						'type'     => 'text',
						'required' => 1,
					],
					[
						'key'      => 'field_fc_feature_grid_item_description',
						'label'    => 'Description',
						'name'     => 'item_description',
						'type'     => 'textarea',
						'required' => 0,
						'rows'     => 3,
					],
					[
						'key'      => 'field_fc_feature_grid_item_link_url',
						'label'    => 'Link URL',
						'name'     => 'item_link_url',
						'type'     => 'url',
						'required' => 0,
					],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: CONTENT + IMAGE
======================== */

function sognos_fc_layout_content_image() {
	return [
		'key'        => 'layout_fc_content_image',
		'name'       => 'fc_content_image',
		'label'      => 'Content + Image',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'           => 'field_fc_content_image_layout_style',
				'label'         => 'Layout Style',
				'name'          => 'fc_content_image_layout_style',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'image-left'  => 'Image Left',
					'image-right' => 'Image Right',
					'image-below' => 'Image Below',
					'text-only'   => 'Text Only',
				],
				'default_value' => 'image-right',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_content_image_theme',
				'label'         => 'Theme',
				'name'          => 'fc_content_image_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'      => 'field_fc_content_image_eyebrow',
				'label'    => 'Eyebrow Label',
				'name'     => 'fc_content_image_eyebrow',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_content_image_headline',
				'label'    => 'Headline',
				'name'     => 'fc_content_image_headline',
				'type'     => 'text',
				'required' => 1,
			],

			[
				'key'      => 'field_fc_content_image_body',
				'label'    => 'Body Text',
				'name'     => 'fc_content_image_body',
				'type'     => 'textarea',
				'required' => 1,
				'rows'     => 5,
			],

			[
				'key'      => 'field_fc_content_image_cta_label',
				'label'    => 'CTA Label',
				'name'     => 'fc_content_image_cta_label',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_content_image_cta_url',
				'label'    => 'CTA URL',
				'name'     => 'fc_content_image_cta_url',
				'type'     => 'url',
				'required' => 0,
			],

			[
				'key'           => 'field_fc_content_image_cta_style',
				'label'         => 'CTA Style',
				'name'          => 'fc_content_image_cta_style',
				'type'          => 'select',
				'required'      => 0,
				'choices'       => [
					'primary'   => 'Primary',
					'secondary' => 'Secondary',
					'outline'   => 'Outline',
					'link'      => 'Link',
				],
				'default_value' => 'primary',
				'return_format' => 'value',
			],

			// Hidden when text-only
			[
				'key'               => 'field_fc_content_image_image',
				'label'             => 'Image',
				'name'              => 'fc_content_image_image',
				'type'              => 'image',
				'required'          => 0,
				'return_format'     => 'id',
				'preview_size'      => 'medium',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_content_image_layout_style', 'operator' => '!=', 'value' => 'text-only' ] ],
				],
			],

			[
				'key'      => 'field_fc_content_image_caption',
				'label'    => 'Image Caption',
				'name'     => 'fc_content_image_caption',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'          => 'field_fc_content_image_badge',
				'label'        => 'Image Badge',
				'name'         => 'fc_content_image_badge',
				'type'         => 'text',
				'required'     => 0,
				'instructions' => 'Short label overlaid on the image. e.g. "Award Winning". Leave blank for none.',
			],

		],
	];
}


/* ========================
   LAYOUT: CTA BAND
======================== */

function sognos_fc_layout_cta_band() {
	return [
		'key'        => 'layout_fc_cta_band',
		'name'       => 'fc_cta_band',
		'label'      => 'CTA Band',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'           => 'field_fc_cta_band_source',
				'label'         => 'Content Source',
				'name'          => 'fc_cta_band_source',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'global' => 'Global (use site-wide CTA settings)',
					'custom' => 'Custom (override for this page)',
				],
				'default_value' => 'global',
				'return_format' => 'value',
				'instructions'  => 'Global pulls from Sognos Settings → Global Components → CTA Banner.',
			],

			[
				'key'               => 'field_fc_cta_band_layout_style',
				'label'             => 'Layout Style',
				'name'              => 'fc_cta_band_layout_style',
				'type'              => 'select',
				'required'          => 0,
				'choices'           => [
					'centered' => 'Centered',
					'split'    => 'Split',
				],
				'default_value'     => 'centered',
				'return_format'     => 'value',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_theme',
				'label'             => 'Theme',
				'name'              => 'fc_cta_band_theme',
				'type'              => 'select',
				'required'          => 0,
				'choices'           => [
					'primary' => 'Primary Blue',
					'dark'    => 'Dark',
					'light'   => 'Light',
					'branded' => 'Branded',
				],
				'default_value'     => 'primary',
				'return_format'     => 'value',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_headline',
				'label'             => 'Headline',
				'name'              => 'fc_cta_band_headline',
				'type'              => 'text',
				'required'          => 0,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_subheadline',
				'label'             => 'Subheadline',
				'name'              => 'fc_cta_band_subheadline',
				'type'              => 'text',
				'required'          => 0,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_cta_label',
				'label'             => 'CTA Label',
				'name'              => 'fc_cta_band_cta_label',
				'type'              => 'text',
				'required'          => 0,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_cta_url',
				'label'             => 'CTA URL',
				'name'              => 'fc_cta_band_cta_url',
				'type'              => 'url',
				'required'          => 0,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_cta_style',
				'label'             => 'CTA Style',
				'name'              => 'fc_cta_band_cta_style',
				'type'              => 'select',
				'required'          => 0,
				'choices'           => [
					'primary'   => 'Primary',
					'secondary' => 'Secondary',
					'outline'   => 'Outline',
					'white'     => 'White',
				],
				'default_value'     => 'white',
				'return_format'     => 'value',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_cta2_label',
				'label'             => 'Secondary CTA Label',
				'name'              => 'fc_cta_band_cta2_label',
				'type'              => 'text',
				'required'          => 0,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_cta2_url',
				'label'             => 'Secondary CTA URL',
				'name'              => 'fc_cta_band_cta2_url',
				'type'              => 'url',
				'required'          => 0,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'               => 'field_fc_cta_band_bg_image',
				'label'             => 'Background Image',
				'name'              => 'fc_cta_band_bg_image',
				'type'              => 'image',
				'required'          => 0,
				'return_format'     => 'id',
				'preview_size'      => 'medium',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_cta_band_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: TESTIMONIALS
======================== */

function sognos_fc_layout_testimonials() {
	return [
		'key'        => 'layout_fc_testimonials',
		'name'       => 'fc_testimonials',
		'label'      => 'Testimonials',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_testimonials_headline',
				'label'    => 'Headline',
				'name'     => 'fc_testimonials_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'           => 'field_fc_testimonials_display_style',
				'label'         => 'Display Style',
				'name'          => 'fc_testimonials_display_style',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'slider' => 'Slider',
					'grid'   => 'Grid',
					'single' => 'Single',
				],
				'default_value' => 'slider',
				'return_format' => 'value',
			],

			[
				'key'               => 'field_fc_testimonials_columns',
				'label'             => 'Columns',
				'name'              => 'fc_testimonials_columns',
				'type'              => 'select',
				'required'          => 0,
				'choices'           => [
					'2' => '2 Columns',
					'3' => '3 Columns',
				],
				'default_value'     => '3',
				'return_format'     => 'value',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_testimonials_display_style', 'operator' => '==', 'value' => 'grid' ] ],
				],
			],

			[
				'key'           => 'field_fc_testimonials_theme',
				'label'         => 'Theme',
				'name'          => 'fc_testimonials_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_testimonials_source',
				'label'         => 'Content Source',
				'name'          => 'fc_testimonials_source',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'global' => 'Global (use site-wide testimonials)',
					'custom' => 'Custom (override for this page)',
				],
				'default_value' => 'global',
				'return_format' => 'value',
				'instructions'  => 'Global pulls from Sognos Settings → Global Components → Testimonials.',
			],

			[
				'key'               => 'field_fc_testimonials_items',
				'label'             => 'Testimonials',
				'name'              => 'fc_testimonials_items',
				'type'              => 'repeater',
				'required'          => 0,
				'min'               => 1,
				'max'               => 0,
				'layout'            => 'block',
				'button_label'      => 'Add Testimonial',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_testimonials_source', 'operator' => '==', 'value' => 'custom' ] ],
				],
				'sub_fields' => [
					[
						'key'      => 'field_fc_testimonials_item_quote',
						'label'    => 'Quote',
						'name'     => 'item_quote',
						'type'     => 'textarea',
						'required' => 1,
						'rows'     => 4,
					],
					[
						'key'      => 'field_fc_testimonials_item_name',
						'label'    => 'Name',
						'name'     => 'item_name',
						'type'     => 'text',
						'required' => 1,
					],
					[
						'key'      => 'field_fc_testimonials_item_role',
						'label'    => 'Job Title',
						'name'     => 'item_role',
						'type'     => 'text',
						'required' => 0,
					],
					[
						'key'      => 'field_fc_testimonials_item_company',
						'label'    => 'Company',
						'name'     => 'item_company',
						'type'     => 'text',
						'required' => 0,
					],
					[
						'key'           => 'field_fc_testimonials_item_avatar',
						'label'         => 'Avatar',
						'name'          => 'item_avatar',
						'type'          => 'image',
						'required'      => 0,
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
					],
					[
						'key'      => 'field_fc_testimonials_item_rating',
						'label'    => 'Star Rating',
						'name'     => 'item_rating',
						'type'     => 'number',
						'required' => 0,
						'min'      => 1,
						'max'      => 5,
					],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: PRODUCT GRID
======================== */

function sognos_fc_layout_product_grid() {
	return [
		'key'        => 'layout_fc_product_grid',
		'name'       => 'fc_product_grid',
		'label'      => 'Product Grid',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_product_grid_headline',
				'label'    => 'Headline',
				'name'     => 'fc_product_grid_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_product_grid_subheadline',
				'label'    => 'Subheadline',
				'name'     => 'fc_product_grid_subheadline',
				'type'     => 'textarea',
				'required' => 0,
				'rows'     => 3,
			],

			[
				'key'           => 'field_fc_product_grid_layout_style',
				'label'         => 'Layout Style',
				'name'          => 'fc_product_grid_layout_style',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'grid'     => 'Grid (all equal)',
					'featured' => 'Featured (first item large)',
				],
				'default_value' => 'grid',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_product_grid_source',
				'label'         => 'Product Source',
				'name'          => 'fc_product_grid_source',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'all'         => 'All Products',
					'by_category' => 'By Category',
					'manual'      => 'Manual Selection',
				],
				'default_value' => 'all',
				'return_format' => 'value',
			],

			[
				'key'               => 'field_fc_product_grid_category',
				'label'             => 'Product Category',
				'name'              => 'fc_product_grid_category',
				'type'              => 'taxonomy',
				'required'          => 0,
				'taxonomy'          => 'sognos_product_cat',
				'field_type'        => 'select',
				'return_value'      => 'id',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_product_grid_source', 'operator' => '==', 'value' => 'by_category' ] ],
				],
			],

			[
				'key'               => 'field_fc_product_grid_max',
				'label'             => 'Maximum Items',
				'name'              => 'fc_product_grid_max',
				'type'              => 'number',
				'required'          => 0,
				'default_value'     => 6,
				'min'               => 1,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_product_grid_source', 'operator' => '!=', 'value' => 'manual' ] ],
				],
			],

			[
				'key'               => 'field_fc_product_grid_manual',
				'label'             => 'Select Products',
				'name'              => 'fc_product_grid_manual',
				'type'              => 'post_object',
				'required'          => 0,
				'post_type'         => [ 'sognos_product' ],
				'multiple'          => 1,
				'return_format'     => 'id',
				'instructions'      => 'Select and order the products to display.',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_product_grid_source', 'operator' => '==', 'value' => 'manual' ] ],
				],
			],

			[
				'key'           => 'field_fc_product_grid_columns',
				'label'         => 'Columns',
				'name'          => 'fc_product_grid_columns',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'2' => '2 Columns',
					'3' => '3 Columns',
					'4' => '4 Columns',
				],
				'default_value' => '3',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_product_grid_show_price',
				'label'         => 'Show Price',
				'name'          => 'fc_product_grid_show_price',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 0,
			],

			[
				'key'           => 'field_fc_product_grid_show_cta',
				'label'         => 'Show CTA Button',
				'name'          => 'fc_product_grid_show_cta',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 1,
			],

			[
				'key'           => 'field_fc_product_grid_theme',
				'label'         => 'Theme',
				'name'          => 'fc_product_grid_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

		],
	];
}


/* ========================
   LAYOUT: LOGO STRIP
======================== */

function sognos_fc_layout_logo_strip() {
	return [
		'key'        => 'layout_fc_logo_strip',
		'name'       => 'fc_logo_strip',
		'label'      => 'Logo Strip',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_logo_strip_headline',
				'label'    => 'Headline',
				'name'     => 'fc_logo_strip_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'           => 'field_fc_logo_strip_display_style',
				'label'         => 'Display Style',
				'name'          => 'fc_logo_strip_display_style',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'row'      => 'Row',
					'carousel' => 'Carousel',
				],
				'default_value' => 'row',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_logo_strip_theme',
				'label'         => 'Theme',
				'name'          => 'fc_logo_strip_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
					'muted' => 'Muted',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'          => 'field_fc_logo_strip_logos',
				'label'        => 'Logos',
				'name'         => 'fc_logo_strip_logos',
				'type'         => 'repeater',
				'required'     => 1,
				'min'          => 2,
				'max'          => 0,
				'layout'       => 'table',
				'button_label' => 'Add Logo',
				'sub_fields'   => [
					[
						'key'           => 'field_fc_logo_strip_logo_image',
						'label'         => 'Logo',
						'name'          => 'logo_image',
						'type'          => 'image',
						'required'      => 1,
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
					],
					[
						'key'      => 'field_fc_logo_strip_logo_alt',
						'label'    => 'Alt Text',
						'name'     => 'logo_alt',
						'type'     => 'text',
						'required' => 1,
					],
					[
						'key'      => 'field_fc_logo_strip_logo_link_url',
						'label'    => 'Link URL',
						'name'     => 'logo_link_url',
						'type'     => 'url',
						'required' => 0,
					],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: STATS
======================== */

function sognos_fc_layout_stats() {
	return [
		'key'        => 'layout_fc_stats',
		'name'       => 'fc_stats',
		'label'      => 'Stats / Numbers',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_stats_eyebrow',
				'label'    => 'Eyebrow Label',
				'name'     => 'fc_stats_eyebrow',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_stats_headline',
				'label'    => 'Headline',
				'name'     => 'fc_stats_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'           => 'field_fc_stats_columns',
				'label'         => 'Columns',
				'name'          => 'fc_stats_columns',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'2' => '2 Columns',
					'3' => '3 Columns',
					'4' => '4 Columns',
				],
				'default_value' => '3',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_stats_theme',
				'label'         => 'Theme',
				'name'          => 'fc_stats_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light'   => 'Light',
					'dark'    => 'Dark',
					'primary' => 'Primary',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'          => 'field_fc_stats_items',
				'label'        => 'Stats',
				'name'         => 'fc_stats_items',
				'type'         => 'repeater',
				'required'     => 1,
				'min'          => 2,
				'max'          => 8,
				'layout'       => 'table',
				'button_label' => 'Add Stat',
				'sub_fields'   => [
					[
						'key'          => 'field_fc_stats_stat_number',
						'label'        => 'Number / Value',
						'name'         => 'stat_number',
						'type'         => 'text',
						'required'     => 1,
						'instructions' => 'e.g. "10,000+" or "99.9%"',
					],
					[
						'key'      => 'field_fc_stats_stat_label',
						'label'    => 'Label',
						'name'     => 'stat_label',
						'type'     => 'text',
						'required' => 1,
					],
					[
						'key'      => 'field_fc_stats_stat_description',
						'label'    => 'Description',
						'name'     => 'stat_description',
						'type'     => 'text',
						'required' => 0,
					],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: FAQ
======================== */

function sognos_fc_layout_faq() {
	return [
		'key'        => 'layout_fc_faq',
		'name'       => 'fc_faq',
		'label'      => 'FAQ / Accordion',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_faq_headline',
				'label'    => 'Headline',
				'name'     => 'fc_faq_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_faq_subheadline',
				'label'    => 'Subheadline',
				'name'     => 'fc_faq_subheadline',
				'type'     => 'textarea',
				'required' => 0,
				'rows'     => 3,
			],

			[
				'key'           => 'field_fc_faq_theme',
				'label'         => 'Theme',
				'name'          => 'fc_faq_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'          => 'field_fc_faq_items',
				'label'        => 'Questions',
				'name'         => 'fc_faq_items',
				'type'         => 'repeater',
				'required'     => 1,
				'min'          => 1,
				'max'          => 0,
				'layout'       => 'block',
				'button_label' => 'Add Question',
				'sub_fields'   => [
					[
						'key'      => 'field_fc_faq_faq_question',
						'label'    => 'Question',
						'name'     => 'faq_question',
						'type'     => 'text',
						'required' => 1,
					],
					[
						'key'      => 'field_fc_faq_faq_answer',
						'label'    => 'Answer',
						'name'     => 'faq_answer',
						'type'     => 'textarea',
						'required' => 1,
						'rows'     => 5,
					],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: VIDEO
======================== */

function sognos_fc_layout_video() {
	return [
		'key'        => 'layout_fc_video',
		'name'       => 'fc_video',
		'label'      => 'Video Block',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_video_headline',
				'label'    => 'Headline',
				'name'     => 'fc_video_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_video_subheadline',
				'label'    => 'Subheadline',
				'name'     => 'fc_video_subheadline',
				'type'     => 'textarea',
				'required' => 0,
				'rows'     => 3,
			],

			[
				'key'           => 'field_fc_video_type',
				'label'         => 'Video Type',
				'name'          => 'fc_video_type',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'embed'  => 'Embed (YouTube / Vimeo)',
					'file'   => 'File (self-hosted MP4)',
					'iframe' => 'iFrame',
				],
				'default_value' => 'embed',
				'return_format' => 'value',
			],

			[
				'key'               => 'field_fc_video_embed_url',
				'label'             => 'Embed URL',
				'name'              => 'fc_video_embed_url',
				'type'              => 'url',
				'required'          => 0,
				'instructions'      => 'Paste the full YouTube or Vimeo URL.',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_video_type', 'operator' => '==', 'value' => 'embed' ] ],
				],
			],

			[
				'key'               => 'field_fc_video_file',
				'label'             => 'Video File',
				'name'              => 'fc_video_file',
				'type'              => 'file',
				'required'          => 0,
				'return_format'     => 'id',
				'mime_types'        => 'mp4',
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_video_type', 'operator' => '==', 'value' => 'file' ] ],
				],
			],

			[
				'key'               => 'field_fc_video_iframe_url',
				'label'             => 'iFrame URL',
				'name'              => 'fc_video_iframe_url',
				'type'              => 'url',
				'required'          => 0,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_video_type', 'operator' => '==', 'value' => 'iframe' ] ],
				],
			],

			[
				'key'           => 'field_fc_video_poster',
				'label'         => 'Poster Image',
				'name'          => 'fc_video_poster',
				'type'          => 'image',
				'required'      => 1,
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'instructions'  => 'Displayed before the video plays.',
			],

			[
				'key'           => 'field_fc_video_autoplay',
				'label'         => 'Autoplay',
				'name'          => 'fc_video_autoplay',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 0,
			],

			[
				'key'           => 'field_fc_video_theme',
				'label'         => 'Theme',
				'name'          => 'fc_video_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

		],
	];
}


/* ========================
   LAYOUT: STEPS
======================== */

function sognos_fc_layout_steps() {
	return [
		'key'        => 'layout_fc_steps',
		'name'       => 'fc_steps',
		'label'      => 'Steps / Process',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_steps_eyebrow',
				'label'    => 'Eyebrow Label',
				'name'     => 'fc_steps_eyebrow',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_steps_headline',
				'label'    => 'Headline',
				'name'     => 'fc_steps_headline',
				'type'     => 'text',
				'required' => 1,
			],

			[
				'key'      => 'field_fc_steps_subheadline',
				'label'    => 'Subheadline',
				'name'     => 'fc_steps_subheadline',
				'type'     => 'textarea',
				'required' => 0,
				'rows'     => 3,
			],

			[
				'key'           => 'field_fc_steps_layout_style',
				'label'         => 'Layout Style',
				'name'          => 'fc_steps_layout_style',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'horizontal' => 'Horizontal',
					'vertical'   => 'Vertical',
					'numbered'   => 'Numbered',
				],
				'default_value' => 'horizontal',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_steps_theme',
				'label'         => 'Theme',
				'name'          => 'fc_steps_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'          => 'field_fc_steps_items',
				'label'        => 'Steps',
				'name'         => 'fc_steps_items',
				'type'         => 'repeater',
				'required'     => 1,
				'min'          => 2,
				'max'          => 8,
				'layout'       => 'block',
				'button_label' => 'Add Step',
				'sub_fields'   => [
					[
						'key'          => 'field_fc_steps_step_number',
						'label'        => 'Step Number Override',
						'name'         => 'step_number',
						'type'         => 'text',
						'required'     => 0,
						'instructions' => 'Optional. Leave blank to auto-number. e.g. "01"',
					],
					[
						'key'      => 'field_fc_steps_step_label',
						'label'    => 'Label',
						'name'     => 'step_label',
						'type'     => 'text',
						'required' => 1,
					],
					[
						'key'      => 'field_fc_steps_step_description',
						'label'    => 'Description',
						'name'     => 'step_description',
						'type'     => 'textarea',
						'required' => 0,
						'rows'     => 3,
					],
					[
						'key'           => 'field_fc_steps_step_icon',
						'label'         => 'Icon',
						'name'          => 'step_icon',
						'type'          => 'image',
						'required'      => 0,
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
					],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: TEAM GRID
======================== */

function sognos_fc_layout_team_grid() {
	return [
		'key'        => 'layout_fc_team_grid',
		'name'       => 'fc_team_grid',
		'label'      => 'Team Grid',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_team_grid_headline',
				'label'    => 'Headline',
				'name'     => 'fc_team_grid_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'      => 'field_fc_team_grid_subheadline',
				'label'    => 'Subheadline',
				'name'     => 'fc_team_grid_subheadline',
				'type'     => 'textarea',
				'required' => 0,
				'rows'     => 3,
			],

			[
				'key'           => 'field_fc_team_grid_columns',
				'label'         => 'Columns',
				'name'          => 'fc_team_grid_columns',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'2' => '2 Columns',
					'3' => '3 Columns',
					'4' => '4 Columns',
				],
				'default_value' => '3',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_team_grid_theme',
				'label'         => 'Theme',
				'name'          => 'fc_team_grid_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'          => 'field_fc_team_grid_members',
				'label'        => 'Team Members',
				'name'         => 'fc_team_grid_members',
				'type'         => 'repeater',
				'required'     => 1,
				'min'          => 1,
				'max'          => 0,
				'layout'       => 'block',
				'button_label' => 'Add Team Member',
				'sub_fields'   => [
					[
						'key'      => 'field_fc_team_grid_member_name',
						'label'    => 'Name',
						'name'     => 'member_name',
						'type'     => 'text',
						'required' => 1,
					],
					[
						'key'      => 'field_fc_team_grid_member_role',
						'label'    => 'Job Title',
						'name'     => 'member_role',
						'type'     => 'text',
						'required' => 1,
					],
					[
						'key'      => 'field_fc_team_grid_member_bio',
						'label'    => 'Bio',
						'name'     => 'member_bio',
						'type'     => 'textarea',
						'required' => 0,
						'rows'     => 3,
					],
					[
						'key'           => 'field_fc_team_grid_member_photo',
						'label'         => 'Photo',
						'name'          => 'member_photo',
						'type'          => 'image',
						'required'      => 1,
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
					],
					[
						'key'      => 'field_fc_team_grid_member_linkedin',
						'label'    => 'LinkedIn URL',
						'name'     => 'member_linkedin',
						'type'     => 'url',
						'required' => 0,
					],
					[
						'key'      => 'field_fc_team_grid_member_email',
						'label'    => 'Email',
						'name'     => 'member_email',
						'type'     => 'email',
						'required' => 0,
					],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: ICON ROW
======================== */

function sognos_fc_layout_icon_row() {
	return [
		'key'        => 'layout_fc_icon_row',
		'name'       => 'fc_icon_row',
		'label'      => 'Icon Row',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_icon_row_headline',
				'label'    => 'Headline',
				'name'     => 'fc_icon_row_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'           => 'field_fc_icon_row_theme',
				'label'         => 'Theme',
				'name'          => 'fc_icon_row_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

			[
				'key'          => 'field_fc_icon_row_items',
				'label'        => 'Icons',
				'name'         => 'fc_icon_row_items',
				'type'         => 'repeater',
				'required'     => 1,
				'min'          => 2,
				'max'          => 8,
				'layout'       => 'table',
				'button_label' => 'Add Icon',
				'sub_fields'   => [
					[
						'key'           => 'field_fc_icon_row_item_icon',
						'label'         => 'Icon',
						'name'          => 'item_icon',
						'type'          => 'image',
						'required'      => 1,
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
					],
					[
						'key'      => 'field_fc_icon_row_item_label',
						'label'    => 'Label',
						'name'     => 'item_label',
						'type'     => 'text',
						'required' => 1,
					],
				],
			],

		],
	];
}


/* ========================
   LAYOUT: TEXT BLOCK
   WYSIWYG permitted here only — long-form editorial content
======================== */

function sognos_fc_layout_text_block() {
	return [
		'key'        => 'layout_fc_text_block',
		'name'       => 'fc_text_block',
		'label'      => 'Text Block',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'      => 'field_fc_text_block_headline',
				'label'    => 'Headline',
				'name'     => 'fc_text_block_headline',
				'type'     => 'text',
				'required' => 0,
			],

			[
				'key'          => 'field_fc_text_block_content',
				'label'        => 'Content',
				'name'         => 'fc_text_block_content',
				'type'         => 'wysiwyg',
				'required'     => 1,
				'toolbar'      => 'basic',
				'media_upload' => 0,
				'instructions' => 'For legal pages and long-form editorial content only. Do not use for marketing copy.',
			],

			[
				'key'           => 'field_fc_text_block_max_width',
				'label'         => 'Max Width',
				'name'          => 'fc_text_block_max_width',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'narrow'   => 'Narrow',
					'standard' => 'Standard',
					'wide'     => 'Wide',
				],
				'default_value' => 'standard',
				'return_format' => 'value',
			],

			[
				'key'           => 'field_fc_text_block_theme',
				'label'         => 'Theme',
				'name'          => 'fc_text_block_theme',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'light' => 'Light',
					'dark'  => 'Dark',
				],
				'default_value' => 'light',
				'return_format' => 'value',
			],

		],
	];
}


/* ========================
   LAYOUT: SPACER
======================== */

function sognos_fc_layout_spacer() {
	return [
		'key'        => 'layout_fc_spacer',
		'name'       => 'fc_spacer',
		'label'      => 'Spacer / Divider',
		'display'    => 'block',
		'min'        => 0,
		'max'        => 0,
		'sub_fields' => [

			[
				'key'           => 'field_fc_spacer_height',
				'label'         => 'Height',
				'name'          => 'fc_spacer_height',
				'type'          => 'select',
				'required'      => 1,
				'choices'       => [
					'small'  => 'Small (40px)',
					'medium' => 'Medium (80px)',
					'large'  => 'Large (120px)',
					'custom' => 'Custom',
				],
				'default_value' => 'medium',
				'return_format' => 'value',
			],

			[
				'key'               => 'field_fc_spacer_custom_px',
				'label'             => 'Custom Height (px)',
				'name'              => 'fc_spacer_custom_px',
				'type'              => 'number',
				'required'          => 0,
				'min'               => 0,
				'max'               => 400,
				'step'              => 4,
				'conditional_logic' => [
					[ [ 'field' => 'field_fc_spacer_height', 'operator' => '==', 'value' => 'custom' ] ],
				],
			],

			[
				'key'           => 'field_fc_spacer_show_line',
				'label'         => 'Show Divider Line',
				'name'          => 'fc_spacer_show_line',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 0,
			],

		],
	];
}
