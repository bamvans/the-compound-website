<?php
/**
 * Fallback template — also the journal (posts page).
 *
 * @package The_Compound
 */

get_header();

$title = is_home() && get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Journal', 'the-compound' );
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'big'    => $title,
		'script' => __( 'latest', 'the-compound' ),
	)
);
?>
<section class="section section--light">
	<div class="wrap">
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
			<p class="lead"><?php esc_html_e( 'Nothing here yet — check back soon.', 'the-compound' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
