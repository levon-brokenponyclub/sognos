<?php
/**
 * Mega Menu System
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   MEGA MENU DATA
======================== */

function sognos_get_mega_menu_data() {
	$menu_data = array(
		'products'   => array(),
		'solutions'  => array(),
		'industries' => array(),
		'what_left'  => array(
			'heading'          => '',
			'description'      => '',
			'email'            => '',
			'phone'            => '',
			'icon'             => '',
			'background_color' => '',
		),
		'what_columns_config' => array(),
		'about_links_config'  => array(),
	);

	$post_types = array(
		'product'   => 'products',
		'solution'  => 'solutions',
		'industry'  => 'industries',
	);

	foreach ( $post_types as $post_type => $key ) {
		$posts = get_posts(
			array(
				'post_type'      => $post_type,
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			)
		);

		foreach ( $posts as $post ) {
			$menu_data[ $key ][] = array(
				'title' => $post->post_title,
				'url'   => get_permalink( $post->ID ),
			);
		}
	}

	if ( function_exists( 'sognos_get_option' ) ) {
		$left_heading = sognos_get_option( 'left_heading', 'mega_menu' );
		if ( null === $left_heading || '' === $left_heading ) {
			$left_heading = sognos_get_option( 'what_heading', 'mega_menu' );
		}

		$left_description = sognos_get_option( 'left_description', 'mega_menu' );
		if ( null === $left_description || '' === $left_description ) {
			$left_description = sognos_get_option( 'what_description', 'mega_menu' );
		}

		$left_email = sognos_get_option( 'left_email', 'mega_menu' );
		if ( null === $left_email || '' === $left_email ) {
			$left_email = sognos_get_option( 'what_email', 'mega_menu' );
		}

		$left_phone = sognos_get_option( 'left_phone', 'mega_menu' );
		if ( null === $left_phone || '' === $left_phone ) {
			$left_phone = sognos_get_option( 'what_phone', 'mega_menu' );
		}

		$left_icon = sognos_get_option( 'left_icon', 'mega_menu' );
		if ( null === $left_icon || '' === $left_icon ) {
			$left_icon = sognos_get_option( 'what_icon', 'mega_menu' );
		}

		$left_background_color = sognos_get_option( 'left_background_color', 'mega_menu' );
		if ( null === $left_background_color || '' === $left_background_color ) {
			$left_background_color = sognos_get_option( 'what_background_color', 'mega_menu' );
		}

		$left_columns_json = sognos_get_option( 'left_columns_json', 'mega_menu' );
		if ( null === $left_columns_json || '' === $left_columns_json ) {
			$left_columns_json = sognos_get_option( 'what_columns_json', 'mega_menu' );
		}

		$menu_data['what_left'] = array(
			'heading'          => (string) $left_heading,
			'description'      => (string) $left_description,
			'email'            => (string) $left_email,
			'phone'            => (string) $left_phone,
			'icon'             => (string) $left_icon,
			'background_color' => (string) $left_background_color,
			'email_icon'       => (string) sognos_get_option( 'left_email_icon', 'mega_menu' ),
			'phone_icon'       => (string) sognos_get_option( 'left_phone_icon', 'mega_menu' ),
		);

		$what_columns_json = (string) $left_columns_json;
		$about_links_json  = (string) sognos_get_option( 'about_links_json', 'mega_menu' );

		$what_columns_config = json_decode( $what_columns_json, true );
		$about_links_config  = json_decode( $about_links_json, true );

		if ( is_array( $what_columns_config ) ) {
			$menu_data['what_columns_config'] = $what_columns_config;
		}

		if ( is_array( $about_links_config ) ) {
			$menu_data['about_links_config'] = $about_links_config;
		}
	}

	return $menu_data;
}

/* ========================
   MENU MEGA CLASSES
======================== */

function sognos_add_mega_menu_classes( $classes, $item, $args ) {
	// Only apply to main menu (menu ID 4 or name containing "main")
	$is_main_menu = false;

	if ( isset( $args->menu ) ) {
		// Check by menu name/ID
		if ( is_numeric( $args->menu ) && 4 === (int) $args->menu ) {
			$is_main_menu = true;
		} elseif ( is_string( $args->menu ) && strpos( $args->menu, 'main' ) !== false ) {
			$is_main_menu = true;
		}
	}

	if ( !$is_main_menu ) {
		return $classes;
	}

	// Add mega menu class and data attribute to specific items
	$mega_items = array(
		'what'      => 'what we do',
		'about'     => 'about us',
		'knowledge' => 'knowledge hub',
	);

	$item_title = strtolower( trim( $item->title ) );

	foreach ( $mega_items as $key => $title ) {
		if ( strpos( $item_title, $title ) !== false ) {
			$classes[] = 'has-mega';
			$classes[] = $key;
			break; // Only add once per item
		}
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'sognos_add_mega_menu_classes', 10, 3 );

/* ========================
   MEGA PANEL ATTRIBUTES
======================== */

function sognos_set_mega_panel_attributes() {
	?>
	<script>
	// Immediately set data-menu attributes before scripts load
	(function() {
		const panelKeys = ['what', 'about', 'knowledge'];
		let panelIndex = 0;
		const panels = document.querySelectorAll('.sognos-mega-wrapper .mega-panel');
		
		panels.forEach((panel) => {
			// Set data-menu if empty or missing
			if ((!panel.getAttribute('data-menu') || panel.getAttribute('data-menu') === '') && panelIndex < panelKeys.length) {
				panel.setAttribute('data-menu', panelKeys[panelIndex]);
				panelIndex++;
			}
		});
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'sognos_set_mega_panel_attributes', 99 );
