<?php
/**
 * Read-only admin guide viewer page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   VIEWER CLASS
======================== */

final class STUG_Viewer {

	/**
	 * Page slug.
	 *
	 * @var string
	 */
	private $page_slug = 'stug_view_guide';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_viewer_page' ) );
	}

	/**
	 * Register hidden viewer page under User Guide.
	 *
	 * @return void
	 */
	public function register_viewer_page() {
		add_submenu_page(
			'sognos-theme-user-guide',
			esc_html__( 'View Guide', 'sognos-theme-user-guide' ),
			esc_html__( 'View Guide', 'sognos-theme-user-guide' ),
			'read',
			$this->page_slug,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Render the read-only guide viewer.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! STUG_Permissions::sognos_can_access_hub() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'sognos-theme-user-guide' ) );
		}

		$guide_id = $this->get_guide_id_from_request();
		$all_guides = $this->get_all_guides();

		if ( $guide_id < 1 ) {
			?>
			<div class="wrap stug-viewer-page">
				<header class="stug-viewer-page__hero">
					<h1><?php echo esc_html__( 'All Guides', 'sognos-theme-user-guide' ); ?></h1>
					<p class="stug-viewer-page__summary"><?php echo esc_html__( 'Browse all published guides and open or edit them directly from this page.', 'sognos-theme-user-guide' ); ?></p>
				</header>

				<section class="stug-admin-app__section stug-viewer-page__table-section">
					<h2><?php echo esc_html__( 'Guide Library', 'sognos-theme-user-guide' ); ?></h2>
					<?php STUG_Search_Page::sognos_render_guides_table( $all_guides ); ?>
				</section>
			</div>
			<?php
			return;
		}

		$guide = get_post( $guide_id );

		if ( ! $guide instanceof WP_Post || STUG_Post_Type::POST_TYPE !== $guide->post_type || 'publish' !== $guide->post_status ) {
			?>
			<div class="wrap stug-viewer-page">
				<div class="notice notice-warning inline"><p><?php echo esc_html__( 'The requested guide could not be found.', 'sognos-theme-user-guide' ); ?></p></div>
				<section class="stug-admin-app__section stug-viewer-page__table-section">
					<h2><?php echo esc_html__( 'Guide Library', 'sognos-theme-user-guide' ); ?></h2>
					<?php STUG_Search_Page::sognos_render_guides_table( $all_guides ); ?>
				</section>
			</div>
			<?php
			return;
		}

		$sections = $this->get_section_values( $guide_id );
		$summary  = $sections['summary'];
		$category_names = STUG_Search_Page::sognos_get_category_names_by_post_id( $guide_id );
		$has_structured_sections = '' !== $sections['what'] || '' !== $sections['how'] || '' !== $sections['features'] || '' !== $sections['notes'] || '' !== $sections['troubleshooting'];
		$can_edit = STUG_Permissions::sognos_can_edit_guides();
		$edit_url = get_edit_post_link( $guide_id, '' );
		?>
		<div class="wrap stug-viewer-page">
			<header class="stug-viewer-page__hero">
				<h1><?php echo esc_html( get_the_title( $guide_id ) ); ?></h1>
				<?php if ( '' !== $summary ) : ?>
					<p class="stug-viewer-page__summary"><?php echo esc_html( $summary ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $category_names ) : ?>
					<p class="stug-viewer-page__categories"><?php echo esc_html__( 'Categories:', 'sognos-theme-user-guide' ); ?> <?php echo esc_html( $category_names ); ?></p>
				<?php endif; ?>
				<?php if ( $can_edit && is_string( $edit_url ) && '' !== $edit_url ) : ?>
					<p class="stug-viewer-page__categories">
						<a class="button button-primary" href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html__( 'Edit Guide', 'sognos-theme-user-guide' ); ?></a>
						<span><?php echo esc_html__( 'You are viewing the same guide view shown to Admin/Editor users.', 'sognos-theme-user-guide' ); ?></span>
					</p>
				<?php endif; ?>
			</header>

			<?php if ( $has_structured_sections ) : ?>
				<div class="stug-viewer-page__sections">
					<?php $this->render_section( esc_html__( 'What this does', 'sognos-theme-user-guide' ), $sections['what'] ); ?>
					<?php $this->render_section( esc_html__( 'How to use', 'sognos-theme-user-guide' ), $sections['how'] ); ?>
					<?php $this->render_section( esc_html__( 'Key features', 'sognos-theme-user-guide' ), $sections['features'] ); ?>
					<?php $this->render_section( esc_html__( 'Notes', 'sognos-theme-user-guide' ), $sections['notes'] ); ?>
					<?php $this->render_section( esc_html__( 'Troubleshooting', 'sognos-theme-user-guide' ), $sections['troubleshooting'] ); ?>
				</div>
			<?php else : ?>
				<article class="stug-viewer-page__fallback-content">
					<?php echo wp_kses_post( wpautop( $guide->post_content ) ); ?>
				</article>
			<?php endif; ?>

			<section class="stug-admin-app__section stug-viewer-page__table-section">
				<h2><?php echo esc_html__( 'All Guides', 'sognos-theme-user-guide' ); ?></h2>
				<?php STUG_Search_Page::sognos_render_guides_table( $all_guides ); ?>
			</section>
		</div>
		<?php
	}

	/**
	 * Get all published guides.
	 *
	 * @return array<int, WP_Post>
	 */
	private function get_all_guides() {
		$posts = get_posts(
			array(
				'post_type'      => STUG_Post_Type::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);

		return is_array( $posts ) ? $posts : array();
	}

	/**
	 * Build admin viewer link for a guide.
	 *
	 * @param int $guide_id Guide post ID.
	 * @return string
	 */
	public static function sognos_get_viewer_link( $guide_id ) {
		return add_query_arg(
			array(
				'page' => 'stug_view_guide',
				'id'   => (int) $guide_id,
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Get guide id from request.
	 *
	 * @return int
	 */
	private function get_guide_id_from_request() {
		if ( ! isset( $_GET['id'] ) ) {
			return 0;
		}

		return absint( wp_unslash( $_GET['id'] ) );
	}

	/**
	 * Get section meta values.
	 *
	 * @param int $guide_id Guide post ID.
	 * @return array<string, string>
	 */
	private function get_section_values( $guide_id ) {
		$fields = array(
			'summary'         => '_stug_summary',
			'what'            => '_stug_what',
			'how'             => '_stug_how',
			'features'        => '_stug_features',
			'notes'           => '_stug_notes',
			'troubleshooting' => '_stug_troubleshooting',
		);

		$sections = array();

		foreach ( $fields as $section_key => $meta_key ) {
			$meta_value = get_post_meta( $guide_id, $meta_key, true );
			$sections[ $section_key ] = is_string( $meta_value ) ? trim( $meta_value ) : '';
		}

		return $sections;
	}

	/**
	 * Render a section block.
	 *
	 * @param string $title Section title.
	 * @param string $content Section content.
	 * @return void
	 */
	private function render_section( $title, $content ) {
		if ( '' === $content ) {
			return;
		}
		?>
		<section class="stug-viewer-page__section">
			<h2><?php echo esc_html( $title ); ?></h2>
			<p><?php echo nl2br( esc_html( $content ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		</section>
		<?php
	}
}
