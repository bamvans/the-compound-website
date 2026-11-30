<?php
/**
 * Single event / workshop.
 *
 * @package The_Compound
 */

get_header();

while ( have_posts() ) :
	the_post();
	$date  = compound_event_date();
	$time  = get_post_meta( get_the_ID(), 'compound_event_time', true );
	$price = get_post_meta( get_the_ID(), 'compound_event_price', true );
	$url   = get_post_meta( get_the_ID(), 'compound_event_url', true );
	$types = get_the_terms( get_the_ID(), 'compound_event_type' );

	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'big'   => get_the_title(),
			'meta'  => ( $types && ! is_wp_error( $types ) ) ? $types[0]->name : __( 'Event', 'the-compound' ),
			'image' => get_the_post_thumbnail_url( null, 'full' ),
		)
	);
	?>
	<section class="section section--light">
		<div class="wrap event-single">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
			<aside class="event-single__panel">
				<dl>
					<?php if ( $date ) : ?>
						<dt><?php esc_html_e( 'Date', 'the-compound' ); ?></dt><dd><?php echo esc_html( $date['full'] ); ?></dd>
					<?php endif; ?>
					<?php if ( $time ) : ?>
						<dt><?php esc_html_e( 'Time', 'the-compound' ); ?></dt><dd><?php echo esc_html( $time ); ?></dd>
					<?php endif; ?>
					<?php if ( $price ) : ?>
						<dt><?php esc_html_e( 'Price', 'the-compound' ); ?></dt><dd><?php echo esc_html( $price ); ?></dd>
					<?php endif; ?>
					<dt><?php esc_html_e( 'Where', 'the-compound' ); ?></dt><dd><?php echo esc_html( compound_mod( 'address' ) ); ?></dd>
				</dl>
				<?php if ( $url ) : ?>
					<a class="btn btn--red btn--block" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get tickets', 'the-compound' ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore ?></a>
				<?php elseif ( compound_whatsapp_url() ) : ?>
					<a class="btn btn--red btn--block" href="<?php echo esc_url( compound_whatsapp_url() . '?text=' . rawurlencode( sprintf( /* translators: %s: event title. */ __( 'Hi! I’d like to book: %s', 'the-compound' ), get_the_title() ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Book on WhatsApp', 'the-compound' ); ?></a>
				<?php endif; ?>
				<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'compound_event' ) ); ?>"><?php esc_html_e( 'All events', 'the-compound' ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore ?></a>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_footer();
