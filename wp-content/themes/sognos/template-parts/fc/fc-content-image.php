<?php
/* ========================
   FC TEMPLATE: CONTENT + IMAGE
======================== */

$layout_style = get_sub_field( 'fc_content_image_layout_style' );
$theme        = get_sub_field( 'fc_content_image_theme' );
$eyebrow      = get_sub_field( 'fc_content_image_eyebrow' );
$headline     = get_sub_field( 'fc_content_image_headline' );
$body         = get_sub_field( 'fc_content_image_body' );
$cta_label    = get_sub_field( 'fc_content_image_cta_label' );
$cta_url      = get_sub_field( 'fc_content_image_cta_url' );
$cta_style    = get_sub_field( 'fc_content_image_cta_style' );
$image        = get_sub_field( 'fc_content_image_image' );
$caption      = get_sub_field( 'fc_content_image_caption' );
$badge        = get_sub_field( 'fc_content_image_badge' );

if ( ! $headline ) {
	return;
}
?>
<section class="fc-content-image fc-content-image--<?php echo esc_attr( $theme ); ?> fc-content-image--<?php echo esc_attr( $layout_style ); ?>">
	<div class="container">

		<div class="fc-content-image__inner">

			<div class="fc-content-image__content">

				<?php if ( $eyebrow ) : ?>
					<p class="fc-content-image__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>

				<h2 class="fc-content-image__headline"><?php echo esc_html( $headline ); ?></h2>

				<?php if ( $body ) : ?>
					<p class="fc-content-image__body"><?php echo esc_html( $body ); ?></p>
				<?php endif; ?>

				<?php if ( $cta_label && $cta_url ) : ?>
					<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--<?php echo esc_attr( $cta_style ? $cta_style : 'primary' ); ?>">
						<?php echo esc_html( $cta_label ); ?>
					</a>
				<?php endif; ?>

			</div>

			<?php if ( 'text-only' !== $layout_style && $image ) : ?>
				<div class="fc-content-image__media">

					<figure class="fc-content-image__figure">

						<?php echo wp_get_attachment_image( (int) $image, 'large', false, [ 'class' => 'fc-content-image__img' ] ); ?>

						<?php if ( $badge ) : ?>
							<span class="fc-content-image__badge"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>

						<?php if ( $caption ) : ?>
							<figcaption class="fc-content-image__caption"><?php echo esc_html( $caption ); ?></figcaption>
						<?php endif; ?>

					</figure>

				</div>
			<?php endif; ?>

		</div>

	</div>
</section>
