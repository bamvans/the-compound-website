<?php
/**
 * Single page.
 *
 * @package The_Compound
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'big'   => get_the_title(),
			'image' => get_the_post_thumbnail_url( null, 'full' ),
		)
	);
	?>
	<section class="section section--light">
		<div class="wrap wrap--narrow entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</section>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<section class="section section--light section--tight"><div class="wrap wrap--narrow">';
		comments_template();
		echo '</div></section>';
	}
endwhile;

get_footer();
