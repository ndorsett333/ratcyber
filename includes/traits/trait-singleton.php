<?php
namespace RatCyber\Admin\Overhaul;

defined( 'ABSPATH' ) || exit;

trait Singleton {
	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}
	private function __clone() {}
	public function __wakeup() {}
}