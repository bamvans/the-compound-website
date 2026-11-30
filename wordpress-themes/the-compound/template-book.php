<?php
/**
 * Template Name: Book & join
 *
 * Classes, personal training, studio hire and memberships, each powered by a
 * booking/membership plugin shortcode set in Customize → The Compound →
 * Booking, payments & login. Falls back to the enquiry form.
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
			'big'    => get_the_title(),
			'script' => __( 'online', 'the-compound' ),
			'meta'   => __( 'Book · Pay · Train', 'the-compound' ),
			'image'  => get_the_post_thumbnail_url( null, 'full' ),
		)
	);

	if ( trim( get_the_content() ) ) :
		?>
		<section class="section section--tight-bottom">
			<div class="wrap wrap--narrow entry-content"><?php the_content(); ?></div>
		</section>
		<?php
	endif;

	if ( compound_booking_demo() ) :
		get_template_part( 'template-parts/booking-demo' );
	else :
		$shown = 0;
		foreach ( compound_booking_sections() as $key => $section ) :
			$code = trim( (string) get_theme_mod( "booking_{$key}_shortcode", '' ) );
			if ( ! $code ) {
				continue;
			}
			++$shown;
			?>
			<section class="section book-section<?php echo 0 === $shown % 2 ? ' book-section--alt' : ''; ?>" id="book-<?php echo esc_attr( $key ); ?>">
				<div class="wrap">
					<header class="section__head section__head--split">
						<?php compound_heading( $section['title'], $section['script'] ); ?>
						<p class="lead"><?php echo esc_html( $section['text'] ); ?></p>
					</header>
					<div class="book-plugin"><?php echo do_shortcode( $code ); ?></div>
				</div>
			</section>
			<?php
		endforeach;

		if ( ! $shown ) :
			?>
			<section class="section contact" id="book">
				<div class="wrap contact__grid">
					<div class="contact__body">
						<?php compound_heading( __( 'Book', 'the-compound' ), __( 'on request', 'the-compound' ) ); ?>
						<p class="lead"><?php esc_html_e( 'Online booking is coming soon. For now, send us an enquiry and we’ll confirm by email.', 'the-compound' ); ?></p>
					</div>
					<div class="contact__form"><?php compound_enquiry_form(); ?></div>
				</div>
			</section>
			<?php
		endif;
	endif;
endwhile;

get_footer();
