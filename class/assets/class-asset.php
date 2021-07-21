<?php
/**
 * Jeg Elementor Kit Class
 *
 * @package jeg-elementor-kit
 * @author JegStudio
 * @since 1.2.0
 */

namespace Jeg\Elementor_Kit\Assets;

use Elementor\Core\Responsive\Responsive;

/**
 * Class Asset
 *
 * @package Jeg\Elementor_Kit
 */
class Asset {
	/**
	 * Class instance
	 *
	 * @var Asset
	 */
	private static $instance;

	/**
	 * Frontend ajax endpoint
	 *
	 * @var string
	 */
	private $endpoint = 'jkit-ajax-request';

	/**
	 * Block ajax prefix
	 *
	 * @var string
	 */
	public static $element_ajax_prefix = 'jkit_element_ajax_';

	/**
	 * Module constructor.
	 */
	private function __construct() {
		$this->setup_init();
		$this->setup_hook();
	}

	/**
	 * Setup Classes
	 */
	private function setup_init() {
	}

	/**
	 * Setup Hooks
	 */
	private function setup_hook() {
		add_action( 'admin_init', array( $this, 'remove_form_control' ), 99 );
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'load_frontend_scripts' ), 98 );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'load_frontend_assets' ), 98 );
		add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'load_editor_assets' ) );
		add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'load_editor_scripts' ) );
		add_action( 'elementor/element/parse_css', array( $this, 'add_post_css' ), 10, 2 );

		/** Add portfolio gallery css custom handler */
		add_action( 'elementor/element/parse_css', array( $this, 'add_portfolio_gallery_css' ), 10, 2 );

		/** Add social share css custom handler */
		add_action( 'elementor/element/parse_css', array( $this, 'add_social_share_css' ), 10, 2 );

		/** Add progress bar css custom handler */
		add_action( 'elementor/element/parse_css', array( $this, 'add_progress_bar_css' ), 10, 2 );

		/** Add dual button css custom handler */
		add_action( 'elementor/element/parse_css', array( $this, 'add_dual_button_css' ), 10, 2 );

		/** Add feature list css custom handler */
		add_action( 'elementor/element/parse_css', array( $this, 'add_feature_list_css' ), 10, 2 );

		/** Register Additional Icons */
		add_filter( 'elementor/icons_manager/additional_tabs', array( $this, 'register_icons' ) );
	}

	/**
	 * Get class instance
	 *
	 * @return Asset
	 */
	public static function instance() {
		if ( null === static::$instance ) {
			static::$instance = new static();
		}

		return static::$instance;
	}

	/**
	 * Load editor assets
	 */
	public function load_editor_assets() {
		wp_enqueue_style( 'jkit-elements-editor', JEG_ELEMENTOR_KIT_URL . '/assets/css/admin/editor.css', array(), JEG_ELEMENTOR_KIT_VERSION );
	}

	/**
	 * Load editor scripts
	 */
	public function load_editor_scripts() {
		wp_enqueue_script( 'jkit-elements-editor', JEG_ELEMENTOR_KIT_URL . '/assets/js/elementor/editor-support.js', array( 'jquery' ), JEG_ELEMENTOR_KIT_VERSION, true );
	}

	/**
	 * Load frontend assets
	 */
	public function load_frontend_assets() {
		wp_register_style( 'tiny-slider', JEG_ELEMENTOR_KIT_URL . '/assets/js/tiny-slider/tiny-slider.css', array(), '2.9.3' );
		wp_register_style( 'magnific-popup', JEG_ELEMENTOR_KIT_URL . '/assets/js/magnific-popup/magnific-popup.css', array(), '1.1.0' );
		wp_enqueue_style( 'jkit-elements-main', JEG_ELEMENTOR_KIT_URL . '/assets/css/elements/main.css', array(), JEG_ELEMENTOR_KIT_VERSION );
	}

	/**
	 * Load Scripts
	 */
	public function load_frontend_scripts() {
		wp_register_script( 'tiny-slider', JEG_ELEMENTOR_KIT_URL . '/assets/js/tiny-slider/tiny-slider.js', null, '2.9.3', true );
		wp_register_script( 'isotope', JEG_ELEMENTOR_KIT_URL . '/assets/js/isotope/isotope.min.js', null, '3.0.6', true );
		wp_register_script( 'magnific-popup', JEG_ELEMENTOR_KIT_URL . '/assets/js/magnific-popup/jquery.magnific-popup.min.js', null, '1.1.0', true );
		wp_register_script( 'chartjs', JEG_ELEMENTOR_KIT_URL . '/assets/js/chartjs/chart.min.js', null, '2.9.4', true );
		wp_register_script( 'goodshare', JEG_ELEMENTOR_KIT_URL . '/assets/js/goodshare/goodshare.min.js', null, '6.1.5', true );

		wp_register_script( 'jkit-element-navmenu', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/nav-menu.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-funfact', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/fun-fact.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-progressbar', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/progress-bar.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-clientlogo', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/client-logo.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-testimonials', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/testimonials.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-accordion', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/accordion.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-gallery', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/gallery.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-team', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/team.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-piechart', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/pie-chart.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-portfoliogallery', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/portfolio-gallery.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-animatedtext', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/animated-text.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-countdown', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/countdown.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-videobutton', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/video-button.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-mailchimp', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/mailchimp.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-offcanvas', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/off-canvas.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-tabs', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/tabs.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_register_script( 'jkit-element-search', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/search.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );

		wp_register_script( 'jkit-element-pagination', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/post-pagination.js', array( 'elementor-frontend' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_localize_script( 'jkit-element-pagination', 'jkit_element_pagination_option', $this->localize_script() );

		wp_add_inline_script( 'elementor-frontend', $this->ajax_url() );
	}

	/**
	 * Add ajax URL
	 */
	public function ajax_url() {
		if ( ! is_admin() ) {
			$ajax_url = add_query_arg( array( $this->endpoint => 'jkit_elements' ), esc_url( home_url( '/' ) ) );

			return 'var jkit_ajax_url = "' . esc_url( $ajax_url ) . '", jkit_nonce = "' . jkit_create_global_nonce() . '";';
		}

		return null;
	}

	/**
	 * Localize script
	 *
	 * @return mixed
	 */
	public function localize_script() {
		$option['element_prefix'] = self::$element_ajax_prefix;

		return $option;
	}

	/**
	 * Add Jeg Element Kit Custom CSS
	 *
	 * @param object $post_css \Elementor\Core\DynamicTags\Dynamic_CSS.
	 * @param object $element  Element_Base.
	 */
	public function add_post_css( $post_css, $element ) {
		if ( $post_css instanceof \Elementor\Core\DynamicTags\Dynamic_CSS ) {
			return;
		}

		$element_settings = $element->get_settings();

		if ( empty( $element_settings['st_css_custom'] ) ) {
			return;
		}

		$css = trim( $element_settings['st_css_custom'] );

		if ( empty( $css ) ) {
			return;
		}

		$post_css->get_stylesheet()->add_raw_css( $css );
	}

	/**
	 * Add Portfolio Gallery Custom CSS Handler
	 *
	 * @param object $post_css \Elementor\Core\DynamicTags\Dynamic_CSS.
	 * @param object $element  Element_Base.
	 */
	public function add_portfolio_gallery_css( $post_css, $element ) {
		if ( $post_css instanceof \Elementor\Core\DynamicTags\Dynamic_CSS ) {
			return;
		}

		if ( 'jkit_portfolio_gallery' !== $element->get_unique_name() ) {
			return;
		}

		$css         = '';
		$settings    = $element->get_settings();
		$breakpoints = jkit_get_responsive_breakpoints();

		$mobile_breakpoint = $breakpoints['mobile'];
		$tablet_breakpoint = $breakpoints['tablet'];

		$selector = '.elementor-element.elementor-element-' . $element->get_id() . ' .jeg-elementor-kit.jkit-portfolio-gallery .row-item';

		$column_desktop = $settings['sg_setting_column_responsive'];
		$column_tablet  = $settings['sg_setting_column_responsive_tablet'];
		$column_mobile  = $settings['sg_setting_column_responsive_mobile'];

		$css .= $selector . ':nth-child(' . strval( $column_desktop['size'] ) . 'n) { border-right-width:0; }';
		$css .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ':nth-child(' . strval( $column_tablet['size'] ) . 'n) { border-right-width:0; } }';
		$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ':nth-child(' . strval( $column_mobile['size'] ) . 'n) { border-right-width:0; } }';

		$post_css->get_stylesheet()->add_raw_css( $css );
	}

	/**
	 * Add Social Share Custom CSS Handler
	 *
	 * @param object $post_css \Elementor\Core\DynamicTags\Dynamic_CSS.
	 * @param object $element  Element_Base.
	 */
	public function add_social_share_css( $post_css, $element ) {
		if ( $post_css instanceof \Elementor\Core\DynamicTags\Dynamic_CSS ) {
			return;
		}

		if ( 'jkit_social_share' !== $element->get_unique_name() ) {
			return;
		}

		$css         = '';
		$settings    = $element->get_settings();
		$breakpoints = jkit_get_responsive_breakpoints();

		$mobile_breakpoint = $breakpoints['mobile'];
		$tablet_breakpoint = $breakpoints['tablet'];

		$selector = '.elementor-element.elementor-element-' . $element->get_id() . ' .jeg-elementor-kit.jkit-social-share .social-share-list > li a';

		$align_desktop = $settings['sg_social_alignment_responsive'];
		$align_tablet  = $settings['sg_social_alignment_responsive_tablet'];
		$align_mobile  = $settings['sg_social_alignment_responsive_mobile'];

		if ( 'left' === $align_desktop ) {
			$css .= $selector . ' { margin-right: auto; }';
		} elseif ( 'center' === $align_desktop ) {
			$css .= $selector . ' { margin-left:auto; margin-right: auto; }';
		} else {
			$css .= $selector . ' { margin-left: auto; }';
		}

		if ( 'left' === $align_tablet ) {
			$css .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' { margin-left: unset; margin-right: auto; } }';
		} elseif ( 'center' === $align_tablet ) {
			$css .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' { margin-left:auto; margin-right: auto; } }';
		} else {
			$css .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' { margin-left: auto; margin-right: unset; } }';
		}

		if ( 'left' === $align_mobile ) {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' { margin-left: unset; margin-right: auto; } }';
		} elseif ( 'center' === $align_mobile ) {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' { margin-left:auto; margin-right: auto; } }';
		} else {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' { margin-left: auto; margin-right: unset; } }';
		}

		$post_css->get_stylesheet()->add_raw_css( $css );
	}

	/**
	 * Add Progress Bar Custom CSS Handler
	 *
	 * @param object $post_css \Elementor\Core\DynamicTags\Dynamic_CSS.
	 * @param object $element  Element_Base.
	 */
	public function add_progress_bar_css( $post_css, $element ) {
		if ( $post_css instanceof \Elementor\Core\DynamicTags\Dynamic_CSS ) {
			return;
		}

		if ( 'jkit_progress_bar' !== $element->get_unique_name() ) {
			return;
		}

		$settings = $element->get_settings();

		if ( 'stripe' !== $settings['sg_progress_style'] ) {
			return;
		}

		$css = '';

		$breakpoints       = jkit_get_responsive_breakpoints();
		$mobile_breakpoint = $breakpoints['mobile'];
		$tablet_breakpoint = $breakpoints['tablet'];

		$selector = '.elementor-element.elementor-element-' . $element->get_id() . ' .jeg-elementor-kit.jkit-progress-bar .progress-group.stripe .progress-skill-bar .skill-bar .skill-track';

		$color_desktop = $settings['st_track_stripe_color_responsive'];
		$color_tablet  = $settings['st_track_stripe_color_responsive_tablet'];
		$color_mobile  = $settings['st_track_stripe_color_responsive_mobile'];
		$bg_desktop    = $settings['st_track_stripe_background_color_responsive'];
		$bg_tablet     = $settings['st_track_stripe_background_color_responsive_tablet'];
		$bg_mobile     = $settings['st_track_stripe_background_color_responsive_mobile'];

		$color_default    = 'var(--jkit-txt-color)';
		$bg_color_default = 'var(--jkit-bg-color)';
		$color            = 'var(--jkit-txt-color)';
		$bg_color         = 'var(--jkit-bg-color)';

		if ( $color_desktop || $bg_desktop ) {
			$color    = $color_desktop ? $color_desktop : $color_default;
			$bg_color = $bg_desktop ? $bg_desktop : $bg_color_default;
			$css     .= $selector . ' { background: -o-repeating-linear-gradient(left, ' . $color . ', ' . $color . ' 4px, ' . $bg_color . ' 4px, ' . $bg_color . ' 8px); background: repeating-linear-gradient(to right, ' . $color . ', ' . $color . ' 4px, ' . $bg_color . ' 4px, ' . $bg_color . ' 8px); }';
		}

		if ( $color_tablet || $bg_tablet ) {
			$color    = $color_tablet ? $color_tablet : $color_default;
			$bg_color = $bg_tablet ? $bg_tablet : $bg_color_default;
			$css     .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' { background: -o-repeating-linear-gradient(left, ' . $color . ', ' . $color . ' 4px, ' . $bg_color . ' 4px, ' . $bg_color . ' 8px); background: repeating-linear-gradient(to right, ' . $color . ', ' . $color . ' 4px, ' . $bg_color . ' 4px, ' . $bg_color . ' 8px); } }';
		}

		if ( $color_mobile || $bg_mobile ) {
			$color    = $color_mobile ? $color_mobile : $color_default;
			$bg_color = $bg_mobile ? $bg_mobile : $bg_color_default;
			$css     .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' { background: -o-repeating-linear-gradient(left, ' . $color . ', ' . $color . ' 4px, ' . $bg_color . ' 4px, ' . $bg_color . ' 8px); background: repeating-linear-gradient(to right, ' . $color . ', ' . $color . ' 4px, ' . $bg_color . ' 4px, ' . $bg_color . ' 8px); } }';
		}

		$post_css->get_stylesheet()->add_raw_css( $css );
	}

	/**
	 * Add Dual Button Custom CSS Handler
	 *
	 * @param object $post_css \Elementor\Core\DynamicTags\Dynamic_CSS.
	 * @param object $element  Element_Base.
	 */
	public function add_dual_button_css( $post_css, $element ) {
		if ( $post_css instanceof \Elementor\Core\DynamicTags\Dynamic_CSS ) {
			return;
		}

		if ( 'jkit_dual_button' !== $element->get_unique_name() ) {
			return;
		}

		$css         = '';
		$settings    = $element->get_settings();
		$breakpoints = jkit_get_responsive_breakpoints();

		$mobile_breakpoint = $breakpoints['mobile'];
		$tablet_breakpoint = $breakpoints['tablet'];

		$selector = '.elementor-element.elementor-element-' . $element->get_id() . ' .jeg-elementor-kit.jkit-dual-button';

		$align_desktop = $settings['sg_dual_alignment_responsive'];
		$align_tablet  = $settings['sg_dual_alignment_responsive_tablet'];
		$align_mobile  = $settings['sg_dual_alignment_responsive_mobile'];

		if ( 'left' === $align_desktop ) {
			$css .= $selector . ' { -webkit-box-pack: start; -ms-flex-pack: start; justify-content: flex-start; }';
		} elseif ( 'center' === $align_desktop ) {
			$css .= $selector . ' { -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center; }';
		} else {
			$css .= $selector . ' { -webkit-box-pack: end; -ms-flex-pack: end; justify-content: flex-end; }';
		}

		if ( 'left' === $align_tablet ) {
			$css .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' { -webkit-box-pack: start; -ms-flex-pack: start; justify-content: flex-start; } }';
		} elseif ( 'center' === $align_tablet ) {
			$css .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' { -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center; } }';
		} else {
			$css .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' { -webkit-box-pack: end; -ms-flex-pack: end; justify-content: flex-end; } }';
		}

		if ( 'left' === $align_mobile ) {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' { -webkit-box-pack: start; -ms-flex-pack: start; justify-content: flex-start; } }';
		} elseif ( 'center' === $align_mobile ) {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' { -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center; } }';
		} else {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' { -webkit-box-pack: end; -ms-flex-pack: end; justify-content: flex-end; } }';
		}

		$post_css->get_stylesheet()->add_raw_css( $css );
	}

	/**
	 * Add Feature List Custom CSS Handler
	 *
	 * @param object $post_css \Elementor\Core\DynamicTags\Dynamic_CSS.
	 * @param object $element  Element_Base.
	 */
	public function add_feature_list_css( $post_css, $element ) {
		if ( $post_css instanceof \Elementor\Core\DynamicTags\Dynamic_CSS ) {
			return;
		}

		if ( 'jkit_feature_list' !== $element->get_unique_name() ) {
			return;
		}

		$css         = '';
		$settings    = $element->get_settings();
		$breakpoints = jkit_get_responsive_breakpoints();

		$mobile_breakpoint = $breakpoints['mobile'];
		$tablet_breakpoint = $breakpoints['tablet'];

		$selector = '.elementor-element.elementor-element-' . $element->get_id() . ' .jeg-elementor-kit.jkit-feature-list';

		$position_desktop = $settings['sg_setting_icon_position_responsive'];
		$position_tablet  = $settings['sg_setting_icon_position_responsive_tablet'];
		$position_mobile  = $settings['sg_setting_icon_position_responsive_mobile'];
		$connector_enable = $settings['sg_setting_connector_enable'];

		if ( 'left' === $position_desktop ) {
			$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { text-align: left; -webkit-box-orient: horizontal; -webkit-box-direction: normal; -ms-flex-direction: row; flex-direction: row; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
			$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-right: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
		} elseif ( 'right' === $position_desktop ) {
			$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { text-align: right; -webkit-box-orient: horizontal; -webkit-box-direction: reverse; -ms-flex-direction: row-reverse; flex-direction: row-reverse; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
			$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
		} else {
			$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-right: 0 !important;  margin-bottom: 0 !important; } }';
		}

		if ( 'left' === $position_tablet ) {
			$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { text-align: left; -webkit-box-orient: horizontal; -webkit-box-direction: normal; -ms-flex-direction: row; flex-direction: row; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
			$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-right: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
		} elseif ( 'right' === $position_tablet ) {
			$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { text-align: right; -webkit-box-orient: horizontal; -webkit-box-direction: reverse; -ms-flex-direction: row-reverse; flex-direction: row-reverse; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
			$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
		} else {
			$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-right: 0 !important;  margin-bottom: 0 !important; } }';
		}

		if ( 'left' === $position_mobile ) {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { text-align: left; -webkit-box-orient: horizontal; -webkit-box-direction: normal; -ms-flex-direction: row; flex-direction: row; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-right: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
		} elseif ( 'right' === $position_mobile ) {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { text-align: right; -webkit-box-orient: horizontal; -webkit-box-direction: reverse; -ms-flex-direction: row-reverse; flex-direction: row-reverse; display: -webkit-box; display: -ms-flexbox; display: flex; } }';
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-top: 0 !important;  margin-bottom: 0 !important; } }';
		} else {
			$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .feature-list-content-box { margin-left: 0 !important; margin-right: 0 !important;  margin-bottom: 0 !important; } }';
		}

		if ( $connector_enable ) {
			$icon_size_desktop = $settings['st_icon_circle_size_responsive'];
			$icon_size_tablet  = $settings['st_icon_circle_size_responsive_tablet'];
			$icon_size_mobile  = $settings['st_icon_circle_size_responsive_mobile'];
			$connector_type    = $settings['st_list_connector_type'];
			$icon_shape        = $settings['sg_setting_icon_shape'];
			$shape_view        = $settings['sg_setting_shape_view'];

			$offset_desktop = $icon_size_desktop['size'] !== '' ? intval( $icon_size_desktop['size'] ) : 70;
			$offset_tablet  = $icon_size_tablet['size'] !== '' ? intval( $icon_size_tablet['size'] ) : $offset_desktop;
			$offset_mobile  = $icon_size_mobile['size'] !== '' ? intval( $icon_size_mobile['size'] ) : $offset_tablet;

			if ( 'rhombus' === $icon_shape ) {
				$offset_desktop += 30;
				$offset_tablet  += 30;
				$offset_mobile  += 30;
			}

			if ( 'framed' === $shape_view ) {
				$border_width_desktop = $settings['st_icon_border_width_responsive'];
				$border_width_tablet  = $settings['st_icon_border_width_responsive_tablet'];
				$border_width_mobile  = $settings['st_icon_border_width_responsive_mobile'];

				$border_width_size_desktop = $border_width_desktop['size'] !== '' ? intval( $border_width_desktop['size'] ) : 0;
				$border_width_size_tablet  = $border_width_tablet['size'] !== '' ? intval( $border_width_tablet['size'] ) : $border_width_size_desktop;
				$border_width_size_mobile  = $border_width_mobile['size'] !== '' ? intval( $border_width_mobile['size'] ) : $border_width_size_tablet;

				$offset_desktop += 2 * $border_width_size_desktop;
				$offset_tablet  += 2 * $border_width_size_tablet;
				$offset_mobile  += 2 * $border_width_size_mobile;
			}

			if ( 'left' === $position_desktop ) {
				$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { left: 0; right: calc(100% - ' . $offset_desktop . $icon_size_desktop['unit'] . '); } }';
			} elseif ( 'right' === $position_desktop ) {
				$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { left: calc(100% - ' . $offset_desktop . $icon_size_desktop['unit'] . '); right: 0; } }';
			} else {
				$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { display: none; } }';
				$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { padding-left: 50px; } }';
				$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:before { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 0px; top: 0; z-index: 1; border-right: none !important; height: 100%; } }';
				$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:after { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 5px; top: 50%; width: 23px; z-index: 2; border-top: none !important; } }';
				$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:not(:last-child):before { height: calc(100% + 8px); } }';
			}

			if ( 'left' === $position_tablet ) {
				$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { left: 0; right: calc(100% - ' . $offset_tablet . $icon_size_tablet['unit'] . ');} }';
			} elseif ( 'right' === $position_tablet ) {
				$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { left: calc(100% - ' . $offset_tablet . $icon_size_tablet['unit'] . '); right: 0; } }';
			} else {
				$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { display: none; } }';
				$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { padding-left: 50px; } }';
				$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:before { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 0px; top: 0; z-index: 1; border-right: none !important; height: 100%; } }';
				$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:after { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 5px; top: 50%; width: 23px; z-index: 2; border-top: none !important; } }';
				$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:not(:last-child):before { height: calc(100% + 8px); } }';
			}

			if ( 'left' === $position_mobile ) {
				$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { left: 0; right: calc(100% - ' . $offset_mobile . $icon_size_mobile['unit'] . '); } }';
			} elseif ( 'right' === $position_mobile ) {
				$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { left: calc(100% - ' . $offset_mobile . $icon_size_mobile['unit'] . '); right: 0; } }';
			} else {
				$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item .connector { display: none; } }';
				$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item { padding-left: 30px; } }';
				$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:before { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 0px; top: 0; z-index: 1; border-right: none !important; height: 100%; } }';
				$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:after { content: ""; position: absolute; display: block; border-style: solid; border-color: var(--jkit-element-bg-color); border-width: 1px; left: 5px; top: 50%; width: 23px; z-index: 2; border-top: none !important; } }';
				$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items .feature-list-item:not(:last-child):before { height: calc(100% + 8px); } }';
			}

			if ( 'modern' === $connector_type ) {
				if ( 'right' === $position_desktop ) {
					$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item { padding-right: 50px; } }';
					$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:before { right: 0 } }';
					$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:after { right: 5px } }';
				} else {
					$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item { padding-left: 50px; } }';
					$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:before { left: 0; } }';
					$css .= '@media (min-width: ' . strval( $tablet_breakpoint + 1 ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:after { left: 5px; } }';
				}

				if ( 'right' === $position_tablet ) {
					$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item { padding-right: 50px; } }';
					$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:before { right: 0; } }';
					$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:after { right: 5px; } }';
				} else {
					$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item { padding-left: 50px; } }';
					$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:before { left: 0; } }';
					$css .= '@media (min-width: ' . strval( $mobile_breakpoint + 1 ) . 'px) and (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:after { left: 5px; } }';
				}

				if ( 'right' === $position_mobile ) {
					$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item { padding-right: 30px; } }';
					$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:before { right: 0; } }';
					$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:after { right: 5px; } }';

				} else {
					$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item { padding-left: 30px; } }';
					$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:before { left: 0; } }';
					$css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ' .feature-list-items.connector-type-modern .feature-list-item:before { after: 5px; } }';

				}
			}
		}

		$post_css->get_stylesheet()->add_raw_css( $css );
	}

	/**
	 * Register Additional Icons
	 *
	 * @param array $icons Registered icons.
	 */
	public function register_icons( $icons ) {
		$icons['jkiticon'] = array(
			'name'          => 'jkiticon',
			'label'         => esc_html__( 'JKit - Icons', 'jeg-elementor-kit' ),
			'url'           => JEG_ELEMENTOR_KIT_URL . '/assets/fonts/jkiticon/jkiticon.css',
			'enqueue'       => array(),
			'prefix'        => 'jki-',
			'displayPrefix' => '',
			'labelIcon'     => 'jki jki-jeg-kit-logo-solid',
			'ver'           => JEG_ELEMENTOR_KIT_VERSION,
			'fetchJson'     => JEG_ELEMENTOR_KIT_URL . '/assets/fonts/jkiticon/jkiticon.js',
			'native'        => true,
		);

		return $icons;
	}

	/**
	 * Remove form control script on edit.php page
	 */
	public function remove_form_control() {
		global $pagenow;

		if ( 'edit.php' === $pagenow ) {
			remove_action( 'admin_enqueue_scripts', array( \Jeg\Form\Form_Builder::get_instance(), 'form_control_script' ), 10 );
			wp_enqueue_script(
				'jeg-form-builder-script',
				JEG_URL . '/assets/js/form/form-builder.js',
				array(
					'jquery',
					'underscore',
					'wp-util',
					'customize-controls',
					'customize-base',
					'wp-color-picker',
					'jquery-ui-spinner',
				),
				jeg_get_version(),
				true
			);
		}
	}
}
