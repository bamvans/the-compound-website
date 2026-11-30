<?php
/**
 * Archives (categories, tags, dates, authors).
 *
 * @package The_Compound
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'big'    => wp_strip_all_tags( get_the_archive_title() ),
		'script' => __( 'archive', 'the-compound' ),
	)
);
?>
<section class="section section--light">
	<div class="wrap">
		<?php the_archive_description( '<div class="lead archive-description">', '</div>' ); ?>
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
			<p class="lead"><?php esc_html_e( 'Nothing here yet.', 'the-compound' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
