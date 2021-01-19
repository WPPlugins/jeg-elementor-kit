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
        add_action( 'wp_enqueue_scripts', [$this, 'load_frontend_scripts'], 98 );

        // Ajax Request
        // add_action( 'wp_head', [$this, 'ajax_url'], 1 );
        add_action( 'parse_request', [$this, 'ajax_parse_request'] );
        add_filter( 'query_vars', [$this, 'ajax_query_vars'] );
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

            wp_enqueue_script( 'tiny-slider', JEG_ELEMENTOR_KIT_URL . '/assets/js/tiny-slider/tiny-slider.js', null, JEG_ELEMENTOR_TNS_VERSION, true );
            wp_enqueue_script( 'isotope', JEG_ELEMENTOR_KIT_URL . '/assets/js/isotope/isotope.min.js', null, JEG_ELEMENTOR_ISOTOPE_VERSION, true );

            wp_enqueue_script( 'jkit-element-navmenu', JEG_ELEMENTOR_KIT_URL . '/assets/js/nav-menu.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-funfact', JEG_ELEMENTOR_KIT_URL . '/assets/js/fun-fact.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-progressbar', JEG_ELEMENTOR_KIT_URL . '/assets/js/progress-bar.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-clientlogo', JEG_ELEMENTOR_KIT_URL . '/assets/js/client-logo.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-testimonials', JEG_ELEMENTOR_KIT_URL . '/assets/js/testimonials.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-accordion', JEG_ELEMENTOR_KIT_URL . '/assets/js/accordion.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
            wp_enqueue_script( 'jkit-element-gallery', JEG_ELEMENTOR_KIT_URL . '/assets/js/gallery.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );

            wp_register_script( 'jkit-element-postblock', JEG_ELEMENTOR_KIT_URL . '/assets/js/post-block.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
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

        wp_register_script( 'tiny-slider', JEG_ELEMENTOR_KIT_URL . '/assets/js/tiny-slider/tiny-slider.js', null, JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'isotope', JEG_ELEMENTOR_KIT_URL . '/assets/js/isotope/isotope.min.js', null, '3.0.6', true );

        wp_register_script( 'jkit-element-navmenu', JEG_ELEMENTOR_KIT_URL . '/assets/js/nav-menu.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-funfact', JEG_ELEMENTOR_KIT_URL . '/assets/js/fun-fact.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-progressbar', JEG_ELEMENTOR_KIT_URL . '/assets/js/progress-bar.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-clientlogo', JEG_ELEMENTOR_KIT_URL . '/assets/js/client-logo.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-testimonials', JEG_ELEMENTOR_KIT_URL . '/assets/js/testimonials.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-accordion', JEG_ELEMENTOR_KIT_URL . '/assets/js/accordion.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_register_script( 'jkit-element-gallery', JEG_ELEMENTOR_KIT_URL . '/assets/js/gallery.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );

        wp_register_script( 'jkit-element-postblock', JEG_ELEMENTOR_KIT_URL . '/assets/js/post-block.js', ['elementor-frontend'], JEG_ELEMENTOR_KIT_VERSION, true );
        wp_localize_script( 'jkit-element-postblock', 'jkit_element_postblock_option', $this->localize_script() );
        
        wp_add_inline_script( 'jkit-element-postblock', $this->ajax_url() );
        wp_enqueue_script( 'jkit-element-postblock' );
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
            'Fun_Fact',
            'Progress_Bar',
            'Client_Logo',
            'Testimonials',
            'Accordion',
            'Gallery',
            'Contact_Form_7',
            'Post_Block',
        ];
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
}
