<?php
/**
 * Settings class for SSP Multi-Show Manager.
 *
 * @package SSPMS\Admin
 */

namespace SSPMS\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Class Settings
 *
 * Handles the settings page for SSP Multi-Show Manager.
 *
 * @package SSPMS\Admin
 */
class Settings {

	/**
	 * Initialize the settings by adding admin menu actions and registering settings.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_admin_pages' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
	}

	/**
	 * Adds the settings page to the WordPress admin menu.
	 */
	public static function add_admin_pages() {
		add_menu_page(
			__( 'SSP Multi-Show Settings', 'ssp-multi-show-manager' ),
			__( 'Multi-Show', 'ssp-multi-show-manager' ),
			'manage_options',
			'sspms-settings',
			array( __CLASS__, 'render_settings_page' ),
			'dashicons-microphone',
			80
		);
	}

	/**
	 * Renders the settings page for SSP Multi-Show Manager in the WordPress admin.
	 */
	public static function render_settings_page() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Multi-Show Settings', 'ssp-multi-show-manager' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'sspms_settings_group' );
				do_settings_sections( 'sspms-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Register settings, sections, and fields.
	 */
	public static function register_settings() {
		// Register setting group.
		register_setting(
			'sspms_settings_group',
			'sspms_options',
			array( __CLASS__, 'sanitize_settings' )
		);

		// Add settings section.
		add_settings_section(
			'sspms_general_section',
			__( 'General Settings', 'ssp-multi-show-manager' ),
			array( __CLASS__, 'general_section_callback' ),
			'sspms-settings'
		);

		// Add fields to the section.
		add_settings_field(
			'sspms_show_title',
			__( 'Default Show Title', 'ssp-multi-show-manager' ),
			array( __CLASS__, 'show_title_callback' ),
			'sspms-settings',
			'sspms_general_section'
		);

		add_settings_field(
			'sspms_episode_prefix',
			__( 'Episode Title Prefix', 'ssp-multi-show-manager' ),
			array( __CLASS__, 'episode_prefix_callback' ),
			'sspms-settings',
			'sspms_general_section'
		);

		// Add an advanced settings section.
		add_settings_section(
			'sspms_advanced_section',
			__( 'Advanced Settings', 'ssp-multi-show-manager' ),
			array( __CLASS__, 'advanced_section_callback' ),
			'sspms-settings'
		);

		// Add fields to the advanced section.
		add_settings_field(
			'sspms_enable_subcategories',
			__( 'Enable Subcategories', 'ssp-multi-show-manager' ),
			array( __CLASS__, 'enable_subcategories_callback' ),
			'sspms-settings',
			'sspms_advanced_section'
		);

		add_settings_field(
			'sspms_archive_slug',
			__( 'Episodes Archive Slug', 'ssp-multi-show-manager' ),
			array( __CLASS__, 'archive_slug_callback' ),
			'sspms-settings',
			'sspms_advanced_section'
		);
	}

	/**
	 * General section description.
	 */
	public static function general_section_callback() {
		esc_html_e( 'Configure general settings for your podcast shows.', 'ssp-multi-show-manager' );
	}

	/**
	 * Advanced section description.
	 */
	public static function advanced_section_callback() {
		esc_html_e( 'Advanced settings for podcast organization and display.', 'ssp-multi-show-manager' );
	}

	/**
	 * Show title field callback.
	 */
	public static function show_title_callback() {
		$options = get_option( 'sspms_options' );
		$value   = isset( $options['show_title'] ) ? $options['show_title'] : '';
		?>
		<input type="text" name="sspms_options[show_title]" value="<?php echo esc_attr( $value ); ?>" class="regular-text" />
		<p class="description"><?php esc_html_e( 'Default title for your main podcast show.', 'ssp-multi-show-manager' ); ?></p>
		<?php
	}

	/**
	 * Episode prefix field callback.
	 */
	public static function episode_prefix_callback() {
		$options = get_option( 'sspms_options' );
		$value   = isset( $options['episode_prefix'] ) ? $options['episode_prefix'] : 'Episode';
		?>
		<input type="text" name="sspms_options[episode_prefix]" value="<?php echo esc_attr( $value ); ?>" class="regular-text" />
		<p class="description"><?php esc_html_e( 'Prefix to use for episode titles (e.g., "Episode", "Show").', 'ssp-multi-show-manager' ); ?></p>
		<?php
	}

	/**
	 * Enable subcategories field callback.
	 */
	public static function enable_subcategories_callback() {
		$options = get_option( 'sspms_options' );
		$checked = isset( $options['enable_subcategories'] ) ? checked( $options['enable_subcategories'], 1, false ) : '';
		?>
		<input type="checkbox" id="sspms_enable_subcategories" name="sspms_options[enable_subcategories]" value="1" <?php echo esc_attr( $checked ); ?> />
		<label for="sspms_enable_subcategories"><?php esc_html_e( 'Enable subcategory organization for episodes', 'ssp-multi-show-manager' ); ?></label>
		<?php
	}

	/**
	 * Archive slug field callback.
	 */
	public static function archive_slug_callback() {
		$options = get_option( 'sspms_options' );
		$value   = isset( $options['archive_slug'] ) ? $options['archive_slug'] : 'sspms-episode';
		?>
		<input type="text" name="sspms_options[archive_slug]" value="<?php echo esc_attr( $value ); ?>" class="regular-text" />
		<p class="description"><?php esc_html_e( 'The slug used for the episodes archive page.', 'ssp-multi-show-manager' ); ?></p>
		<?php
	}

	/**
	 * Sanitize settings before saving.
	 *
	 * @param array $input The input array to sanitize.
	 * @return array The sanitized input.
	 */
	public static function sanitize_settings( $input ) {
		$sanitized_input = array();

		if ( isset( $input['show_title'] ) ) {
			$sanitized_input['show_title'] = sanitize_text_field( $input['show_title'] );
		}

		if ( isset( $input['episode_prefix'] ) ) {
			$sanitized_input['episode_prefix'] = sanitize_text_field( $input['episode_prefix'] );
		}

		if ( isset( $input['enable_subcategories'] ) ) {
			$sanitized_input['enable_subcategories'] = (int) $input['enable_subcategories'];
		}

		if ( isset( $input['archive_slug'] ) ) {
			$sanitized_input['archive_slug'] = sanitize_title( $input['archive_slug'] );
		}

		return $sanitized_input;
	}
}
