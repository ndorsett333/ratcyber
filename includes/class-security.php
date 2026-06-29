<?php
namespace RatCyber\Admin\Overhaul;

defined( 'ABSPATH' ) || exit;

class Security {
	public static function current_user_can_manage() {
		return current_user_can( 'manage_options' );
	}

	public static function verify_nonce( $nonce ) {
		return wp_verify_nonce( $nonce, 'ratcyber_save_settings' );
	}

	public static function sanitize_hex( $color ) {
		return sanitize_hex_color( $color );
	}

	public static function sanitize_text( $text ) {
		return sanitize_text_field( $text );
	}

	public static function sanitize_int( $value ) {
		return absint( $value );
	}
}