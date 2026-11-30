<?php
/**
 * Small rendering helpers used across templates.
 *
 * @package The_Compound
 */

defined( 'ABSPATH' ) || exit;

/**
 * The circular "GYM · STUDIO · STAY · EVENTS · ROOFTOP" badge, drawn in SVG.
 *
 * @param array $args { size: int px, spin: bool, class: string }.
 */
function compound_badge( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'size'  => 96,
			'spin'  => false,
			'class' => '',
		)
	);
	$id    = wp_unique_id( 'badge-path-' );
	$words = apply_filters(
		'compound_badge_words',
		array( 'GYM', 'STUDIO', 'STAY', 'EVENTS', 'ROOFTOP' )
	);
	$class = trim( 'compound-badge ' . ( $args['spin'] ? 'is-spinning ' : '' ) . $args['class'] );
	?>
	<svg class="<?php echo esc_attr( $class ); ?>" width="<?php echo (int) $args['size']; ?>" height="<?php echo (int) $args['size']; ?>" viewBox="0 0 200 200" role="img" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<circle cx="100" cy="100" r="98" fill="#0d0d0e"/>
		<defs><path id="<?php echo esc_attr( $id ); ?>" d="M100,100 m-72,0 a72,72 0 1,1 144,0 a72,72 0 1,1 -144,0"/></defs>
		<g class="compound-badge__ring">
			<text fill="var(--c-brand, #e8401c)" font-family="Anton, Impact, sans-serif" font-size="27" letter-spacing="1.5">
				<textPath href="#<?php echo esc_attr( $id ); ?>" textLength="440" lengthAdjust="spacing"><?php echo esc_html( implode( ' · ', $words ) . ' ·' ); ?></textPath>
			</text>
		</g>
		<g fill="var(--c-brand, #e8401c)" transform="translate(100 100)">
			<?php for ( $i = 0; $i < 4; $i++ ) : ?>
				<rect x="-4.5" y="-30" width="9" height="60" rx="1.5" transform="rotate(<?php echo (int) ( $i * 45 ); ?>)"/>
			<?php endfor; ?>
		</g>
	</svg>
	<?php
}

/**
 * Site logo: custom logo if uploaded, otherwise the SVG badge + wordmark.
 */
function compound_site_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<?php compound_badge( array( 'size' => 50 ) ); ?>
		<span class="site-logo__word"><?php bloginfo( 'name' ); ?></span>
	</a>
	<?php
}

/**
 * The asterisk from their logo, as a small inline mark.
 *
 * @param string $class Extra class.
 * @return string
 */
function compound_mark( $class = '' ) {
	$bars = '';
	for ( $i = 0; $i < 4; $i++ ) {
		$bars .= '<rect x="-2.2" y="-11" width="4.4" height="22" rx="1" transform="rotate(' . ( $i * 45 ) . ')"/>';
	}
	return '<svg class="' . esc_attr( trim( 'compound-mark ' . $class ) ) . '" width="22" height="22" viewBox="-12 -12 24 24" aria-hidden="true" focusable="false"><g fill="currentColor">' . $bars . '</g></svg>';
}

/**
 * Two-part section heading: condensed caps + red script, like the IG posters.
 *
 * @param string $big    Display word(s).
 * @param string $script Script word(s).
 * @param string $tag    Heading tag.
 * @param string $class  Extra class.
 */
function compound_heading( $big, $script = '', $tag = 'h2', $class = '' ) {
	$tag = in_array( $tag, array( 'h1', 'h2', 'h3' ), true ) ? $tag : 'h2';
	printf(
		'<%1$s class="%2$s"><span class="display">%3$s</span>%4$s</%1$s>',
		esc_html( $tag ),
		esc_attr( trim( 'compound-heading ' . $class ) ),
		esc_html( $big ),
		$script ? ' <span class="script">' . esc_html( $script ) . '</span>' : ''
	);
}

/**
 * Poster-style metadata row: "Bazley Beach — Sleeps 4 — KZN".
 *
 * @param string $middle Middle item.
 */
function compound_meta_row( $middle = '' ) {
	$items = array_filter(
		array(
			compound_mod( 'location_short' ),
			$middle,
			compound_mod( 'region_short' ),
		)
	);
	echo '<div class="meta-row">';
	foreach ( $items as $item ) {
		echo '<span>' . esc_html( $item ) . '</span>';
	}
	echo '</div>';
}

/**
 * Output an image stored as an attachment ID in a theme mod.
 * Falls back to a branded placeholder so the layout never looks empty.
 *
 * @param mixed  $attachment_id Attachment ID (or URL for back-compat).
 * @param string $size          Image size.
 * @param string $class         Class for the img / placeholder.
 * @param string $label         Placeholder label.
 * @param string $variant       Placeholder look: sea, bush, house or gym.
 */
function compound_image( $attachment_id, $size = 'large', $class = '', $label = '', $variant = '' ) {
	if ( is_numeric( $attachment_id ) && (int) $attachment_id > 0 ) {
		$html = wp_get_attachment_image( (int) $attachment_id, $size, false, array( 'class' => $class, 'loading' => 'lazy' ) );
		if ( $html ) {
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}
	} elseif ( is_string( $attachment_id ) && filter_var( $attachment_id, FILTER_VALIDATE_URL ) ) {
		printf( '<img class="%s" src="%s" alt="" loading="lazy">', esc_attr( $class ), esc_url( $attachment_id ) );
		return;
	}
	$variants = array( 'sea', 'bush', 'house' );
	if ( ! $variant ) {
		$variant = $variants[ abs( crc32( (string) $label . $class ) ) % 3 ];
	}
	printf(
		'<div class="placeholder placeholder--%1$s %2$s" role="img" aria-label="%3$s"><span class="placeholder__sun"></span><span class="placeholder__sea"></span>%4$s</div>',
		esc_attr( $variant ),
		esc_attr( $class ),
		esc_attr( $label ? $label : __( 'Photo coming soon', 'the-compound' ) ),
		$label ? '<span class="placeholder__label">' . esc_html( $label ) . '</span>' : ''
	);
}

