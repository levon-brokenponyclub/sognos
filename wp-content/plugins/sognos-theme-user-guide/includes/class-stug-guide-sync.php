<?php
/**
 * Source-of-truth sync service for seeded guides.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   GUIDE SYNC CLASS
======================== */

final class STUG_Guide_Sync {

	/**
	 * Sync all registered system guides.
	 *
	 * @return array<string, mixed>
	 */
	public function sognos_sync_all_guides() {
		$definitions = $this->sognos_get_guide_definitions();
		$results     = array();

		foreach ( $definitions as $definition ) {
			$results[] = $this->sognos_sync_single_guide( $definition );
		}

		return array(
			'success' => true,
			'count'   => count( $results ),
			'items'   => $results,
		);
	}

	/**
	 * Sync one guide definition.
	 *
	 * @param array<string, mixed> $definition Guide definition.
	 * @return array<string, mixed>
	 */
	private function sognos_sync_single_guide( $definition ) {
		$title          = isset( $definition['title'] ) ? sanitize_text_field( (string) $definition['title'] ) : '';
		$category_name  = isset( $definition['category'] ) ? sanitize_text_field( (string) $definition['category'] ) : '';
		$source_key     = isset( $definition['source_key'] ) ? sanitize_key( (string) $definition['source_key'] ) : '';
		$source_version = isset( $definition['version'] ) ? sanitize_text_field( (string) $definition['version'] ) : '';
		$post_content   = isset( $definition['post_content'] ) ? wp_kses_post( (string) $definition['post_content'] ) : '';
		$meta_fields    = isset( $definition['meta'] ) && is_array( $definition['meta'] ) ? $definition['meta'] : array();

		if ( '' === $title || '' === $category_name || '' === $source_key || '' === $source_version || '' === trim( $post_content ) ) {
			return array(
				'title'  => $title,
				'action' => 'skipped',
				'id'     => 0,
			);
		}

		$term_id = $this->sognos_get_or_create_category_term_id( $category_name );

		if ( is_wp_error( $term_id ) || ! $term_id ) {
			return array(
				'title'  => $title,
				'action' => 'category_error',
				'id'     => 0,
			);
		}

		$existing_post = $this->sognos_find_existing_guide( $title, $source_key );

		if ( $existing_post instanceof WP_Post ) {
			return $this->sognos_update_existing_guide( $existing_post, (int) $term_id, $source_key, $source_version, $post_content, $meta_fields );
		}

		return $this->sognos_create_guide( $title, (int) $term_id, $source_key, $source_version, $post_content, $meta_fields );
	}

	/**
	 * Create a new guide post.
	 *
	 * @param string                $title Guide title.
	 * @param int                   $term_id Category term ID.
	 * @param string                $source_key Source key.
	 * @param string                $source_version Source version.
	 * @param string                $post_content Guide content.
	 * @param array<string, string> $meta_fields Structured fields.
	 * @return array<string, mixed>
	 */
	private function sognos_create_guide( $title, $term_id, $source_key, $source_version, $post_content, $meta_fields ) {
		$guide_id = wp_insert_post(
			array(
				'post_type'    => STUG_Post_Type::POST_TYPE,
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $post_content,
			),
			true
		);

		if ( is_wp_error( $guide_id ) ) {
			return array(
				'title'  => $title,
				'action' => 'insert_error',
				'id'     => 0,
			);
		}

		wp_set_object_terms( (int) $guide_id, array( $term_id ), STUG_Post_Type::TAXONOMY );
		$this->sognos_sync_meta_fields( (int) $guide_id, $meta_fields, $source_key, $source_version );

		return array(
			'title'  => $title,
			'action' => 'created',
			'id'     => (int) $guide_id,
		);
	}

