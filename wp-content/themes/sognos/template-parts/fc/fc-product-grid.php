<?php
/* ========================
   FC TEMPLATE: PRODUCT GRID
======================== */

$headline     = get_sub_field( 'fc_product_grid_headline' );
$subheadline  = get_sub_field( 'fc_product_grid_subheadline' );
$layout_style = get_sub_field( 'fc_product_grid_layout_style' );
$source       = get_sub_field( 'fc_product_grid_source' );
$category     = get_sub_field( 'fc_product_grid_category' );
$max          = get_sub_field( 'fc_product_grid_max' );
$manual_ids   = get_sub_field( 'fc_product_grid_manual' );
$columns      = get_sub_field( 'fc_product_grid_columns' );
$show_price   = get_sub_field( 'fc_product_grid_show_price' );
$show_cta     = get_sub_field( 'fc_product_grid_show_cta' );
$theme        = get_sub_field( 'fc_product_grid_theme' );

// Build query args based on source
$query_args = [
	'post_type'      => 'sognos_product',
	'post_status'    => 'publish',
	'posts_per_page' => $max ? (int) $max : 6,
	'no_found_rows'  => true,
];

if ( 'manual' === $source && ! empty( $manual_ids ) ) {
	$query_args['post__in']       = array_map( 'intval', (array) $manual_ids );
	$query_args['orderby']        = 'post__in';
	$query_args['posts_per_page'] = -1;
} elseif ( 'by_category' === $source && $category ) {
	$query_args['tax_query'] = [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		[
			'taxonomy' => 'sognos_product_cat',
			'field'    => 'term_id',
			'terms'    => (int) $category,
		],
	];
}

$products = new WP_Query( $query_args );

if ( ! $products->have_posts() ) {
	return;
}
?>
<section class="fc-product-grid fc-product-grid--<?php echo esc_attr( $theme ); ?> fc-product-grid--<?php echo esc_attr( $layout_style ); ?> fc-product-grid--cols-<?php echo esc_attr( $columns ); ?>">
	<div class="container">

		<?php if ( $headline || $subheadline ) : ?>
			<div class="fc-product-grid__header">

				<?php if ( $headline ) : ?>
					<h2 class="fc-product-grid__headline"><?php echo esc_html( $headline ); ?></h2>
				<?php endif; ?>

				<?php if ( $subheadline ) : ?>
					<p class="fc-product-grid__subheadline"><?php echo esc_html( $subheadline ); ?></p>
				<?php endif; ?>

			</div>
		<?php endif; ?>

		<ul class="fc-product-grid__items">

			<?php while ( $products->have_posts() ) : $products->the_post();
				$product_id      = get_the_ID();
				$product_title   = get_the_title();
				$product_tagline = get_field( 'sognos_product_tagline', $product_id );
				$product_icon    = get_field( 'sognos_product_icon', $product_id );
				$product_colour  = get_field( 'sognos_product_colour', $product_id );
				$product_cta_label = get_field( 'sognos_product_cta_label', $product_id );
				$product_cta_url   = get_field( 'sognos_product_cta_url', $product_id );
				$product_featured  = get_field( 'sognos_product_featured', $product_id );

				$item_classes = [ 'fc-product-grid__item' ];
				if ( 'featured' === $layout_style && $product_featured ) {
					$item_classes[] = 'fc-product-grid__item--featured';
				}
			?>
				<li class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>" style="--product-colour:<?php echo esc_attr( $product_colour ); ?>">

					<?php if ( $product_icon ) : ?>
						<div class="fc-product-grid__icon">
							<?php echo wp_get_attachment_image( (int) $product_icon, 'thumbnail', false, [ 'class' => 'fc-product-grid__icon-img' ] ); ?>
						</div>
					<?php endif; ?>

					<h3 class="fc-product-grid__title"><?php echo esc_html( $product_title ); ?></h3>

					<?php if ( $product_tagline ) : ?>
						<p class="fc-product-grid__tagline"><?php echo esc_html( $product_tagline ); ?></p>
					<?php endif; ?>

					<?php if ( $show_cta && $product_cta_label && $product_cta_url ) : ?>
						<a href="<?php echo esc_url( $product_cta_url ); ?>" class="btn btn--primary fc-product-grid__cta">
							<?php echo esc_html( $product_cta_label ); ?>
						</a>
					<?php endif; ?>

				</li>

			<?php endwhile; wp_reset_postdata(); ?>

		</ul>

	</div>
</section>
