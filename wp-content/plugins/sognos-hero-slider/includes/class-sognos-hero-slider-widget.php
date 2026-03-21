<?php
/**
 * Elementor widget class for the Sognos Hero Slider.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;

if ( ! class_exists( '\\Elementor\\Widget_Base' ) ) {
	return;
}

/* ========================
   WIDGET CLASS
======================== */

class Sognos_Hero_Slider_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'sognos_hero_slider';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Sognos Hero Slider', 'sognos-hero-slider' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-slider-push';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'sognos', 'hero', 'slider', 'waves', 'gsap', 'saas' );
	}

	/**
	 * Get style dependencies.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'sognos-hero-slider' );
	}

	/**
	 * Get script dependencies.
	 *
	 * @return array
	 */
	public function get_script_depends() {
		return array( 'gsap', 'sognos-hero-slider' );
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->register_slide_controls();
		$this->register_global_controls();
		$this->register_style_controls();
	}

	/**
	 * Register slide controls.
	 *
	 * @return void
	 */
	private function register_slide_controls() {
		$this->start_controls_section(
			'section_slides',
			array(
				'label' => esc_html__( 'Slides', 'sognos-hero-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'slide_label',
			array(
				'label'       => esc_html__( 'Slide Label', 'sognos-hero-slider' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Slide 1', 'sognos-hero-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'logo',
			array(
				'label'   => esc_html__( 'Logo', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => '',
				),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'sognos-hero-slider' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Smarter Care Delivery', 'sognos-hero-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'subtitle',
			array(
				'label'       => esc_html__( 'Subtitle', 'sognos-hero-slider' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Simplify coordination, reduce admin, and lift care quality.', 'sognos-hero-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'body',
			array(
				'label'       => esc_html__( 'Body Copy', 'sognos-hero-slider' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'SognosCare helps frontline teams deliver better outcomes without the system stress.', 'sognos-hero-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'cta_text',
			array(
				'label'       => esc_html__( 'CTA Text', 'sognos-hero-slider' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Book Demo', 'sognos-hero-slider' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'cta_url',
			array(
				'label'         => esc_html__( 'CTA URL', 'sognos-hero-slider' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => 'https://www.example.com',
				'show_external' => true,
				'default'       => array(
					'url'         => '#',
					'is_external' => false,
					'nofollow'    => false,
				),
			)
		);

		$repeater->add_control(
			'hero_image',
			array(
				'label'   => esc_html__( 'Hero Image', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'background_type',
			array(
				'label'   => esc_html__( 'Background Type', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'gradient',
				'options' => array(
					'solid'    => esc_html__( 'Solid', 'sognos-hero-slider' ),
					'gradient' => esc_html__( 'Gradient', 'sognos-hero-slider' ),
				),
			)
		);

		$repeater->add_control(
			'background_color_1',
			array(
				'label'   => esc_html__( 'Background Color 1', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#f3f5f8',
			)
		);

		$repeater->add_control(
			'background_color_2',
			array(
				'label'     => esc_html__( 'Background Color 2', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#e7ebf2',
				'condition' => array(
					'background_type' => 'gradient',
				),
			)
		);

		$repeater->add_control(
			'wave_color',
			array(
				'label'   => esc_html__( 'Wave Line Color', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#ffffff',
			)
		);

		$repeater->add_control(
			'wave_secondary_color',
			array(
				'label'   => esc_html__( 'Secondary Wave Color', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#dbe6ff',
			)
		);

		$repeater->add_control(
			'text_colors_heading',
			array(
				'label' => esc_html__( 'Text Colors', 'sognos-hero-slider' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$repeater->add_control(
			'title_color',
			array(
				'label'   => esc_html__( 'Title Color', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#122348',
			)
		);

		$repeater->add_control(
			'subtitle_color',
			array(
				'label'   => esc_html__( 'Subtitle Color', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#1e96fc',
			)
		);

		$repeater->add_control(
			'body_color',
			array(
				'label'   => esc_html__( 'Body Copy Color', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => 'rgba(18, 35, 72, 0.78)',
			)
		);

		$repeater->add_control(
			'button_colors_heading',
			array(
				'label' => esc_html__( 'Button Colors', 'sognos-hero-slider' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$repeater->add_control(
			'button_background',
			array(
				'label'   => esc_html__( 'Button Background', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#122348',
			)
		);

		$repeater->add_control(
			'button_text_color',
			array(
				'label'   => esc_html__( 'Button Text Color', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#ffffff',
			)
		);

		$repeater->add_control(
			'panel_colors_heading',
			array(
				'label' => esc_html__( 'Panel / Overlay Colors', 'sognos-hero-slider' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$repeater->add_control(
			'content_panel_background',
			array(
				'label'   => esc_html__( 'Content Panel Background', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '',
			)
		);

		$repeater->add_control(
			'slide_overlay_background',
			array(
				'label'   => esc_html__( 'Slide Overlay Background', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '',
			)
		);

		$repeater->add_control(
			'slide_overlay_image',
			array(
				'label'   => esc_html__( 'Background Image Overlay', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => '',
				),
			)
		);

		$repeater->add_control(
			'slide_overlay_opacity',
			array(
				'label'      => esc_html__( 'Overlay Opacity', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 1,
						'step' => 0.05,
					),
				),
				'default'    => array(
					'size' => 1,
				),
			)
		);

		$repeater->add_control(
			'slide_overlay_position',
			array(
				'label'   => esc_html__( 'Overlay Position', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'left top'      => esc_html__( 'Left Top', 'sognos-hero-slider' ),
					'center top'    => esc_html__( 'Center Top', 'sognos-hero-slider' ),
					'right top'     => esc_html__( 'Right Top', 'sognos-hero-slider' ),
					'left center'   => esc_html__( 'Left Center', 'sognos-hero-slider' ),
					'center center' => esc_html__( 'Center Center', 'sognos-hero-slider' ),
					'right center'  => esc_html__( 'Right Center', 'sognos-hero-slider' ),
					'left bottom'   => esc_html__( 'Left Bottom', 'sognos-hero-slider' ),
					'center bottom' => esc_html__( 'Center Bottom', 'sognos-hero-slider' ),
					'right bottom'  => esc_html__( 'Right Bottom', 'sognos-hero-slider' ),
				),
			)
		);

		$repeater->add_control(
			'slide_overlay_size',
			array(
				'label'   => esc_html__( 'Overlay Size', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'cover',
				'options' => array(
					'cover'     => esc_html__( 'Cover', 'sognos-hero-slider' ),
					'auto'      => esc_html__( 'Auto', 'sognos-hero-slider' ),
					'100% auto' => esc_html__( '100%', 'sognos-hero-slider' ),
					'contain'   => esc_html__( 'Contain', 'sognos-hero-slider' ),
				),
			)
		);

		$repeater->add_control(
			'slide_overlay_repeat',
			array(
				'label'   => esc_html__( 'Overlay Repeat', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'no-repeat',
				'options' => array(
					'no-repeat' => esc_html__( 'No Repeat', 'sognos-hero-slider' ),
					'repeat'    => esc_html__( 'Repeat', 'sognos-hero-slider' ),
					'repeat-x'  => esc_html__( 'Repeat X', 'sognos-hero-slider' ),
					'repeat-y'  => esc_html__( 'Repeat Y', 'sognos-hero-slider' ),
				),
			)
		);

		$repeater->add_control(
			'slide_overlay_blend_mode',
			array(
				'label'   => esc_html__( 'Overlay Blend Mode', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'normal',
				'options' => array(
					'normal'      => esc_html__( 'Normal', 'sognos-hero-slider' ),
					'multiply'    => esc_html__( 'Multiply', 'sognos-hero-slider' ),
					'screen'      => esc_html__( 'Screen', 'sognos-hero-slider' ),
					'overlay'     => esc_html__( 'Overlay', 'sognos-hero-slider' ),
					'soft-light'  => esc_html__( 'Soft Light', 'sognos-hero-slider' ),
					'hard-light'  => esc_html__( 'Hard Light', 'sognos-hero-slider' ),
					'color-dodge' => esc_html__( 'Color Dodge', 'sognos-hero-slider' ),
					'color-burn'  => esc_html__( 'Color Burn', 'sognos-hero-slider' ),
					'darken'      => esc_html__( 'Darken', 'sognos-hero-slider' ),
					'lighten'     => esc_html__( 'Lighten', 'sognos-hero-slider' ),
				),
			)
		);

		$repeater->add_control(
			'navigation_colors_heading',
			array(
				'label' => esc_html__( 'Navigation Colors', 'sognos-hero-slider' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$repeater->add_control(
			'dot_color',
			array(
				'label'   => esc_html__( 'Dot Color', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#1e3666',
			)
		);

		$repeater->add_control(
			'dot_active_color',
			array(
				'label'   => esc_html__( 'Active Dot Color', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#1e96fc',
			)
		);

		$repeater->add_control(
			'waves_heading',
			array(
				'label' => esc_html__( 'Wave Visibility', 'sognos-hero-slider' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$repeater->add_control(
			'show_waves',
			array(
				'label'        => esc_html__( 'Show Waves', 'sognos-hero-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'sognos-hero-slider' ),
				'label_off'    => esc_html__( 'No', 'sognos-hero-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$repeater->add_control(
			'content_alignment',
			array(
				'label'   => esc_html__( 'Content Alignment', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::CHOOSE,
				'default' => 'left',
				'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'sognos-hero-slider' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'sognos-hero-slider' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right' => array(
						'title' => esc_html__( 'Right', 'sognos-hero-slider' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
			)
		);

		$repeater->add_control(
			'image_border_radius',
			array(
				'label'      => esc_html__( 'Image Border Radius', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'default'    => array(
					'size' => 30,
				),
			)
		);

		$this->add_control(
			'slides',
			array(
				'label'       => esc_html__( 'Slides', 'sognos-hero-slider' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'slide_label'          => esc_html__( 'Slide 1', 'sognos-hero-slider' ),
						'title'                => esc_html__( 'Smarter Care Delivery', 'sognos-hero-slider' ),
						'subtitle'             => esc_html__( 'Simplify coordination, reduce admin, and lift care quality.', 'sognos-hero-slider' ),
						'body'                 => esc_html__( 'SognosCare helps frontline teams deliver better outcomes without the system stress.', 'sognos-hero-slider' ),
						'cta_text'             => esc_html__( 'Book Demo', 'sognos-hero-slider' ),
						'background_type'      => 'gradient',
						'background_color_1'   => '#f3f5f8',
						'background_color_2'   => '#e7ebf2',
						'wave_color'           => '#ffffff',
						'wave_secondary_color' => '#dfe8fb',
						'title_color'          => '#122348',
						'subtitle_color'       => '#1e96fc',
						'body_color'           => 'rgba(18, 35, 72, 0.78)',
						'dot_color'            => '#1e3666',
						'dot_active_color'     => '#1e96fc',
						'show_waves'           => 'yes',
						'button_background'    => '#122348',
						'button_text_color'    => '#ffffff',
					),
					array(
						'slide_label'          => esc_html__( 'Slide 2', 'sognos-hero-slider' ),
						'title'                => esc_html__( 'Visibility Across Every Team', 'sognos-hero-slider' ),
						'subtitle'             => esc_html__( 'Real-time updates that keep clinicians, carers, and coordinators aligned.', 'sognos-hero-slider' ),
						'body'                 => esc_html__( 'Reduce handoff risk and improve continuity of care with one connected workflow.', 'sognos-hero-slider' ),
						'cta_text'             => esc_html__( 'See Platform', 'sognos-hero-slider' ),
						'background_type'      => 'gradient',
						'background_color_1'   => '#10203c',
						'background_color_2'   => '#1d3158',
						'wave_color'           => '#5aa8ff',
						'wave_secondary_color' => '#a8d3ff',
						'title_color'          => '#f7fbff',
						'subtitle_color'       => '#8bc0ff',
						'body_color'           => 'rgba(238, 245, 255, 0.82)',
						'dot_color'            => '#8aa4cf',
						'dot_active_color'     => '#ffffff',
						'show_waves'           => 'yes',
						'button_background'    => '#7cb6ff',
						'button_text_color'    => '#10203c',
					),
					array(
						'slide_label'          => esc_html__( 'Slide 3', 'sognos-hero-slider' ),
						'title'                => esc_html__( 'Better Outcomes, Less Admin', 'sognos-hero-slider' ),
						'subtitle'             => esc_html__( 'Automate repetitive tasks and give teams time back for care.', 'sognos-hero-slider' ),
						'body'                 => esc_html__( 'Designed for modern providers who need quality uplift without operational drag.', 'sognos-hero-slider' ),
						'cta_text'             => esc_html__( 'Explore Sognos', 'sognos-hero-slider' ),
						'background_type'      => 'gradient',
						'background_color_1'   => '#e6f8f4',
						'background_color_2'   => '#d4efe8',
						'wave_color'           => '#1bb6a5',
						'wave_secondary_color' => '#94e0d3',
						'title_color'          => '#122348',
						'subtitle_color'       => '#0f6d65',
						'body_color'           => 'rgba(18, 35, 72, 0.78)',
						'dot_color'            => '#0f6d65',
						'dot_active_color'     => '#1bb6a5',
						'show_waves'           => 'yes',
						'button_background'    => '#0f6d65',
						'button_text_color'    => '#ffffff',
					),
				),
				'title_field' => '{{{ slide_label }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register global widget controls.
	 *
	 * @return void
	 */
	private function register_global_controls() {
		$this->start_controls_section(
			'section_settings',
			array(
				'label' => esc_html__( 'Slider Settings', 'sognos-hero-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'sognos-hero-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'sognos-hero-slider' ),
				'label_off'    => esc_html__( 'No', 'sognos-hero-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'autoplay_duration',
			array(
				'label'     => esc_html__( 'Autoplay Duration (ms)', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 5600,
				'min'       => 2000,
				'max'       => 12000,
				'step'      => 100,
				'condition' => array(
					'autoplay' => 'yes',
				),
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'        => esc_html__( 'Pause on Hover', 'sognos-hero-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'sognos-hero-slider' ),
				'label_off'    => esc_html__( 'No', 'sognos-hero-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'transition_speed',
			array(
				'label'   => esc_html__( 'Transition Speed (ms)', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 850,
				'min'     => 300,
				'max'     => 2500,
				'step'    => 50,
			)
		);

		$this->add_control(
			'wave_animation_speed',
			array(
				'label'   => esc_html__( 'Wave Animation Speed', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array(
					'px' => array(
						'min' => 0.4,
						'max' => 2.4,
						'step' => 0.1,
					),
				),
				'default' => array(
					'size' => 1,
				),
			)
		);

		$this->add_control(
			'wave_opacity',
			array(
				'label'   => esc_html__( 'Wave Opacity', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array(
					'px' => array(
						'min' => 0.1,
						'max' => 1,
						'step' => 0.05,
					),
				),
				'default' => array(
					'size' => 0.55,
				),
			)
		);

		$this->add_control(
			'wave_lines',
			array(
				'label'   => esc_html__( 'Number of Wave Lines', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '5',
				'options' => array(
					'4' => '4',
					'5' => '5',
					'6' => '6',
					'7' => '7',
					'8' => '8',
				),
			)
		);

		$this->add_control(
			'hero_min_height',
			array(
				'label'      => esc_html__( 'Hero Min Height', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 480,
						'max' => 980,
					),
				),
				'default'    => array(
					'size' => 680,
				),
			)
		);

		$this->add_control(
			'show_dots',
			array(
				'label'        => esc_html__( 'Show Dots', 'sognos-hero-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'sognos-hero-slider' ),
				'label_off'    => esc_html__( 'No', 'sognos-hero-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_arrows',
			array(
				'label'        => esc_html__( 'Show Arrows', 'sognos-hero-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'sognos-hero-slider' ),
				'label_off'    => esc_html__( 'No', 'sognos-hero-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'enable_entrance_animations',
			array(
				'label'        => esc_html__( 'Enable Entrance Animations', 'sognos-hero-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'sognos-hero-slider' ),
				'label_off'    => esc_html__( 'No', 'sognos-hero-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'responsive_breakpoint',
			array(
				'label'   => esc_html__( 'Responsive Stacking Breakpoint (px)', 'sognos-hero-slider' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 980,
				'min'     => 640,
				'max'     => 1280,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register style controls.
	 *
	 * @return void
	 */
	private function register_style_controls() {
		$this->start_controls_section(
			'section_typography',
			array(
				'label' => esc_html__( 'Typography', 'sognos-hero-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title Typography', 'sognos-hero-slider' ),
				'selector' => '{{WRAPPER}} .sognos-hero__title',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Subtitle Typography', 'sognos-hero-slider' ),
				'selector' => '{{WRAPPER}} .sognos-hero__subtitle',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'body_typography',
				'label'    => esc_html__( 'Body Typography', 'sognos-hero-slider' ),
				'selector' => '{{WRAPPER}} .sognos-hero__body',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'label'    => esc_html__( 'Button Typography', 'sognos-hero-slider' ),
				'selector' => '{{WRAPPER}} .sognos-hero__button',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout & Spacing', 'sognos-hero-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'container_max_width',
			array(
				'label'      => esc_html__( 'Container Max Width', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 960,
						'max' => 1600,
					),
					'%' => array(
						'min' => 80,
						'max' => 100,
					),
				),
				'default'    => array(
					'size' => 1280,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__inner' => 'width: min({{SIZE}}{{UNIT}}, 100%);',
				),
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => esc_html__( 'Container Padding', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero-slider__frame' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Column Gap', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 120,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__inner' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'outer_columns_align_items',
			array(
				'label'     => esc_html__( 'Outer Columns Align Items', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'stretch',
				'options'   => array(
					'start'   => esc_html__( 'Start', 'sognos-hero-slider' ),
					'center'  => esc_html__( 'Center', 'sognos-hero-slider' ),
					'end'     => esc_html__( 'End', 'sognos-hero-slider' ),
					'stretch' => esc_html__( 'Stretch', 'sognos-hero-slider' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero__inner' => 'align-items: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'outer_columns_justify_items',
			array(
				'label'     => esc_html__( 'Outer Columns Justify Items', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'stretch',
				'options'   => array(
					'start'   => esc_html__( 'Start', 'sognos-hero-slider' ),
					'center'  => esc_html__( 'Center', 'sognos-hero-slider' ),
					'end'     => esc_html__( 'End', 'sognos-hero-slider' ),
					'stretch' => esc_html__( 'Stretch', 'sognos-hero-slider' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero__inner' => 'justify-items: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_max_width',
			array(
				'label'      => esc_html__( 'Content Max Width', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 320,
						'max' => 900,
					),
					'%' => array(
						'min' => 40,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__content' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_panel_padding',
			array(
				'label'      => esc_html__( 'Content Panel Padding', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_panel_radius',
			array(
				'label'      => esc_html__( 'Content Panel Radius', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'default'    => array(
					'size' => 24,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__content' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'logo_spacing',
			array(
				'label'      => esc_html__( 'Logo Bottom Spacing', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__logo' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => esc_html__( 'Title Bottom Spacing', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'subtitle_spacing',
			array(
				'label'      => esc_html__( 'Subtitle Bottom Spacing', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__subtitle' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'body_spacing',
			array(
				'label'      => esc_html__( 'Body Bottom Spacing', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__body' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_width',
			array(
				'label'      => esc_html__( 'Button Width', 'sognos-hero-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 120,
						'max' => 420,
					),
					'%' => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .sognos-hero__button' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_colors',
			array(
				'label' => esc_html__( 'Colors', 'sognos-hero-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'global_gradient_heading',
			array(
				'label' => esc_html__( 'Global Background Gradient', 'sognos-hero-slider' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'global_gradient_start',
			array(
				'label'     => esc_html__( 'Gradient Color 1', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero-slider' => '--sognos-global-bg-start: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'global_gradient_end',
			array(
				'label'     => esc_html__( 'Gradient Color 2', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero-slider' => '--sognos-global-bg-end: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'global_title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero-slider' => '--sognos-global-title-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'global_subtitle_color',
			array(
				'label'     => esc_html__( 'Subtitle Color', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero-slider' => '--sognos-global-subtitle-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'global_body_color',
			array(
				'label'     => esc_html__( 'Body Copy Color', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero-slider' => '--sognos-global-body-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_text_color_style',
			array(
				'label'     => esc_html__( 'Button Text Color', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero-slider' => '--sognos-global-button-text: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_background_color_style',
			array(
				'label'     => esc_html__( 'Button Background Color', 'sognos-hero-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sognos-hero-slider' => '--sognos-global-button-bg: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render image markup.
	 *
	 * @param array  $image Image control array.
	 * @param string $class CSS class.
	 * @param string $alt   Alt text fallback.
	 * @return string
	 */
	private function render_image_markup( $image, $class, $alt = '' ) {
		if ( empty( $image['id'] ) && empty( $image['url'] ) ) {
			return '';
		}

		$image_id  = ! empty( $image['id'] ) ? absint( $image['id'] ) : 0;
		$image_url = ! empty( $image['url'] ) ? esc_url( $image['url'] ) : '';
		$alt_text  = $alt;

		if ( $image_id ) {
			$attachment_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
			if ( $attachment_alt ) {
				$alt_text = $attachment_alt;
			}

			return wp_get_attachment_image(
				$image_id,
				'large',
				false,
				array(
					'class'   => esc_attr( $class ),
					'loading' => 'lazy',
					'alt'     => esc_attr( $alt_text ),
				)
			);
		}

		return sprintf(
			'<img class="%1$s" src="%2$s" alt="%3$s" loading="lazy" />',
			esc_attr( $class ),
			$image_url,
			esc_attr( $alt_text )
		);
	}

	/**
	 * Render widget output.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$slides   = ! empty( $settings['slides'] ) && is_array( $settings['slides'] ) ? $settings['slides'] : array();

		if ( count( $slides ) < 1 ) {
			return;
		}

		$instance_id        = 'sognos-hero-slider-' . esc_attr( $this->get_id() );
		$hero_min_height    = ! empty( $settings['hero_min_height']['size'] ) ? (int) $settings['hero_min_height']['size'] : 680;
		$wave_opacity       = isset( $settings['wave_opacity']['size'] ) ? (float) $settings['wave_opacity']['size'] : 0.55;
		$transition_speed   = ! empty( $settings['transition_speed'] ) ? (int) $settings['transition_speed'] : 850;
		$autoplay_duration  = ! empty( $settings['autoplay_duration'] ) ? (int) $settings['autoplay_duration'] : 5600;
		$breakpoint         = ! empty( $settings['responsive_breakpoint'] ) ? (int) $settings['responsive_breakpoint'] : 980;
		$wave_speed         = isset( $settings['wave_animation_speed']['size'] ) ? (float) $settings['wave_animation_speed']['size'] : 1;
		$wave_lines         = ! empty( $settings['wave_lines'] ) ? (int) $settings['wave_lines'] : 5;
		$show_dots          = 'yes' === $settings['show_dots'];
		$show_arrows        = 'yes' === $settings['show_arrows'];
		$autoplay           = 'yes' === $settings['autoplay'];
		$pause_on_hover     = 'yes' === $settings['pause_on_hover'];
		$entrance_animations = 'yes' === $settings['enable_entrance_animations'];

		$first_slide  = $slides[0];
		$initial_wave = ! empty( $first_slide['wave_color'] ) ? $first_slide['wave_color'] : '#ffffff';
		$initial_wave_secondary = ! empty( $first_slide['wave_secondary_color'] ) ? $first_slide['wave_secondary_color'] : $initial_wave;
		$initial_show_waves = ! empty( $first_slide['show_waves'] ) && 'yes' === $first_slide['show_waves'] ? 1 : 0;

		$config = array(
			'autoplay'           => $autoplay,
			'autoplayDuration'   => $autoplay_duration,
			'pauseOnHover'       => $pause_on_hover,
			'transitionSpeed'    => $transition_speed,
			'waveAnimationSpeed' => $wave_speed,
			'waveOpacity'        => $wave_opacity,
			'waveLines'          => max( 4, min( 8, $wave_lines ) ),
			'showDots'           => $show_dots,
			'showArrows'         => $show_arrows,
			'entranceAnimations' => $entrance_animations,
			'breakpoint'         => $breakpoint,
		);

		$style_attr = sprintf(
			'--sognos-hero-min-height:%1$spx;--sognos-wave-base-opacity:%2$s;--sognos-wave-primary:%3$s;--sognos-wave-secondary:%4$s;--sognos-waves-visibility:%5$s;',
			esc_attr( (string) $hero_min_height ),
			esc_attr( (string) $wave_opacity ),
			esc_attr( $initial_wave ),
			esc_attr( $initial_wave_secondary ),
			esc_attr( (string) $initial_show_waves )
		);
		?>
		<section
			id="<?php echo esc_attr( $instance_id ); ?>"
			class="sognos-hero-slider"
			data-sognos-hero-slider="true"
			data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>"
			style="<?php echo esc_attr( $style_attr ); ?>"
			aria-roledescription="carousel"
			aria-label="<?php echo esc_attr__( 'Sognos hero slider', 'sognos-hero-slider' ); ?>"
		>
			<div class="sognos-hero-slider__frame">
				<div class="sognos-hero-slider__track">
					<?php foreach ( $slides as $index => $slide ) : ?>
						<?php
					$slide_title       = ! empty( $slide['title'] ) ? $slide['title'] : '';
					$slide_subtitle    = ! empty( $slide['subtitle'] ) ? $slide['subtitle'] : '';
					$slide_body        = ! empty( $slide['body'] ) ? $slide['body'] : '';
					$slide_cta_text    = ! empty( $slide['cta_text'] ) ? $slide['cta_text'] : '';
					$slide_url         = ! empty( $slide['cta_url']['url'] ) ? $slide['cta_url']['url'] : '';
					$slide_label       = ! empty( $slide['slide_label'] ) ? $slide['slide_label'] : sprintf( 'Slide %d', $index + 1 );
					$slide_bg_type     = ! empty( $slide['background_type'] ) ? $slide['background_type'] : 'gradient';
					$slide_bg_1        = ! empty( $slide['background_color_1'] ) ? $slide['background_color_1'] : '#f3f5f8';
					$slide_bg_2        = ! empty( $slide['background_color_2'] ) ? $slide['background_color_2'] : $slide_bg_1;
					$slide_bg_end      = 'solid' === $slide_bg_type ? $slide_bg_1 : $slide_bg_2;
					$slide_wave_1      = ! empty( $slide['wave_color'] ) ? $slide['wave_color'] : '#ffffff';
					$slide_wave_2      = ! empty( $slide['wave_secondary_color'] ) ? $slide['wave_secondary_color'] : $slide_wave_1;
					$slide_title_color = ! empty( $slide['title_color'] ) ? $slide['title_color'] : '#122348';
					$slide_subtitle_color = ! empty( $slide['subtitle_color'] ) ? $slide['subtitle_color'] : '#1e96fc';
					$slide_body_color  = ! empty( $slide['body_color'] ) ? $slide['body_color'] : 'rgba(18, 35, 72, 0.78)';
					$slide_panel_background = ! empty( $slide['content_panel_background'] ) ? $slide['content_panel_background'] : 'transparent';
					$slide_overlay_background = ! empty( $slide['slide_overlay_background'] ) ? $slide['slide_overlay_background'] : 'transparent';
					$slide_overlay_image = ! empty( $slide['slide_overlay_image']['url'] ) ? $slide['slide_overlay_image']['url'] : '';
					$slide_overlay_opacity = isset( $slide['slide_overlay_opacity']['size'] ) ? (float) $slide['slide_overlay_opacity']['size'] : 1;
					$slide_overlay_position = ! empty( $slide['slide_overlay_position'] ) ? $slide['slide_overlay_position'] : 'center center';
					$slide_overlay_size = ! empty( $slide['slide_overlay_size'] ) ? $slide['slide_overlay_size'] : 'cover';
					$slide_overlay_repeat = ! empty( $slide['slide_overlay_repeat'] ) ? $slide['slide_overlay_repeat'] : 'no-repeat';
					$slide_overlay_blend_mode = ! empty( $slide['slide_overlay_blend_mode'] ) ? $slide['slide_overlay_blend_mode'] : 'normal';
					$slide_dot_color   = ! empty( $slide['dot_color'] ) ? $slide['dot_color'] : '#1e3666';
					$slide_dot_active_color = ! empty( $slide['dot_active_color'] ) ? $slide['dot_active_color'] : '#1e96fc';
					$slide_show_waves = ! empty( $slide['show_waves'] ) && 'yes' === $slide['show_waves'] ? 'yes' : 'no';
					$slide_button_bg   = ! empty( $slide['button_background'] ) ? $slide['button_background'] : '#122348';
					$slide_button_text = ! empty( $slide['button_text_color'] ) ? $slide['button_text_color'] : '#ffffff';
					$slide_alignment   = ! empty( $slide['content_alignment'] ) ? $slide['content_alignment'] : 'left';
					$image_radius      = ! empty( $slide['image_border_radius']['size'] ) ? (int) $slide['image_border_radius']['size'] : 30;
					$link_key          = 'slide_cta_' . $this->get_id() . '_' . $index;
					$slide_style       = sprintf(
						'--sognos-slide-bg-start:%1$s;--sognos-slide-bg-end:%2$s;--sognos-slide-title-color:%3$s;--sognos-slide-subtitle-color:%4$s;--sognos-slide-body-color:%5$s;--sognos-slide-button-bg:%6$s;--sognos-slide-button-text:%7$s;--sognos-slide-wave-primary:%8$s;--sognos-slide-wave-secondary:%9$s;--sognos-slide-panel-bg:%10$s;--sognos-slide-overlay-bg:%11$s;--sognos-slide-overlay-image:%12$s;--sognos-slide-overlay-opacity:%13$s;--sognos-slide-overlay-position:%14$s;--sognos-slide-overlay-size:%15$s;--sognos-slide-overlay-repeat:%16$s;--sognos-slide-overlay-blend-mode:%17$s;--sognos-slide-dot-color:%18$s;--sognos-slide-dot-active-color:%19$s;--sognos-slide-waves-visibility:%20$s;',
						esc_attr( $slide_bg_1 ),
						esc_attr( $slide_bg_end ),
						esc_attr( $slide_title_color ),
						esc_attr( $slide_subtitle_color ),
						esc_attr( $slide_body_color ),
						esc_attr( $slide_button_bg ),
						esc_attr( $slide_button_text ),
						esc_attr( $slide_wave_1 ),
						esc_attr( $slide_wave_2 ),
						esc_attr( $slide_panel_background ),
						esc_attr( $slide_overlay_background ),
						esc_attr( $slide_overlay_image ? 'url(' . esc_url_raw( $slide_overlay_image ) . ')' : 'none' ),
						esc_attr( (string) $slide_overlay_opacity ),
						esc_attr( $slide_overlay_position ),
						esc_attr( $slide_overlay_size ),
						esc_attr( $slide_overlay_repeat ),
						esc_attr( $slide_overlay_blend_mode ),
						esc_attr( $slide_dot_color ),
						esc_attr( $slide_dot_active_color ),
						esc_attr( 'yes' === $slide_show_waves ? '1' : '0' )
					);

					if ( ! empty( $slide['cta_url'] ) ) {
						$this->add_link_attributes( $link_key, $slide['cta_url'] );
					}
						?>
						<article
							class="sognos-hero__slide <?php echo 0 === $index ? 'is-active' : ''; ?> is-align-<?php echo esc_attr( $slide_alignment ); ?>"
							data-slide-index="<?php echo esc_attr( (string) $index ); ?>"
							data-bg-type="<?php echo esc_attr( $slide_bg_type ); ?>"
							data-bg-color-1="<?php echo esc_attr( $slide_bg_1 ); ?>"
							data-bg-color-2="<?php echo esc_attr( $slide_bg_2 ); ?>"
							data-wave-color="<?php echo esc_attr( $slide_wave_1 ); ?>"
							data-wave-secondary-color="<?php echo esc_attr( $slide_wave_2 ); ?>"
							data-button-bg="<?php echo esc_attr( $slide_button_bg ); ?>"
							data-button-text="<?php echo esc_attr( $slide_button_text ); ?>"
							data-show-waves="<?php echo esc_attr( $slide_show_waves ); ?>"
							data-image-radius="<?php echo esc_attr( (string) $image_radius ); ?>"
							style="<?php echo esc_attr( $slide_style ); ?>"
							aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>"
							role="group"
							aria-roledescription="slide"
							aria-label="<?php echo esc_attr( sprintf( '%1$d / %2$d - %3$s', $index + 1, count( $slides ), $slide_label ) ); ?>"
						>
							<div class="sognos-hero__inner">
								<div class="sognos-hero__content">
									<?php echo $this->render_image_markup( $slide['logo'], 'sognos-hero__logo', $slide_label ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

								<?php if ( $slide_title ) : ?>
									<h2 class="sognos-hero__title"><?php echo wp_kses_post( nl2br( $slide_title ) ); ?></h2>
								<?php endif; ?>

								<?php if ( $slide_subtitle ) : ?>
									<p class="sognos-hero__subtitle"><?php echo wp_kses_post( nl2br( $slide_subtitle ) ); ?></p>
								<?php endif; ?>

								<?php if ( $slide_body ) : ?>
									<div class="sognos-hero__body"><?php echo wp_kses_post( wpautop( $slide_body ) ); ?></div>
								<?php endif; ?>

								<?php if ( $slide_cta_text && $slide_url ) : ?>
									<a class="sognos-hero__button" <?php echo $this->get_render_attribute_string( $link_key ); ?>><?php echo esc_html( $slide_cta_text ); ?></a>
								<?php endif; ?>

								<?php if ( ( $show_dots || $show_arrows ) && count( $slides ) > 1 ) : ?>
									<div class="sognos-hero__nav" aria-label="<?php echo esc_attr__( 'Hero slider navigation', 'sognos-hero-slider' ); ?>">
										<?php if ( $show_dots ) : ?>
											<div class="sognos-hero__dots" role="tablist" aria-label="<?php echo esc_attr__( 'Slide dots', 'sognos-hero-slider' ); ?>"></div>
										<?php endif; ?>

										<?php if ( $show_arrows ) : ?>
											<div class="sognos-hero__arrows">
												<button class="sognos-hero__arrow sognos-hero__arrow--prev" type="button" aria-label="<?php echo esc_attr__( 'Previous slide', 'sognos-hero-slider' ); ?>">
													<span aria-hidden="true">&#8592;</span>
												</button>
												<button class="sognos-hero__arrow sognos-hero__arrow--next" type="button" aria-label="<?php echo esc_attr__( 'Next slide', 'sognos-hero-slider' ); ?>">
													<span aria-hidden="true">&#8594;</span>
												</button>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>

							<div class="sognos-hero__media">
								<div class="sognos-hero__image-wrap" style="--sognos-slide-image-radius:<?php echo esc_attr( (string) $image_radius ); ?>px;">
									<?php echo $this->render_image_markup( $slide['hero_image'], 'sognos-hero__image', $slide_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<div class="sognos-hero__waves" aria-hidden="true">
					<div class="sognos-hero__waves-overlay"></div>
					<svg class="sognos-hero__waves-svg" viewBox="0 0 1440 240" preserveAspectRatio="none" focusable="false">
						<?php for ( $wave_index = 0; $wave_index < $wave_lines; $wave_index++ ) : ?>
							<path class="sognos-hero__wave-path" data-wave-index="<?php echo esc_attr( (string) $wave_index ); ?>" d="M 0 120 C 240 120 480 120 720 120 C 960 120 1200 120 1440 120"></path>
						<?php endfor; ?>
					</svg>
				</div>
			</div>
		</section>
		<?php
	}
}