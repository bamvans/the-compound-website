<?php
/**
 * Default content for every Customizer setting.
 *
 * Kept in one place so templates and the Customizer agree.
 *
 * @package The_Compound
 */

defined( 'ABSPATH' ) || exit;

/**
 * The six things The Compound offers, in display order.
 *
 * @return array<string, array<string, string>>
 */
function compound_offerings() {
	return array(
		'stay'      => array(
			'title'  => __( 'Stay', 'the-compound' ),
			'script' => __( 'Sea view', 'the-compound' ),
			'text'   => __( 'A 4-person sea view stay on Bazley Beach. Wake up to the ocean, fall asleep to it.', 'the-compound' ),
		),
		'gym'       => array(
			'title'  => __( 'Gym', 'the-compound' ),
			'script' => __( 'No skip days', 'the-compound' ),
			'text'   => __( 'Bags, pads, kettlebells, dumbbells and a full rack. Train like you mean it — holidays mean x2, not skip.', 'the-compound' ),
		),
		'studio'    => array(
			'title'  => __( 'Studio', 'the-compound' ),
			'script' => __( 'Shoot it', 'the-compound' ),
			'text'   => __( 'A clean, light-controlled studio for photographers, creators and brands. Book by the hour or the day.', 'the-compound' ),
		),
		'cafe'      => array(
			'title'  => __( 'Café', 'the-compound' ),
			'script' => __( 'Refuel', 'the-compound' ),
			'text'   => __( 'Coffee before the session, something good after it. Pull up a chair and stay a while.', 'the-compound' ),
		),
		'events'    => array(
			'title'  => __( 'Events', 'the-compound' ),
			'script' => __( 'Rooftop', 'the-compound' ),
			'text'   => __( 'Fight nights, rooftop sundowners, launches and private parties with the Indian Ocean as the backdrop.', 'the-compound' ),
		),
		'workshops' => array(
			'title'  => __( 'Workshops', 'the-compound' ),
			'script' => __( 'Learn more', 'the-compound' ),
			'text'   => __( 'Hands-on sessions with coaches, creators and makers. Small groups, real skills.', 'the-compound' ),
		),
	);
}

/**
 * The "Made for…" poster cards (themed getaways).
 *
 * @return array<int, array<string, string>>
 */
function compound_posters() {
	return array(
		1 => array(
			'big'    => __( 'Whale', 'the-compound' ),
			'script' => __( 'Watching', 'the-compound' ),
			'meta'   => __( 'Accommodates 12+', 'the-compound' ),
			'text'   => __( 'Watching for the blow? We’ve got the front-row seat. A private residence where every window is an invitation to look seaward.', 'the-compound' ),
		),
		2 => array(
			'big'    => __( 'Kite', 'the-compound' ),
			'script' => __( 'Boarders', 'the-compound' ),
			'meta'   => __( 'Accommodates 15+', 'the-compound' ),
			'text'   => __( 'Chasing wind? We’ve got the spot. Gym, pool, bonfire, a rooftop lounge and a garden big enough for the whole crew.', 'the-compound' ),
		),
		3 => array(
			'big'    => __( 'Fight', 'the-compound' ),
			'script' => __( 'Camp', 'the-compound' ),
			'meta'   => __( 'Teams & coaches', 'the-compound' ),
			'text'   => __( 'Train, eat, sleep, repeat. Bring your team for a training camp with the bags downstairs and the beach out front.', 'the-compound' ),
		),
	);
}

/**
 * Flat list of default values keyed by theme_mod name.
 *
 * @return array<string, mixed>
 */
