<?php
/**
 * Plugin Name: Sognos Hero Slider
 * Plugin URI: https://www.brokenpony.club
 * Description: Advanced Elementor-native Hero Slider widget for Sognos featuring repeater-based slide management, GSAP-powered transitions, animated SVG line waves, reliable editor slide syncing, and resilient per-slide variable hydration for consistent frontend and Elementor styling.
 * Version: 1.4.6
 * Author: Broken Pony Club
 * Author URI: https://www.brokenpony.club
 * Text Domain: sognos-hero-slider
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ========================
   CONSTANTS
======================== */

define( 'SOGNOS_HERO_SLIDER_VERSION', '1.4.5' );
define( 'SOGNOS_HERO_SLIDER_FILE', __FILE__ );
define( 'SOGNOS_HERO_SLIDER_PATH', plugin_dir_path( __FILE__ ) );
define( 'SOGNOS_HERO_SLIDER_URL', plugin_dir_url( __FILE__ ) );

/* ========================
   PLUGIN BOOTSTRAP
======================== */

final class Sognos_Hero_Slider_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Sognos_Hero_Slider_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Sognos_Hero_Slider_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Initialize plugin.
	 *
	 * @return void
	 */
	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
			return;
		}

		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_styles' ) );
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );
	}

	/**
	 * Register widget stylesheet.
	 *
	 * @return void
	 */
	public function register_styles() {
		wp_register_style(
			'sognos-hero-slider',
			SOGNOS_HERO_SLIDER_URL . 'assets/css/hero-slider.css',
			array(),
			SOGNOS_HERO_SLIDER_VERSION
		);
	}

	/**
	 * Register widget scripts.
	 *
	 * @return void
	 */
	public function register_scripts() {
		wp_register_script(
			'gsap',
			'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
			array(),
			'3.12.5',
			true
		);

		wp_register_script(
			'sognos-hero-slider',
			SOGNOS_HERO_SLIDER_URL . 'assets/js/hero-slider.js',
			array( 'gsap' ),
			SOGNOS_HERO_SLIDER_VERSION,
			true
		);
	}

	/**
	 * Register Elementor widget.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager instance.
	 * @return void
	 */
	public function register_widget( $widgets_manager ) {
		if ( ! class_exists( '\\Elementor\\Widget_Base' ) ) {
			return;
		}

		require_once SOGNOS_HERO_SLIDER_PATH . 'includes/class-sognos-hero-slider-widget.php';

		if ( ! class_exists( 'Sognos_Hero_Slider_Widget' ) ) {
			return;
		}

		$widgets_manager->register( new \Sognos_Hero_Slider_Widget() );
	}

	/**
	 * Show admin notice when Elementor is missing.
	 *
	 * @return void
	 */
	public function elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'Sognos Hero Slider requires Elementor to be installed and activated.', 'sognos-hero-slider' )
		);
	}
}

Sognos_Hero_Slider_Plugin::instance();