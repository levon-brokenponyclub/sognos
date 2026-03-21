<?php
/**
 * Admin guide search page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   SEARCH PAGE CLASS
======================== */

final class STUG_Search_Page {

	/**
	 * Parent menu slug.
	 *
	 * @var string
	 */
	private $parent_slug = 'sognos-theme-user-guide';

	/**
	 * Search page slug.
	 *
	 * @var string
	 */
	private $page_slug = 'stug-find-guides';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_submenu_page' ) );
	}

	/**
	 * Register the search submenu page.
	 *
	 * @return void
	 */
	public function register_submenu_page() {
		add_submenu_page(
			$this->parent_slug,
			esc_html__( 'Find Guides', 'sognos-theme-user-guide' ),
			esc_html__( 'Find Guides', 'sognos-theme-user-guide' ),
			'read',
			$this->page_slug,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Render the admin search page.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! STUG_Permissions::sognos_can_access_hub() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'sognos-theme-user-guide' ) );
		}

		$search_keyword = $this->get_search_keyword();
		$category_slug  = $this->get_category_slug();
		$has_criteria   = '' !== $search_keyword || '' !== $category_slug;
		$results        = $has_criteria ? $this->run_query( $search_keyword, $category_slug ) : null;

		?>
		<div class="wrap stug-search-page">
			<h1><?php echo esc_html__( 'Find Guides', 'sognos-theme-user-guide' ); ?></h1>
			<p><?php echo esc_html__( 'Search documentation by keyword or filter by category.', 'sognos-theme-user-guide' ); ?></p>

			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="stug-search-page__form">
				<input type="hidden" name="page" value="<?php echo esc_attr( $this->page_slug ); ?>" />
				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row"><label for="stug-search-keyword"><?php echo esc_html__( 'Keyword', 'sognos-theme-user-guide' ); ?></label></th>
							<td><input class="regular-text" id="stug-search-keyword" name="s" type="text" value="<?php echo esc_attr( $search_keyword ); ?>" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="stug-search-category"><?php echo esc_html__( 'Category', 'sognos-theme-user-guide' ); ?></label></th>
							<td>
								<select id="stug-search-category" name="stug_category">
									<option value=""><?php echo esc_html__( 'All categories', 'sognos-theme-user-guide' ); ?></option>
									<?php foreach ( $this->get_category_options() as $option ) : ?>
										<option value="<?php echo esc_attr( $option['slug'] ); ?>" <?php selected( $category_slug, $option['slug'] ); ?>><?php echo esc_html( $option['name'] ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
					</tbody>
				</table>
				<?php submit_button( esc_html__( 'Find Guides', 'sognos-theme-user-guide' ), 'primary', '', false ); ?>
			</form>

			<?php if ( ! $has_criteria ) : ?>
				<div class="notice notice-info inline"><p><?php echo esc_html__( 'Enter a keyword or choose a category to find documentation guides.', 'sognos-theme-user-guide' ); ?></p></div>
			<?php else : ?>
				<?php $this->render_results( $results ); ?>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Get sanitized keyword search input.
	 *
	 * @return string
	 */
	private function get_search_keyword() {
		if ( ! isset( $_GET['s'] ) ) {
			return '';
		}

		return sanitize_text_field( wp_unslash( $_GET['s'] ) );
	}

	/**
	 * Get sanitized category filter input.
	 *
	 * @return string
	 */
	private function get_category_slug() {
		if ( ! isset( $_GET['stug_category'] ) ) {
			return '';
		}

		$raw_value = sanitize_text_field( wp_unslash( $_GET['stug_category'] ) );

		return sanitize_title( $raw_value );
	}

	/**
	 * Run guide search query.
	 *
	 * @param string $search_keyword Search keyword.
	 * @param string $category_slug Category slug.
	 * @return WP_Query
	 */
	private function run_query( $search_keyword, $category_slug ) {
		$query_args = array(
			'post_type'      => STUG_Post_Type::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => 'title',
			'order'          => 'ASC',
		);

		if ( '' !== $search_keyword ) {
			$query_args['s'] = $search_keyword;
		}

		if ( '' !== $category_slug ) {
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => STUG_Post_Type::TAXONOMY,
					'field'    => 'slug',
					'terms'    => array( $category_slug ),
				),
			);
		}

		return new WP_Query( $query_args );
	}

	/**
	 * Render query results.
	 *
	 * @param WP_Query $results Query results.
	 * @return void
	 */
	private function render_results( $results ) {
		if ( ! ( $results instanceof WP_Query ) || ! $results->have_posts() ) {
			?>
			<div class="notice notice-warning inline"><p><?php echo esc_html__( 'No guides found for your current search.', 'sognos-theme-user-guide' ); ?></p></div>
			<?php
			return;
		}

		self::sognos_render_guides_table( $results->posts );

		wp_reset_postdata();
	}

	/**
	 * Render a guides table.
	 *
	 * @param array<int, WP_Post> $posts Guide posts.
	 * @return void
	 */
	public static function sognos_render_guides_table( $posts ) {
		if ( empty( $posts ) ) {
			?>
			<div class="notice notice-warning inline"><p><?php echo esc_html__( 'No guides found for your current search.', 'sognos-theme-user-guide' ); ?></p></div>
			<?php
			return;
		}

		$can_edit = STUG_Permissions::sognos_can_edit_guides();
		?>
		<table class="widefat striped stug-guides-table">
			<thead>
				<tr>
					<th scope="col"><?php echo esc_html__( 'Guide Title', 'sognos-theme-user-guide' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Preview', 'sognos-theme-user-guide' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Categories', 'sognos-theme-user-guide' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Action', 'sognos-theme-user-guide' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $posts as $post ) : ?>
					<?php if ( ! $post instanceof WP_Post ) { continue; } ?>
					<?php $guide_id = (int) $post->ID; ?>
					<tr>
						<td><strong><?php echo esc_html( get_the_title( $guide_id ) ); ?></strong></td>
						<td><?php echo esc_html( self::sognos_get_preview_text( $guide_id ) ); ?></td>
						<td><?php echo esc_html( self::sognos_get_category_names_by_post_id( $guide_id ) ); ?></td>
						<td>
							<div class="stug-guide-actions">
								<a class="button button-secondary" href="<?php echo esc_url( STUG_Viewer::sognos_get_viewer_link( $guide_id ) ); ?>"><?php echo esc_html__( 'View', 'sognos-theme-user-guide' ); ?></a>
								<?php if ( $can_edit ) : ?>
									<a class="button button-primary" href="<?php echo esc_url( get_edit_post_link( $guide_id, '' ) ); ?>"><?php echo esc_html__( 'Edit', 'sognos-theme-user-guide' ); ?></a>
								<?php endif; ?>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php
	}

	/**
	 * Get preview text for a result.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function sognos_get_preview_text( $post_id ) {
		$summary = get_post_meta( $post_id, '_stug_summary', true );

		if ( ! empty( $summary ) ) {
			return $summary;
		}

		$content = get_post_field( 'post_content', $post_id );

		if ( ! is_string( $content ) || '' === trim( $content ) ) {
			return esc_html__( 'No preview available.', 'sognos-theme-user-guide' );
		}

		return wp_trim_words( wp_strip_all_tags( $content ), 30, '...' );
	}

	/**
	 * Get comma-separated category names.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function sognos_get_category_names_by_post_id( $post_id ) {
		$terms = get_the_terms( $post_id, STUG_Post_Type::TAXONOMY );

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return esc_html__( 'Uncategorized', 'sognos-theme-user-guide' );
		}

		$names = array();

		foreach ( $terms as $term ) {
			$names[] = $term->name;
		}

		return implode( ', ', $names );
	}

	/**
	 * Get category options for the filter dropdown.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function get_category_options() {
		$terms = get_terms(
			array(
				'taxonomy'   => STUG_Post_Type::TAXONOMY,
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return array();
		}

		$options = array();

		foreach ( $terms as $term ) {
			$options[] = array(
				'slug' => (string) $term->slug,
				'name' => (string) $term->name,
			);
		}

		return $options;
	}
}