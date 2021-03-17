<?php
/**
 * Jeg Elementor Kit Class
 *
 * @package jeg-elementor-kit
 *
 * @author JegStudio
 *
 * @since 1.0.0
 */

namespace Jeg\Elementor_Kit;

use Jeg\Elementor_Kit\Ajax\Ajax;
use Jeg\Elementor_Kit\Dashboard\Dashboard;
use Jeg\Elementor_Kit\Assets\Asset;
use Jeg\Elementor_Kit\Elements\Element;

/**
 * Class Init
 *
 * @package Jeg\Elementor_Kit
 */
class Init {
    /**
     * @var Init
     */
    private static $instance;

    /**
     * Init constructor.
     */
    private function __construct() {
        $this->setup_init();
        $this->setup_hook();
    }

    /**
     * Setup Classes
     */
    private function setup_init() {
        Element::instance();
        Asset::instance();
        Ajax::instance();
        Dashboard::instance();
    }

    /**
     * Setup Hooks
     */
    private function setup_hook() {
        add_action( 'wp_enqueue_scripts', [$this, 'load_frontend_assets'] );
        add_filter( 'body_class', [$this, 'load_body_class'] );
    }

    /**
     * @return Init
     */
    public static function instance() {
        if ( null === static::$instance ) {
            static::$instance = new static();
        }

        return static::$instance;
    }

    /**
     * Load frontend assets
     */
    public function load_frontend_assets() {
        wp_enqueue_style( 'jkit-element-main', JEG_ELEMENTOR_KIT_URL . '/assets/css/main.css', [], JEG_ELEMENTOR_KIT_VERSION );
    }

    /**
     * Add body class
     */
    public function load_body_class( $classes ) {
        $classes[] = 'jkit-color-scheme';
        return $classes;
    }
}
