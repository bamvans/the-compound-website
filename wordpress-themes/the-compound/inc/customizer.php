<?php
/**
 * Customizer: everything on the home page is editable under
 * Appearance → Customize → The Compound.
 *
 * @package The_Compound
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function compound_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize an attachment ID.
 *
 * @param mixed $value Raw value.
 * @return int|string
 */
function compound_sanitize_image( $value ) {
	return is_numeric( $value ) ? absint( $value ) : '';
}

/**
 * Sanitize a URL or in-page anchor (#events).
 *
 * @param string $value Raw value.
 * @return string
 */
function compound_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( '#' === $value[0] ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}
	return esc_url_raw( $value );
}

/**
 * Register panel, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function compound_customize_register( $wp_customize ) {
	$defaults = compound_defaults();

	$add = function ( $id, $section, $label, $type = 'text', $extra = array() ) use ( $wp_customize, $defaults ) {
		$sanitize = array(
			'text'     => 'sanitize_text_field',
			'textarea' => 'sanitize_textarea_field',
			'url'      => 'compound_sanitize_link',
			'email'    => 'sanitize_email',
			'checkbox' => 'compound_sanitize_checkbox',
			'image'    => 'compound_sanitize_image',
		);
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : '',
				'sanitize_callback' => $sanitize[ $type ],
				'transport'         => 'refresh',
			)
		);
		if ( 'image' === $type ) {
			$wp_customize->add_control(
				new WP_Customize_Media_Control(
					$wp_customize,
					$id,
					array_merge(
						array(
							'label'     => $label,
							'section'   => $section,
							'mime_type' => 'image',
						),
						$extra
					)
				)
			);
			return;
		}
		$wp_customize->add_control(
			$id,
			array_merge(
				array(
					'label'   => $label,
					'section' => $section,
					'type'    => 'url' === $type ? 'text' : $type,
				),
				$extra
			)
		);
	};

	$wp_customize->add_panel(
		'compound',
		array(
			'title'       => __( 'The Compound', 'the-compound' ),
			'description' => __( 'Edit every section of the home page. Leave a field empty to hide it where that makes sense.', 'the-compound' ),
			'priority'    => 30,
		)
	);

	$sections = array(
		'compound_contact'  => __( 'Contact & booking', 'the-compound' ),
		'compound_hero'     => __( 'Hero', 'the-compound' ),
		'compound_offer'    => __( 'What we offer', 'the-compound' ),
		'compound_stay'     => __( 'Accommodation (optional)', 'the-compound' ),
		'compound_posters'  => __( 'Made for… posters', 'the-compound' ),
		'compound_events'   => __( 'Events section', 'the-compound' ),
		'compound_gallery'  => __( 'Gallery / Instagram', 'the-compound' ),
		'compound_footer'   => __( 'Contact section & footer', 'the-compound' ),
	);
	$priority = 10;
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title'    => $title,
				'panel'    => 'compound',
				'priority' => $priority,
			)
		);
		$priority += 10;
	}

	// Contact & booking.
	$s = 'compound_contact';
	$add( 'enquiry_email', $s, __( 'Send enquiries to (email)', 'the-compound' ), 'email', array( 'description' => __( 'Enquiry form submissions are emailed here and saved under Dashboard → Enquiries. Defaults to the email below, then the site admin email.', 'the-compound' ) ) );
	$add( 'booking_label', $s, __( 'Main button label', 'the-compound' ) );
	$add( 'booking_url', $s, __( 'External booking link (optional)', 'the-compound' ), 'url', array( 'description' => __( 'Leave empty to send every button to the enquiry form. Only set this if they start using Airbnb, LekkeSlaap etc.', 'the-compound' ) ) );
	$add( 'whatsapp', $s, __( 'WhatsApp number', 'the-compound' ), 'text', array( 'description' => __( 'e.g. 082 123 4567 or +27 82 123 4567', 'the-compound' ) ) );
	$add( 'phone', $s, __( 'Phone', 'the-compound' ) );
	$add( 'email', $s, __( 'Email', 'the-compound' ), 'email' );
	$add( 'instagram', $s, __( 'Instagram handle', 'the-compound' ) );
	$add( 'facebook_url', $s, __( 'Facebook URL', 'the-compound' ), 'url' );
	$add( 'tiktok_url', $s, __( 'TikTok URL', 'the-compound' ), 'url' );
	$add( 'location_short', $s, __( 'Location (short, for poster rows)', 'the-compound' ) );
	$add( 'region_short', $s, __( 'Region (short)', 'the-compound' ) );
	$add( 'address', $s, __( 'Full address', 'the-compound' ), 'textarea' );
	$add( 'show_map', $s, __( 'Show map in contact section', 'the-compound' ), 'checkbox' );

	// Hero.
	$s = 'compound_hero';
	$add( 'hero_image', $s, __( 'Background image', 'the-compound' ), 'image', array( 'description' => __( 'Landscape, at least 2000px wide. The sea view or the gym works best.', 'the-compound' ) ) );
	$add( 'hero_eyebrow', $s, __( 'Small line above title', 'the-compound' ) );
	$add( 'hero_title', $s, __( 'Title', 'the-compound' ) );
	$add( 'hero_script', $s, __( 'Script line', 'the-compound' ) );
	$add( 'hero_text', $s, __( 'Intro text', 'the-compound' ), 'textarea' );
	$add( 'hero_cta2_label', $s, __( 'Second button label', 'the-compound' ) );
	$add( 'hero_cta2_url', $s, __( 'Second button link', 'the-compound' ), 'url' );
	$add( 'hero_facts', $s, __( 'Facts under the hero (comma separated)', 'the-compound' ) );
	$add( 'ticker', $s, __( 'Scrolling line of words (comma separated, empty to hide)', 'the-compound' ) );
	$add( 'intro_text', $s, __( 'Intro statement under the hero (empty to hide)', 'the-compound' ), 'textarea' );

	// Offerings.
	$s = 'compound_offer';
	$add( 'offer_title', $s, __( 'Section title', 'the-compound' ) );
	$add( 'offer_script', $s, __( 'Section script line', 'the-compound' ) );
	foreach ( compound_offerings() as $key => $offer ) {
		/* translators: %s: offering name, e.g. Gym. */
		$label = sprintf( __( '%s card', 'the-compound' ), $offer['title'] );
		$add( "offer_{$key}_title", $s, $label . ' — ' . __( 'title', 'the-compound' ) );
		$add( "offer_{$key}_script", $s, $label . ' — ' . __( 'script word', 'the-compound' ) );
		$add( "offer_{$key}_text", $s, $label . ' — ' . __( 'text', 'the-compound' ), 'textarea' );
		$add( "offer_{$key}_image", $s, $label . ' — ' . __( 'image', 'the-compound' ), 'image' );
		$add( "offer_{$key}_url", $s, $label . ' — ' . __( 'link (optional)', 'the-compound' ), 'url' );
	}

	// Stay.
	$s = 'compound_stay';
	$add( 'stay_image', $s, __( 'Image', 'the-compound' ), 'image' );
	$add( 'stay_title', $s, __( 'Title (fill in to show this section)', 'the-compound' ) );
	$add( 'stay_script', $s, __( 'Script word', 'the-compound' ) );
	$add( 'stay_text', $s, __( 'Text', 'the-compound' ), 'textarea' );
	$add( 'stay_features', $s, __( 'Features (one per line)', 'the-compound' ), 'textarea' );

	// Train.
	$wp_customize->add_section( 'compound_train', array( 'title' => __( 'Train (gym section)', 'the-compound' ), 'panel' => 'compound', 'priority' => 45 ) );
	$s = 'compound_train';
	$add( 'train_image', $s, __( 'Image', 'the-compound' ), 'image' );
	$add( 'train_title', $s, __( 'Title (empty to hide section)', 'the-compound' ) );
	$add( 'train_script', $s, __( 'Script word', 'the-compound' ) );
	$add( 'train_text', $s, __( 'Text', 'the-compound' ), 'textarea' );
	$add( 'train_list', $s, __( 'Kit list (one per line)', 'the-compound' ), 'textarea' );

	// Ways to train.
	$wp_customize->add_section( 'compound_plans', array( 'title' => __( 'Ways to train', 'the-compound' ), 'panel' => 'compound', 'priority' => 46 ) );
	$s = 'compound_plans';
	$add( 'plans_title', $s, __( 'Section title', 'the-compound' ) );
	$add( 'plans_script', $s, __( 'Section script line', 'the-compound' ) );
	$add( 'plans_text', $s, __( 'Intro text', 'the-compound' ), 'textarea' );
	foreach ( array_keys( compound_plans() ) as $i ) {
		/* translators: %d: card number. */
		$label = sprintf( __( 'Card %d', 'the-compound' ), $i );
		$add( "plan_{$i}_title", $s, $label . ' — ' . __( 'title (empty to hide)', 'the-compound' ) );
		$add( "plan_{$i}_text", $s, $label . ' — ' . __( 'text', 'the-compound' ), 'textarea' );
		$add( "plan_{$i}_price", $s, $label . ' — ' . __( 'price line', 'the-compound' ) );
	}

	// Posters.
	$s = 'compound_posters';
	$add( 'posters_title', $s, __( 'Section title', 'the-compound' ) );
	$add( 'posters_script', $s, __( 'Section script line', 'the-compound' ) );
	$add( 'posters_year', $s, __( 'Year shown on posters', 'the-compound' ) );
	foreach ( compound_posters() as $i => $poster ) {
		/* translators: %d: poster number. */
		$label = sprintf( __( 'Poster %d', 'the-compound' ), $i );
		$add( "poster_{$i}_big", $s, $label . ' — ' . __( 'big word', 'the-compound' ), 'text', array( 'description' => __( 'Leave empty to hide this poster.', 'the-compound' ) ) );
		$add( "poster_{$i}_script", $s, $label . ' — ' . __( 'script word', 'the-compound' ) );
		$add( "poster_{$i}_meta", $s, $label . ' — ' . __( 'middle tag (e.g. Accommodates 12+)', 'the-compound' ) );
		$add( "poster_{$i}_text", $s, $label . ' — ' . __( 'text', 'the-compound' ), 'textarea' );
		$add( "poster_{$i}_image", $s, $label . ' — ' . __( 'background image', 'the-compound' ), 'image' );
		$add( "poster_{$i}_url", $s, $label . ' — ' . __( 'link (optional)', 'the-compound' ), 'url' );
	}

	// Events.
	$s = 'compound_events';
	$add( 'events_title', $s, __( 'Section title', 'the-compound' ), 'text', array( 'description' => __( 'Add events under Events & Workshops in the dashboard. The next three upcoming ones show here.', 'the-compound' ) ) );
	$add( 'events_script', $s, __( 'Section script line', 'the-compound' ) );

	// Gallery.
	$s = 'compound_gallery';
	$add( 'gallery_title', $s, __( 'Section title', 'the-compound' ) );
	$add( 'gallery_script', $s, __( 'Section script line', 'the-compound' ) );
	$add( 'gallery_shortcode', $s, __( 'Instagram feed shortcode (optional)', 'the-compound' ), 'text', array( 'description' => __( 'e.g. [instagram-feed] from the Smash Balloon plugin. If set, it replaces the six images below.', 'the-compound' ) ) );
	for ( $i = 1; $i <= 6; $i++ ) {
		/* translators: %d: image number. */
		$add( "gallery_{$i}", $s, sprintf( __( 'Image %d', 'the-compound' ), $i ), 'image' );
	}

	// Contact section & footer.
	$s = 'compound_footer';
	$add( 'contact_title', $s, __( 'Contact title', 'the-compound' ) );
	$add( 'contact_script', $s, __( 'Contact script line', 'the-compound' ) );
	$add( 'contact_text', $s, __( 'Contact text', 'the-compound' ), 'textarea' );
	$add( 'footer_text', $s, __( 'Footer tagline', 'the-compound' ) );
}
add_action( 'customize_register', 'compound_customize_register' );
