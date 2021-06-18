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
	 * Template slug
	 *
	 * @var string
	 */
	private $template_slug = 'templates/dashboard/dashboard';

	/**
	 * Class instance
	 *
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
		add_action( 'admin_init', array( $this, 'init_dashboard' ) );

		add_action( 'admin_menu', array( $this, 'parent_menu' ) );
		add_action( 'admin_menu', array( $this, 'child_menu' ) );
	}

	/**
	 * Get class instance
	 *
	 * @return Dashboard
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
		if ( is_admin() ) {
			add_action( 'admin_enqueue_scripts', array( $this, 'load_style' ) );
		}

		if ( isset( $_REQUEST['page'] ) && in_array( $_REQUEST['page'], array( self::$slug, 'jkit-user-data', 'jkit-elements' ), true ) ) {
			add_action( 'admin_enqueue_scripts', array( $this, 'load_asset' ) );
		}
	}

	/**
	 * Load style
	 */
	public function load_style() {
		wp_enqueue_style( 'jkit-dashboard', JEG_ELEMENTOR_KIT_URL . '/assets/css/admin/dashboard.css', null, JEG_ELEMENTOR_KIT_VERSION );
	}

	/**
	 * Load scripts
	 */
	public function load_asset() {
		wp_register_script( 'jkit-dashboard', JEG_ELEMENTOR_KIT_URL . '/assets/js/dashboard/dashboard.js', array( 'underscore', 'jquery', 'jquery-ui-draggable', 'jquery-ui-sortable' ), JEG_ELEMENTOR_KIT_VERSION, true );
		wp_add_inline_script( 'jkit-dashboard', $this->ajax_url() );
		wp_localize_script( 'jkit-dashboard', 'jkit_dashboard_localize', $this->localize_array() );
		wp_enqueue_script( 'jkit-dashboard' );

		wp_enqueue_style( 'notiflix', JEG_ELEMENTOR_KIT_URL . '/assets/js/notiflix/notiflix.min.css', null, '2.7.0' );
		wp_enqueue_script( 'notiflix', JEG_ELEMENTOR_KIT_URL . '/assets/js/notiflix/notiflix.min.js', array(), '2.7.0', true );
	}

	/**
	 * Admin Menu
	 *
	 * @return array
	 */
	public function get_admin_menu() {
		$menu[] = array(
			'title'        => esc_html__( 'User Data', 'jeg-elementor-kit' ),
			'menu'         => esc_html__( 'User Data', 'jeg-elementor-kit' ),
			'slug'         => self::$slug,
			'action'       => array( &$this, 'user_data' ),
			'priority'     => 57,
			'show_on_menu' => true,
		);

		$menu[] = array(
			'title'        => esc_html__( 'Elements', 'jeg-elementor-kit' ),
			'menu'         => esc_html__( 'Elements', 'jeg-elementor-kit' ),
			'slug'         => 'jkit-elements',
			'action'       => array( &$this, 'elements' ),
			'priority'     => 58,
			'show_on_menu' => true,
		);

		return apply_filters( 'jkit_admin_menu', $menu );
	}

	/**
	 * Parent Menu
	 *
	 * @return void
	 */
	public function parent_menu() {
		$args = array(
			'page_title' => esc_html__( 'Jeg Elementor Kit', 'jeg-elementor-kit' ),
			'menu_title' => esc_html__( 'Jeg Elementor Kit', 'jeg-elementor-kit' ),
			'capability' => 'edit_theme_options',
			'menu_slug'  => self::$slug,
			'function'   => null,
			'icon_url'   => JEG_ELEMENTOR_KIT_URL . '/assets/img/admin/icon.svg',
			'position'   => 76,
		);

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
	 * Elements
	 */
	public function elements() {
		jkit_get_template_part( $this->template_slug, 'elements' );
	}

	/**
	 * Add ajax URL
	 */
	public function ajax_url() {
		if ( is_admin() ) {
			$ajax_url = add_query_arg( array( $this->endpoint => 'jkit_user_data' ), esc_url( home_url( '/' ) ) );

			return 'var jkit_ajax_url = "' . esc_url( $ajax_url ) . '", jkit_nonce = "' . jkit_create_global_nonce() . '";';
		}

		return null;
	}

	/**
	 * Localize Script
	 */
	public function localize_array() {
		return array(
			'something_wrong' => esc_html__( 'Something went wrong', 'jeg-elementor-kit' ),
			'save_failed'     => esc_html__( 'Save Failed', 'jeg-elementor-kit' ),
		);
	}
}
