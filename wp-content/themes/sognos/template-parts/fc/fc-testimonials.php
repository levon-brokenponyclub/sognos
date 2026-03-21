<?php
/* ========================
   FC TEMPLATE: TESTIMONIALS
======================== */

$headline      = get_sub_field( 'fc_testimonials_headline' );
$display_style = get_sub_field( 'fc_testimonials_display_style' );
$columns       = get_sub_field( 'fc_testimonials_columns' );
$theme         = get_sub_field( 'fc_testimonials_theme' );
$source        = get_sub_field( 'fc_testimonials_source' );

if ( 'global' === $source ) {
	// TODO: Register global testimonials fields in fields-site-options.php (Phase 8)
	// Then replace with: get_field( 'sognos_global_testimonials_items', 'option' )
	$items = get_field( 'sognos_global_testimonials_items', 'option' );
} else {
	$items = get_sub_field( 'fc_testimonials_items' );
}

if ( empty( $items ) ) {
	return;
}

$classes = [
	'fc-testimonials',
	'fc-testimonials--' . esc_attr( $theme ),
	'fc-testimonials--' . esc_attr( $display_style ),
];

if ( 'grid' === $display_style && $columns ) {
	$classes[] = 'fc-testimonials--cols-' . esc_attr( $columns );
}
?>
<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<div class="container">

		<?php if ( $headline ) : ?>
			<h2 class="fc-testimonials__headline"><?php echo esc_html( $headline ); ?></h2>
		<?php endif; ?>

		<ul class="fc-testimonials__items">

			<?php foreach ( $items as $item ) :
				$quote   = isset( $item['item_quote'] ) ? $item['item_quote'] : '';
				$name    = isset( $item['item_name'] ) ? $item['item_name'] : '';
				$role    = isset( $item['item_role'] ) ? $item['item_role'] : '';
				$company = isset( $item['item_company'] ) ? $item['item_company'] : '';
				$avatar  = isset( $item['item_avatar'] ) ? (int) $item['item_avatar'] : 0;
				$rating  = isset( $item['item_rating'] ) ? (int) $item['item_rating'] : 0;

				if ( ! $quote || ! $name ) {
					continue;
				}
			?>
				<li class="fc-testimonials__item">

					<?php if ( $rating >= 1 && $rating <= 5 ) : ?>
						<div class="fc-testimonials__rating" aria-label="<?php echo esc_attr( $rating ); ?> out of 5 stars">
							<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
								<span class="fc-testimonials__star fc-testimonials__star--<?php echo $i <= $rating ? 'filled' : 'empty'; ?>" aria-hidden="true"></span>
							<?php endfor; ?>
						</div>
					<?php endif; ?>

					<blockquote class="fc-testimonials__quote">
						<p><?php echo esc_html( $quote ); ?></p>
					</blockquote>

					<footer class="fc-testimonials__attribution">

						<?php if ( $avatar ) : ?>
							<div class="fc-testimonials__avatar">
								<?php echo wp_get_attachment_image( $avatar, 'thumbnail', false, [ 'class' => 'fc-testimonials__avatar-img' ] ); ?>
							</div>
						<?php endif; ?>

						<div class="fc-testimonials__meta">
							<cite class="fc-testimonials__name"><?php echo esc_html( $name ); ?></cite>

							<?php if ( $role || $company ) : ?>
								<p class="fc-testimonials__role">
									<?php
									if ( $role && $company ) {
										echo esc_html( $role ) . ', ' . esc_html( $company );
									} elseif ( $role ) {
										echo esc_html( $role );
									} else {
										echo esc_html( $company );
									}
									?>
								</p>
							<?php endif; ?>
						</div>

					</footer>

				</li>

			<?php endforeach; ?>

		</ul>

	</div>
</section>
