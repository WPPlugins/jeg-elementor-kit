<?php
/**
 * Jeg Elementor Kit Class
 *
 * @package jeg-elementor-kit
 *
 * @author JegStudio
 *
 * @since 1.3.0
 */

namespace Jeg\Elementor_Kit\Dashboard;

/**
 * Class Dashboard
 *
 * @package Jeg\Elementor_Kit
 */
class Dashboard {
    /**
     * Slug for accessing JKit Dashboard
     *
     * @var string
     */
    public static $slug = 'jkit-dashboard';

	/**
     * Ajax endpoint
     *
     * @var string
     */
    private $endpoint = 'jkit-ajax-request';


    /**
	 *
	 */
	private $template_slug = 'templates/dashboard/dashboard';

    /**
     * @var Element
     */
    private static $instance;

    /**
     * Module constructor.
     */
    public function __construct() {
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
        add_action( 'admin_init', [$this, 'init_dashboard'] );

        add_action( 'admin_menu', [$this, 'parent_menu'] );
        add_action( 'admin_menu', [$this, 'child_menu'] );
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
     * Initialize Dashboard
     */
    public function init_dashboard() {
        if ( isset( $_REQUEST['page'] ) && in_array( $_REQUEST['page'], [self::$slug, 'jkit-user-data'], true ) ) {
            add_action( 'admin_enqueue_scripts', [$this, 'load_asset'] );
        }
    }

	public function load_asset() {
		wp_enqueue_style( 'jkit-dashboard', JEG_ELEMENTOR_KIT_URL . '/assets/css/admin/dashboard.css', null, JEG_ELEMENTOR_KIT_VERSION );

		wp_register_script( 'jkit-dashboard', JEG_ELEMENTOR_KIT_URL . '/assets/js/dashboard/dashboard.js', [ 'underscore', 'jquery', 'jquery-ui-draggable', 'jquery-ui-sortable' ], JEG_ELEMENTOR_KIT_VERSION, true );
		wp_add_inline_script( 'jkit-dashboard', $this->ajax_url() );
		wp_localize_script( 'jkit-dashboard', 'jkit_dashboard_localize', $this->localize_array() );
		wp_enqueue_script( 'jkit-dashboard' );

		wp_enqueue_style( 'notiflix', JEG_ELEMENTOR_KIT_URL . '/assets/js/notiflix/notiflix.min.css', null, JEG_ELEMENTOR_KIT_NOTIFLIX_VERSION );
		wp_enqueue_script( 'notiflix', JEG_ELEMENTOR_KIT_URL . '/assets/js/notiflix/notiflix.min.js', [], JEG_ELEMENTOR_KIT_NOTIFLIX_VERSION, true );
	}

    /**
	 * Admin Menu
	 *
	 * @return array
	 */
	public function get_admin_menu() {
		// $menu[] = [
		// 	'title'        => esc_html__( 'Dashboard', 'jeg-elementor-kit' ),
		// 	'menu'         => esc_html__( 'Dashboard', 'jeg-elementor-kit' ),
		// 	'slug'         => self::$slug,
		// 	'action'       => [ &$this, 'dashboard_content' ],
		// 	'priority'     => 51,
		// 	'show_on_menu' => true,
		// ];

		$menu[] = [
			'title'        => esc_html__( 'User Data', 'jeg-elementor-kit' ),
			'menu'         => esc_html__( 'User Data', 'jeg-elementor-kit' ),
			'slug'         => self::$slug,
			'action'       => [ &$this, 'user_data' ],
			'priority'     => 57,
			'show_on_menu' => true,
		];

		return apply_filters( 'jkit_admin_menu', $menu );
	}

	/**
	 * parent_menu
	 *
	 * @return void
	 */
	public function parent_menu() {
		$args = [
			'page_title' => esc_html__( 'Jeg Elementor Kit', 'jeg-elementor-kit' ),
			'menu_title' => esc_html__( 'Jeg Elementor Kit', 'jeg-elementor-kit' ),
			'capability' => 'edit_theme_options',
			'menu_slug'  => self::$slug,
			'function'   => null,
			'icon_url'   => JEG_ELEMENTOR_KIT_URL . '/assets/img/admin/icon.svg',
			'position'   => 76,
		];

		$args = apply_filters( 'jkit_parent_menu', $args );

		add_menu_page( $args['page_title'], $args['menu_title'], $args['capability'], $args['menu_slug'], $args['function'], $args['icon_url'], $args['position'] );
	}

	/**
	 * Child Menu
	 */
	public function child_menu() {
		$self  = $this;
		$menus = $this->get_admin_menu();

		foreach ( $menus as $menu ) {
			if ( $menu['show_on_menu'] ) {
				if ( $menu['action'] ) {
					add_submenu_page(
						self::$slug,
						$menu['title'],
						$menu['menu'],
						'edit_theme_options',
						$menu['slug'],
						function () use ( $self, $menu ) {
							$self->render_header();
							call_user_func( $menu['action'] );
						}
					);
				} else {
					add_submenu_page(
						self::$slug,
						$menu['title'],
						$menu['menu'],
						'edit_theme_options',
						$menu['slug']
					);
				}
			}
		}
	}

    /**
	 * Header Dashboard
	 */
	public function render_header() {
		jkit_get_template_part( $this->template_slug, 'header' );
	}

	/**
	 * Dashboard
	 */
	public function dashboard_content() {
		jkit_get_template_part( $this->template_slug, 'content' );
	}

    /**
	 * User Data
	 */
	public function user_data() {
		jkit_get_template_part( $this->template_slug, 'user-data' );
	}

	/**
     * Add ajax URL
     */
    public function ajax_url() {
        if ( is_admin() ) {
            $ajax_url = add_query_arg( [$this->endpoint => 'jkit_user_data'], esc_url( home_url( '/' ) ) );

            return 'var jkit_ajax_url = "' . esc_url( $ajax_url ) . '";';
        }

        return null;
    }

	/**
	 * Localize Script
	 */
	public function localize_array() {
		return [
			'something_wrong' => esc_html__( 'Something went wrong', 'jeg-elementor-kit' ),
			'save_failed' => esc_html__( 'Save Failed', 'jeg-elementor-kit' ),
		];
	}
}
