<?php
/**
 * Validator class for SSPMS Admin.
 *
 * Provides validation and quick link rendering for admin episodes.
 *
 * @package SSPMS\Admin
 */

namespace SSPMS\Admin;

defined( 'ABSPATH' ) || exit;


// TODO: Implement feed validation.

/**
 * Class Validator
 *
 * Handles validation and quick link rendering for admin episodes in SSPMS.
 */
class Validator {

	/**
	 * Initialize the Validator class.
	 *
	 * Add admin hooks if needed.
	 */
	public static function init() {
		add_filter( 'admin_post_thumbnail_html', array( __CLASS__, 'add_validator_quick_links' ), 10, 2 );
	}

	/**
	 * Render quick links for editing and validating an episode.
	 *
	 * @param int $post_id The ID of the episode post.
	 */
	public static function render_quick_links( $post_id ) {
		echo '<div class="sspms-validator">';
		echo '<a href="' . esc_url( admin_url( "post.php?post={$post_id}&action=edit" ) ) . '">Edit Episode</a>';
		echo ' | ';
		echo '<a href="' . esc_url( get_permalink( $post_id ) ) . '#validator" target="_blank">Validate Feed</a>';
		echo '</div>';
	}
}
