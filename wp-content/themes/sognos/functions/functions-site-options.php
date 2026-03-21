<?php
/**
 * Site Options
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   OPTION ACCESS HELPER
======================== */

function sognos_get_option( $key, $group ) {
	$map = array(
		'navigation' => 'sognos_navigation_options',
		'mega_menu'  => 'sognos_mega_menu_options',
		'global'     => 'sognos_global_options',
		'contact'    => 'sognos_contact_options',
	);

	if ( ! isset( $map[ $group ] ) ) {
		return null;
	}

	$options = get_option( $map[ $group ], array() );

	if ( ! is_array( $options ) ) {
		return null;
	}

	return isset( $options[ $key ] ) ? $options[ $key ] : null;
}

/* ========================
   OPTIONS PAGE REGISTRATION
======================== */

function sognos_register_options_pages() {
	add_menu_page(
		'Site Options',
		'Site Options',
		'edit_posts',
		'sognos-site-options',
		'sognos_render_navigation_page',
		'dashicons-admin-generic',
		81
	);

	add_submenu_page(
		'sognos-site-options',
		'Navigation',
		'Navigation',
		'edit_posts',
		'sognos-site-options',
		'sognos_render_navigation_page'
	);

	add_submenu_page(
		'sognos-site-options',
		'Mega Menu',
		'Mega Menu',
		'edit_posts',
		'sognos-mega-menu',
		'sognos_render_mega_menu_page'
	);

	add_submenu_page(
		'sognos-site-options',
		'Global Content',
		'Global Content',
		'edit_posts',
		'sognos-global',
		'sognos_render_global_page'
	);

	add_submenu_page(
		'sognos-site-options',
		'Contact & Company',
		'Contact & Company',
		'edit_posts',
		'sognos-contact',
		'sognos_render_contact_page'
	);
}
add_action( 'admin_menu', 'sognos_register_options_pages' );

/* ========================
   SETTINGS REGISTRATION
======================== */

function sognos_register_settings() {
	register_setting(
		'sognos_navigation_options_group',
		'sognos_navigation_options',
		'sognos_sanitize_navigation_options'
	);

	register_setting(
		'sognos_mega_menu_options_group',
		'sognos_mega_menu_options',
		'sognos_sanitize_mega_menu_options'
	);

	register_setting(
		'sognos_global_options_group',
		'sognos_global_options',
		'sognos_sanitize_global_options'
	);

	register_setting(
		'sognos_contact_options_group',
		'sognos_contact_options',
		'sognos_sanitize_contact_options'
	);
}
add_action( 'admin_init', 'sognos_register_settings' );

/* ========================
   SANITIZERS
======================== */

function sognos_sanitize_checkbox( $value ) {
	return ! empty( $value ) ? 1 : 0;
}

