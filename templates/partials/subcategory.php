<?php
/**
 * Subcategory partial template.
 *
 * Displays the subcategories for the current post.
 *
 * @package SSP_Multi_Show_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sspms_subcategories = get_the_terms( get_the_ID(), 'sspms_subcategory' );
if ( $sspms_subcategories && ! is_wp_error( $sspms_subcategories ) ) {
	$sspms_names = wp_list_pluck( $sspms_subcategories, 'name' );
	echo '<p class="sspms-subcategory">' . esc_html__( 'Category:', 'ssp-multi-show-manager' ) . ' ' . esc_html( implode( ', ', $sspms_names ) ) . '</p>';
}
