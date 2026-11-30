<?php
/**
 * Events & Workshops post type with date, time, price and ticket link.
 *
 * Note: post types normally belong in a plugin. It lives in the theme here so
 * the site works out of the box; the data stays in the database if the theme
 * is ever switched and can be re-registered by a small plugin.
 *
 * @package The_Compound
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the post type and its type taxonomy.
 */
function compound_register_events() {
	register_post_type(
		'compound_event',
		array(
			'labels'        => array(
				'name'               => __( 'Events & Workshops', 'the-compound' ),
				'singular_name'      => __( 'Event', 'the-compound' ),
				'menu_name'          => __( 'Events', 'the-compound' ),
				'add_new'            => __( 'Add event', 'the-compound' ),
				'add_new_item'       => __( 'Add new event', 'the-compound' ),
				'edit_item'          => __( 'Edit event', 'the-compound' ),
				'new_item'           => __( 'New event', 'the-compound' ),
				'view_item'          => __( 'View event', 'the-compound' ),
				'search_items'       => __( 'Search events', 'the-compound' ),
				'not_found'          => __( 'No events found', 'the-compound' ),
				'all_items'          => __( 'All events', 'the-compound' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'events' ),
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 5,
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		)
	);

	register_taxonomy(
		'compound_event_type',
		'compound_event',
		array(
			'labels'            => array(
				'name'          => __( 'Event types', 'the-compound' ),
				'singular_name' => __( 'Event type', 'the-compound' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'event-type' ),
		)
	);

	$meta = array(
		'compound_event_date'  => 'string', // Y-m-d.
		'compound_event_time'  => 'string',
		'compound_event_price' => 'string',
		'compound_event_url'   => 'string',
	);
	foreach ( $meta as $key => $type ) {
		register_post_meta(
			'compound_event',
			$key,
			array(
				'type'              => $type,
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'compound_event_url' === $key ? 'esc_url_raw' : 'sanitize_text_field',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'compound_register_events' );

/**
 * Seed default event types and flush rewrites when the theme is activated.
 */
function compound_after_switch_theme() {
	compound_register_events();
	foreach ( array( __( 'Event', 'the-compound' ), __( 'Workshop', 'the-compound' ), __( 'Class', 'the-compound' ) ) as $term ) {
		if ( ! term_exists( $term, 'compound_event_type' ) ) {
			wp_insert_term( $term, 'compound_event_type' );
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'compound_after_switch_theme' );

/**
 * Meta box.
 */
function compound_event_meta_box() {
	add_meta_box(
		'compound_event_details',
		__( 'Event details', 'the-compound' ),
		'compound_event_meta_box_html',
		'compound_event',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'compound_event_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function compound_event_meta_box_html( $post ) {
	wp_nonce_field( 'compound_event_save', 'compound_event_nonce' );
	$fields = array(
		'compound_event_date'  => array( __( 'Date', 'the-compound' ), 'date', '' ),
		'compound_event_time'  => array( __( 'Time', 'the-compound' ), 'text', __( 'e.g. 17:00 – 21:00', 'the-compound' ) ),
		'compound_event_price' => array( __( 'Price', 'the-compound' ), 'text', __( 'e.g. R250 or Free', 'the-compound' ) ),
		'compound_event_url'   => array( __( 'Ticket / RSVP link', 'the-compound' ), 'url', 'https://' ),
	);
	foreach ( $fields as $key => $field ) {
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="%3$s" id="%1$s" name="%1$s" value="%4$s" placeholder="%5$s" class="widefat"></p>',
			esc_attr( $key ),
			esc_html( $field[0] ),
			esc_attr( $field[1] ),
			esc_attr( get_post_meta( $post->ID, $key, true ) ),
			esc_attr( $field[2] )
		);
	}
}

/**
 * Save meta box values (classic editor and block editor's legacy meta boxes).
 *
 * @param int $post_id Post ID.
 */
function compound_event_save( $post_id ) {
	if ( ! isset( $_POST['compound_event_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['compound_event_nonce'] ) ), 'compound_event_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'compound_event_date', 'compound_event_time', 'compound_event_price', 'compound_event_url' ) as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( 'compound_event_url' === $key ) {
			$value = esc_url_raw( $value );
		} elseif ( 'compound_event_date' === $key ) {
			$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
		} else {
			$value = sanitize_text_field( $value );
		}
		update_post_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_compound_event', 'compound_event_save' );

/**
 * Query args for upcoming events (today onwards, soonest first).
 *
 * @param int $count Number of events.
 * @return array
 */
function compound_upcoming_events_args( $count = 3 ) {
	return array(
		'post_type'      => 'compound_event',
		'posts_per_page' => $count,
		'meta_key'       => 'compound_event_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'        => 'meta_value',
		'order'          => 'ASC',
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'     => 'compound_event_date',
				'value'   => current_time( 'Y-m-d' ),
				'compare' => '>=',
				'type'    => 'DATE',
			),
		),
	);
}

/**
 * Archive shows upcoming events first, soonest at the top.
 *
 * @param WP_Query $query Query.
 */
function compound_events_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'compound_event' ) || $query->is_tax( 'compound_event_type' ) ) {
		foreach ( compound_upcoming_events_args( 12 ) as $key => $value ) {
			if ( 'post_type' !== $key ) {
				$query->set( $key, $value );
			}
		}
	}
}
add_action( 'pre_get_posts', 'compound_events_archive_query' );

/**
 * Admin list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function compound_event_columns( $columns ) {
	$columns['compound_event_date'] = __( 'Event date', 'the-compound' );
	return $columns;
}
add_filter( 'manage_compound_event_posts_columns', 'compound_event_columns' );

/**
 * Admin list column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function compound_event_column_value( $column, $post_id ) {
	if ( 'compound_event_date' === $column ) {
		$date = get_post_meta( $post_id, 'compound_event_date', true );
		echo esc_html( $date ? date_i18n( get_option( 'date_format' ), strtotime( $date ) ) : '—' );
	}
}
add_action( 'manage_compound_event_posts_custom_column', 'compound_event_column_value', 10, 2 );

/**
 * Event date parts for templates.
 *
 * @param int|null $post_id Post ID.
 * @return array{day:string,month:string,full:string}|null
 */
function compound_event_date( $post_id = null ) {
	$date = get_post_meta( $post_id ? $post_id : get_the_ID(), 'compound_event_date', true );
	if ( ! $date ) {
		return null;
	}
	$ts = strtotime( $date );
	return array(
		'day'   => date_i18n( 'd', $ts ),
		'month' => date_i18n( 'M', $ts ),
		'full'  => date_i18n( get_option( 'date_format' ), $ts ),
		'iso'   => gmdate( 'Y-m-d', $ts ),
	);
}
