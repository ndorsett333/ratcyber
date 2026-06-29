<?php
namespace RatCyber\Admin\Overhaul;

defined( 'ABSPATH' ) || exit;

use Singleton;

class Settings {
	use Singleton;

	private $option_name = 'ratcyber_admin_overhaul';

	private function __construct() {
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
	}

	public function register_settings() {
		register_setting( $this->option_name, 'ratcyber_theme_mode', [
			'sanitize_callback' => [ Security::class, 'sanitize_text' ],
			'default' => 'dark',
		] );
		register_setting( $this->option_name, 'ratcyber_scanlines', [
			'sanitize_callback' => [ Security::class, 'sanitize_int' ],
			'default' => 0,
		] );
		register_setting( $this->option_name, 'ratcyber_glitch', [
			'sanitize_callback' => [ Security::class, 'sanitize_int' ],
			'default' => 1,
		] );
		register_setting( $this->option_name, 'ratcyber_crt_vignette', [
			'sanitize_callback' => [ Security::class, 'sanitize_int' ],
			'default' => 0,
		] );
		register_setting( $this->option_name, 'ratcyber_accent_color', [
			'sanitize_callback' => [ Security::class, 'sanitize_hex' ],
			'default' => '#00f0ff',
		] );
		register_setting( $this->option_name, 'ratcyber_font_stack', [
			'sanitize_callback' => [ Security::class, 'sanitize_text' ],
			'default' => 'monospace',
		] );
		register_setting( $this->option_name, 'ratcyber_system_info', [
			'sanitize_callback' => [ Security::class, 'sanitize_int' ],
			'default' => 1,
		] );

		add_settings_section( 'ratcyber_main_section', __( 'Main Settings', 'ratcyber-admin-overhaul' ), function () {
			echo '<p>' . esc_html__( 'Configure the RatCyber admin theme.', 'ratcyber-admin-overhaul' ) . '</p>';
		}, 'ratcyber-admin' );

		add_settings_field( 'ratcyber_theme_mode', __( 'Theme Mode', 'ratcyber-admin-overhaul' ), [ $this, 'field_select' ], 'ratcyber-admin', 'ratcyber_main_section', [
			'option' => 'ratcyber_theme_mode',
			'choices' => [
				'dark' => __( 'Force Dark Only', 'ratcyber-admin-overhaul' ),
				'auto' => __( 'Respect System Preference', 'ratcyber-admin-overhaul' ),
			],
		] );

		add_settings_field( 'ratcyber_scanlines', __( 'Enable Scanlines', 'ratcyber-admin-overhaul' ), [ $this, 'field_checkbox' ], 'ratcyber-admin', 'ratcyber_main_section', [
			'option' => 'ratcyber_scanlines',
		] );

		add_settings_field( 'ratcyber_glitch', __( 'Enable Glitch Animations', 'ratcyber-admin-overhaul' ), [ $this, 'field_checkbox' ], 'ratcyber-admin', 'ratcyber_main_section', [
			'option' => 'ratcyber_glitch',
		] );

		add_settings_field( 'ratcyber_crt_vignette', __( 'Enable CRT Vignette', 'ratcyber-admin-overhaul' ), [ $this, 'field_checkbox' ], 'ratcyber-admin', 'ratcyber_main_section', [
			'option' => 'ratcyber_crt_vignette',
		] );

		add_settings_field( 'ratcyber_accent_color', __( 'Accent Color', 'ratcyber-admin-overhaul' ), [ $this, 'field_color' ], 'ratcyber-admin', 'ratcyber_main_section', [
			'option' => 'ratcyber_accent_color',
		] );

		add_settings_field( 'ratcyber_font_stack', __( 'Font Stack', 'ratcyber-admin-overhaul' ), [ $this, 'field_select' ], 'ratcyber-admin', 'ratcyber_main_section', [
			'option' => 'ratcyber_font_stack',
			'choices' => [
				'monospace' => __( 'Monospace Only', 'ratcyber-admin-overhaul' ),
				'both' => __( 'Monospace + Sans-serif', 'ratcyber-admin-overhaul' ),
			],
		] );

		add_settings_field( 'ratcyber_system_info', __( 'Show System Info in Footer', 'ratcyber-admin-overhaul' ), [ $this, 'field_checkbox' ], 'ratcyber-admin', 'ratcyber_main_section', [
			'option' => 'ratcyber_system_info',
		] );
	}

	public function add_settings_page() {
		add_options_page(
			'RatCyber',
			'RatCyber',
			'manage_options',
			'ratcyber-admin',
			[ $this, 'render_settings_page' ]
		);
	}

	public function render_settings_page() {
		if ( ! Security::current_user_can_manage() ) {
			wp_die( esc_html__( 'Unauthorized access.', 'ratcyber-admin-overhaul' ) );
		}
		?>
		<div class="wrap ratcyber-settings-wrap">
			<h1><?php esc_html_e( 'RatCyber Settings', 'ratcyber-admin-overhaul' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( $this->option_name );
				do_settings_sections( 'ratcyber-admin' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public function field_select( $args ) {
		$option = get_option( $args['option'], '' );
		?>
		<select name="<?php echo esc_attr( $args['option'] ); ?>">
			<?php foreach ( $args['choices'] as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $option, $value ); ?>>
					<?php echo esc_html( $label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	public function field_checkbox( $args ) {
		$option = get_option( $args['option'], 0 );
		?>
		<input type="checkbox" name="<?php echo esc_attr( $args['option'] ); ?>" value="1" <?php checked( $option, 1 ); ?>>
		<?php
	}

	public function field_color( $args ) {
		$option = get_option( $args['option'], '' );
		?>
		<input type="text" name="<?php echo esc_attr( $args['option'] ); ?>" value="<?php echo esc_attr( $option ); ?>" class="ratcyber-color-field">
		<?php
	}

	public static function get( $key, $default = '' ) {
		$option = get_option( 'ratcyber_admin_overhaul', [] );
		return isset( $option[ $key ] ) ? $option[ $key ] : $default;
	}
}
