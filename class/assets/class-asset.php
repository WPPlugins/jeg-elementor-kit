<?php
/**
 * Jeg Elementor Kit Class
 *
 * @package jeg-elementor-kit
 *
 * @author JegStudio
 *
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
        add_action( 'elementor/editor/after_enqueue_styles', [$this, 'load_backend_assets'] );
        add_action( 'elementor/editor/after_enqueue_scripts', [$this, 'load_scripts'] );
        add_action( 'elementor/frontend/after_enqueue_scripts', [$this, 'load_scripts'] );
        add_action( 'elementor/element/parse_css', [$this, 'add_post_css'], 10, 2 );
        add_action( 'wp_enqueue_scripts', [$this, 'load_frontend_scripts'], 98 );

        // Add portfolio gallery custom css handler
        add_action( 'elementor/element/parse_css', [$this, 'add_portfolio_gallery_css'], 10, 2 );

        // Register Additional Icons
        add_filter( 'elementor/icons_manager/additional_tabs', [$this, 'register_icons'] );
    }

    /**
     * @return Asset
     */
    public static function instance() {
        if ( null === static::$instance ) {
            static::$instance = new static();
        }

        return static::$instance;
    }

    /**
     * Load backend assets
     */
    public function load_backend_assets() {
        wp_enqueue_style( 'jkit-elements-main', JEG_ELEMENTOR_KIT_URL . '/assets/css/main.css', [], JEG_ELEMENTOR_KIT_VERSION );
        wp_enqueue_style( 'jkit-elements-admin', JEG_ELEMENTOR_KIT_URL . '/assets/css/admin/editor.css', [], JEG_ELEMENTOR_KIT_VERSION );
    }

    /**
     * Load Scripts
     */
    public function load_scripts() {
        $is_preview_mode = \Elementor\Plugin::$instance->preview->is_preview_mode();

        if ( $is_preview_mode ) {
            wp_enqueue_style( 'tiny-slider', JEG_ELEMENTOR_KIT_URL . '/assets/js/tiny-slider/tiny-slider.css', null );
            wp_enqueue_style( 'magnific-popup', JEG_ELEMENTOR_KIT_URL . '/assets/js/magnific-popup/magnific-popup.css', null );

            wp_enqueue_script( 'imagesloaded' );
            wp_enqueue_script( 'tiny-slider', JEG_ELEMENTOR_KIT_URL . '/assets/js/tiny-slider/tiny-slider.js', null, JEG_ELEMENTOR_KIT_TNS_VERSION, true );
            wp_enqueue_script( 'isotope', JEG_ELEMENTOR_KIT_URL . '/assets/js/isotope/isotope.min.js', null, JEG_ELEMENTOR_KIT_ISOTOPE_VERSION, true );
            wp_enqueue_script( 'magnific-popup', JEG_ELEMENTOR_KIT_URL . '/assets/js/magnific-popup/jquery.magnific-popup.min.js', null, JEG_ELEMENTOR_KIT_MAGNIFIC_POPUP_VERSION, true );
            wp_enqueue_script( 'chartjs', JEG_ELEMENTOR_KIT_URL . '/assets/js/chartjs/chart.min.js', null, JEG_ELEMENTOR_KIT_CHARTJS_VERSION, true );

            wp_enqueue_script( 'jkit-editor-support', JEG_ELEMENTOR_KIT_URL . '/assets/js/elementor/editor-support.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );

            wp_register_script( 'jkit-elements', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/elements.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_localize_script( 'jkit-elements', 'jkit_element_pagination_option', $this->localize_script() );

            wp_add_inline_script( 'jkit-elements', $this->ajax_url() );
            wp_enqueue_script( 'jkit-elements' );
        }
    }

    /**
     * Load Scripts
     */
    public function load_frontend_scripts() {
        wp_register_style( 'tiny-slider', JEG_ELEMENTOR_KIT_URL . '/assets/js/tiny-slider/tiny-slider.css', null );
        wp_register_style( 'magnific-popup', JEG_ELEMENTOR_KIT_URL . '/assets/js/magnific-popup/magnific-popup.css', null );

        wp_register_script( 'tiny-slider', JEG_ELEMENTOR_KIT_URL . '/assets/js/tiny-slider/tiny-slider.js', null, JEG_ELEMENTOR_KIT_TNS_VERSION, true );
        wp_register_script( 'isotope', JEG_ELEMENTOR_KIT_URL . '/assets/js/isotope/isotope.min.js', null, JEG_ELEMENTOR_KIT_ISOTOPE_VERSION, true );
        wp_register_script( 'magnific-popup', JEG_ELEMENTOR_KIT_URL . '/assets/js/magnific-popup/jquery.magnific-popup.min.js', null, JEG_ELEMENTOR_KIT_MAGNIFIC_POPUP_VERSION, true );
        wp_register_script( 'chartjs', JEG_ELEMENTOR_KIT_URL . '/assets/js/chartjs/chart.min.js', null, JEG_ELEMENTOR_KIT_CHARTJS_VERSION, true );

        wp_register_script( 'jkit-element-navmenu', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/nav-menu.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-funfact', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/fun-fact.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-progressbar', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/progress-bar.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-clientlogo', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/client-logo.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-testimonials', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/testimonials.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-accordion', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/accordion.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-gallery', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/gallery.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-team', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/team.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-piechart', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/pie-chart.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-portfoliogallery', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/portfolio-gallery.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-animatedtext', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/animated-text.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-countdown', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/countdown.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-videobutton', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/video-button.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-mailchimp', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/mailchimp.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );

        wp_register_script( 'jkit-element-pagination', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/post-pagination.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_localize_script( 'jkit-element-pagination', 'jkit_element_pagination_option', $this->localize_script() );

        wp_add_inline_script( 'jkit-element-pagination', $this->ajax_url() );
    }

    /**
     * Add ajax URL
     */
    public function ajax_url() {
        if ( ! is_admin() ) {
            $ajax_url = add_query_arg( [$this->endpoint => 'jkit_elements'], esc_url( home_url( '/' ) ) );

            return 'var jkit_ajax_url = "' . esc_url( $ajax_url ) . '";';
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
     * @param $post_css Post
     * @param $element  Element_Base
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
     * @param $post_css Post
     * @param $element  Element_Base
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
        $breakpoints = Responsive::get_editable_breakpoints();
        $selector    = '.elementor-element.elementor-element-' . $element->get_id() . ' .jeg-elementor-kit.jkit-portfolio-gallery .row-item';

        $column_desktop = $settings['sg_setting_column_responsive'];
        $column_tablet  = $settings['sg_setting_column_responsive_tablet'];
        $column_mobile  = $settings['sg_setting_column_responsive_mobile'];

        $tablet_breakpoint = isset( $breakpoints['lg'] ) ? strval( $breakpoints['lg'] - 1 ) : 1024;
        $mobile_breakpoint = isset( $breakpoints['md'] ) ? strval( $breakpoints['md'] - 1 ) : 767;

        $css .= $selector . ':nth-child(' . strval( $column_desktop['size'] ) . 'n) { border-right-width:0; }';
        $css .= '@media (max-width: ' . strval( $tablet_breakpoint ) . 'px) {' . $selector . ':nth-child(' . strval( $column_tablet['size'] ) . 'n) { border-right-width:0; } }';
        $css .= '@media (max-width: ' . strval( $mobile_breakpoint ) . 'px) {' . $selector . ':nth-child(' . strval( $column_mobile['size'] ) . 'n) { border-right-width:0; } }';

        $post_css->get_stylesheet()->add_raw_css( $css );
    }

    /**
     * Register Additional Icons
     */
    public function register_icons( $icons ) {
        $icons['jkiticon'] = [
            'name'          => 'jkiticon',
            'label'         => esc_html__( 'JKit - Icons', 'jeg-elementor-kit' ),
            'url'           => JEG_ELEMENTOR_KIT_URL . '/assets/fonts/jkiticon/jkiticon.css',
            'enqueue'       => [],
            'prefix'        => 'jki-',
            'displayPrefix' => '',
            'labelIcon'     => 'jki jki-jeg-kit-logo-solid',
            'ver'           => JEG_ELEMENTOR_KIT_VERSION,
            'fetchJson'     => JEG_ELEMENTOR_KIT_URL . '/assets/fonts/jkiticon/jkiticon.js',
            'native'        => true,
        ];

        return $icons;
    }
}
