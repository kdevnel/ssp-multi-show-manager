<?php
/**
 * Validator Links Partial Template
 *
 * Displays quick validator links for the current post.
 *
 * @package SSP_Multi_Show_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'SSPMS\Admin\Validator' ) ) {
	echo '<div class="sspms-validator">';
	SSPMS\Admin\Validator::render_quick_links( get_the_ID() );
	echo '</div>';
}
