<?php
namespace RatCyber\Admin\Overhaul;

defined( 'ABSPATH' ) || exit;

class Css_Loader {
	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_styles' ] );
		add_action( 'login_enqueue_scripts', [ $this, 'enqueue_login_styles' ] );
	}

	public function enqueue_styles() {
		if ( $this->is_opt_out() ) {
			return;
		}

		$src = $this->get_css_src();
		wp_enqueue_style(
			'ratcyber-admin',
			$src,
			[],
			$this->get_version()
		);
	}

	public function enqueue_login_styles() {
		if ( $this->is_opt_out() ) {
			return;
		}

		$src = $this->get_css_src();
		wp_enqueue_style(
			'ratcyber-login',
			$src,
			[],
			$this->get_version()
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

	private function get_css_src() {
		return plugin_dir_url( __DIR__ ) . 'assets/dist/css/admin.min.css';
	}

	private function get_version() {
		return '1.0.0';
	}
}