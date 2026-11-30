<?php
/**
 * Numbered pagination.
 *
 * @package The_Compound
 */

the_posts_pagination(
	array(
		'mid_size'  => 1,
		'prev_text' => __( '← Prev', 'the-compound' ),
		'next_text' => __( 'Next →', 'the-compound' ),
	)
);