function sognos_sanitize_json_text( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';

	if ( '' === $value ) {
		return '';
	}

	$decoded = json_decode( $value, true );

	if ( JSON_ERROR_NONE !== json_last_error() ) {
		return '';
	}

	return wp_json_encode( $decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
}

function sognos_sanitize_navigation_options( $input ) {
	$input = is_array( $input ) ? $input : array();

	return array(
		'enable_mega_menu' => sognos_sanitize_checkbox( isset( $input['enable_mega_menu'] ) ? $input['enable_mega_menu'] : 0 ),
		'sticky_header'    => sognos_sanitize_checkbox( isset( $input['sticky_header'] ) ? $input['sticky_header'] : 0 ),
		'what_label'       => sanitize_text_field( isset( $input['what_label'] ) ? $input['what_label'] : '' ),
		'about_label'      => sanitize_text_field( isset( $input['about_label'] ) ? $input['about_label'] : '' ),
	);
}

function sognos_sanitize_mega_menu_options( $input ) {
	$input = is_array( $input ) ? $input : array();

	$left_heading = isset( $input['left_heading'] ) ? $input['left_heading'] : ( isset( $input['what_heading'] ) ? $input['what_heading'] : '' );
	$left_description = isset( $input['left_description'] ) ? $input['left_description'] : ( isset( $input['what_description'] ) ? $input['what_description'] : '' );
	$left_email = isset( $input['left_email'] ) ? $input['left_email'] : ( isset( $input['what_email'] ) ? $input['what_email'] : '' );
	$left_phone = isset( $input['left_phone'] ) ? $input['left_phone'] : ( isset( $input['what_phone'] ) ? $input['what_phone'] : '' );
	$left_icon = isset( $input['left_icon'] ) ? $input['left_icon'] : ( isset( $input['what_icon'] ) ? $input['what_icon'] : '' );
	$left_background_color = isset( $input['left_background_color'] ) ? $input['left_background_color'] : ( isset( $input['what_background_color'] ) ? $input['what_background_color'] : '' );
	$left_columns_json = isset( $input['left_columns_json'] ) ? $input['left_columns_json'] : ( isset( $input['what_columns_json'] ) ? $input['what_columns_json'] : '' );

	$left_email_icon = isset( $input['left_email_icon'] ) ? $input['left_email_icon'] : 'fa-envelope';
	$left_phone_icon = isset( $input['left_phone_icon'] ) ? $input['left_phone_icon'] : 'fa-phone';

	return array(
		'left_heading'          => sanitize_text_field( $left_heading ),
		'left_description'      => sanitize_textarea_field( $left_description ),
		'left_email'            => sanitize_text_field( $left_email ),
		'left_phone'            => sanitize_text_field( $left_phone ),
		'left_icon'             => esc_url_raw( $left_icon ),
		'left_background_color' => sanitize_text_field( $left_background_color ),
		'left_columns_json'     => sognos_sanitize_json_text( $left_columns_json ),
		'left_email_icon'       => sanitize_text_field( $left_email_icon ),
		'left_phone_icon'       => sanitize_text_field( $left_phone_icon ),
		'about_links_json'      => sognos_sanitize_json_text( isset( $input['about_links_json'] ) ? $input['about_links_json'] : '' ),
	);
}

function sognos_sanitize_global_options( $input ) {
	$input = is_array( $input ) ? $input : array();

	return array(
		'default_cta_label' => sanitize_text_field( isset( $input['default_cta_label'] ) ? $input['default_cta_label'] : '' ),
		'default_cta_link'  => esc_url_raw( isset( $input['default_cta_link'] ) ? $input['default_cta_link'] : '' ),
		'footer_cta_text'   => sanitize_textarea_field( isset( $input['footer_cta_text'] ) ? $input['footer_cta_text'] : '' ),
	);
}

function sognos_sanitize_contact_options( $input ) {
	$input = is_array( $input ) ? $input : array();

	return array(
		'company_name'      => sanitize_text_field( isset( $input['company_name'] ) ? $input['company_name'] : '' ),
		'email'             => sanitize_text_field( isset( $input['email'] ) ? $input['email'] : '' ),
		'phone'             => sanitize_text_field( isset( $input['phone'] ) ? $input['phone'] : '' ),
		'address'           => sanitize_textarea_field( isset( $input['address'] ) ? $input['address'] : '' ),
		'social_links_json' => sognos_sanitize_json_text( isset( $input['social_links_json'] ) ? $input['social_links_json'] : '' ),
	);
}

/* ========================
   ADMIN PAGE RENDER HELPERS
======================== */

function sognos_render_options_page_start( $title, $group, $page_slug ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( $title ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( $group ); ?>
			<?php do_settings_sections( $page_slug ); ?>
			<table class="form-table" role="presentation">
	<?php
}

function sognos_render_options_page_end() {
	?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* ========================
   PAGE: MEGA MENU ADMIN ASSETS
======================== */

function sognos_enqueue_mega_menu_admin_assets( $hook_suffix ) {
	if ( 'site-options_page_sognos-mega-menu' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'sognos_enqueue_mega_menu_admin_assets' );

/* ========================
   PAGE: NAVIGATION
======================== */

function sognos_render_navigation_page() {
	$options = get_option( 'sognos_navigation_options', array() );

	sognos_render_options_page_start( 'Navigation', 'sognos_navigation_options_group', 'sognos-site-options' );
	?>
	<tr>
		<th scope="row">Enable Mega Menu</th>
		<td><label><input type="checkbox" name="sognos_navigation_options[enable_mega_menu]" value="1" <?php checked( ! empty( $options['enable_mega_menu'] ) ); ?>> Enable</label></td>
	</tr>
	<tr>
		<th scope="row">Sticky Header</th>
		<td><label><input type="checkbox" name="sognos_navigation_options[sticky_header]" value="1" <?php checked( ! empty( $options['sticky_header'] ) ); ?>> Enable</label></td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_what_label">What Label</label></th>
		<td><input type="text" id="sognos_what_label" class="regular-text" name="sognos_navigation_options[what_label]" value="<?php echo esc_attr( isset( $options['what_label'] ) ? $options['what_label'] : '' ); ?>"></td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_about_label">About Label</label></th>
		<td><input type="text" id="sognos_about_label" class="regular-text" name="sognos_navigation_options[about_label]" value="<?php echo esc_attr( isset( $options['about_label'] ) ? $options['about_label'] : '' ); ?>"></td>
	</tr>
	<?php
	sognos_render_options_page_end();
}

/* ========================
   PAGE: MEGA MENU
======================== */

function sognos_render_mega_menu_page() {
	$options = get_option( 'sognos_mega_menu_options', array() );

	$left_heading = isset( $options['left_heading'] ) ? $options['left_heading'] : ( isset( $options['what_heading'] ) ? $options['what_heading'] : '' );
	$left_description = isset( $options['left_description'] ) ? $options['left_description'] : ( isset( $options['what_description'] ) ? $options['what_description'] : '' );
	$left_email = isset( $options['left_email'] ) ? $options['left_email'] : ( isset( $options['what_email'] ) ? $options['what_email'] : '' );
	$left_phone = isset( $options['left_phone'] ) ? $options['left_phone'] : ( isset( $options['what_phone'] ) ? $options['what_phone'] : '' );
	$left_icon = isset( $options['left_icon'] ) ? $options['left_icon'] : ( isset( $options['what_icon'] ) ? $options['what_icon'] : '' );
	$left_background_color = isset( $options['left_background_color'] ) ? $options['left_background_color'] : ( isset( $options['what_background_color'] ) ? $options['what_background_color'] : '' );
	$left_columns_json = isset( $options['left_columns_json'] ) ? $options['left_columns_json'] : ( isset( $options['what_columns_json'] ) ? $options['what_columns_json'] : '' );
	$left_email_icon = isset( $options['left_email_icon'] ) ? $options['left_email_icon'] : 'fa-envelope';
	$left_phone_icon = isset( $options['left_phone_icon'] ) ? $options['left_phone_icon'] : 'fa-phone';

	sognos_render_options_page_start( 'Mega Menu', 'sognos_mega_menu_options_group', 'sognos-mega-menu' );
	?>
	<tr>
		<th scope="row" colspan="2"><h2>Mega Menu Left Content</h2></th>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_heading">Left Panel Heading</label></th>
		<td>
			<input type="text" id="sognos_left_heading" class="regular-text" name="sognos_mega_menu_options[left_heading]" value="<?php echo esc_attr( $left_heading ); ?>" placeholder="What We Do">
			<p class="description">Main heading shown in the left panel.</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_description">Left Panel Description</label></th>
		<td>
			<textarea id="sognos_left_description" class="large-text" rows="4" name="sognos_mega_menu_options[left_description]" placeholder="A short supporting sentence for the left panel."><?php echo esc_textarea( $left_description ); ?></textarea>
			<p class="description">Short paragraph shown below the heading.</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_email">Left Panel Email</label></th>
		<td>
			<input type="text" id="sognos_left_email" class="regular-text" name="sognos_mega_menu_options[left_email]" value="<?php echo esc_attr( $left_email ); ?>" placeholder="hello@example.com">
			<p class="description">Email text used for the left panel contact link.</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_phone">Left Panel Phone</label></th>
		<td>
			<input type="text" id="sognos_left_phone" class="regular-text" name="sognos_mega_menu_options[left_phone]" value="<?php echo esc_attr( $left_phone ); ?>" placeholder="(555) 123-4567">
			<p class="description">Phone text used for the left panel contact link.</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_icon">Left Panel Icon/Image</label></th>
		<td>
			<input type="text" id="sognos_left_icon" class="regular-text" name="sognos_mega_menu_options[left_icon]" value="<?php echo esc_attr( $left_icon ); ?>" placeholder="https://example.com/uploads/left-icon.png">
			<button type="button" class="button" id="sognos_left_icon_upload">Upload</button>
			<button type="button" class="button" id="sognos_left_icon_remove">Remove</button>
			<div id="sognos_left_icon_preview" style="margin-top:10px;">
				<?php if ( ! empty( $left_icon ) ) : ?>
					<img src="<?php echo esc_url( $left_icon ); ?>" alt="Left Panel Icon Preview" style="max-width:120px;height:auto;">
				<?php endif; ?>
			</div>
			<p class="description">Use the media library to select an icon or image for the left panel.</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_background_color">Left Panel Background Color</label></th>
		<td>
			<input type="text" id="sognos_left_background_color" class="regular-text" name="sognos_mega_menu_options[left_background_color]" value="<?php echo esc_attr( $left_background_color ); ?>" placeholder="#1f2937">
			<p class="description">Hex or CSS color value for the left panel background.</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_email_icon">Left Panel Email Icon Class</label></th>
		<td>
			<input type="text" id="sognos_left_email_icon" class="regular-text" name="sognos_mega_menu_options[left_email_icon]" value="<?php echo esc_attr( $left_email_icon ); ?>" placeholder="fa-solid fa-envelope">
			<p class="description">Font Awesome class for email icon. Example: fa-solid fa-envelope. Default: fa-envelope.</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_phone_icon">Left Panel Phone Icon Class</label></th>
		<td>
			<input type="text" id="sognos_left_phone_icon" class="regular-text" name="sognos_mega_menu_options[left_phone_icon]" value="<?php echo esc_attr( $left_phone_icon ); ?>" placeholder="fa-solid fa-phone">
			<p class="description">Font Awesome class for phone icon. Example: fa-solid fa-phone. Default: fa-phone.</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_left_columns_json">Left Columns (JSON)</label></th>
		<td>
			<textarea id="sognos_left_columns_json" class="large-text code" rows="8" name="sognos_mega_menu_options[left_columns_json]" placeholder='[{"title":"Products","source":"product"}]'><?php echo esc_textarea( $left_columns_json ); ?></textarea>
			<p class="description">JSON array for right-side columns. Example: [{"title":"Products","source":"product"}]</p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_about_links_json">About Links (JSON)</label></th>
		<td>
			<textarea id="sognos_about_links_json" class="large-text code" rows="8" name="sognos_mega_menu_options[about_links_json]" placeholder='[{"label":"Our Team","url":"#"}]'><?php echo esc_textarea( isset( $options['about_links_json'] ) ? $options['about_links_json'] : '' ); ?></textarea>
			<p class="description">JSON array of links for the About mega menu. Example: [{"label":"Our Team","url":"#"}]</p>
		</td>
	</tr>
	<script>
	(function($) {
		const input = $('#sognos_left_icon');
		const preview = $('#sognos_left_icon_preview');
		let frame;

		$('#sognos_left_icon_upload').on('click', function(e) {
			e.preventDefault();

			if (frame) {
				frame.open();
				return;
			}

			frame = wp.media({
				title: 'Select Left Panel Icon/Image',
				button: {
					text: 'Use this media'
				},
				multiple: false
			});

			frame.on('select', function() {
				const attachment = frame.state().get('selection').first().toJSON();
				if (!attachment || !attachment.url) {
					return;
				}

				input.val(attachment.url);
				preview.html('<img src="' + attachment.url + '" alt="Left Panel Icon Preview" style="max-width:120px;height:auto;">');
			});

			frame.open();
		});

		$('#sognos_left_icon_remove').on('click', function(e) {
			e.preventDefault();
			input.val('');
			preview.empty();
		});
	})(jQuery);
	</script>
	<?php
	sognos_render_options_page_end();
}

/* ========================
   PAGE: GLOBAL CONTENT
======================== */

function sognos_render_global_page() {
	$options = get_option( 'sognos_global_options', array() );

	sognos_render_options_page_start( 'Global Content', 'sognos_global_options_group', 'sognos-global' );
	?>
	<tr>
		<th scope="row"><label for="sognos_default_cta_label">Default CTA Label</label></th>
		<td><input type="text" id="sognos_default_cta_label" class="regular-text" name="sognos_global_options[default_cta_label]" value="<?php echo esc_attr( isset( $options['default_cta_label'] ) ? $options['default_cta_label'] : '' ); ?>"></td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_default_cta_link">Default CTA Link</label></th>
		<td><input type="text" id="sognos_default_cta_link" class="regular-text" name="sognos_global_options[default_cta_link]" value="<?php echo esc_attr( isset( $options['default_cta_link'] ) ? $options['default_cta_link'] : '' ); ?>"></td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_footer_cta_text">Footer CTA Text</label></th>
		<td><textarea id="sognos_footer_cta_text" class="large-text" rows="4" name="sognos_global_options[footer_cta_text]"><?php echo esc_textarea( isset( $options['footer_cta_text'] ) ? $options['footer_cta_text'] : '' ); ?></textarea></td>
	</tr>
	<?php
	sognos_render_options_page_end();
}

/* ========================
   PAGE: CONTACT / COMPANY
======================== */

function sognos_render_contact_page() {
	$options = get_option( 'sognos_contact_options', array() );

	sognos_render_options_page_start( 'Contact & Company', 'sognos_contact_options_group', 'sognos-contact' );
	?>
	<tr>
		<th scope="row"><label for="sognos_company_name">Company Name</label></th>
		<td><input type="text" id="sognos_company_name" class="regular-text" name="sognos_contact_options[company_name]" value="<?php echo esc_attr( isset( $options['company_name'] ) ? $options['company_name'] : '' ); ?>"></td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_contact_email">Email</label></th>
		<td><input type="text" id="sognos_contact_email" class="regular-text" name="sognos_contact_options[email]" value="<?php echo esc_attr( isset( $options['email'] ) ? $options['email'] : '' ); ?>"></td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_contact_phone">Phone</label></th>
		<td><input type="text" id="sognos_contact_phone" class="regular-text" name="sognos_contact_options[phone]" value="<?php echo esc_attr( isset( $options['phone'] ) ? $options['phone'] : '' ); ?>"></td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_contact_address">Address</label></th>
		<td><textarea id="sognos_contact_address" class="large-text" rows="4" name="sognos_contact_options[address]"><?php echo esc_textarea( isset( $options['address'] ) ? $options['address'] : '' ); ?></textarea></td>
	</tr>
	<tr>
		<th scope="row"><label for="sognos_social_links_json">Social Links (JSON)</label></th>
		<td>
			<textarea id="sognos_social_links_json" class="large-text code" rows="8" name="sognos_contact_options[social_links_json]"><?php echo esc_textarea( isset( $options['social_links_json'] ) ? $options['social_links_json'] : '' ); ?></textarea>
			<p class="description">[{"platform":"LinkedIn","url":"https://example.com"}]</p>
		</td>
	</tr>
	<?php
	sognos_render_options_page_end();
}
