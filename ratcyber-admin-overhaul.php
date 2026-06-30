<?php
/**
 * Plugin Name:       RatCyber Admin Overhaul
 * Plugin URI:        https://ratcyber.local
 * Description:       Cyberpunk admin theme overhaul with cyberdeck and Linux terminal aesthetics.
 * Version:           1.0.0
 * Author:            RatCyber
 * Author URI:        https://ratcyber.local
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ratcyber-admin-overhaul
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Tested up to:      6.8
 */

namespace RatCyber\Admin\Overhaul;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once plugin_dir_path( __FILE__ ) . 'includes/class-activator.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-deactivator.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-security.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/traits/trait-singleton.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-settings.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-css-loader.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-js-loader.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-customizer.php';

register_activation_hook( __FILE__, [ Activator::class, 'activate' ] );
register_deactivation_hook( __FILE__, [ Deactivator::class, 'deactivate' ] );

add_action( 'plugins_loaded', function () {
	load_plugin_textdomain( 'ratcyber-admin-overhaul', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	Css_Loader::get_instance();
	Js_Loader::get_instance();
	Customizer::register();
	Settings::get_instance();

	do_action( 'ratcyber_admin_overhaul_loaded' );
} );

if ( ! function_exists( 'ratcyber_admin_overhaul' ) ) {
	function ratcyber_admin_overhaul() {
		return true;
	}
}