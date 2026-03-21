<?php
/**
 * Guide post type and taxonomy registration.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   POST TYPE CLASS
======================== */

final class STUG_Post_Type {

	/**
	 * Post type slug.
	 *
	 * @var string
	 */
	const POST_TYPE = 'stug_guide';

	/**
	 * Taxonomy slug.
	 *
	 * @var string
	 */
	const TAXONOMY = 'stug_category';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ) );
	}

	/**
	 * Register post type and taxonomy.
	 *
	 * @return void
	 */
	public function register() {
		$this->register_post_type();
		$this->register_taxonomy();
	}

	/**
	 * Seed the Sognos Hero Slider guide entry.
	 *
	 * @return int|WP_Error
	 */
	public function seed_hero_slider_guide() {
		$sections         = $this->sognos_get_hero_slider_sections();
		$seeded_content   = $this->sognos_build_content_from_sections( $sections );
		$seeded_meta_data = $this->sognos_build_meta_from_sections( $sections );
		$category_term_id = $this->get_or_create_category_term_id( 'Custom Plugins' );

		if ( is_wp_error( $category_term_id ) ) {
			return $category_term_id;
		}

		$existing_guide = get_page_by_title( 'Sognos Hero Slider', OBJECT, self::POST_TYPE );

		if ( $existing_guide instanceof WP_Post ) {
			wp_set_object_terms( $existing_guide->ID, array( (int) $category_term_id ), self::TAXONOMY, true );

			$this->sognos_backfill_guide_meta_from_content( (int) $existing_guide->ID );

			return (int) $existing_guide->ID;
		}

		$guide_id = wp_insert_post(
			array(
				'post_type'    => self::POST_TYPE,
				'post_status'  => 'publish',
				'post_title'   => 'Sognos Hero Slider',
				'post_content' => wp_kses_post( $seeded_content ),
			),
			true
		);

		if ( is_wp_error( $guide_id ) ) {
			return $guide_id;
		}

		wp_set_object_terms( $guide_id, array( (int) $category_term_id ), self::TAXONOMY );

		foreach ( $seeded_meta_data as $meta_key => $meta_value ) {
			if ( '' === trim( (string) $meta_value ) ) {
				continue;
			}

			update_post_meta( $guide_id, $meta_key, wp_kses_post( $meta_value ) );
		}

		return (int) $guide_id;
	}

	/**
	 * Backfill missing structured fields for all existing guides.
	 *
	 * @return void
	 */
	public function sognos_backfill_existing_guides() {
		$guide_ids = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'fields'         => 'ids',
				'posts_per_page' => -1,
				'no_found_rows'  => true,
			)
		);

		foreach ( $guide_ids as $guide_id ) {
			$this->sognos_backfill_guide_meta_from_content( (int) $guide_id );
		}
	}

	/**
	 * Get the seeded Hero Slider guide content.
	 *
	 * @return string
	 */
	public function get_hero_slider_content() {
		return $this->sognos_build_content_from_sections( $this->sognos_get_hero_slider_sections() );
	}

	/**
	 * Parse content sections and backfill missing meta fields.
	 *
	 * @param int $guide_id Guide post ID.
	 * @return void
	 */
	private function sognos_backfill_guide_meta_from_content( $guide_id ) {
		$guide_content = get_post_field( 'post_content', $guide_id );

		if ( ! is_string( $guide_content ) || '' === trim( $guide_content ) ) {
			return;
		}

		$sections  = $this->sognos_parse_sections_from_content( $guide_content );
		$meta_data = $this->sognos_build_meta_from_sections( $sections );

		foreach ( $meta_data as $meta_key => $meta_value ) {
			if ( ! $this->sognos_is_meta_empty( $guide_id, $meta_key ) ) {
				continue;
			}

			if ( '' === trim( (string) $meta_value ) ) {
				continue;
			}

			update_post_meta( $guide_id, $meta_key, wp_kses_post( $meta_value ) );
		}
	}

	/**
	 * Build seeded section content for Hero Slider.
	 *
	 * @return array<string, string>
	 */
	private function sognos_get_hero_slider_sections() {
		return array(
			'Overview'        => '<p>Sognos Hero Slider is a custom Elementor widget for managing hero slides in WordPress admin. It requires Elementor and provides repeater-based slide editing, animated SVG waves, per-slide overlays, configurable navigation styling, and responsive layout controls.</p>',
			'How to Use'      => '<ol><li>Place the plugin in <code>wp-content/plugins/sognos-hero-slider</code>.</li><li>Activate the plugin.</li><li>Open the target page in Elementor.</li><li>Search for <strong>Sognos Hero Slider</strong>.</li><li>Drag the widget onto the page.</li><li>Add or edit slides in the repeater controls.</li><li>Configure overlays, dot colors, waves, layout, typography, autoplay, and animation settings as needed.</li></ol>',
			'Key Features'    => '<ul><li>Repeater-based slide management inside Elementor.</li><li>GSAP-powered slide transitions.</li><li>Animated SVG line waves.</li><li>Per-slide background overlays with blend modes.</li><li>Customizable navigation styling.</li><li>Flexible grid and column alignment controls for responsive layouts.</li></ul>',
			'Important Notes' => '<ul><li>Elementor must be installed and activated before the widget will be available.</li><li>The guide is based on the current plugin bootstrap and README data only.</li><li>Changes made directly to the Hero Slider plugin should be reflected in this guide in a later documentation update.</li></ul>',
			'Troubleshooting' => '<ul><li>If the widget does not appear in Elementor, confirm that the plugin is active and Elementor is installed.</li><li>If styling or behavior looks outdated, clear caches and confirm the current plugin version is deployed.</li><li>If slide options are missing, open the widget in Elementor and review the repeater-based slide settings.</li></ul>',
			'Version'         => '<p>Guide source version: 1.5.0</p>',
		);
	}

	/**
	 * Build post content from section map.
	 *
	 * @param array<string, string> $sections Section map.
	 * @return string
	 */
	private function sognos_build_content_from_sections( $sections ) {
		$content = '';

		foreach ( $sections as $title => $section_content ) {
			$content .= sprintf( '<h2>%1$s</h2>%2$s', esc_html( $title ), wp_kses_post( $section_content ) );
		}

		return $content;
	}

	/**
	 * Build structured meta array from section map.
	 *
	 * @param array<string, string> $sections Section map.
	 * @return array<string, string>
	 */
	private function sognos_build_meta_from_sections( $sections ) {
		$overview_text = $this->sognos_text_from_section( $sections, 'Overview' );

		return array(
			'_stug_summary'         => wp_trim_words( $overview_text, 35, '...' ),
			'_stug_what'            => $overview_text,
			'_stug_how'             => $this->sognos_text_from_section( $sections, 'How to Use' ),
			'_stug_features'        => $this->sognos_text_from_section( $sections, 'Key Features' ),
			'_stug_notes'           => $this->sognos_text_from_section( $sections, 'Important Notes' ),
			'_stug_troubleshooting' => $this->sognos_text_from_section( $sections, 'Troubleshooting' ),
			'_stug_version'         => $this->sognos_text_from_section( $sections, 'Version' ),
		);
	}

	/**
	 * Parse required sections from post content.
	 *
	 * @param string $content Post content.
	 * @return array<string, string>
	 */
	private function sognos_parse_sections_from_content( $content ) {
		$sections = array(
			'Overview'        => '',
			'How to Use'      => '',
			'Key Features'    => '',
			'Important Notes' => '',
			'Troubleshooting' => '',
			'Version'         => '',
		);

		$pattern = '/<h2[^>]*>\s*(Overview|How to Use|Key Features|Important Notes|Troubleshooting|Version)\s*<\/h2>\s*(.*?)(?=<h2[^>]*>\s*(Overview|How to Use|Key Features|Important Notes|Troubleshooting|Version)\s*<\/h2>|$)/is';

		if ( ! preg_match_all( $pattern, $content, $matches, PREG_SET_ORDER ) ) {
			return $sections;
		}

		foreach ( $matches as $match ) {
			$section_title = isset( $match[1] ) ? trim( wp_strip_all_tags( (string) $match[1] ) ) : '';
			$section_body  = isset( $match[2] ) ? wp_kses_post( (string) $match[2] ) : '';

			if ( isset( $sections[ $section_title ] ) ) {
				$sections[ $section_title ] = $section_body;
			}
		}

		return $sections;
	}

	/**
	 * Resolve a plain-text value from a section.
	 *
	 * @param array<string, string> $sections Section map.
	 * @param string                $key Section key.
	 * @return string
	 */
	private function sognos_text_from_section( $sections, $key ) {
		$raw_value = isset( $sections[ $key ] ) ? (string) $sections[ $key ] : '';
		$sanitized = wp_kses_post( $raw_value );
		$plaintext = wp_strip_all_tags( html_entity_decode( $sanitized, ENT_QUOTES, 'UTF-8' ) );

		return trim( preg_replace( '/\s+/', ' ', $plaintext ) );
	}

	/**
	 * Determine if a meta field is effectively empty.
	 *
	 * @param int    $guide_id Guide post ID.
	 * @param string $meta_key Meta key.
	 * @return bool
	 */
	private function sognos_is_meta_empty( $guide_id, $meta_key ) {
		$meta_value = get_post_meta( $guide_id, $meta_key, true );

		return ! is_string( $meta_value ) || '' === trim( $meta_value );
	}

	/**
	 * Register guide post type.
	 *
	 * @return void
	 */
	public function register_post_type() {
		$labels = array(
			'name'               => esc_html__( 'Guide Entries', 'sognos-theme-user-guide' ),
			'singular_name'      => esc_html__( 'Guide Entry', 'sognos-theme-user-guide' ),
			'menu_name'          => esc_html__( 'Guide Entries', 'sognos-theme-user-guide' ),
			'name_admin_bar'     => esc_html__( 'Guide Entry', 'sognos-theme-user-guide' ),
			'add_new'            => esc_html__( 'Add New', 'sognos-theme-user-guide' ),
			'add_new_item'       => esc_html__( 'Add New Guide Entry', 'sognos-theme-user-guide' ),
			'edit_item'          => esc_html__( 'Edit Guide Entry', 'sognos-theme-user-guide' ),
			'new_item'           => esc_html__( 'New Guide Entry', 'sognos-theme-user-guide' ),
			'view_item'          => esc_html__( 'View Guide Entry', 'sognos-theme-user-guide' ),
			'search_items'       => esc_html__( 'Search Guide Entries', 'sognos-theme-user-guide' ),
			'not_found'          => esc_html__( 'No guide entries found.', 'sognos-theme-user-guide' ),
			'not_found_in_trash' => esc_html__( 'No guide entries found in Trash.', 'sognos-theme-user-guide' ),
			'all_items'          => esc_html__( 'All Guide Entries', 'sognos-theme-user-guide' ),
		);

		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => $labels,
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => 'sognos-theme-user-guide',
				'show_in_admin_bar'   => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'menu_position'       => null,
				'menu_icon'           => 'dashicons-media-document',
				'supports'            => array( 'title', 'editor', 'revisions' ),
				'capabilities'        => $this->get_post_type_capabilities(),
				'map_meta_cap'        => false,
			)
		);
	}

	/**
	 * Register guide taxonomy.
	 *
	 * @return void
	 */
	public function register_taxonomy() {
		$labels = array(
			'name'              => esc_html__( 'Guide Categories', 'sognos-theme-user-guide' ),
			'singular_name'     => esc_html__( 'Guide Category', 'sognos-theme-user-guide' ),
			'search_items'      => esc_html__( 'Search Guide Categories', 'sognos-theme-user-guide' ),
			'all_items'         => esc_html__( 'All Guide Categories', 'sognos-theme-user-guide' ),
			'parent_item'       => esc_html__( 'Parent Guide Category', 'sognos-theme-user-guide' ),
			'parent_item_colon' => esc_html__( 'Parent Guide Category:', 'sognos-theme-user-guide' ),
			'edit_item'         => esc_html__( 'Edit Guide Category', 'sognos-theme-user-guide' ),
			'update_item'       => esc_html__( 'Update Guide Category', 'sognos-theme-user-guide' ),
			'add_new_item'      => esc_html__( 'Add New Guide Category', 'sognos-theme-user-guide' ),
			'new_item_name'     => esc_html__( 'New Guide Category Name', 'sognos-theme-user-guide' ),
			'menu_name'         => esc_html__( 'Guide Categories', 'sognos-theme-user-guide' ),
		);

		register_taxonomy(
			self::TAXONOMY,
			array( self::POST_TYPE ),
			array(
				'labels'            => $labels,
				'public'            => false,
				'publicly_queryable'=> false,
				'hierarchical'      => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_menu'      => false,
				'show_in_rest'      => false,
				'rewrite'           => false,
				'query_var'         => false,
				'capabilities'      => $this->get_taxonomy_capabilities(),
			)
		);
	}

	/**
	 * Get post type capabilities.
	 *
	 * @return array<string, string>
	 */
	private function get_post_type_capabilities() {
		$edit_capability = STUG_Permissions::EDIT_CAPABILITY;

		return array(
			'edit_post'              => $edit_capability,
			'read_post'              => $edit_capability,
			'delete_post'            => $edit_capability,
			'edit_posts'             => $edit_capability,
			'edit_others_posts'      => $edit_capability,
			'publish_posts'          => $edit_capability,
			'read_private_posts'     => $edit_capability,
			'delete_posts'           => $edit_capability,
			'delete_private_posts'   => $edit_capability,
			'delete_published_posts' => $edit_capability,
			'delete_others_posts'    => $edit_capability,
			'edit_private_posts'     => $edit_capability,
			'edit_published_posts'   => $edit_capability,
			'create_posts'           => $edit_capability,
		);
	}

	/**
	 * Get taxonomy capabilities.
	 *
	 * @return array<string, string>
	 */
	private function get_taxonomy_capabilities() {
		$edit_capability = STUG_Permissions::EDIT_CAPABILITY;

		return array(
			'manage_terms' => $edit_capability,
			'edit_terms'   => $edit_capability,
			'delete_terms' => $edit_capability,
			'assign_terms' => $edit_capability,
		);
	}

	/**
	 * Get or create a guide category term.
	 *
	 * @param string $term_name Term name.
	 * @return int|WP_Error
	 */
	private function get_or_create_category_term_id( $term_name ) {
		$existing_term = term_exists( $term_name, self::TAXONOMY );

		if ( is_array( $existing_term ) && ! empty( $existing_term['term_id'] ) ) {
			return (int) $existing_term['term_id'];
		}

		if ( is_int( $existing_term ) ) {
			return $existing_term;
		}

		$new_term = wp_insert_term( $term_name, self::TAXONOMY );

		if ( is_wp_error( $new_term ) ) {
			return $new_term;
		}

		return isset( $new_term['term_id'] ) ? (int) $new_term['term_id'] : 0;
	}
}