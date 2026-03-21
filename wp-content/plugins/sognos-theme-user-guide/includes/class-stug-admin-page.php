<?php
/**
 * Admin stylesheet loader for guide hub screens.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   ADMIN PAGE CLASS
======================== */

final class STUG_Admin_Page {

	/**
	 * Parent admin page slug.
	 *
	 * @var string
	 */
	private $page_slug = 'sognos-theme-user-guide';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Enqueue admin stylesheet on plugin screens.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 * @return void
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( ! STUG_Permissions::sognos_can_access_hub() ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen ) {
			return;
		}

		$is_dashboard_screen = 'toplevel_page_' . $this->page_slug === $hook_suffix;
		$is_search_screen = $this->page_slug . '_page_stug-find-guides' === $hook_suffix;
		$is_viewer_screen = $this->page_slug . '_page_stug_view_guide' === $hook_suffix;
		$is_guide_screen   = 'stug_guide' === $screen->post_type;
		$is_category_screen = 'stug_category' === $screen->taxonomy;

		if ( ! $is_dashboard_screen && ! $is_search_screen && ! $is_viewer_screen && ! $is_guide_screen && ! $is_category_screen ) {
			return;
		}

		wp_enqueue_style(
			'stug-admin',
			SOGNOS_THEME_USER_GUIDE_URL . 'assets/css/admin.css',
			array(),
			SOGNOS_THEME_USER_GUIDE_VERSION
		);
	}
}