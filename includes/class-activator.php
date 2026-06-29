<?php
namespace RatCyber\Admin\Overhaul;

defined( 'ABSPATH' ) || exit;

class Activator {
	public static function activate() {
		$defaults = [
			'ratcyber_theme_mode' => 'dark',
			'ratcyber_scanlines' => 0,
			'ratcyber_glitch' => 1,
			'ratcyber_crt_vignette' => 0,
			'ratcyber_accent_color' => '#00f0ff',
			'ratcyber_font_stack' => 'monospace',
			'ratcyber_system_info' => 1,
			'ratcyber_version' => '1.0.0',
		];
		foreach ( $defaults as $key => $value ) {
			if ( false === get_option( $key ) ) {
				add_option( $key, $value );
			}
		}
	}
}