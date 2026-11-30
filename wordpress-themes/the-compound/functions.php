<?php
/**
 * The Compound — theme bootstrap.
 *
 * @package The_Compound
 */

defined( 'ABSPATH' ) || exit;

define( 'COMPOUND_VERSION', '4.0.0' );
define( 'COMPOUND_DIR', get_template_directory() );
define( 'COMPOUND_URI', get_template_directory_uri() );

require COMPOUND_DIR . '/inc/defaults.php';
require COMPOUND_DIR . '/inc/template-tags.php';
require COMPOUND_DIR . '/inc/customizer.php';
require COMPOUND_DIR . '/inc/events.php';
require COMPOUND_DIR . '/inc/enquiry.php';
require COMPOUND_DIR . '/inc/booking.php';
require COMPOUND_DIR . '/inc/elementor.php';

/**
 * Theme supports, menus and image sizes.
 */
function compound_setup() {
	load_theme_textdomain( 'the-compound', COMPOUND_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 240,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'the-compound' ),
			'footer'  => __( 'Footer menu', 'the-compound' ),
		)
	);

	add_image_size( 'compound-card', 800, 1000, true );
	add_image_size( 'compound-wide', 1600, 900, true );
	add_image_size( 'compound-square', 600, 600, true );
}
add_action( 'after_setup_theme', 'compound_setup' );

/**
 * Content width for embeds.
 */
function compound_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'compound_content_width', 0 );

/**
 * Google Fonts URL (Anton display, Inter body, Yellowtail script) — matching their Instagram posters.
 *
 * @return string
 */
function compound_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700&family=Yellowtail&display=swap';
}

/**
 * Front-end assets.
 */
function compound_enqueue() {
	wp_enqueue_style( 'compound-fonts', compound_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'compound-main', COMPOUND_URI . '/assets/css/main.css', array(), COMPOUND_VERSION );
	wp_enqueue_script( 'compound-main', COMPOUND_URI . '/assets/js/main.js', array(), COMPOUND_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'compound_enqueue' );

/**
 * Same fonts inside the block editor.
 */
function compound_editor_assets() {
	wp_enqueue_style( 'compound-fonts', compound_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
}
add_action( 'enqueue_block_editor_assets', 'compound_editor_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function compound_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'compound_resource_hints', 10, 2 );

/**
 * Widget areas.
 */
function compound_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'the-compound' ),
			'id'            => 'footer-1',
			'description'   => __( 'Optional widgets shown in the footer.', 'the-compound' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'compound_widgets_init' );

/**
 * Body classes used by the header (transparent over the hero).
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function compound_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'has-hero';
	}
	return $classes;
}
add_filter( 'body_class', 'compound_body_classes' );

/**
 * Shorter, cleaner excerpts.
 *
 * @return int
 */
function compound_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'compound_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function compound_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'compound_excerpt_more' );