function compound_defaults() {
	$defaults = array(
		// Brand / contact.
		'location_short'  => __( 'Bazley Beach', 'the-compound' ),
		'region_short'    => __( 'KZN', 'the-compound' ),
		'address'         => __( 'Bazley Beach, KwaZulu-Natal South Coast, South Africa', 'the-compound' ),
		'phone'           => '',
		'whatsapp'        => '',
		'email'           => '',
		'instagram'       => 'thecompoundkzn',
		'facebook_url'    => '',
		'tiktok_url'      => '',
		'booking_url'     => '',
		'booking_label'   => __( 'Enquire now', 'the-compound' ),
		'enquiry_email'   => '',
		'show_map'        => false,

		// Hero.
		'hero_image'      => '',
		'hero_eyebrow'    => __( 'South Coast Getaway', 'the-compound' ),
		'hero_title'      => __( 'The Compound', 'the-compound' ),
		'hero_script'     => __( 'by the sea', 'the-compound' ),
		'hero_text'       => __( 'A 4-person sea view stay with a gym, studio, café and rooftop — all under one roof on the KZN South Coast.', 'the-compound' ),
		'hero_cta2_label' => __( 'What’s on', 'the-compound' ),
		'hero_cta2_url'   => '#events',

		// Ticker.
		'ticker'          => __( 'Gym, Studio, Stay, Events, Rooftop, Café, Workshops', 'the-compound' ),

		// Offerings intro.
		'offer_title'     => __( 'Everything', 'the-compound' ),
		'offer_script'    => __( 'under one roof', 'the-compound' ),

		// Stay.
		'stay_image'      => '',
		'stay_title'      => __( 'Sea View', 'the-compound' ),
		'stay_script'     => __( 'Stay', 'the-compound' ),
		'stay_text'       => __( 'Our private residence sleeps four, with every window an invitation to look seaward. Guests get the gym, the rooftop lounge, the bonfire and the garden — so you can train hard, switch off and watch the whales roll past.', 'the-compound' ),
		'stay_features'   => __( "Sleeps 4\nSea views\nPrivate gym access\nRooftop lounge\nBonfire & garden\nMinutes from the beach", 'the-compound' ),

		// Posters.
		'posters_title'   => __( 'Made', 'the-compound' ),
		'posters_script'  => __( 'for your crew', 'the-compound' ),
		'posters_year'    => gmdate( 'Y' ),

		// Events.
		'events_title'    => __( 'What’s', 'the-compound' ),
		'events_script'   => __( 'on', 'the-compound' ),

		// Gallery.
		'gallery_title'     => __( 'Follow', 'the-compound' ),
		'gallery_script'    => __( 'the feed', 'the-compound' ),
		'gallery_shortcode' => '',

		// Contact.
		'contact_title'   => __( 'Enquire', 'the-compound' ),
		'contact_script'  => __( 'say hello', 'the-compound' ),
		'contact_text'    => __( 'Stays, studio slots, training sessions and events are all booked on request. Send us an enquiry and we’ll get back to you by email.', 'the-compound' ),

		// Footer.
		'footer_text'     => __( 'Gym · Studio · Stay · Events · Rooftop', 'the-compound' ),
	);

	foreach ( compound_offerings() as $key => $offer ) {
		$defaults[ "offer_{$key}_title" ]  = $offer['title'];
		$defaults[ "offer_{$key}_script" ] = $offer['script'];
		$defaults[ "offer_{$key}_text" ]   = $offer['text'];
		$defaults[ "offer_{$key}_image" ]  = '';
		$defaults[ "offer_{$key}_url" ]    = '';
	}

	foreach ( compound_posters() as $i => $poster ) {
		$defaults[ "poster_{$i}_big" ]    = $poster['big'];
		$defaults[ "poster_{$i}_script" ] = $poster['script'];
		$defaults[ "poster_{$i}_meta" ]   = $poster['meta'];
		$defaults[ "poster_{$i}_text" ]   = $poster['text'];
		$defaults[ "poster_{$i}_image" ]  = '';
		$defaults[ "poster_{$i}_url" ]    = '';
	}

	for ( $i = 1; $i <= 6; $i++ ) {
		$defaults[ "gallery_{$i}" ] = '';
	}

	return $defaults;
}

/**
 * Get a theme mod, falling back to the theme default.
 *
 * @param string $key Setting name.
 * @return mixed
 */
function compound_mod( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = compound_defaults();
	}
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}
