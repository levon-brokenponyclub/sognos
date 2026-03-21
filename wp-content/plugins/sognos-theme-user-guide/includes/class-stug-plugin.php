<?php
/**
 * Main plugin coordinator.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   PLUGIN CLASS
======================== */

final class STUG_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var STUG_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Post type manager.
	 *
	 * @var STUG_Post_Type
	 */
	private $post_type;

	/**
	 * Admin page manager.
	 *
	 * @var STUG_Admin_Page|null
	 */
	private $admin_page = null;

	/**
	 * Meta box manager.
	 *
	 * @var STUG_Meta_Boxes|null
	 */
	private $meta_boxes = null;

	/**
	 * Search page manager.
	 *
	 * @var STUG_Search_Page|null
	 */
	private $search_page = null;

	/**
	 * Dashboard manager.
	 *
	 * @var STUG_Dashboard|null
	 */
	private $dashboard = null;

	/**
	 * Viewer manager.
	 *
	 * @var STUG_Viewer|null
	 */
	private $viewer = null;

	/**
	 * Permissions manager.
	 *
	 * @var STUG_Permissions|null
	 */
	private $permissions = null;

	/**
	 * Guide sync manager.
	 *
	 * @var object|null
	 */
	private $guide_sync = null;

	/**
	 * Get singleton instance.
	 *
	 * @return STUG_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Activate plugin.
	 *
	 * @return void
	 */
	public static function activate() {
		STUG_Permissions::sognos_ensure_super_admin_capability();
		$permissions = new STUG_Permissions();
		$permissions->sognos_cleanup_legacy_capability_assignments();

		$post_type = new STUG_Post_Type();
		$post_type->register();

		$sync_class = 'STUG_Guide_Sync';

		if ( class_exists( $sync_class ) ) {
			$guide_sync = new $sync_class();

			if ( method_exists( $guide_sync, 'sognos_sync_all_guides' ) ) {
				$guide_sync->sognos_sync_all_guides();
			}
		}

		$post_type->sognos_backfill_existing_guides();
		flush_rewrite_rules();
	}

	/**
	 * Deactivate plugin.
	 *
	 * @return void
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'sognos_register_super_admin_role' ), 5 );

		$this->post_type = new STUG_Post_Type();
		$this->permissions = new STUG_Permissions();
		$sync_class = 'STUG_Guide_Sync';
		if ( class_exists( $sync_class ) ) {
			$this->guide_sync = new $sync_class();
		}

		if ( is_admin() ) {
			$this->dashboard = new STUG_Dashboard();
			$this->viewer = new STUG_Viewer();
			$this->admin_page = new STUG_Admin_Page();
			$this->meta_boxes = new STUG_Meta_Boxes();
			$this->search_page = new STUG_Search_Page();
		}
	}

	/* ========================
	   GUIDE SYNC
	======================== */

	/**
	 * Run source-of-truth guide sync.
	 *
	 * @return array<string, mixed>
	 */
	public function sognos_sync_guides_now() {
		if ( ! is_object( $this->guide_sync ) || ! method_exists( $this->guide_sync, 'sognos_sync_all_guides' ) ) {
			return array(
				'success' => false,
				'count'   => 0,
				'items'   => array(),
			);
		}

		return $this->guide_sync->sognos_sync_all_guides();
	}

	/* ========================
	   SUPER ADMIN ROLE
	======================== */

	/**
	 * Ensure the Sognos Super Admin role and required capabilities always exist.
	 *
	 * @return void
	 */
	public function sognos_register_super_admin_role() {
		$capabilities = array(
			'read'                   => true,
			'edit_posts'             => true,
			'edit_pages'             => true,
			'edit_others_posts'      => true,
			'publish_posts'          => true,
			'manage_options'         => true,
			'edit_theme_options'     => true,
			'upload_files'           => true,
			'list_users'             => true,
			'edit_users'             => true,
			'create_users'           => true,
			'delete_users'           => true,
			STUG_Permissions::EDIT_CAPABILITY => true,
		);

		$role = get_role( 'sognos_super_admin' );

		if ( ! ( $role instanceof WP_Role ) ) {
			$role = add_role( 'sognos_super_admin', 'Sognos Super Admin', $capabilities );
		}

		if ( $role instanceof WP_Role ) {
			foreach ( $capabilities as $capability => $grant ) {
				if ( $grant ) {
					$role->add_cap( $capability );
				}
			}
		}

	}
}