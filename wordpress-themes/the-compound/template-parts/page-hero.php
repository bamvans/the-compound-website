<?php
/**
 * Compact header band for inner pages.
 *
 * Args: big (string), script (string), meta (string), image (string URL).
 *
 * @package The_Compound
 */

$args = wp_parse_args(
	$args,
	array(
		'big'    => '',
		'script' => '',
		'meta'   => '',
		'image'  => '',
	)
);
?>
<header class="page-hero<?php echo $args['image'] ? ' has-image' : ''; ?>"<?php echo $args['image'] ? ' style="background-image:url(\'' . esc_url( $args['image'] ) . '\')"' : ''; ?>>
	<div class="hero__hex" aria-hidden="true"></div>
	<div class="wrap page-hero__inner">
		<?php compound_meta_row( $args['meta'] ); ?>
		<?php compound_heading( $args['big'], $args['script'], 'h1', 'page-hero__title' ); ?>
	</div>
</header>
