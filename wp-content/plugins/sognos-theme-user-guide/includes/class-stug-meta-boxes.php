<?php
/**
 * Guide meta boxes and save handling.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   META BOX CLASS
======================== */

final class STUG_Meta_Boxes {

	/**
	 * Nonce action.
	 *
	 * @var string
	 */
	private $nonce_action = 'stug_save_guide_meta';

	/**
	 * Nonce field name.
	 *
	 * @var string
	 */
	private $nonce_name = 'stug_guide_meta_nonce';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'add_meta_boxes_' . STUG_Post_Type::POST_TYPE, array( $this, 'register_meta_boxes' ) );
		add_action( 'save_post_' . STUG_Post_Type::POST_TYPE, array( $this, 'save_meta_boxes' ) );
	}

	/**
	 * Register structured guide meta boxes.
	 *
	 * @return void
	 */
	public function register_meta_boxes() {
		foreach ( $this->get_meta_box_groups() as $group ) {
			add_meta_box(
				$group['id'],
				$group['title'],
				array( $this, 'render_meta_box' ),
				STUG_Post_Type::POST_TYPE,
				$group['context'],
				$group['priority'],
				array(
					'fields' => $group['fields'],
				)
			);
		}
	}

	/**
	 * Render a meta box.
	 *
	 * @param WP_Post $post Current post.
	 * @param array   $meta_box Meta box arguments.
	 * @return void
	 */
	public function render_meta_box( $post, $meta_box ) {
		$fields = ! empty( $meta_box['args']['fields'] ) ? $meta_box['args']['fields'] : array();

		wp_nonce_field( $this->nonce_action, $this->nonce_name );
		?>
		<div class="stug-meta-box">
			<?php foreach ( $fields as $field ) : ?>
				<?php $this->render_field( $post, $field ); ?>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render an individual field.
	 *
	 * @param WP_Post $post Current post.
	 * @param array   $field Field configuration.
	 * @return void
	 */
	private function render_field( $post, $field ) {
		$value       = get_post_meta( $post->ID, $field['key'], true );
		$field_id    = 'stug-field-' . sanitize_html_class( $field['key'] );
		$field_type  = ! empty( $field['type'] ) ? $field['type'] : 'textarea';
		$rows        = ! empty( $field['rows'] ) ? (int) $field['rows'] : 4;
		$description = ! empty( $field['description'] ) ? $field['description'] : '';
		?>
		<div class="stug-meta-field stug-meta-field--<?php echo esc_attr( $field_type ); ?>">
			<label class="stug-meta-field__label" for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
			<?php if ( 'text' === $field_type ) : ?>
				<input class="widefat" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field['key'] ); ?>" type="text" value="<?php echo esc_attr( $value ); ?>" />
			<?php else : ?>
				<textarea class="widefat" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field['key'] ); ?>" rows="<?php echo esc_attr( (string) $rows ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p class="description"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Save structured guide meta.
	 *
	 * @param int $post_id Current post ID.
	 * @return void
	 */
	public function save_meta_boxes( $post_id ) {
		if ( ! isset( $_POST[ $this->nonce_name ] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST[ $this->nonce_name ] ) );

		if ( ! wp_verify_nonce( $nonce, $this->nonce_action ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( $this->get_all_fields() as $field ) {
			$field_key = $field['key'];

			if ( ! isset( $_POST[ $field_key ] ) ) {
				delete_post_meta( $post_id, $field_key );
				continue;
			}

			$raw_value = wp_unslash( $_POST[ $field_key ] );
			$value     = $this->sanitize_field_value( $raw_value, $field['type'] );

			if ( '' === $value ) {
				delete_post_meta( $post_id, $field_key );
				continue;
			}

			update_post_meta( $post_id, $field_key, $value );
		}
	}

	/**
	 * Sanitize a field value.
	 *
	 * @param mixed  $value Raw field value.
	 * @param string $type Field type.
	 * @return string
	 */
	private function sanitize_field_value( $value, $type ) {
		if ( 'text' === $type ) {
			return sanitize_text_field( $value );
		}

		return sanitize_textarea_field( $value );
	}

	/**
	 * Get all field definitions.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function get_all_fields() {
		$fields = array();

		foreach ( $this->get_meta_box_groups() as $group ) {
			foreach ( $group['fields'] as $field ) {
				$fields[] = $field;
			}
		}

		return $fields;
	}

	/**
	 * Get grouped meta box definitions.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function get_meta_box_groups() {
		return array(
			array(
				'id'       => 'stug-guide-overview',
				'title'    => esc_html__( 'Overview', 'sognos-theme-user-guide' ),
				'context'  => 'normal',
				'priority' => 'high',
				'fields'   => array(
					array(
						'key'         => '_stug_summary',
						'label'       => esc_html__( 'Summary', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 3,
						'description' => esc_html__( 'Short summary for admins reviewing this guide.', 'sognos-theme-user-guide' ),
					),
					array(
						'key'         => '_stug_what',
						'label'       => esc_html__( 'What this does', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 4,
						'description' => esc_html__( 'Explain the purpose of the theme feature, plugin, or workflow.', 'sognos-theme-user-guide' ),
					),
				),
			),
			array(
				'id'       => 'stug-guide-usage',
				'title'    => esc_html__( 'Usage', 'sognos-theme-user-guide' ),
				'context'  => 'normal',
				'priority' => 'default',
				'fields'   => array(
					array(
						'key'         => '_stug_how',
						'label'       => esc_html__( 'How to use', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 6,
						'description' => esc_html__( 'Describe the admin workflow clearly and in order.', 'sognos-theme-user-guide' ),
					),
					array(
						'key'         => '_stug_features',
						'label'       => esc_html__( 'Key features', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 5,
						'description' => esc_html__( 'Optional. Use one feature or capability per line when helpful.', 'sognos-theme-user-guide' ),
					),
				),
			),
			array(
				'id'       => 'stug-guide-support',
				'title'    => esc_html__( 'Support', 'sognos-theme-user-guide' ),
				'context'  => 'normal',
				'priority' => 'default',
				'fields'   => array(
					array(
						'key'         => '_stug_notes',
						'label'       => esc_html__( 'Important notes', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 4,
						'description' => esc_html__( 'Capture limits, prerequisites, and cautions for admins.', 'sognos-theme-user-guide' ),
					),
					array(
						'key'         => '_stug_troubleshooting',
						'label'       => esc_html__( 'Troubleshooting', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 5,
						'description' => esc_html__( 'List common issues and the first checks to make.', 'sognos-theme-user-guide' ),
					),
				),
			),
			array(
				'id'       => 'stug-guide-meta',
				'title'    => esc_html__( 'Meta', 'sognos-theme-user-guide' ),
				'context'  => 'side',
				'priority' => 'default',
				'fields'   => array(
					array(
						'key'         => '_stug_owner',
						'label'       => esc_html__( 'Maintainer / Owner', 'sognos-theme-user-guide' ),
						'type'        => 'text',
						'description' => esc_html__( 'Who owns this guide or underlying system?', 'sognos-theme-user-guide' ),
					),
					array(
						'key'         => '_stug_related_plugin',
						'label'       => esc_html__( 'Related plugin', 'sognos-theme-user-guide' ),
						'type'        => 'text',
						'description' => esc_html__( 'Plugin or system name connected to this guide.', 'sognos-theme-user-guide' ),
					),
					array(
						'key'         => '_stug_version',
						'label'       => esc_html__( 'Version notes', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 4,
						'description' => esc_html__( 'Document the version or release notes this guide reflects.', 'sognos-theme-user-guide' ),
					),
				),
			),
			array(
				'id'       => 'stug-guide-internal-notes',
				'title'    => esc_html__( 'Internal Notes', 'sognos-theme-user-guide' ),
				'context'  => 'side',
				'priority' => 'default',
				'fields'   => array(
					array(
						'key'         => '_stug_admin_notes',
						'label'       => esc_html__( 'Admin notes', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 5,
						'description' => esc_html__( 'Internal admin-only notes about publishing or maintenance.', 'sognos-theme-user-guide' ),
					),
					array(
						'key'         => '_stug_dev_notes',
						'label'       => esc_html__( 'Developer notes', 'sognos-theme-user-guide' ),
						'type'        => 'textarea',
						'rows'        => 5,
						'description' => esc_html__( 'Technical notes for maintainers and developers.', 'sognos-theme-user-guide' ),
					),
				),
			),
		);
	}
}