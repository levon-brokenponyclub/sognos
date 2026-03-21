<?php
/* ========================
   FC TEMPLATE: HERO
======================== */

$layout_style = get_sub_field( 'fc_hero_layout_style' );
$theme        = get_sub_field( 'fc_hero_theme' );
$eyebrow      = get_sub_field( 'fc_hero_eyebrow' );
$headline     = get_sub_field( 'fc_hero_headline' );
$subheadline  = get_sub_field( 'fc_hero_subheadline' );

$cta_primary_label   = get_sub_field( 'fc_hero_cta_primary_label' );
$cta_primary_url     = get_sub_field( 'fc_hero_cta_primary_url' );
$cta_secondary_label = get_sub_field( 'fc_hero_cta_secondary_label' );
$cta_secondary_url   = get_sub_field( 'fc_hero_cta_secondary_url' );

$show_scroll = get_sub_field( 'fc_hero_show_scroll' );

// Split layout fields
$hero_image   = get_sub_field( 'fc_hero_image' );
$hero_product = get_sub_field( 'fc_hero_product' );

// Background fields (centered / minimal only)
$bg_type      = get_sub_field( 'fc_hero_bg_type' );
$bg_colour    = get_sub_field( 'fc_hero_bg_colour' );
$bg_image     = get_sub_field( 'fc_hero_bg_image' );
$bg_video_url = get_sub_field( 'fc_hero_bg_video_url' );

if ( ! $headline ) {
	return;
}

$classes = [ 'fc-hero', 'fc-hero--' . esc_attr( $layout_style ), 'fc-hero--' . esc_attr( $theme ) ];

// Inline style for colour background only
$inline_style = '';
if ( 'colour' === $bg_type && $bg_colour ) {
	$inline_style = ' style="background-color:' . esc_attr( $bg_colour ) . '"';
}
?>
<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $inline_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already escaped above ?>>

	<?php if ( 'image' === $bg_type && $bg_image ) : ?>
		<div class="fc-hero__bg-image">
			<?php echo wp_get_attachment_image( $bg_image, 'full', false, [ 'class' => 'fc-hero__bg-img', 'aria-hidden' => 'true' ] ); ?>
		</div>
	<?php endif; ?>

	<?php if ( 'video' === $bg_type && $bg_video_url ) : ?>
		<div class="fc-hero__bg-video" aria-hidden="true">
			<video autoplay muted loop playsinline>
				<source src="<?php echo esc_url( $bg_video_url ); ?>" type="video/mp4">
			</video>
		</div>
	<?php endif; ?>

	<div class="fc-hero__inner container">

		<div class="fc-hero__content">

			<?php if ( $eyebrow ) : ?>
				<p class="fc-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<h1 class="fc-hero__headline"><?php echo esc_html( $headline ); ?></h1>

			<?php if ( $subheadline ) : ?>
				<p class="fc-hero__subheadline"><?php echo esc_html( $subheadline ); ?></p>
			<?php endif; ?>

			<?php if ( $cta_primary_label || $cta_secondary_label ) : ?>
				<div class="fc-hero__ctas">

					<?php if ( $cta_primary_label && $cta_primary_url ) : ?>
						<a href="<?php echo esc_url( $cta_primary_url ); ?>" class="btn btn--primary">
							<?php echo esc_html( $cta_primary_label ); ?>
						</a>
					<?php endif; ?>

					<?php if ( $cta_secondary_label && $cta_secondary_url ) : ?>
						<a href="<?php echo esc_url( $cta_secondary_url ); ?>" class="btn btn--secondary">
							<?php echo esc_html( $cta_secondary_label ); ?>
						</a>
					<?php endif; ?>

				</div>
			<?php endif; ?>

		</div>

		<?php if ( in_array( $layout_style, [ 'split-left', 'split-right' ], true ) && $hero_image ) : ?>
			<div class="fc-hero__media">
				<?php echo wp_get_attachment_image( $hero_image, 'large', false, [ 'class' => 'fc-hero__img' ] ); ?>
			</div>
		<?php endif; ?>

		<?php if ( 'split-product' === $layout_style && $hero_product ) :
			$product_id      = (int) $hero_product;
			$product_title   = get_the_title( $product_id );
			$product_tagline = get_field( 'sognos_product_tagline', $product_id );
			$product_icon    = get_field( 'sognos_product_icon', $product_id );
			$product_colour  = get_field( 'sognos_product_colour', $product_id );
			$product_cta_label = get_field( 'sognos_product_cta_label', $product_id );
			$product_cta_url   = get_field( 'sognos_product_cta_url', $product_id );

			if ( $product_title ) :
		?>
			<div class="fc-hero__product-card" style="--product-colour:<?php echo esc_attr( $product_colour ); ?>">

				<?php if ( $product_icon ) : ?>
					<div class="fc-hero__product-icon">
						<?php echo wp_get_attachment_image( $product_icon, 'thumbnail', false, [ 'class' => 'fc-hero__product-icon-img' ] ); ?>
					</div>
				<?php endif; ?>

				<h2 class="fc-hero__product-title"><?php echo esc_html( $product_title ); ?></h2>

				<?php if ( $product_tagline ) : ?>
					<p class="fc-hero__product-tagline"><?php echo esc_html( $product_tagline ); ?></p>
				<?php endif; ?>

				<?php if ( $product_cta_label && $product_cta_url ) : ?>
					<a href="<?php echo esc_url( $product_cta_url ); ?>" class="btn btn--primary">
						<?php echo esc_html( $product_cta_label ); ?>
					</a>
				<?php endif; ?>

			</div>
		<?php endif; endif; ?>

	</div>

	<?php if ( $show_scroll ) : ?>
		<div class="fc-hero__scroll-indicator" aria-hidden="true"></div>
	<?php endif; ?>

</section>
