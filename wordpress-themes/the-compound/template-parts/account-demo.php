<?php
/**
 * Member area demo (sample member, sample data). Bookings made in the
 * booking demo are added to the list by assets/js/booking-demo.js.
 *
 * @package The_Compound
 */

$renews = date_i18n( get_option( 'date_format' ), strtotime( '+18 days' ) );
?>
<div class="demo-note">
	<?php echo compound_mark(); // phpcs:ignore ?>
	<p><?php esc_html_e( 'Preview of the member area — signed in as a sample member. On the live site members log in with their email and password.', 'the-compound' ); ?></p>
</div>

<div class="member">
	<div class="member__card">
		<p class="member__hello"><?php esc_html_e( 'Welcome back,', 'the-compound' ); ?> <strong><?php esc_html_e( 'Sam', 'the-compound' ); ?></strong></p>
		<div class="member__plan">
			<span class="tag"><?php esc_html_e( 'Active', 'the-compound' ); ?></span>
			<h2 class="member__plan-name"><?php esc_html_e( 'Unlimited classes', 'the-compound' ); ?></h2>
			<p>
				<?php
				/* translators: %s: renewal date. */
				printf( esc_html__( 'R850 / month · renews %s', 'the-compound' ), esc_html( $renews ) );
				?>
			</p>
		</div>
		<div class="member__actions">
			<a class="btn btn--red btn--sm" href="<?php echo esc_url( compound_book_page_url( 'classes' ) ); ?>"><?php esc_html_e( 'Book a class', 'the-compound' ); ?></a>
			<button class="btn btn--ghost btn--sm" type="button" data-demo-toast="<?php esc_attr_e( 'On the live site this opens billing (update card, invoices) in PayFast/Yoco.', 'the-compound' ); ?>"><?php esc_html_e( 'Manage billing', 'the-compound' ); ?></button>
			<button class="btn btn--ghost btn--sm" type="button" data-demo-toast="<?php esc_attr_e( 'On the live site members can pause their membership for up to a month.', 'the-compound' ); ?>"><?php esc_html_e( 'Freeze membership', 'the-compound' ); ?></button>
		</div>
	</div>

	<div class="member__col">
		<h2 class="member__title"><?php esc_html_e( 'Upcoming bookings', 'the-compound' ); ?></h2>
		<ul class="member__list" data-demo-bookings>
			<li><span class="member__when"><?php echo esc_html( date_i18n( 'D j M', strtotime( 'next tuesday' ) ) ); ?> · 06:00</span><span><?php esc_html_e( 'Boxing Fundamentals', 'the-compound' ); ?></span><button type="button" class="member__cancel" data-demo-cancel><?php esc_html_e( 'Cancel', 'the-compound' ); ?></button></li>
			<li><span class="member__when"><?php echo esc_html( date_i18n( 'D j M', strtotime( 'next thursday' ) ) ); ?> · 17:30</span><span><?php esc_html_e( 'Strength & Conditioning', 'the-compound' ); ?></span><button type="button" class="member__cancel" data-demo-cancel><?php esc_html_e( 'Cancel', 'the-compound' ); ?></button></li>
		</ul>

		<h2 class="member__title"><?php esc_html_e( 'Payments', 'the-compound' ); ?></h2>
		<table class="member__table">
			<thead><tr><th><?php esc_html_e( 'Date', 'the-compound' ); ?></th><th><?php esc_html_e( 'Item', 'the-compound' ); ?></th><th><?php esc_html_e( 'Amount', 'the-compound' ); ?></th></tr></thead>
			<tbody>
				<?php for ( $m = 0; $m < 3; $m++ ) : ?>
					<tr>
						<td><?php echo esc_html( date_i18n( 'j M Y', strtotime( "-{$m} month -12 days" ) ) ); ?></td>
						<td><?php esc_html_e( 'Unlimited classes', 'the-compound' ); ?></td>
						<td>R850.00</td>
					</tr>
				<?php endfor; ?>
			</tbody>
		</table>
	</div>
</div>
<div class="demo-toast" role="status" aria-live="polite" hidden></div>
