<?php
namespace RatCyber\Admin\Overhaul;

defined( 'ABSPATH' ) || exit;

class Js_Loader {
	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
		add_action( 'login_enqueue_scripts', [ $this, 'enqueue_login_scripts' ] );
	}

	public function enqueue_scripts() {
		if ( $this->is_opt_out() ) {
			return;
		}

		$src = $this->get_js_src( 'admin' );
		wp_enqueue_script(
			'ratcyber-admin',
			$src,
			[],
			$this->get_version(),
			true
		);
		wp_localize_script( 'ratcyber-admin', 'ratcyberAdmin', [
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'ratcyber_nonce' ),
		] );
	}

	public function enqueue_login_scripts() {
		if ( $this->is_opt_out() ) {
			return;
		}

		$src = $this->get_js_src( 'login' );
		wp_enqueue_script(
			'ratcyber-login',
			$src,
			[],
			$this->get_version(),
			true
		);
	}

	private function is_opt_out() {
		$user_id = get_current_user_id();
		if ( $user_id ) {
			$opt_out = get_user_meta( $user_id, 'ratcyber_opt_out', true );
			if ( '1' === $opt_out ) {
				return true;
			}
		}
		return apply_filters( 'ratcyber_force_disable', false );
	}

	private function get_js_src( $name ) {
		return plugin_dir_url( __DIR__ ) . 'assets/dist/js/' . $name . '.min.js';
	}

	private function get_version() {
		return '1.0.0';
	}
}