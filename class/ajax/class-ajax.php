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

namespace Jeg\Elementor_Kit\Ajax;

use Jeg\Element\Element as Jeg_Element;
use Jeg\Element\Elements\Elements_View_Abstract;

/**
 * Class Ajax
 *
 * @package Jeg\Elementor_Kit
 */
class Ajax {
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

            if ( 'save_user_data' === $action && isset( $_POST['form_data'] ) ) {
                $this->save_user_data( $_POST['form_data'] );
                wp_send_json( [
                    'message' => esc_html__( 'Success Save Data', 'jeg-elementor-kit' ),
                ], 200 );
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
     * Save User Data
     *
     * @return bool
     */
    public function save_user_data( $data ) {
        $save = [
            'mailchimp' => [
                'api_key' => isset( $data['mailchimp_api'] ) ? $data['mailchimp_api'] : '',
            ],
        ];

        update_option( 'jkit_user_data', $save );
    }
}
