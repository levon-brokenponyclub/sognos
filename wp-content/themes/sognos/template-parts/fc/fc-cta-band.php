<?php
/* ========================
   FC TEMPLATE: CTA BAND
======================== */

$source = get_sub_field( 'fc_cta_band_source' );

if ( 'global' === $source ) {
	// TODO: Register global CTA fields in fields-site-options.php (Phase 8)
	// Then replace these with: get_field( 'sognos_global_cta_*', 'option' )
	$layout_style = 'centered';
	$theme        = get_field( 'sognos_global_cta_band_theme', 'option' );
	$headline     = get_field( 'sognos_global_cta_band_headline', 'option' );
	$subheadline  = get_field( 'sognos_global_cta_band_subheadline', 'option' );
	$cta_label    = get_field( 'sognos_global_cta_band_cta_label', 'option' );
	$cta_url      = get_field( 'sognos_global_cta_band_cta_url', 'option' );
	$cta_style    = get_field( 'sognos_global_cta_band_cta_style', 'option' );
	$cta2_label   = get_field( 'sognos_global_cta_band_cta2_label', 'option' );
	$cta2_url     = get_field( 'sognos_global_cta_band_cta2_url', 'option' );
	$bg_image     = get_field( 'sognos_global_cta_band_bg_image', 'option' );
} else {
	$layout_style = get_sub_field( 'fc_cta_band_layout_style' );
	$theme        = get_sub_field( 'fc_cta_band_theme' );
	$headline     = get_sub_field( 'fc_cta_band_headline' );
	$subheadline  = get_sub_field( 'fc_cta_band_subheadline' );
	$cta_label    = get_sub_field( 'fc_cta_band_cta_label' );
	$cta_url      = get_sub_field( 'fc_cta_band_cta_url' );
	$cta_style    = get_sub_field( 'fc_cta_band_cta_style' );
	$cta2_label   = get_sub_field( 'fc_cta_band_cta2_label' );
	$cta2_url     = get_sub_field( 'fc_cta_band_cta2_url' );
	$bg_image     = get_sub_field( 'fc_cta_band_bg_image' );
}

if ( ! $headline ) {
	return;
}
?>
<section class="fc-cta-band fc-cta-band--<?php echo esc_attr( $theme ? $theme : 'primary' ); ?> fc-cta-band--<?php echo esc_attr( $layout_style ? $layout_style : 'centered' ); ?>">

	<?php if ( $bg_image ) : ?>
		<div class="fc-cta-band__bg-image" aria-hidden="true">
			<?php echo wp_get_attachment_image( (int) $bg_image, 'full', false, [ 'class' => 'fc-cta-band__bg-img' ] ); ?>
		</div>
	<?php endif; ?>

	<div class="fc-cta-band__inner container">

		<div class="fc-cta-band__content">

			<h2 class="fc-cta-band__headline"><?php echo esc_html( $headline ); ?></h2>

			<?php if ( $subheadline ) : ?>
				<p class="fc-cta-band__subheadline"><?php echo esc_html( $subheadline ); ?></p>
			<?php endif; ?>

			<?php if ( $cta_label || $cta2_label ) : ?>
				<div class="fc-cta-band__ctas">

					<?php if ( $cta_label && $cta_url ) : ?>
						<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--<?php echo esc_attr( $cta_style ? $cta_style : 'white' ); ?>">
							<?php echo esc_html( $cta_label ); ?>
						</a>
					<?php endif; ?>

					<?php if ( $cta2_label && $cta2_url ) : ?>
						<a href="<?php echo esc_url( $cta2_url ); ?>" class="btn btn--outline">
							<?php echo esc_html( $cta2_label ); ?>
						</a>
					<?php endif; ?>

				</div>
			<?php endif; ?>

		</div>

	</div>

</section>
