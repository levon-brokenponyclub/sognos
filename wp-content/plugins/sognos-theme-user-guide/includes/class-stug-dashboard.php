<?php
/**
 * Admin dashboard UI for the guide hub.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   DASHBOARD CLASS
======================== */

final class STUG_Dashboard {

	/**
	 * Parent page slug.
	 *
	 * @var string
	 */
	private $page_slug = 'sognos-theme-user-guide';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu_page' ) );
	}

	/**
	 * Register top-level dashboard page.
	 *
	 * @return void
	 */
	public function register_menu_page() {
		add_menu_page(
			esc_html__( 'Sognos Theme User Guide', 'sognos-theme-user-guide' ),
			esc_html__( 'User Guide', 'sognos-theme-user-guide' ),
			'read',
			$this->page_slug,
			array( $this, 'render_page' ),
			'dashicons-admin-generic',
			82
		);
	}

	/**
	 * Render dashboard page.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! STUG_Permissions::sognos_can_access_hub() ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'sognos-theme-user-guide' ) );
		}

		$selected_category = $this->get_selected_category();
		$quick_actions     = $this->get_quick_action_cards();
		$recent_guides     = $this->get_recent_guides( $selected_category );
		$categories        = $this->get_categories();
		?>
		<div class="wrap stug-admin-app">
			<section class="stug-admin-app__hero">
				<h1><?php echo esc_html__( 'Sognos Theme User Guide', 'sognos-theme-user-guide' ); ?></h1>
				<p class="stug-admin-app__subtitle"><?php echo esc_html__( 'Internal onboarding + documentation', 'sognos-theme-user-guide' ); ?></p>
				<p class="stug-admin-app__intro"><?php echo esc_html__( 'Use this hub to open key implementation guides, browse recent updates, and quickly navigate documentation by category.', 'sognos-theme-user-guide' ); ?></p>
			</section>

			<section class="stug-admin-app__section">
				<h2><?php echo esc_html__( 'Quick Actions', 'sognos-theme-user-guide' ); ?></h2>
				<div class="stug-admin-grid stug-admin-grid--actions">
					<?php foreach ( $quick_actions as $action ) : ?>
						<article class="stug-admin-card">
							<h3><?php echo esc_html( $action['title'] ); ?></h3>
							<p><?php echo esc_html( $action['description'] ); ?></p>
							<a href="<?php echo esc_url( $action['url'] ); ?>"><?php echo esc_html__( 'Open Guide', 'sognos-theme-user-guide' ); ?></a>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="stug-admin-app__section">
				<div class="stug-admin-app__section-head">
					<h2><?php echo esc_html__( 'Featured / Recent Guides', 'sognos-theme-user-guide' ); ?></h2>
					<?php if ( '' !== $selected_category ) : ?>
						<a class="stug-admin-clear-filter" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $this->page_slug ) ); ?>"><?php echo esc_html__( 'Clear Category Filter', 'sognos-theme-user-guide' ); ?></a>
					<?php endif; ?>
				</div>
				<div class="stug-admin-grid stug-admin-grid--guides">
					<?php if ( empty( $recent_guides ) ) : ?>
						<p><?php echo esc_html__( 'No guides available for the current category filter.', 'sognos-theme-user-guide' ); ?></p>
					<?php else : ?>
						<?php foreach ( $recent_guides as $guide ) : ?>
							<article class="stug-admin-card">
								<h3><?php echo esc_html( $guide['title'] ); ?></h3>
								<p><?php echo esc_html( $guide['summary'] ); ?></p>
								<a href="<?php echo esc_url( $guide['url'] ); ?>"><?php echo esc_html__( 'Open Guide', 'sognos-theme-user-guide' ); ?></a>
							</article>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</section>

			<section class="stug-admin-app__section">
				<h2><?php echo esc_html__( 'Categories', 'sognos-theme-user-guide' ); ?></h2>
				<div class="stug-admin-categories">
					<?php if ( empty( $categories ) ) : ?>
						<p><?php echo esc_html__( 'No categories found.', 'sognos-theme-user-guide' ); ?></p>
					<?php else : ?>
						<?php foreach ( $categories as $category ) : ?>
							<?php
							$category_url = add_query_arg(
								array(
									'page'          => $this->page_slug,
									'stug_category' => $category['slug'],
								),
								admin_url( 'admin.php' )
							);
							?>
							<a class="stug-admin-category-link" href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $category['name'] ); ?></a>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</section>
		</div>
		<?php
	}

	/**
	 * Get selected category slug.
	 *
	 * @return string
	 */
	private function get_selected_category() {
		if ( ! isset( $_GET['stug_category'] ) ) {
			return '';
		}

		return sanitize_title( sanitize_text_field( wp_unslash( $_GET['stug_category'] ) ) );
	}

	/**
	 * Get quick action card data.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function get_quick_action_cards() {
		return array(
			array(
				'title'       => esc_html__( 'Site Settings', 'sognos-theme-user-guide' ),
				'description' => esc_html__( 'Open core site setup and environment guidance for administrators.', 'sognos-theme-user-guide' ),
				'url'         => $this->get_guide_url_by_title( 'Site Settings' ),
			),
			array(
				'title'       => esc_html__( 'Hero Slider', 'sognos-theme-user-guide' ),
				'description' => esc_html__( 'Review setup and management notes for the Sognos Hero Slider plugin.', 'sognos-theme-user-guide' ),
				'url'         => $this->get_guide_url_by_title( 'Sognos Hero Slider' ),
			),
			array(
				'title'       => esc_html__( 'Theme Components', 'sognos-theme-user-guide' ),
				'description' => esc_html__( 'Browse reusable theme components and editing expectations.', 'sognos-theme-user-guide' ),
				'url'         => $this->get_guide_url_by_title( 'Theme Components' ),
			),
			array(
				'title'       => esc_html__( 'Forms / Integrations', 'sognos-theme-user-guide' ),
				'description' => esc_html__( 'Placeholder guide for forms, API integrations, and external tools.', 'sognos-theme-user-guide' ),
				'url'         => $this->get_guide_url_by_title( 'Forms / Integrations' ),
			),
			array(
				'title'       => esc_html__( 'Plugins', 'sognos-theme-user-guide' ),
				'description' => esc_html__( 'Open plugin-specific operating notes and maintenance references.', 'sognos-theme-user-guide' ),
				'url'         => $this->get_guide_url_by_title( 'Plugins' ),
			),
		);
	}

	/**
	 * Get recent guides optionally filtered by category.
	 *
	 * @param string $category_slug Category slug.
	 * @return array<int, array<string, string>>
	 */
	private function get_recent_guides( $category_slug ) {
		$query_args = array(
			'post_type'      => STUG_Post_Type::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 6,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);

		if ( '' !== $category_slug ) {
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => STUG_Post_Type::TAXONOMY,
					'field'    => 'slug',
					'terms'    => array( $category_slug ),
				),
			);
		}

		$results = new WP_Query( $query_args );

		if ( ! $results->have_posts() ) {
			return array();
		}

		$guides = array();

		while ( $results->have_posts() ) {
			$results->the_post();
			$guide_id = get_the_ID();
			$summary  = get_post_meta( $guide_id, '_stug_summary', true );

			if ( ! is_string( $summary ) || '' === trim( $summary ) ) {
				$summary = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $guide_id ) ), 22, '...' );
			}

			$guides[] = array(
				'title'   => get_the_title(),
				'summary' => $summary,
				'url'     => STUG_Viewer::sognos_get_viewer_link( $guide_id ),
			);
		}

		wp_reset_postdata();

		return $guides;
	}

	/**
	 * Get category list data.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function get_categories() {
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

		$categories = array();

		foreach ( $terms as $term ) {
			$categories[] = array(
				'name' => (string) $term->name,
				'slug' => (string) $term->slug,
			);
		}

		return $categories;
	}

	/**
	 * Resolve quick action guide link by title.
	 *
	 * @param string $title Guide title.
	 * @return string
	 */
	private function get_guide_url_by_title( $title ) {
		$guide = get_page_by_title( $title, OBJECT, STUG_Post_Type::POST_TYPE );

		if ( $guide instanceof WP_Post ) {
			return STUG_Viewer::sognos_get_viewer_link( $guide->ID );
		}

		return add_query_arg(
			array(
				'page' => 'stug-find-guides',
				's'    => $title,
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Prepare category card data with guide counts.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function sognos_get_category_cards_data() {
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

		$cards = array();

		foreach ( $terms as $term ) {
			$cards[] = array(
				'term_id'     => (int) $term->term_id,
				'name'        => (string) $term->name,
				'slug'        => (string) $term->slug,
				'guide_count' => (int) $term->count,
			);
		}

		return $cards;
	}

	/**
	 * Prepare recent guide data.
	 *
	 * @param int $limit Number of guides.
	 * @return array<int, array<string, mixed>>
	 */
	public function sognos_get_recent_guides_data( $limit = 6 ) {
		$query = new WP_Query(
			array(
				'post_type'      => STUG_Post_Type::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => max( 1, (int) $limit ),
				'orderby'        => 'date',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);

		if ( ! $query->have_posts() ) {
			return array();
		}

		$guides = array();

		while ( $query->have_posts() ) {
			$query->the_post();
			$guide_id = get_the_ID();

			$guides[] = array(
				'id'         => (int) $guide_id,
				'title'      => (string) get_the_title(),
				'date_gmt'   => (string) get_post_field( 'post_date_gmt', $guide_id ),
				'summary'    => (string) get_post_meta( $guide_id, '_stug_summary', true ),
				'viewer_url' => STUG_Viewer::sognos_get_viewer_link( $guide_id ),
			);
		}

		wp_reset_postdata();

		return $guides;
	}

	/**
	 * Prepare top guides per category data.
	 *
	 * @param int $limit Number of guides per category.
	 * @return array<int, array<string, mixed>>
	 */
	public function sognos_get_top_guides_per_category( $limit = 5 ) {
		$categories = $this->sognos_get_category_cards_data();

		if ( empty( $categories ) ) {
			return array();
		}

		$data = array();

		foreach ( $categories as $category ) {
			$top_guides = get_posts(
				array(
					'post_type'      => STUG_Post_Type::POST_TYPE,
					'post_status'    => 'publish',
					'posts_per_page' => max( 1, (int) $limit ),
					'orderby'        => 'date',
					'order'          => 'DESC',
					'no_found_rows'  => true,
					'tax_query'      => array(
						array(
							'taxonomy' => STUG_Post_Type::TAXONOMY,
							'field'    => 'term_id',
							'terms'    => array( (int) $category['term_id'] ),
						),
					),
				)
			);

			$guides = array();

			foreach ( $top_guides as $guide ) {
				$guides[] = array(
					'id'         => (int) $guide->ID,
					'title'      => (string) $guide->post_title,
					'date_gmt'   => (string) $guide->post_date_gmt,
					'viewer_url' => STUG_Viewer::sognos_get_viewer_link( $guide->ID ),
				);
			}

			$data[] = array(
				'category' => $category,
				'guides'   => $guides,
			);
		}

		return $data;
	}
}
