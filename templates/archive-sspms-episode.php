<?php
/**
 * Archive template for SSPMS Episode.
 *
 * @package SSP_Multi_Show_Manager
 */

get_header();

if ( have_posts() ) :
	echo '<div class="sspms-archive">';
	while ( have_posts() ) :
		the_post();
		echo '<article id="post-' . esc_attr( get_the_ID() ) . '" ' . esc_attr( post_class() ) . '>';
		echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_attr( get_the_title() ) . '</a></h2>';

		include plugin_dir_path( __FILE__ ) . 'partials/show-meta.php';
		include plugin_dir_path( __FILE__ ) . 'partials/subcategory.php';
		include plugin_dir_path( __FILE__ ) . 'partials/validator-links.php';

		echo '</article>';
	endwhile;
	echo '</div>';

	the_posts_pagination();
else :
	echo '<p>' . esc_html__( 'No episodes found.', 'ssp-multi-show-manager' ) . '</p>';
endif;

get_footer();
