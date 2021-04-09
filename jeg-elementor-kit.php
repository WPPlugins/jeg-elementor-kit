<?php
/**
 * Plugin Name: Jeg Elementor Kit
 * Plugin URI: http://jegtheme.com/
 * Description: Additional highly customizable widgets for Elementor page builder
 * Version: 1.5.0
 * Author: JegStudio
 * Author URI: http://jegtheme.com
 * License: GPLv3
 * Text Domain: jeg-elementor-kit
 */

defined( 'JEG_ELEMENTOR_KIT' ) || define( 'JEG_ELEMENTOR_KIT', 'jeg-elementor-kit' );
defined( 'JEG_ELEMENTOR_KIT_NAME' ) || define( 'JEG_ELEMENTOR_KIT_NAME', 'Jeg Elementor Kit' );
defined( 'JEG_ELEMENTOR_KIT_VERSION' ) || define( 'JEG_ELEMENTOR_KIT_VERSION', '1.5.0' );
defined( 'JEG_ELEMENTOR_KIT_URL' ) || define( 'JEG_ELEMENTOR_KIT_URL', plugins_url( JEG_ELEMENTOR_KIT ) );
defined( 'JEG_ELEMENTOR_KIT_FILE' ) || define( 'JEG_ELEMENTOR_KIT_FILE', __FILE__ );
defined( 'JEG_ELEMENTOR_KIT_DIR' ) || define( 'JEG_ELEMENTOR_KIT_DIR', plugin_dir_path( __FILE__ ) );
defined( 'JEG_ELEMENTOR_KIT_ID' ) || define( 'JEG_ELEMENTOR_KIT_ID', 0 );

defined( 'JEG_THEME_URL' ) || define( 'JEG_THEME_URL', JEG_ELEMENTOR_KIT_URL );
defined( 'JEG_ELEMENT_THEME_URL' ) || define( 'JEG_ELEMENT_THEME_URL', JEG_ELEMENTOR_KIT_URL . '/lib/jeg-element' );

// JS Library Version
defined( 'JEG_ELEMENTOR_KIT_TNS_VERSION' ) || define( 'JEG_ELEMENTOR_KIT_TNS_VERSION', '2.9.3' );
defined( 'JEG_ELEMENTOR_KIT_ISOTOPE_VERSION' ) || define( 'JEG_ELEMENTOR_KIT_ISOTOPE_VERSION', '3.0.6' );
defined( 'JEG_ELEMENTOR_KIT_MAGNIFIC_POPUP_VERSION' ) || define( 'JEG_ELEMENTOR_KIT_MAGNIFIC_POPUP_VERSION', '1.1.0' );
defined( 'JEG_ELEMENTOR_KIT_CHARTJS_VERSION' ) || define( 'JEG_ELEMENTOR_KIT_CHARTJS_VERSION', '2.9.4' );
defined( 'JEG_ELEMENTOR_KIT_NOTIFLIX_VERSION' ) || define( 'JEG_ELEMENTOR_KIT_NOTIFLIX_VERSION', '2.7.0' );

if ( ! defined( 'JEG_VERSION' ) ) {
	require_once JEG_ELEMENTOR_KIT_DIR . 'lib/jeg-framework/bootstrap.php';
}

if ( ! defined( 'JEG_ELEMENT_VERSION' ) ) {
	require_once JEG_ELEMENTOR_KIT_DIR . 'lib/jeg-element/bootstrap.php';
}

require_once JEG_ELEMENTOR_KIT_DIR . 'autoload.php';
require_once JEG_ELEMENTOR_KIT_DIR . 'helper.php';

/**
 * Initialize Plugin
 */
Jeg\Elementor_Kit\Init::instance();
