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
		'gym'       => array(
			'title'  => __( 'Gym', 'the-compound' ),
			'script' => __( 'No skip days', 'the-compound' ),
			'text'   => __( 'Boxing and strength under the hex lights — bags, pads, kettlebells and a full rack.', 'the-compound' ),
		),
		'cafe'      => array(
			'title'  => __( 'Café', 'the-compound' ),
			'script' => __( 'Refuel', 'the-compound' ),
			'text'   => __( 'Coffee before the session, something good after it. Open to members and the neighbourhood.', 'the-compound' ),
		),
		'studio'    => array(
			'title'  => __( 'Studio', 'the-compound' ),
			'script' => __( 'Shoot it', 'the-compound' ),
			'text'   => __( 'A clean, light-controlled photo studio for portraits, brands and content days. Hire by the hour.', 'the-compound' ),
		),
		'events'    => array(
			'title'  => __( 'Events', 'the-compound' ),
			'script' => __( 'Fight night', 'the-compound' ),
			'text'   => __( 'Fight nights, launches and parties. Bring the crowd — we’ll bring the ring lights.', 'the-compound' ),
		),
		'workshops' => array(
			'title'  => __( 'Workshops', 'the-compound' ),
			'script' => __( 'Learn more', 'the-compound' ),
			'text'   => __( 'Hands-on sessions with coaches, photographers and creators. Small groups, real skills.', 'the-compound' ),
		),
		'rooftop'   => array(
			'title'  => __( 'Rooftop', 'the-compound' ),
			'script' => __( 'Sundowners', 'the-compound' ),
			'text'   => __( 'A rooftop with sea views for sundowners, private functions and post-session cool-downs.', 'the-compound' ),
		),
	);
}

/**
 * "Ways to train" cards.
 *
 * @return array<int, array<string, string>>
 */
function compound_plans() {
	return array(
		1 => array(
			'title' => __( 'Drop-in session', 'the-compound' ),
			'text'  => __( 'Visiting or just trying us out? Book a single session and train under the hex lights.', 'the-compound' ),
			'price' => __( 'Price on request', 'the-compound' ),
		),
		2 => array(
			'title' => __( 'Membership', 'the-compound' ),
			'text'  => __( 'Open gym access, classes and member perks at the café. Train as often as you like.', 'the-compound' ),
			'price' => __( 'Price on request', 'the-compound' ),
		),
		3 => array(
			'title' => __( 'Personal training', 'the-compound' ),
			'text'  => __( 'One-on-one strength and boxing coaching, built around your goals.', 'the-compound' ),
			'price' => __( 'Price on request', 'the-compound' ),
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
			'big'    => __( 'Training', 'the-compound' ),
			'script' => __( 'Camp', 'the-compound' ),
			'meta'   => __( 'Teams & coaches', 'the-compound' ),
			'text'   => __( 'Train, eat, sleep, repeat. Bring the team — the bags are downstairs and the beach is out front.', 'the-compound' ),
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
		'booking_label'   => __( 'Book a session', 'the-compound' ),
		'enquiry_email'   => '',
		'show_map'        => false,

		// Hero.
		'hero_image'      => '',
		'hero_eyebrow'    => __( 'Gym · Café · Studio', 'the-compound' ),
		'hero_title'      => __( 'The Compound', 'the-compound' ),
		'hero_script'     => __( 'South Coast', 'the-compound' ),
		'hero_text'       => __( 'A boxing and strength gym with a café, photo studio and rooftop events space — all under one roof on the KZN South Coast.', 'the-compound' ),
		'hero_cta2_label' => __( 'What’s on', 'the-compound' ),
		'hero_cta2_url'   => '#events',
		'hero_facts'      => __( 'Boxing & strength gym, Café, Photo studio, Rooftop events', 'the-compound' ),

		// Ticker.
		'ticker'          => __( 'Gym, Studio, Café, Events, Rooftop, Workshops', 'the-compound' ),

		// Intro statement.
		'intro_text'      => __( 'Train under the hex lights, refuel at the café, shoot in the studio and end the day on the rooftop — all at one address.', 'the-compound' ),

		// Train (gym feature).
		'train_image'     => '',
		'train_title'     => __( 'Train', 'the-compound' ),
		'train_script'    => __( 'with us', 'the-compound' ),
		'train_text'      => __( 'Holidays mean x2, not ‘skip’. Our gym is built for fighters and lifters alike — padded floors, heavy bags and the hex lights overhead. Coaching for every level, from first-timers to fight camp.', 'the-compound' ),
		'train_list'      => __( "Heavy bags & pads\nKettlebells & dumbbells\nRack, bench & plates\nBoxing coaching on request", 'the-compound' ),

		// Offerings intro.
		'offer_title'     => __( 'Everything', 'the-compound' ),
		'offer_script'    => __( 'under one roof', 'the-compound' ),

		// Stay.
		'stay_image'      => '',
		'stay_title'      => '', // Optional: set to show the accommodation section.
		'stay_script'     => __( 'Stay', 'the-compound' ),
		'stay_text'       => __( 'Our private residence sleeps four, with every window an invitation to look seaward. Guests get the gym, the rooftop lounge, the bonfire and the garden — train hard, switch off and watch the whales roll past.', 'the-compound' ),
		'stay_features'   => __( "Sleeps 4\nSea views\nRooftop lounge\nBonfire & garden\nGym access\nMinutes from the beach", 'the-compound' ),

		// Ways to train.
		'plans_title'     => __( 'Ways', 'the-compound' ),
		'plans_script'    => __( 'to train', 'the-compound' ),
		'plans_text'      => __( 'Drop in, join up or get coached one-on-one. Everything is booked on request.', 'the-compound' ),

		// Posters (optional; empty by default).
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
		'contact_title'   => __( 'Get', 'the-compound' ),
		'contact_script'  => __( 'in touch', 'the-compound' ),
		'contact_text'    => __( 'Memberships, sessions, studio hire and events are all booked on request. Send us an enquiry and we’ll get back to you by email.', 'the-compound' ),

		// Footer.
		'footer_text'     => __( 'Gym · Studio · Café · Events · Rooftop', 'the-compound' ),
	);

	foreach ( compound_offerings() as $key => $offer ) {
		$defaults[ "offer_{$key}_title" ]  = $offer['title'];
		$defaults[ "offer_{$key}_script" ] = $offer['script'];
		$defaults[ "offer_{$key}_text" ]   = $offer['text'];
		$defaults[ "offer_{$key}_image" ]  = '';
		$defaults[ "offer_{$key}_url" ]    = '';
	}

	foreach ( compound_plans() as $i => $plan ) {
		$defaults[ "plan_{$i}_title" ] = $plan['title'];
		$defaults[ "plan_{$i}_text" ]  = $plan['text'];
		$defaults[ "plan_{$i}_price" ] = $plan['price'];
	}

	foreach ( compound_posters() as $i => $poster ) {
		$defaults[ "poster_{$i}_big" ]    = ''; // Hidden until filled in; see compound_posters() for example copy.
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
