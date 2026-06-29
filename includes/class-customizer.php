<?php
namespace RatCyber\Admin\Overhaul;

defined( 'ABSPATH' ) || exit;

class Customizer {
	public static function register() {
		add_action( 'customize_register', function ( $wp_customize ) {
			$wp_customize->add_section( 'ratcyber_admin_section', [
				'title'    => __( 'RatCyber Admin', 'ratcyber-admin-overhaul' ),
				'priority' => 200,
			] );

			$wp_customize->add_setting( 'ratcyber_accent_color', [
				'default'           => '#00f0ff',
				'sanitize_callback' => [ Security::class, 'sanitize_hex' ],
				'transport'         => 'postMessage',
			] );

			$wp_customize->add_control( new \WP_Customize_Color_Control( $wp_customize, 'ratcyber_accent_color', [
				'label'   => __( 'Accent Color', 'ratcyber-admin-overhaul' ),
				'section' => 'ratcyber_admin_section',
				'settings' => 'ratcyber_accent_color',
			] ) );
		} );

		add_action( 'customize_preview_init', function () {
			$debug = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG;
			$base  = plugin_dir_url( __DIR__ ) . 'assets/dist/';
			$src   = $debug ? $base . 'css/admin.css' : $base . 'css/admin.min.css';
			wp_enqueue_script(
				'ratcyber-customizer',
				plugin_dir_url( __FILE__ ) . 'assets/dist/js/admin.min.js',
				[ 'customize-preview', 'jquery' ],
				'1.0.0',
				true
			);
		} );
	}
}