<?php
/**
 * Clickable booking demo (Customize → Booking, payments & login → Demo mode).
 * Sample data only; nothing is sent anywhere and no payment is taken.
 * The interactive parts are rendered by assets/js/booking-demo.js.
 *
 * @package The_Compound
 */

$sections = compound_booking_sections();
?>
<div class="demo-note wrap">
	<?php echo compound_mark(); // phpcs:ignore ?>
	<p><?php esc_html_e( 'Preview of online booking — sample timetable and sample prices. No payment is taken.', 'the-compound' ); ?></p>
</div>

<nav class="book-tabs" aria-label="<?php esc_attr_e( 'Booking sections', 'the-compound' ); ?>">
	<div class="wrap book-tabs__inner">
		<?php foreach ( $sections as $key => $section ) : ?>
			<a href="#book-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $section['title'] . ' ' . $section['script'] ); ?></a>
		<?php endforeach; ?>
	</div>
</nav>

<?php
$i = 0;
foreach ( $sections as $key => $section ) :
	++$i;
	?>
	<section class="section book-section<?php echo 0 === $i % 2 ? ' book-section--alt' : ''; ?>" id="book-<?php echo esc_attr( $key ); ?>">
		<div class="wrap">
			<header class="section__head section__head--split">
				<?php compound_heading( $section['title'], $section['script'] ); ?>
				<p class="lead"><?php echo esc_html( $section['text'] ); ?></p>
			</header>
			<div class="book-widget" data-demo="<?php echo esc_attr( $key ); ?>">
				<p class="book-widget__loading"><?php esc_html_e( 'Loading…', 'the-compound' ); ?></p>
			</div>
		</div>
	</section>
<?php endforeach; ?>

<div class="checkout" id="checkout" role="dialog" aria-modal="true" aria-labelledby="checkout-title" data-account="<?php echo esc_url( compound_account_url() ); ?>" hidden>
	<div class="checkout__backdrop" data-close></div>
	<div class="checkout__panel">
		<button class="checkout__close" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'the-compound' ); ?>">×</button>
		<div class="checkout__body"></div>
	</div>
</div>
