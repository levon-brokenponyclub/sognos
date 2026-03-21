<?php get_header(); ?>
<main id="site-content">
<?php
if ( have_rows( 'page_flexible_content' ) ) :
	while ( have_rows( 'page_flexible_content' ) ) : the_row();
		$layout = get_row_layout();
		get_template_part( 'template-parts/fc/' . $layout );
	endwhile;
endif;
?>
</main>
<?php get_footer(); ?>