	/**
	 * Update an existing guide post when needed.
	 *
	 * @param WP_Post               $post Existing post.
	 * @param int                   $term_id Category term ID.
	 * @param string                $source_key Source key.
	 * @param string                $source_version Source version.
	 * @param string                $post_content Source content.
	 * @param array<string, string> $meta_fields Structured fields.
	 * @return array<string, mixed>
	 */
	private function sognos_update_existing_guide( $post, $term_id, $source_key, $source_version, $post_content, $meta_fields ) {
		$post_id            = (int) $post->ID;
		$current_source_key = sanitize_key( (string) get_post_meta( $post_id, '_stug_source_key', true ) );
		$current_version    = sanitize_text_field( (string) get_post_meta( $post_id, '_stug_source_version', true ) );
		$current_content    = is_string( $post->post_content ) ? $post->post_content : '';
		$needs_update       = ( $current_source_key !== $source_key ) || ( $current_version !== $source_version ) || ( trim( $current_content ) !== trim( $post_content ) );

		if ( $needs_update ) {
			wp_update_post(
				array(
					'ID'           => $post_id,
					'post_title'   => sanitize_text_field( $post->post_title ),
					'post_content' => $post_content,
				)
			);

			$this->sognos_sync_meta_fields( $post_id, $meta_fields, $source_key, $source_version );
		} else {
			$this->sognos_backfill_missing_meta_from_content( $post_id, $current_content );
			$this->sognos_sync_source_meta( $post_id, $source_key, $source_version );
		}

		wp_set_object_terms( $post_id, array( $term_id ), STUG_Post_Type::TAXONOMY, true );

		return array(
			'title'  => (string) $post->post_title,
			'action' => $needs_update ? 'updated' : 'checked',
			'id'     => $post_id,
		);
	}

	/**
	 * Sync structured and source metadata.
	 *
	 * @param int                   $post_id Guide ID.
	 * @param array<string, string> $meta_fields Structured fields.
	 * @param string                $source_key Source key.
	 * @param string                $source_version Source version.
	 * @return void
	 */
	private function sognos_sync_meta_fields( $post_id, $meta_fields, $source_key, $source_version ) {
		$allowed_keys = array(
			'_stug_summary',
			'_stug_what',
			'_stug_how',
			'_stug_features',
			'_stug_notes',
			'_stug_troubleshooting',
			'_stug_version',
			'_stug_related_plugin',
		);

		foreach ( $allowed_keys as $meta_key ) {
			$meta_value = isset( $meta_fields[ $meta_key ] ) ? wp_kses_post( (string) $meta_fields[ $meta_key ] ) : '';
			update_post_meta( $post_id, $meta_key, $meta_value );
		}

		$this->sognos_sync_source_meta( $post_id, $source_key, $source_version );
	}

	/**
	 * Sync source key and source version metadata.
	 *
	 * @param int    $post_id Guide ID.
	 * @param string $source_key Source key.
	 * @param string $source_version Source version.
	 * @return void
	 */
	private function sognos_sync_source_meta( $post_id, $source_key, $source_version ) {
		update_post_meta( $post_id, '_stug_source_key', sanitize_key( $source_key ) );
		update_post_meta( $post_id, '_stug_source_version', sanitize_text_field( $source_version ) );
	}

	/**
	 * Find existing guide by source key first, then by title.
	 *
	 * @param string $title Guide title.
	 * @param string $source_key Source key.
	 * @return WP_Post|null
	 */
	private function sognos_find_existing_guide( $title, $source_key ) {
		$posts = get_posts(
			array(
				'post_type'      => STUG_Post_Type::POST_TYPE,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => 1,
				'meta_key'       => '_stug_source_key',
				'meta_value'     => $source_key,
			)
		);

		if ( ! empty( $posts ) && $posts[0] instanceof WP_Post ) {
			return $posts[0];
		}

		$title_match = get_page_by_title( $title, OBJECT, STUG_Post_Type::POST_TYPE );

		if ( $title_match instanceof WP_Post ) {
			return $title_match;
		}

		return null;
	}

