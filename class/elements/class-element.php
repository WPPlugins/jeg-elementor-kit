<?php
/**
 * Jeg Element Class
 *
 * @package jeg-element
 *
 * @author JegStudio
 *
 * @since 1.0.0
 */

namespace Jeg\Elementor_Kit\Elements;

use Elementor\Controls_Manager;
use Jeg\Element\Element as Jeg_Element;
use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Eleme
 *
 * @package Jeg\Elements
 */
class Element {
    /**
     * Frontend ajax endpoint
     *
     * @var string
     */
    private $endpoint = 'ajax-request';

    /**
     * Block ajax prefix
     *
     * @var string
     */
    public static $element_ajax_prefix = 'jkit_element_ajax_';

    /**
     * Element Manager
     *
     * @var Elements_Manager
     */
    public $manager;

    /**
     * @var Element
     */
    private static $instance;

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
        $this->manager = Jeg_Element::instance()->manager;
    }

    /**
     * Setup Hooks
     */
    private function setup_hook() {
        add_filter( 'jeg_register_elements', [$this, 'register_element'] );
        add_action( 'elementor/editor/after_enqueue_styles', [$this, 'load_backend_assets'] );
        add_action( 'elementor/editor/after_enqueue_scripts', [$this, 'load_scripts'] );
        add_action( 'elementor/frontend/after_enqueue_scripts', [$this, 'load_scripts'] );
        add_action( 'elementor/element/parse_css', [$this, 'add_post_css'], 10, 2 );
        add_action( 'wp_enqueue_scripts', [$this, 'load_frontend_scripts'], 98 );
        add_action( 'elementor/element/common/_section_style/after_section_end', [$this, 'add_options'], 10 );

        // Ajax Request
        add_action( 'parse_request', [$this, 'ajax_parse_request'] );
        add_filter( 'query_vars', [$this, 'ajax_query_vars'] );

        // Register Additional Icons
        add_filter( 'elementor/icons_manager/additional_tabs', [$this, 'register_icons'] );
    }

    /**
     * @return Elements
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

            wp_enqueue_script( 'jkit-element-navmenu', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/nav-menu.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-funfact', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/fun-fact.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-progressbar', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/progress-bar.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-clientlogo', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/client-logo.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-testimonials', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/testimonials.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-accordion', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/accordion.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-gallery', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/gallery.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-team', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/team.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-piechart', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/pie-chart.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-portfoliogallery', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/portfolio-gallery.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-animatedtext', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/animated-text.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );

            wp_register_script( 'jkit-element-postblock', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/post-block.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_localize_script( 'jkit-element-postblock', 'jkit_element_postblock_option', $this->localize_script() );

            wp_add_inline_script( 'jkit-element-postblock', $this->ajax_url() );
            wp_enqueue_script( 'jkit-element-postblock' );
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

        wp_register_script( 'jkit-element-postblock', JEG_ELEMENTOR_KIT_URL . '/assets/js/elements/post-block.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_localize_script( 'jkit-element-postblock', 'jkit_element_postblock_option', $this->localize_script() );

        wp_add_inline_script( 'jkit-element-postblock', $this->ajax_url() );
    }

    /**
     * Register all elements
     *
     * @return array
     */
    public function register_element( $elements ) {
        foreach ( $this->list_elements() as $item ) {
            $item_key            = 'jkit_' . strtolower( $item );
            $namespace           = '\Jeg\Elementor_Kit\Elements';
            $elements[$item_key] = [
                'option'    => $namespace . '\Options\\' . $item . '_Option',
                'view'      => $namespace . '\Views\\' . $item . '_View',
                'elementor' => $namespace . '\Elementor\\' . $item . '_Elementor',
            ];
        }

        return $elements;
    }

    /**
     * List of elements
     *
     * @return array
     */
    public function list_elements() {
        return [
            'Nav_Menu',
            'Icon_Box',
            'Image_Box',
            'Fun_Fact',
            'Progress_Bar',
            'Client_Logo',
            'Testimonials',
            'Accordion',
            'Gallery',
            'Contact_Form_7',
            'Post_Block',
            'Team',
            'Pie_Chart',
            'Portfolio_Gallery',
            'Animated_Text',
        ];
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
     * Add ajax URL
     */
    public function ajax_url() {
        if ( ! is_admin() ) {
            $ajax_url = add_query_arg( [$this->endpoint => 'jkit_elements'], esc_url( home_url( '/' ) ) );

            return '<script type="text/javascript"> var jkit_ajax_url = "' . esc_url( $ajax_url ) . '";</script>';
        }

        return null;
    }

    /**
     * Parse ajax request handler
     *
     * @param $wp
     */
    public function ajax_parse_request( $wp ) {
        if ( array_key_exists( $this->endpoint, $wp->query_vars ) ) {
            add_filter( 'wp_doing_ajax', [$this, 'is_doing_ajax'] );

            $action         = $wp->query_vars['action'];
            $element_prefix = self::$element_ajax_prefix;

            if ( 0 === strpos( $action, $element_prefix ) ) {
                $element_name = str_replace( $element_prefix, '', $action );
                $this->element_ajax( $element_name );
            }

            do_action( 'jkit_elements_ajax_' . $action );
            exit;
        }
    }

    /**
     * Handle block ajax request
     *
     * @param  $block_ajax
     * @return null
     */
    public function element_ajax( $element_ajax ) {
        $this->element_name_ajax = $element_ajax;
        add_filter( 'jeg_register_elements', [$this, 'register_ajax_element'] );
        $instance = $this->manager->get_element_view( $element_ajax );

        if ( $instance instanceof Elements_View_Abstract ) {
            $instance->ajax_request();
        } else {
            return null;
        }
    }

    /**
     * Register module element for ajax
     *
     * @param  $elements
     * @return mixed
     */
    public function register_ajax_element( $elements ) {
        $name      = str_replace( 'jkit_', '', $this->element_name_ajax );
        $namespace = '\Jeg\Elementor_Kit\Elements';

        $elements[$this->element_name_ajax] = [
            'option' => $namespace . '\Options\\' . ucwords( $name ) . '_Option',
            'view'   => $namespace . '\Views\\' . ucwords( $name ) . '_View',
        ];

        return $elements;
    }

    /**
     * Register ajax query vars
     *
     * @param  $vars
     * @return array
     */
    public function ajax_query_vars( $vars ) {
        $vars[] = $this->endpoint;
        $vars[] = 'action';

        return $vars;
    }

    /**
     * Doing ajax flag
     *
     * @return bool
     */
    public function is_doing_ajax() {
        return true;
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
            'labelIcon'     => 'jki jki-icons-solid',
            'ver'           => JEG_ELEMENTOR_KIT_REMIXICON_VERSION,
            'fetchJson'     => JEG_ELEMENTOR_KIT_URL . '/assets/fonts/jkiticon/jkiticon.js',
            'native'        => true,
        ];

        return $icons;
    }

    /**
     * Add custom option to elementor widgets
     */
    public function add_options( $element ) {
        $element->start_controls_section(
            'jkit_transform_section', [
                'label' => __( '<i class="jkit-option-transform"></i> Transform', 'jeg-elementor-kit' ),
                'tab'   => Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_responsive_control(
            'jkit_transform_rotate', [
                'label'      => esc_html__( 'Rotate', 'jeg-elementor-kit' ),
                'type'       => Controls_Manager::SLIDER,
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 360,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}}' => '-moz-transform: rotate({{SIZE}}deg); -webkit-transform: rotate({{SIZE}}deg); -o-transform: rotate({{SIZE}}deg); -ms-transform: rotate({{SIZE}}deg); transform: rotate({{SIZE}}deg);',
                ],
            ]
        );

        $element->end_controls_section();
    }
}
