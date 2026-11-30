<?php
/**
 * Booking, payments and member login.
 *
 * The theme doesn't take payments itself: that's left to proven plugins
 * (Amelia for bookings, Paid Memberships Pro for logins/memberships, with
 * PayFast or Yoco as the payment gateway). The theme provides:
 *
 *  - a "Book & join" page template that shows each plugin's shortcode in a
 *    styled section (classes, personal training, studio hire, memberships);
 *  - a "Member area" page template with WordPress login + the account shortcode;
 *  - "Book now" / "Log in" links in the header that point at those pages;
 *  - a demo mode (off by default) that shows a clickable, no-payment booking
 *    flow, used only for the design preview.
 *
 * See BOOKING-SETUP.md for step-by-step setup.
 *
 * @package The_Compound
 */

defined( 'ABSPATH' ) || exit;

/**
 * Booking sections shown on the Book & join page, in order.
 *
 * @return array<string, array<string, string>>
 */
function compound_booking_sections() {
	return array(
		'classes'     => array(
			'title'  => __( 'Classes', 'the-compound' ),
			'script' => __( 'this week', 'the-compound' ),
			'text'   => __( 'Pick a class, book your spot. Members book free; drop-ins pay online.', 'the-compound' ),
		),
		'training'    => array(
			'title'  => __( 'Personal', 'the-compound' ),
			'script' => __( 'training', 'the-compound' ),
			'text'   => __( 'One-on-one strength and boxing sessions. Choose a coach and a time that suits you.', 'the-compound' ),
		),
		'studio'      => array(
			'title'  => __( 'Studio', 'the-compound' ),
			'script' => __( 'hire', 'the-compound' ),
			'text'   => __( 'Book the photo studio by the hour for shoots and content days.', 'the-compound' ),
		),
		'memberships' => array(
			'title'  => __( 'Become', 'the-compound' ),
			'script' => __( 'a member', 'the-compound' ),
			'text'   => __( 'Monthly memberships billed automatically. Cancel any time.', 'the-compound' ),
		),
	);
}

/**
 * Is the clickable preview demo switched on?
 *
 * @return bool
 */
function compound_booking_demo() {
	return (bool) get_theme_mod( 'booking_demo', false );
}

/**
 * URL of the Book & join page (optionally a section on it), or '' if none set.
 *
 * @param string $section Section slug (classes, training, studio, memberships).
 * @return string
 */
function compound_book_page_url( $section = '' ) {
	$page = absint( get_theme_mod( 'book_page', 0 ) );
	if ( ! $page || 'publish' !== get_post_status( $page ) ) {
		return '';
	}
	return get_permalink( $page ) . ( $section ? '#book-' . sanitize_title( $section ) : '' );
}

/**
 * URL of the Member area page, or '' if none set.
 *
 * @return string
 */
function compound_account_url() {
	$page = absint( get_theme_mod( 'account_page', 0 ) );
	return ( $page && 'publish' === get_post_status( $page ) ) ? get_permalink( $page ) : '';
}

/**
 * Map an offering/enquiry type to a booking section.
 *
 * @param string $type Enquiry type slug.
 * @return string
 */
function compound_type_to_section( $type ) {
	$map = array(
		'gym'      => 'classes',
		'training' => 'training',
		'studio'   => 'studio',
	);
	return isset( $map[ $type ] ) ? $map[ $type ] : '';
}

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function compound_booking_customize( $wp_customize ) {
	$wp_customize->add_section(
		'compound_booking',
		array(
			'title'       => __( 'Booking, payments & login', 'the-compound' ),
			'panel'       => 'compound',
			'priority'    => 15,
			'description' => __( 'Install Amelia (bookings) and Paid Memberships Pro (logins + memberships) with PayFast or Yoco, then paste their shortcodes here. See BOOKING-SETUP.md in the theme folder.', 'the-compound' ),
		)
	);

	foreach ( array(
		'book_page'    => __( 'Book & join page', 'the-compound' ),
		'account_page' => __( 'Member area page', 'the-compound' ),
	) as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			$id,
			array(
				'label'       => $label,
				'section'     => 'compound_booking',
				'type'        => 'dropdown-pages',
				'description' => 'book_page' === $id
					? __( 'A page using the "Book & join" template. When set, every Book button goes here instead of the enquiry form.', 'the-compound' )
					: __( 'A page using the "Member area" template. Adds "Log in" to the header.', 'the-compound' ),
			)
		);
	}

	foreach ( compound_booking_sections() as $key => $section ) {
		$wp_customize->add_setting( "booking_{$key}_shortcode", array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			"booking_{$key}_shortcode",
			array(
				/* translators: %s: section name, e.g. Classes. */
				'label'   => sprintf( __( '%s — plugin shortcode', 'the-compound' ), $section['title'] . ' ' . $section['script'] ),
				'section' => 'compound_booking',
				'type'    => 'text',
				'description' => 'memberships' === $key ? __( 'e.g. [pmpro_levels]. Leave empty to hide this section.', 'the-compound' ) : __( 'e.g. [ameliacatalog] or [ameliabooking service=1]. Leave empty to hide.', 'the-compound' ),
			)
		);
	}

	$wp_customize->add_setting( 'account_shortcode', array( 'default' => '[pmpro_account]', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'account_shortcode',
		array(
			'label'   => __( 'Member area — account shortcode', 'the-compound' ),
			'section' => 'compound_booking',
			'type'    => 'text',
			'description' => __( 'Shown to logged-in members, e.g. [pmpro_account] and/or [ameliacustomerpanel].', 'the-compound' ),
		)
	);

	$wp_customize->add_setting( 'booking_demo', array( 'default' => false, 'sanitize_callback' => 'compound_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'booking_demo',
		array(
			'label'       => __( 'Demo mode (preview only)', 'the-compound' ),
			'section'     => 'compound_booking',
			'type'        => 'checkbox',
			'description' => __( 'Shows a clickable sample booking flow with sample prices. Takes no payments. Keep OFF on the live site.', 'the-compound' ),
		)
	);
}
add_action( 'customize_register', 'compound_booking_customize', 20 );

/**
 * Assets for the demo booking flow.
 */
function compound_booking_assets() {
	if ( compound_booking_demo() && ( is_page_template( 'template-book.php' ) || is_page_template( 'template-account.php' ) ) ) {
		wp_enqueue_script( 'compound-booking-demo', COMPOUND_URI . '/assets/js/booking-demo.js', array(), COMPOUND_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
}
add_action( 'wp_enqueue_scripts', 'compound_booking_assets' );
