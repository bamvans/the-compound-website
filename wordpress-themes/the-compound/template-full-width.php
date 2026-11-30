<?php
/**
 * Template Name: Full width (Elementor)
 * Template Post Type: page, post
 *
 * Theme header and footer around an edge-to-edge content area with no
 * title band, for pages built with Elementor or the block editor.
 *
 * @package The_Compound
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="full-width-content">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
