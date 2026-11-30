<?php
/**
 * Search form.
 *
 * @package The_Compound
 */

$compound_search_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $compound_search_id ); ?>"><?php esc_html_e( 'Search for:', 'the-compound' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $compound_search_id ); ?>" class="search-form__input" placeholder="<?php esc_attr_e( 'Search…', 'the-compound' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="btn btn--dark"><?php esc_html_e( 'Search', 'the-compound' ); ?></button>
</form>
