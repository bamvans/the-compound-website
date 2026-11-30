<?php
/**
 * Template Name: Member area
 *
 * WordPress login for members; once logged in, shows the account shortcode
 * (e.g. [pmpro_account] for membership + billing, [ameliacustomerpanel] for
 * bookings).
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
			'big'    => is_user_logged_in() ? __( 'My', 'the-compound' ) : __( 'Member', 'the-compound' ),
			'script' => is_user_logged_in() ? __( 'account', 'the-compound' ) : __( 'log in', 'the-compound' ),
			'meta'   => __( 'Members', 'the-compound' ),
		)
	);
	?>
	<section class="section account">
		<div class="wrap">
			<?php if ( compound_booking_demo() ) : ?>
				<?php get_template_part( 'template-parts/account-demo' ); ?>
			<?php elseif ( is_user_logged_in() ) : ?>
				<?php $user = wp_get_current_user(); ?>
				<p class="lead">
					<?php
					/* translators: %s: member's first name or display name. */
					printf( esc_html__( 'Hey %s — here’s everything in one place.', 'the-compound' ), esc_html( $user->first_name ? $user->first_name : $user->display_name ) );
					?>
				</p>
				<div class="book-plugin"><?php echo do_shortcode( (string) get_theme_mod( 'account_shortcode', '[pmpro_account]' ) ); ?></div>
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="entry-content"><?php the_content(); ?></div>
				<?php endif; ?>
				<p><a class="link-arrow" href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>"><?php esc_html_e( 'Log out', 'the-compound' ); ?></a></p>
			<?php else : ?>
				<div class="account__grid">
					<div class="account__card">
						<h2 class="account__title"><?php esc_html_e( 'Log in', 'the-compound' ); ?></h2>
						<?php
						wp_login_form(
							array(
								'redirect'       => get_permalink(),
								'label_username' => __( 'Email or username', 'the-compound' ),
								'label_log_in'   => __( 'Log in', 'the-compound' ),
							)
						);
						?>
						<p><a class="link-arrow" href="<?php echo esc_url( wp_lostpassword_url( get_permalink() ) ); ?>"><?php esc_html_e( 'Forgot password?', 'the-compound' ); ?></a></p>
					</div>
					<div class="account__card account__card--dark">
						<h2 class="account__title"><?php esc_html_e( 'Not a member yet?', 'the-compound' ); ?></h2>
						<p><?php esc_html_e( 'Join online in two minutes — pick a membership, pay securely and start booking classes straight away.', 'the-compound' ); ?></p>
						<?php if ( compound_book_page_url() ) : ?>
							<a class="btn btn--red" href="<?php echo esc_url( compound_book_page_url( 'memberships' ) ); ?>"><?php esc_html_e( 'See memberships', 'the-compound' ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