/**
 * Instagram profile URL.
 *
 * @return string
 */
function compound_instagram_url() {
	$handle = ltrim( (string) compound_mod( 'instagram' ), '@' );
	return $handle ? 'https://www.instagram.com/' . rawurlencode( $handle ) . '/' : '';
}

/**
 * WhatsApp click-to-chat URL.
 *
 * @return string
 */
function compound_whatsapp_url() {
	$number = preg_replace( '/\D+/', '', (string) compound_mod( 'whatsapp' ) );
	if ( ! $number ) {
		return '';
	}
	// Local SA numbers (0xx...) → international 27xx...
	if ( 0 === strpos( $number, '0' ) ) {
		$number = '27' . substr( $number, 1 );
	}
	return 'https://wa.me/' . $number;
}

/**
 * Primary call-to-action URL: an external booking link if one is set,
 * otherwise the enquiry form with the given type pre-selected.
 *
 * @param string $type Enquiry type slug.
 * @return string
 */
function compound_booking_url( $type = 'gym' ) {
	$url = compound_mod( 'booking_url' );
	// Types with an online booking section (classes, PT, studio) go to the
	// Book page; everything else (café, events, rooftop…) stays an enquiry.
	if ( ! $url && function_exists( 'compound_book_page_url' ) && compound_type_to_section( $type ) ) {
		$url = compound_book_page_url( compound_type_to_section( $type ) );
	}
	return $url ? $url : compound_enquiry_url( $type );
}

/**
 * Inline SVG icons.
 *
 * @param string $name Icon name.
 * @return string
 */
function compound_icon( $name ) {
	$icons = array(
		'instagram' => '<path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 3.9 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zm0 4.7a5.1 5.1 0 1 0 0 10.2 5.1 5.1 0 0 0 0-10.2zm0 8.4a3.3 3.3 0 1 1 0-6.6 3.3 3.3 0 0 1 0 6.6zm5.3-9.8a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/>',
		'facebook'  => '<path d="M14 8V6.2c0-.8.2-1.2 1.4-1.2H17V2h-2.6C11.4 2 10 3.5 10 6v2H8v3h2v11h4V11h2.7l.3-3h-3z"/>',
		'tiktok'    => '<path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.2v12.4a2.6 2.6 0 1 1-2.6-2.6c.3 0 .5 0 .8.1V9.6a5.9 5.9 0 1 0 5 5.8V9.1a7.4 7.4 0 0 0 4.3 1.4V7.3a4.3 4.3 0 0 1-3.2-1.5z"/>',
		'whatsapp'  => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-3.3-.8-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .5l-.3.5-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.6 2 1.1 1 2 1.3 2.3 1.4.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.6-.1l2 .9c.3.1.5.2.5.3.1.2.1.7-.1 1.2z"/>',
		'arrow'     => '<path d="M13.2 5.3 19.9 12l-6.7 6.7-1.4-1.4 4.3-4.3H4v-2h12.1l-4.3-4.3z"/>',
		'pin'       => '<path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>',
		'mail'      => '<path d="M3 5h18v14H3V5zm9 7.2L5 7.4V17h14V7.4l-7 4.8zM6.4 7l5.6 3.8L17.6 7H6.4z"/>',
		'phone'     => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/>',
		'calendar'  => '<path d="M7 2h2v2h6V2h2v2h3v18H4V4h3V2zm11 8H6v10h12V10z"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon icon-' . esc_attr( $name ) . '" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/**
 * Social links list.
 *
 * @param string $class Wrapper class.
 */
function compound_social_links( $class = 'social' ) {
	$links = array_filter(
		array(
			'instagram' => compound_instagram_url(),
			'facebook'  => compound_mod( 'facebook_url' ),
			'tiktok'    => compound_mod( 'tiktok_url' ),
			'whatsapp'  => compound_whatsapp_url(),
		)
	);
	if ( ! $links ) {
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $links as $network => $url ) {
		printf(
			'<li><a href="%1$s" target="_blank" rel="noopener"><span class="screen-reader-text">%2$s</span>%3$s</a></li>',
			esc_url( $url ),
			esc_html( ucfirst( $network ) ),
			compound_icon( $network ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
	echo '</ul>';
}

/**
 * Post meta line for journal posts.
 */
function compound_posted_on() {
	printf(
		'<time class="entry-date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Fallback for the primary menu when none is assigned: anchor links to the
 * front-page sections.
 */
function compound_menu_fallback() {
	$items = array(
		'#train'         => __( 'Gym', 'the-compound' ),
		'#train-with-us' => __( 'Train with us', 'the-compound' ),
		'#offer'         => __( 'Café & Studio', 'the-compound' ),
		'#events'        => __( 'Events', 'the-compound' ),
		'#contact'       => __( 'Contact', 'the-compound' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $hash => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/' . $hash ) ), esc_html( $label ) );
	}
	echo '</ul>';
}
