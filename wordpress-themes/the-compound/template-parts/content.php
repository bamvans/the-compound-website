<?php
/**
 * Post card used in the journal / archives / search.
 *
 * @package The_Compound
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card reveal' ); ?>>
	<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'compound-card', array( 'class' => 'card__img' ) );
		} else {
			echo '<div class="placeholder card__img"><span>✱</span></div>';
		}
		?>
	</a>
	<div class="card__body">
		<p class="card__meta">
			<?php
			if ( 'post' === get_post_type() ) {
				compound_posted_on();
			} else {
				echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name );
			}
			?>
		</p>
		<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="card__excerpt"><?php the_excerpt(); ?></div>
	</div>
</article>
