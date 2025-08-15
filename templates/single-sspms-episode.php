<?php
/**
 * Template for displaying a single SSPMS episode.
 *
 * @package SSP_Multi_Show_Manager
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>

			<div class="sspms-meta">
				<?php
				include plugin_dir_path( __FILE__ ) . 'partials/show-meta.php';
				include plugin_dir_path( __FILE__ ) . 'partials/subcategory.php';
				include plugin_dir_path( __FILE__ ) . 'partials/validator-links.php';
				?>
			</div>

			<div class="sspms-content">
				<?php the_content(); ?>
			</div>

		</article>

		<?php
		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'ssp-multi-show-manager' ),
				'after'  => '</div>',
			)
		);

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}

	endwhile;
else :
	echo '<p>' . esc_html__( 'Episode not found.', 'ssp-multi-show-manager' ) . '</p>';
endif;

get_footer();
