<?php
/**
 * Core class for SSPMS.
 *
 * Provides core functionality for episodes.
 *
 * @package SSPMS
 */

namespace SSPMS;

defined( 'ABSPATH' ) || exit;

/**
 * Core class for SSPMS.
 *
 * Provides core functionality for episodes.
 */
class Core {

	/**
	 * Initialize the Core class.
	 */
	public static function init() {
		require_once plugin_dir_path( __FILE__ ) . 'admin/class-settings.php';
		require_once plugin_dir_path( __FILE__ ) . 'admin/class-validator.php';

		Admin\Settings::init();
		Admin\Validator::init();

		// Register CPT and taxonomy.
		add_action( 'init', array( __CLASS__, 'register_episode_cpt' ) );
		add_action( 'init', array( __CLASS__, 'register_subcategory_taxonomy' ) );

		// Load templates.
		add_filter( 'template_include', array( __CLASS__, 'load_plugin_template' ) );
	}

	/**
	 * Register the Episode CPT
	 */
	public static function register_episode_cpt() {
		$labels = array(
			'name'          => __( 'Episodes', 'ssp-multi-show-manager' ),
			'singular_name' => __( 'Episode', 'ssp-multi-show-manager' ),
			'menu_name'     => __( 'Episodes', 'ssp-multi-show-manager' ),
			'add_new_item'  => __( 'Add New Episode', 'ssp-multi-show-manager' ),
			'edit_item'     => __( 'Edit Episode', 'ssp-multi-show-manager' ),
		);

		$args = array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'sspms-episode' ),
			'menu_icon'    => 'dashicons-microphone',
		);

		register_post_type( 'sspms_episode', $args );
	}

	/**
	 * Register Subcategory taxonomy for episodes
	 */
	public static function register_subcategory_taxonomy() {
		$labels = array(
			'name'          => __( 'Subcategories', 'ssp-multi-show-manager' ),
			'singular_name' => __( 'Subcategory', 'ssp-multi-show-manager' ),
			'search_items'  => __( 'Search Subcategories', 'ssp-multi-show-manager' ),
			'all_items'     => __( 'All Subcategories', 'ssp-multi-show-manager' ),
			'edit_item'     => __( 'Edit Subcategory', 'ssp-multi-show-manager' ),
			'update_item'   => __( 'Update Subcategory', 'ssp-multi-show-manager' ),
			'add_new_item'  => __( 'Add New Subcategory', 'ssp-multi-show-manager' ),
			'new_item_name' => __( 'New Subcategory Name', 'ssp-multi-show-manager' ),
			'menu_name'     => __( 'Subcategories', 'ssp-multi-show-manager' ),
		);

		$args = array(
			'hierarchical'      => true,
			'labels'            => $labels,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'sspms-subcategory' ),
		);

		register_taxonomy( 'sspms_subcategory', array( 'sspms_episode' ), $args );
	}

	/**
	 * Load plugin templates
	 *
	 * @param string $template The template file path.
	 * @return string The modified template file path.
	 */
	public static function load_plugin_template( $template ) {
		if ( is_singular( 'sspms_episode' ) ) {
			$file = self::locate_template( 'single-sspms-episode.php' );
			if ( $file ) {
				return $file;
			}
		}

		if ( is_post_type_archive( 'sspms_episode' ) ) {
			$file = self::locate_template( 'archive-sspms-episode.php' );
			if ( $file ) {
				return $file;
			}
		}

		return $template;
	}

	/**
	 * Locate a template in theme override or plugin folder
	 *
	 * @param string $template_name The template file name.
	 * @return string|false The template file path or false if not found.
	 */
	private static function locate_template( $template_name ) {
		// Check theme override.
		$theme_file = get_stylesheet_directory() . '/sspms/' . $template_name;
		if ( file_exists( $theme_file ) ) {
			return $theme_file;
		}

		// Plugin fallback.
		$plugin_file = plugin_dir_path( __FILE__ ) . '../templates/' . $template_name;
		if ( file_exists( $plugin_file ) ) {
			return $plugin_file;
		}

		return false;
	}

	/**
	 * Flush rewrite rules if CPTs are added.
	 *
	 * @return void
	 */
	public static function flush_rewrites() {
		// Flush rewrite rules if CPTs are added.
		flush_rewrite_rules();
	}
}
