<?php
/**
 * Elementor compatibility.
 *
 * The theme works with the free Elementor plugin out of the box: build any
 * page with Elementor and pick the "Full width (Elementor)" template to get
 * the theme header/footer with an edge-to-edge canvas. Elementor Pro users
 * can also replace the header/footer through Theme Builder.
 *
 * @package The_Compound
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register header/footer locations for Elementor Pro's Theme Builder.
 *
 * @param object $manager Elementor theme locations manager.
 */
function compound_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'compound_elementor_locations' );

/**
 * Brand colours and fonts appear as Elementor's defaults on first install.
 */
function compound_elementor_defaults() {
	if ( get_option( 'compound_elementor_defaults_set' ) ) {
		return;
	}
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'compound_elementor_defaults_set', 1 );
}
add_action( 'elementor/init', 'compound_elementor_defaults' );