	/**
	 * Fill missing meta values by parsing section headings from content.
	 *
	 * @param int    $post_id Guide post ID.
	 * @param string $content Guide content.
	 * @return void
	 */
	private function sognos_backfill_missing_meta_from_content( $post_id, $content ) {
		$sections = $this->sognos_parse_sections_from_content( $content );
		$mapped   = array(
			'_stug_summary'         => wp_trim_words( $this->sognos_plain_text( $sections['Overview'] ), 35, '...' ),
			'_stug_what'            => $this->sognos_plain_text( $sections['Overview'] ),
			'_stug_how'             => $this->sognos_plain_text( $sections['How to Use'] ),
			'_stug_features'        => $this->sognos_plain_text( $sections['Key Features'] ),
			'_stug_notes'           => $this->sognos_plain_text( $sections['Important Notes'] ),
			'_stug_troubleshooting' => $this->sognos_plain_text( $sections['Troubleshooting'] ),
			'_stug_version'         => $this->sognos_plain_text( $sections['Version'] ),
		);

		foreach ( $mapped as $meta_key => $value ) {
			$current = get_post_meta( $post_id, $meta_key, true );

			if ( is_string( $current ) && '' !== trim( $current ) ) {
				continue;
			}

			if ( '' === trim( (string) $value ) ) {
				continue;
			}

			update_post_meta( $post_id, $meta_key, wp_kses_post( (string) $value ) );
		}
	}

