<?php
namespace RatCyber\Admin\Overhaul;

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$option_keys = [
	'ratcyber_theme_mode',
	'ratcyber_scanlines',
	'ratcyber_glitch',
	'ratcyber_crt_vignette',
	'ratcyber_accent_color',
	'ratcyber_font_stack',
	'ratcyber_system_info',
	'ratcyber_version',
];

foreach ( $option_keys as $key ) {
	delete_option( $key );
	delete_site_option( $key );
}

global $wpdb;
$wpdb->query( $wpdb->prepare(
	"DELETE FROM $wpdb->usermeta WHERE meta_key = %s OR meta_key LIKE %s",
	'ratcyber_opt_out',
	'ratcyber_%'
) );