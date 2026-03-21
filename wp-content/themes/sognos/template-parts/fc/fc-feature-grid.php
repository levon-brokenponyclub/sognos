<?php
/* ========================
   FC TEMPLATE: FEATURE GRID
======================== */

$eyebrow     = get_sub_field( 'fc_feature_grid_eyebrow' );
$headline    = get_sub_field( 'fc_feature_grid_headline' );
$subheadline = get_sub_field( 'fc_feature_grid_subheadline' );
$columns     = get_sub_field( 'fc_feature_grid_columns' );
$theme       = get_sub_field( 'fc_feature_grid_theme' );
$items       = get_sub_field( 'fc_feature_grid_items' );

if ( ! $headline || empty( $items ) ) {
	return;
}
?>
<section class="fc-feature-grid fc-feature-grid--<?php echo esc_attr( $theme ); ?> fc-feature-grid--cols-<?php echo esc_attr( $columns ); ?>">
	<div class="container">

		<div class="fc-feature-grid__header">

			<?php if ( $eyebrow ) : ?>
				<p class="fc-feature-grid__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<h2 class="fc-feature-grid__headline"><?php echo esc_html( $headline ); ?></h2>

			<?php if ( $subheadline ) : ?>
				<p class="fc-feature-grid__subheadline"><?php echo esc_html( $subheadline ); ?></p>
			<?php endif; ?>

		</div>

		<ul class="fc-feature-grid__items">

			<?php foreach ( $items as $item ) :
				$icon        = isset( $item['item_icon'] ) ? (int) $item['item_icon'] : 0;
				$label       = isset( $item['item_label'] ) ? $item['item_label'] : '';
				$description = isset( $item['item_description'] ) ? $item['item_description'] : '';
				$link_url    = isset( $item['item_link_url'] ) ? $item['item_link_url'] : '';

				if ( ! $label ) {
					continue;
				}
			?>
				<li class="fc-feature-grid__item">

					<?php if ( $icon ) : ?>
						<div class="fc-feature-grid__item-icon">
							<?php echo wp_get_attachment_image( $icon, 'thumbnail', false, [ 'class' => 'fc-feature-grid__icon-img' ] ); ?>
						</div>
					<?php endif; ?>

					<h3 class="fc-feature-grid__item-label"><?php echo esc_html( $label ); ?></h3>

					<?php if ( $description ) : ?>
						<p class="fc-feature-grid__item-description"><?php echo esc_html( $description ); ?></p>
					<?php endif; ?>

					<?php if ( $link_url ) : ?>
						<a href="<?php echo esc_url( $link_url ); ?>" class="fc-feature-grid__item-link">
							<?php esc_html_e( 'Learn more', 'sognos' ); ?>
						</a>
					<?php endif; ?>

				</li>
			<?php endforeach; ?>

		</ul>

	</div>
</section>
