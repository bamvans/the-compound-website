<?php
/**
 * Events & workshops listing (upcoming only, soonest first).
 *
 * @package The_Compound
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'big'    => is_tax() ? single_term_title( '', false ) : compound_mod( 'events_title' ),
		'script' => is_tax() ? __( 'upcoming', 'the-compound' ) : compound_mod( 'events_script' ),
		'meta'   => __( 'Events & Workshops', 'the-compound' ),
	)
);

$types = get_terms(
	array(
		'taxonomy'   => 'compound_event_type',
		'hide_empty' => true,
	)
);
?>
<section class="section section--hex">
	<div class="wrap">
		<?php if ( $types && ! is_wp_error( $types ) && count( $types ) > 1 ) : ?>
			<nav class="filters" aria-label="<?php esc_attr_e( 'Filter events', 'the-compound' ); ?>">
				<a class="<?php echo is_post_type_archive() ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'compound_event' ) ); ?>"><?php esc_html_e( 'All', 'the-compound' ); ?></a>
				<?php foreach ( $types as $type ) : ?>
					<a class="<?php echo is_tax( 'compound_event_type', $type->term_id ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $type ) ); ?>"><?php echo esc_html( $type->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="events__list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/event-card' );
				endwhile;
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<div class="events__empty">
				<p><?php esc_html_e( 'Nothing on the calendar right now — new dates drop on Instagram first.', 'the-compound' ); ?></p>
				<?php if ( compound_instagram_url() ) : ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( compound_instagram_url() ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( ltrim( compound_mod( 'instagram' ), '@' ) ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
