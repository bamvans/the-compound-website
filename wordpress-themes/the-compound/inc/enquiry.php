<?php
/**
 * Enquiry form: no plugin needed.
 *
 * Visitors send an enquiry (stay, gym, studio, café, event, workshop…); it is
 * emailed to the address set in the Customizer and also saved under
 * Dashboard → Enquiries, so nothing is lost if email delivery fails.
 *
 * @package The_Compound
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enquiry types shown in the dropdown, keyed by slug.
 *
 * @return array<string, string>
 */
function compound_enquiry_types() {
	return apply_filters(
		'compound_enquiry_types',
		array(
			'gym'       => __( 'Gym — drop-in or membership', 'the-compound' ),
			'training'  => __( 'Personal training / boxing coaching', 'the-compound' ),
			'studio'    => __( 'Studio hire', 'the-compound' ),
			'cafe'      => __( 'Café', 'the-compound' ),
			'events'    => __( 'Event or rooftop booking', 'the-compound' ),
			'workshops' => __( 'Workshop', 'the-compound' ),
			'rooftop'   => __( 'Rooftop', 'the-compound' ),
			'other'     => __( 'Something else', 'the-compound' ),
		)
	);
}

/**
 * Private post type that keeps a copy of every enquiry.
 */
function compound_register_enquiries() {
	register_post_type(
		'compound_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'the-compound' ),
				'singular_name' => __( 'Enquiry', 'the-compound' ),
				'all_items'     => __( 'All enquiries', 'the-compound' ),
				'edit_item'     => __( 'Enquiry', 'the-compound' ),
				'not_found'     => __( 'No enquiries yet', 'the-compound' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 6,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'compound_register_enquiries' );

/**
 * Where enquiries are emailed.
 *
 * @return string
 */
function compound_enquiry_recipient() {
	$to = compound_mod( 'enquiry_email' );
	if ( ! $to || ! is_email( $to ) ) {
		$to = compound_mod( 'email' );
	}
	if ( ! $to || ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}
	return $to;
}

/**
 * Render the form.
 */
function compound_enquiry_form() {
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$type   = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$about  = isset( $_GET['about'] ) ? sanitize_text_field( wp_unslash( $_GET['about'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$types  = compound_enquiry_types();
	?>
	<div class="enquiry" id="enquire">
		<?php if ( 'sent' === $status ) : ?>
			<div class="enquiry__notice enquiry__notice--ok" role="status">
				<strong><?php esc_html_e( 'Thanks — we’ve got your enquiry.', 'the-compound' ); ?></strong>
				<?php esc_html_e( 'We’ll be in touch by email shortly.', 'the-compound' ); ?>
			</div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="enquiry__notice enquiry__notice--error" role="alert">
				<?php esc_html_e( 'Please fill in your name, a valid email and a message, then try again.', 'the-compound' ); ?>
			</div>
		<?php endif; ?>

		<form class="enquiry__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="compound_enquiry">
			<?php wp_nonce_field( 'compound_enquiry', 'compound_enquiry_nonce' ); ?>
			<input type="hidden" name="return" value="<?php echo esc_url( is_singular() && ! is_front_page() ? get_permalink() : home_url( '/' ) ); ?>">

			<div class="enquiry__hp" aria-hidden="true">
				<label><?php esc_html_e( 'Leave this empty', 'the-compound' ); ?> <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
			</div>

			<div class="field field--full">
				<label for="enq-type"><?php esc_html_e( 'I’m enquiring about', 'the-compound' ); ?></label>
				<select id="enq-type" name="type" data-enquiry-type>
					<?php foreach ( $types as $slug => $label ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $type, $slug ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="enq-name"><?php esc_html_e( 'Name', 'the-compound' ); ?> <span aria-hidden="true">*</span></label>
				<input id="enq-name" name="name" type="text" autocomplete="name" required>
			</div>
			<div class="field">
				<label for="enq-email"><?php esc_html_e( 'Email', 'the-compound' ); ?> <span aria-hidden="true">*</span></label>
				<input id="enq-email" name="email" type="email" autocomplete="email" required>
			</div>
			<div class="field">
				<label for="enq-phone"><?php esc_html_e( 'Phone', 'the-compound' ); ?></label>
				<input id="enq-phone" name="phone" type="tel" autocomplete="tel">
			</div>
			<div class="field">
				<label for="enq-guests"><?php esc_html_e( 'How many people?', 'the-compound' ); ?></label>
				<input id="enq-guests" name="guests" type="number" min="1" max="200" inputmode="numeric">
			</div>
			<div class="field">
				<label for="enq-from"><?php esc_html_e( 'From', 'the-compound' ); ?></label>
				<input id="enq-from" name="date_from" type="date">
			</div>
			<div class="field">
				<label for="enq-to"><?php esc_html_e( 'To', 'the-compound' ); ?></label>
				<input id="enq-to" name="date_to" type="date">
			</div>
			<div class="field field--full">
				<label for="enq-message"><?php esc_html_e( 'Message', 'the-compound' ); ?> <span aria-hidden="true">*</span></label>
				<textarea id="enq-message" name="message" rows="5" required><?php echo $about ? esc_textarea( sprintf( /* translators: %s: event or offering name. */ __( 'Hi! I’d like to find out more about: %s', 'the-compound' ), $about ) ) : ''; ?></textarea>
			</div>
			<div class="field field--full enquiry__submit">
				<button type="submit" class="btn btn--red"><?php esc_html_e( 'Send enquiry', 'the-compound' ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<p class="enquiry__small"><?php esc_html_e( 'No payment now — we’ll reply by email to confirm availability.', 'the-compound' ); ?></p>
			</div>
		</form>
	</div>
	<?php
}

/**
 * Handle a submission (logged-in and logged-out visitors).
 */
function compound_handle_enquiry() {
	$return = isset( $_POST['return'] ) ? esc_url_raw( wp_unslash( $_POST['return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( $return, home_url( '/' ) );
	$return = remove_query_arg( array( 'enquiry', 'type', 'about' ), $return );

	$fail = function () use ( $return ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $return ) . '#enquire' );
		exit;
	};

	if ( ! isset( $_POST['compound_enquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['compound_enquiry_nonce'] ) ), 'compound_enquiry' ) ) {
		$fail();
	}

	// Honeypot: bots fill every field. Pretend it worked.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $return ) . '#enquire' );
		exit;
	}

	$types = compound_enquiry_types();
	$data  = array(
		'type'      => isset( $_POST['type'] ) ? sanitize_key( wp_unslash( $_POST['type'] ) ) : 'other',
		'name'      => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
		'email'     => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'phone'     => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'guests'    => isset( $_POST['guests'] ) ? absint( $_POST['guests'] ) : 0,
		'date_from' => isset( $_POST['date_from'] ) ? sanitize_text_field( wp_unslash( $_POST['date_from'] ) ) : '',
		'date_to'   => isset( $_POST['date_to'] ) ? sanitize_text_field( wp_unslash( $_POST['date_to'] ) ) : '',
		'message'   => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
	);
	if ( ! isset( $types[ $data['type'] ] ) ) {
		$data['type'] = 'other';
	}
	if ( '' === $data['name'] || ! is_email( $data['email'] ) || '' === trim( $data['message'] ) ) {
		$fail();
	}

	// Simple rate limit: 5 enquiries per IP per 10 minutes.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'compound_enq_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		$fail();
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );

	$type_label = $types[ $data['type'] ];
	$lines      = array(
		__( 'Enquiry about', 'the-compound' ) => $type_label,
		__( 'Name', 'the-compound' )          => $data['name'],
		__( 'Email', 'the-compound' )         => $data['email'],
		__( 'Phone', 'the-compound' )         => $data['phone'],
		__( 'People', 'the-compound' )        => $data['guests'] ? (string) $data['guests'] : '',
		__( 'From', 'the-compound' )          => $data['date_from'],
		__( 'To', 'the-compound' )            => $data['date_to'],
	);
	$body = '';
	foreach ( $lines as $label => $value ) {
		if ( '' !== $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
	}
	$body .= "\n" . $data['message'] . "\n";

	/* translators: 1: enquiry type, 2: visitor name. */
	$subject = sprintf( __( 'New enquiry: %1$s — %2$s', 'the-compound' ), wp_strip_all_tags( $type_label ), $data['name'] );

	wp_insert_post(
		array(
			'post_type'    => 'compound_enquiry',
			'post_status'  => 'private',
			'post_title'   => $subject,
			'post_content' => $body,
		)
	);

	$headers = array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' );
	wp_mail( compound_enquiry_recipient(), '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $return ) . '#enquire' );
	exit;
}
add_action( 'admin_post_nopriv_compound_enquiry', 'compound_handle_enquiry' );
add_action( 'admin_post_compound_enquiry', 'compound_handle_enquiry' );

/**
 * [compound_enquiry] shortcode, so the form can go on any page or in Elementor.
 *
 * @return string
 */
function compound_enquiry_shortcode() {
	ob_start();
	compound_enquiry_form();
	return ob_get_clean();
}
add_shortcode( 'compound_enquiry', 'compound_enquiry_shortcode' );

/**
 * Link to the form with the dropdown pre-selected (and optional subject).
 *
 * @param string $type  Enquiry type slug.
 * @param string $about Optional subject to prefill in the message.
 * @return string
 */
function compound_enquiry_url( $type = '', $about = '' ) {
	$args = array_filter(
		array(
			'type'  => $type,
			'about' => $about,
		)
	);
	return add_query_arg( array_map( 'rawurlencode', $args ), home_url( '/' ) ) . '#enquire';
}
