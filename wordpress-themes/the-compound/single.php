<?php
/**
 * Single journal post.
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
			'meta'  => get_the_date(),
			'image' => get_the_post_thumbnail_url( null, 'full' ),
		)
	);
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'section section--light' ); ?>>
		<div class="wrap wrap--narrow entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<footer class="wrap wrap--narrow entry-footer">
			<?php the_tags( '<p class="tags">', ' ', '</p>' ); ?>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-label">' . esc_html__( 'Previous', 'the-compound' ) . '</span>%title',
					'next_text' => '<span class="nav-label">' . esc_html__( 'Next', 'the-compound' ) . '</span>%title',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</footer>
	</article>
	<?php
endwhile;

get_footer();
