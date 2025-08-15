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

// Dependency check.
if ( ! function_exists( 'is_plugin_active' ) ) {
	include_once ABSPATH . 'wp-admin/includes/plugin.php';
}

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

// Load core and admin.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-core.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/class-validator.php';
