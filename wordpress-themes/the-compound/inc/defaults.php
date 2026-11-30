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
			'title'  => __( 'The House', 'the-compound' ),
			'script' => __( 'sleeps four', 'the-compound' ),
			'text'   => __( 'Linen, light and the sound of the sea. A private, sea-facing residence made for slow mornings and long evenings.', 'the-compound' ),
		),
		'events'    => array(
			'title'  => __( 'The Rooftop', 'the-compound' ),
			'script' => __( 'for sundowners', 'the-compound' ),
			'text'   => __( 'A lounge above the trees with the whole coastline in view. Golden hour, a fire and good company.', 'the-compound' ),
		),
		'cafe'      => array(
			'title'  => __( 'The Café', 'the-compound' ),
			'script' => __( 'downstairs', 'the-compound' ),
			'text'   => __( 'Proper coffee and something good to eat, a few steps from your door.', 'the-compound' ),
		),
		'studio'    => array(
			'title'  => __( 'The Studio', 'the-compound' ),
			'script' => __( 'for creatives', 'the-compound' ),
			'text'   => __( 'A bright, clean studio for shoots, content days and creative work. Available to guests and by request.', 'the-compound' ),
		),
		'gym'       => array(
			'title'  => __( 'Wellness', 'the-compound' ),
			'script' => __( 'move & restore', 'the-compound' ),
			'text'   => __( 'A private, fully kitted gym for the mornings you feel like moving — and the garden for the ones you don’t.', 'the-compound' ),
		),
		'workshops' => array(
			'title'  => __( 'Gatherings', 'the-compound' ),
			'script' => __( 'small & curated', 'the-compound' ),
			'text'   => __( 'Long-table lunches, workshops and private celebrations, hosted with care.', 'the-compound' ),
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
			'script' => __( 'season', 'the-compound' ),
			'meta'   => __( 'June – November', 'the-compound' ),
			'text'   => __( 'Every window is an invitation to look seaward. Coffee in hand, front-row seats to the migration.', 'the-compound' ),
		),
		2 => array(
			'big'    => __( 'Kite', 'the-compound' ),
			'script' => __( 'season', 'the-compound' ),
			'meta'   => __( 'For the wind chasers', 'the-compound' ),
			'text'   => __( 'Days on the water, evenings by the fire. Rinse, refuel at the café and watch the sun drop from the rooftop.', 'the-compound' ),
		),
		3 => array(
			'big'    => __( 'Long', 'the-compound' ),
			'script' => __( 'weekends', 'the-compound' ),
			'meta'   => __( 'Celebrations & retreats', 'the-compound' ),
			'text'   => __( 'Birthdays, small retreats and slow weekends away with the people you love most.', 'the-compound' ),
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
		'booking_label'   => __( 'Enquire to stay', 'the-compound' ),
		'enquiry_email'   => '',
		'show_map'        => false,

		// Hero.
		'hero_image'      => '',
		'hero_eyebrow'    => __( 'Bazley Beach · KZN South Coast', 'the-compound' ),
		'hero_title'      => __( 'A private retreat', 'the-compound' ),
		'hero_script'     => __( 'by the sea', 'the-compound' ),
		'hero_text'       => __( 'A sea-view house for four, with a café downstairs, a private studio and a rooftop made for sundowners.', 'the-compound' ),
		'hero_cta2_label' => __( 'Explore the house', 'the-compound' ),
		'hero_cta2_url'   => '#stay',

		// Ticker.
		'ticker'          => __( 'Sea views, Rooftop sundowners, Café downstairs, Private studio, Wellness, Gatherings', 'the-compound' ),

		// Intro statement.
		'intro_text'      => __( 'Slow mornings, salt air and a house that has everything you need — so you never have to leave. Unless it’s for the beach.', 'the-compound' ),

		// Offerings intro.
		'offer_title'     => __( 'Everything', 'the-compound' ),
		'offer_script'    => __( 'under one roof', 'the-compound' ),

		// Stay.
		'stay_image'      => '',
		'stay_title'      => __( 'The house', 'the-compound' ),
		'stay_script'     => __( 'by the sea', 'the-compound' ),
		'stay_text'       => __( 'A private residence for four, where every window is an invitation to look seaward. Days drift between the garden, the café and the beach; evenings belong to the rooftop and the fire.', 'the-compound' ),
		'stay_features'   => __( "Sleeps 4\nSea-facing views\nRooftop lounge\nFire pit & garden\nCafé on site\nPrivate studio & gym", 'the-compound' ),

		// Posters.
		'posters_title'   => __( 'Ways', 'the-compound' ),
		'posters_script'  => __( 'to stay', 'the-compound' ),
		'posters_year'    => gmdate( 'Y' ),

		// Events.
		'events_title'    => __( 'Gatherings', 'the-compound' ),
		'events_script'   => __( '& workshops', 'the-compound' ),

		// Gallery.
		'gallery_title'     => __( 'Moments', 'the-compound' ),
		'gallery_script'    => __( 'from the coast', 'the-compound' ),
		'gallery_shortcode' => '',

		// Contact.
		'contact_title'   => __( 'Come', 'the-compound' ),
		'contact_script'  => __( 'stay with us', 'the-compound' ),
		'contact_text'    => __( 'Stays, studio days and gatherings are all booked on request. Tell us a little about your plans and we’ll reply personally by email.', 'the-compound' ),

		// Footer.
		'footer_text'     => __( 'Stay · Café · Studio · Rooftop · Gatherings', 'the-compound' ),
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