	/**
	 * Parse required section blocks from content.
	 *
	 * @param string $content Guide content.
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
	 * Convert HTML to normalized plaintext.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	private function sognos_plain_text( $value ) {
		$sanitized = wp_kses_post( (string) $value );
		$plaintext = wp_strip_all_tags( html_entity_decode( $sanitized, ENT_QUOTES, 'UTF-8' ) );

		return trim( preg_replace( '/\s+/', ' ', $plaintext ) );
	}

	/**
	 * Build guide definitions for sync.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function sognos_get_guide_definitions() {
		$hero_sections = array(
			'Overview'        => '<p>Sognos Hero Slider is an advanced Elementor-native hero slider widget for Sognos. It provides repeater-based slide management, GSAP-powered transitions, animated SVG line waves, per-slide background overlays with blend modes, customizable navigation styling, flexible grid/column alignment controls, and reliable per-slide CSS variable hydration for consistent styling in both the frontend and Elementor editor.</p>',
			'How to Use'      => '<ol><li>Place the plugin in <code>wp-content/plugins/sognos-hero-slider</code>.</li><li>Activate it from Plugins.</li><li>Open a page in Elementor.</li><li>Search for <strong>Sognos Hero Slider</strong>.</li><li>Drag the widget onto the page.</li><li>Edit slides using repeater controls.</li><li>Configure overlays, dot colors, wave visibility, content styling, layout, typography, autoplay, and animation options.</li><li>In Elementor editor, selecting a repeater slide syncs the live preview to that slide automatically, including per-slide gradient and button color variables.</li></ol>',
			'Key Features'    => '<ul><li>Elementor-native widget workflow.</li><li>Repeater-managed slide sets.</li><li>GSAP-powered animation transitions.</li><li>Animated SVG line waves with per-slide visibility toggle.</li><li>Per-slide overlay image blend modes.</li><li>Per-slide inactive and active dot color controls.</li><li>Flexible layout and navigation styling controls.</li><li>Elementor editor slide sync — preview follows the active repeater row.</li><li>Per-slide CSS variable hydration on init, transition, and safety backfill pass.</li><li>Global background gradient controls with per-slide override precedence.</li></ul>',
			'Important Notes' => '<ul><li>Elementor must be installed and activated.</li><li>Per-slide color settings take precedence over global controls in both frontend and Elementor preview.</li><li>CSS variable hydration runs on init, pre-transition, and as a post-init safety pass — do not remove or reorder these calls.</li><li>Changes to plugin behavior should be mirrored in this guide via sync updates.</li><li>This seeded guide is source-of-truth managed by the User Guide plugin.</li></ul>',
			'Troubleshooting' => '<ul><li>If the widget is missing, confirm both Elementor and Sognos Hero Slider are active.</li><li>If slide visuals look outdated, clear caches and verify deployed plugin version.</li><li>If per-slide colors are not applying, check that repeater slide color controls are set and not overridden by global controls.</li><li>If editor preview is not syncing to the active slide, confirm plugin version is 1.4.5 or later.</li><li>If controls are not visible, re-open the widget panel and review repeater slide settings.</li></ul>',
			'Version'         => '<p>Sognos Hero Slider source version: 1.4.5</p>',
		);

		$site_settings_sections = array(
			'Overview'        => '<p>Site Settings controls the global visual system and Elementor-wide configuration for the Sognos site. It centralizes colors, typography, theme style behavior, and key environment-level settings used across pages.</p>',
			'How to Use'      => '<ol><li>Open Elementor in WordPress admin.</li><li>Go to <strong>Site Settings</strong>.</li><li>Review <strong>Global Colors</strong>.</li><li>Review <strong>Global Fonts</strong>.</li><li>Review <strong>Theme Style</strong> settings.</li><li>Review <strong>General Settings</strong>.</li><li>Review Custom Code, Custom Icons, and Custom Fonts only when relevant to current work.</li></ol>',
			'Key Features'    => '<ul><li>Global Colors: Primary #1E96FC, Secondary #4BABFD, Text #122348, Accent #1E3666, plus Dark, Dark Secondary, Background Light, Card Background, and White.</li><li>Global Fonts: Baloo 2 (primary headings) and Roboto (secondary/body).</li><li>Theme Style Settings for consistent defaults.</li><li>General Settings including container width (1280px) and default template (elementor_header_footer).</li><li>Optional custom layers: Custom Code, Custom Icons, and Custom Fonts.</li><li>Experiment/config support where enabled in Elementor Site Settings.</li></ul>',
			'Important Notes' => '<ul><li>Changes here affect site-wide presentation.</li><li>Confirm brand colors and typography before editing.</li><li>Avoid changing global defaults casually without stakeholder review.</li><li>Keep Elementor and theme settings aligned.</li></ul>',
			'Troubleshooting' => '<ul><li>If styles are inconsistent, verify Site Settings values first.</li><li>Confirm Elementor and theme-level settings are not conflicting.</li><li>Check for widget/page-level overrides of global colors or fonts.</li><li>Recheck active plugins and theme versions against expected environment state.</li></ul>',
			'Version'         => '<p>Source state: Sognos theme 1.0.0, Elementor + Elementor Pro active, Sognos Hero Slider 1.4.0, Sognos Theme User Guide 1.5.0.</p>',
		);

		$site_options_sections = array(
			'Overview'        => '<p>The Sognos Site Options system provides a centralized, native WordPress configuration layer for managing global theme settings without relying on ACF Pro.</p><p>It uses the WordPress Settings API and custom admin pages to manage navigation, mega menu content, global content, and company/contact details.</p>',
			'How to Use'      => '<ol><li>Navigate to <strong>Site Options</strong> in WordPress admin.</li><li>Select the relevant section:<ul><li>Navigation</li><li>Mega Menu</li><li>Global Content</li><li>Contact &amp; Company</li></ul></li><li>Update fields as required.</li><li>Save changes.</li></ol><p>For Mega Menu:</p><ul><li>JSON fields control dynamic column and link structure.</li><li>Must use valid JSON format.</li></ul>',
			'Key Features'    => '<ul><li>Native WordPress implementation (no ACF dependency).</li><li>Modular option grouping.</li><li>Sanitized input handling.</li><li>JSON-driven mega menu configuration.</li><li>Centralized global content management.</li><li>Lightweight and scalable architecture.</li></ul>',
			'Important Notes' => '<ul><li>JSON fields must be valid or they will be reset.</li><li>All inputs are sanitized before saving.</li><li>Options are grouped by function (navigation, mega menu, etc.).</li><li>Changes apply globally across the theme.</li></ul>',
			'Troubleshooting' => '<ul><li>If values are not saving: Check JSON syntax validity.</li><li>If menu content is not rendering: Verify JSON structure matches expected format.</li><li>If options return empty: Ensure correct group + key is used with <code>sognos_get_option()</code>.</li></ul>',
			'Version'         => '<p>1.0.0</p>',
		);

		$hero_content          = $this->sognos_build_content_from_sections( $hero_sections );
		$site_settings_content = $this->sognos_build_content_from_sections( $site_settings_sections );
		$site_options_content  = $this->sognos_build_content_from_sections( $site_options_sections );

		return array(
			array(
				'title'        => 'Sognos Hero Slider',
				'category'     => 'Custom Plugins',
				'source_key'   => 'sognos-hero-slider',
				'version'      => '1.4.5',
				'post_content' => $hero_content,
				'meta'         => array(
					'_stug_summary'         => 'Advanced Elementor-native Hero Slider guide for setup, slide editing, and animation and overlay controls.',
					'_stug_what'            => $this->sognos_plain_text( $hero_sections['Overview'] ),
					'_stug_how'             => $this->sognos_plain_text( $hero_sections['How to Use'] ),
					'_stug_features'        => $this->sognos_plain_text( $hero_sections['Key Features'] ),
					'_stug_notes'           => $this->sognos_plain_text( $hero_sections['Important Notes'] ),
					'_stug_troubleshooting' => $this->sognos_plain_text( $hero_sections['Troubleshooting'] ),
					'_stug_version'         => $this->sognos_plain_text( $hero_sections['Version'] ),
					'_stug_related_plugin'  => 'Sognos Hero Slider',
				),
			),
			array(
				'title'        => 'Site Settings',
				'category'     => 'Getting Started',
				'source_key'   => 'site-settings',
				'version'      => '2026-03-export',
				'post_content' => $site_settings_content,
				'meta'         => array(
					'_stug_summary'         => 'Open core site setup and environment guidance for administrators.',
					'_stug_what'            => $this->sognos_plain_text( $site_settings_sections['Overview'] ),
					'_stug_how'             => $this->sognos_plain_text( $site_settings_sections['How to Use'] ),
					'_stug_features'        => $this->sognos_plain_text( $site_settings_sections['Key Features'] ),
					'_stug_notes'           => $this->sognos_plain_text( $site_settings_sections['Important Notes'] ),
					'_stug_troubleshooting' => $this->sognos_plain_text( $site_settings_sections['Troubleshooting'] ),
					'_stug_version'         => $this->sognos_plain_text( $site_settings_sections['Version'] ),
					'_stug_related_plugin'  => 'Sognos Theme, Elementor, Elementor Pro',
				),
			),
			array(
				'title'        => 'Sognos Site Options System',
				'category'     => 'Theme System',
				'source_key'   => 'sognos_site_options',
				'version'      => '1.0.0',
				'post_content' => $site_options_content,
				'meta'         => array(
					'_stug_summary'         => 'Native WordPress Site Options guide for global theme configuration, JSON-managed mega menu data, and grouped settings management.',
					'_stug_what'            => $this->sognos_plain_text( $site_options_sections['Overview'] ),
					'_stug_how'             => $this->sognos_plain_text( $site_options_sections['How to Use'] ),
					'_stug_features'        => $this->sognos_plain_text( $site_options_sections['Key Features'] ),
					'_stug_notes'           => $this->sognos_plain_text( $site_options_sections['Important Notes'] ),
					'_stug_troubleshooting' => $this->sognos_plain_text( $site_options_sections['Troubleshooting'] ),
					'_stug_version'         => $this->sognos_plain_text( $site_options_sections['Version'] ),
					'_stug_related_plugin'  => 'Sognos Theme',
				),
			),
		);
	}

	/**
	 * Build post content from section map.
	 *
	 * @param array<string, string> $sections Section content.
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
	 * Create or fetch category term ID.
	 *
	 * @param string $term_name Category name.
	 * @return int|WP_Error
	 */
	private function sognos_get_or_create_category_term_id( $term_name ) {
		$existing_term = term_exists( $term_name, STUG_Post_Type::TAXONOMY );

		if ( is_array( $existing_term ) && ! empty( $existing_term['term_id'] ) ) {
			return (int) $existing_term['term_id'];
		}

		if ( is_int( $existing_term ) ) {
			return $existing_term;
		}

		$new_term = wp_insert_term( $term_name, STUG_Post_Type::TAXONOMY );

		if ( is_wp_error( $new_term ) ) {
			return $new_term;
		}

		return isset( $new_term['term_id'] ) ? (int) $new_term['term_id'] : 0;
	}
}
