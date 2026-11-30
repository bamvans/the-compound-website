<?php
/**
 * Search results.
 *
 * @package The_Compound
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'big'    => __( 'Search', 'the-compound' ),
		/* translators: %s: search query. */
		'script' => sprintf( __( '“%s”', 'the-compound' ), get_search_query() ),
	)
);
?>
<section class="section section--light">
	<div class="wrap">
		<?php get_search_form(); ?>
		<?php if ( have_posts() ) : ?>
			<div class="cards">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content' );
				endwhile;
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<p class="lead"><?php esc_html_e( 'No matches. Try another word.', 'the-compound' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
