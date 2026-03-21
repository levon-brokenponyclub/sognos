<?php
/**
 * Role-based editing restrictions for guide content.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   PERMISSIONS CLASS
======================== */

final class STUG_Permissions {

	/**
	 * Edit capability slug.
	 *
	 * @var string
	 */
	const EDIT_CAPABILITY = 'sognos_super_admin';

	/**
	 * Constructor.
	 */
	public function __construct() {
		if ( is_admin() ) {
			add_action( 'init', array( $this, 'sognos_cleanup_legacy_capability_assignments' ), 6 );
			add_action( 'admin_init', array( $this, 'enforce_hub_access' ) );
			add_action( 'admin_menu', array( $this, 'restrict_admin_menus' ), 999 );
			add_action( 'current_screen', array( $this, 'block_edit_screens' ) );
		}
	}

	/* ========================
	   LEGACY CAPABILITY CLEANUP
	======================== */

	/**
	 * Remove legacy edit capability grants from administrator role/users.
	 *
	 * @return void
	 */
	public function sognos_cleanup_legacy_capability_assignments() {
		$cleanup_key = 'stug_cleaned_legacy_super_admin_caps_161';

		if ( get_option( $cleanup_key ) ) {
			return;
		}

		$capability = self::EDIT_CAPABILITY;
		$admin_role = get_role( 'administrator' );

		if ( $admin_role instanceof WP_Role && $admin_role->has_cap( $capability ) ) {
			$admin_role->remove_cap( $capability );
		}

		$admins = get_users(
			array(
				'role'   => 'administrator',
				'fields' => 'ids',
			)
		);

		foreach ( $admins as $admin_id ) {
			$admin_user = get_user_by( 'id', (int) $admin_id );

			if ( ! $admin_user instanceof WP_User ) {
				continue;
			}

			$roles = is_array( $admin_user->roles ) ? $admin_user->roles : array();

			if ( in_array( 'sognos_super_admin', $roles, true ) ) {
				continue;
			}

			$admin_user->remove_cap( $capability );
		}

		update_option( $cleanup_key, 1, false );
	}

	/**
	 * Determine whether user can access the guide hub screens.
	 *
	 * @return bool
	 */
	public static function sognos_can_access_hub() {
		if ( self::sognos_can_edit_guides() ) {
			return true;
		}

		if ( ! is_user_logged_in() ) {
			return false;
		}

		$user = wp_get_current_user();

		if ( ! $user instanceof WP_User ) {
			return false;
		}

		$roles = is_array( $user->roles ) ? $user->roles : array();

		return in_array( 'administrator', $roles, true ) || in_array( 'editor', $roles, true );
	}

	/**
	 * Determine whether user can edit guide content in admin.
	 *
	 * @return bool
	 */
	public static function sognos_can_edit_guides() {
		return current_user_can( self::EDIT_CAPABILITY );
	}

	/**
	 * Ensure the custom edit capability is assigned on activation.
	 *
	 * @return void
	 */
	public static function sognos_ensure_super_admin_capability() {
		$capability = self::EDIT_CAPABILITY;
		$assigned   = false;

		$current_user_id = get_current_user_id();

		if ( $current_user_id > 0 ) {
			$current_user = get_user_by( 'id', $current_user_id );

			if ( $current_user instanceof WP_User ) {
				$current_user->add_cap( $capability );
				$assigned = true;
			}
		}

		if ( $assigned ) {
			return;
		}

		$super_admin_users = get_users(
			array(
				'role'   => 'sognos_super_admin',
				'fields' => 'ids',
			)
		);

		foreach ( $super_admin_users as $super_admin_id ) {
			$super_admin_user = get_user_by( 'id', (int) $super_admin_id );

			if ( $super_admin_user instanceof WP_User ) {
				$super_admin_user->add_cap( $capability );
			}
		}
	}

	/**
	 * Guard User Guide admin routes from unsupported roles.
	 *
	 * @return void
	 */
	public function enforce_hub_access() {
		if ( ! isset( $_GET['page'] ) ) {
			return;
		}

		$page = sanitize_key( wp_unslash( $_GET['page'] ) );

		if ( ! in_array( $page, array( 'sognos-theme-user-guide', 'stug-find-guides', 'stug_view_guide' ), true ) ) {
			return;
		}

		if ( self::sognos_can_access_hub() ) {
			return;
		}

		wp_die( esc_html__( 'You do not have permission to access this page.', 'sognos-theme-user-guide' ) );
	}

	/**
	 * Restrict editable guide menus for non-capability users.
	 *
	 * @return void
	 */
	public function restrict_admin_menus() {
		if ( self::sognos_can_edit_guides() ) {
			return;
		}

		remove_submenu_page( 'sognos-theme-user-guide', 'edit.php?post_type=stug_guide' );
		remove_submenu_page( 'sognos-theme-user-guide', 'edit-tags.php?taxonomy=stug_category&post_type=stug_guide' );

		if ( ! self::sognos_can_access_hub() ) {
			remove_menu_page( 'sognos-theme-user-guide' );
		}
	}

	/**
	 * Block stug_guide edit screens for non-capability users.
	 *
	 * @return void
	 */
	public function block_edit_screens() {
		if ( self::sognos_can_edit_guides() ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen ) {
			return;
		}

		$is_guide_post_screen = STUG_Post_Type::POST_TYPE === $screen->post_type;
		$is_category_screen   = STUG_Post_Type::TAXONOMY === $screen->taxonomy;

		if ( ! $is_guide_post_screen && ! $is_category_screen ) {
			return;
		}

		if ( self::sognos_can_access_hub() ) {
			wp_safe_redirect( admin_url( 'admin.php?page=sognos-theme-user-guide' ) );
			exit;
		}

		wp_die( esc_html__( 'You do not have permission to access this page.', 'sognos-theme-user-guide' ) );
		exit;
	}
}
