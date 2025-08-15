<?php
/**
 * Plugin Name: SSP Multi-Show Manager
 * Plugin URI: https://github.com/kdevnel/ssp-multi-show-manager
 * Description: Multi-show management, for Seriously Simple Podcasting.
 * Version: 1.0.0
 * Author: Kyle Nel
 * Author URI: https://devnel.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires Plugins: seriously-simple-podcasting
 * Requires at least: 5.8
 * Tested up to: 6.5
 * Text Domain: ssp-multi-show-manager
 *
 * @package SSP_Multi_Show_Manager
 */

defined( 'ABSPATH' ) || exit;

// Load core and admin.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-core.php';

/**
 * Backwards compatible dependency check for Seriously Simple Podcasting.
 */
add_action(
	'plugins_loaded',
	function () {
		if ( ! is_plugin_active( 'seriously-simple-podcasting/seriously-simple-podcasting.php' ) ) {
			add_action(
				'admin_notices',
				function () {
					echo '<div class="notice notice-error"><p>';
					esc_html_e( 'SSP Multi-Show Manager requires Seriously Simple Podcasting plugin to be installed and active.', 'ssp-multi-show-manager' );
					echo '</p></div>';
				}
			);

			return;
		}

		if ( class_exists( 'SSPMS\Core' ) ) {
			SSPMS\Core::init();
		}
	}
);


/**
 * Activation Hook
 */
register_activation_hook(
	__FILE__,
	function () {

		if ( ! is_plugin_active( 'seriously-simple-podcasting/seriously-simple-podcasting.php' ) ) {
			deactivate_plugins( plugin_basename( __FILE__ ) );
			wp_die(
				esc_html__( 'SSP Multi-Show Manager requires Seriously Simple Podcasting. Please install and activate it first.', 'ssp-multi-show-manager' ),
				esc_html__( 'Plugin dependency error', 'ssp-multi-show-manager' ),
				array( 'back_link' => true )
			);
		}

		// Flush rewrites if needed (example, for CPTs).
		if ( class_exists( 'SSPMS\Core' ) ) {
			SSPMS\Core::flush_rewrites();
		}
	}
);
