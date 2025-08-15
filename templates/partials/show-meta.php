<?php
/**
 * Show Meta Template
 *
 * Displays meta information for the current post.
 *
 * @package SSP_Multi_Show_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sspms_show = get_post_meta( get_the_ID(), '_sspms_show', true );
if ( $sspms_show ) {
	echo '<p class="sspms-show">' . esc_html__( 'Show:', 'ssp-multi-show-manager' ) . ' ' . esc_html( $sspms_show ) . '</p>';
}
