<?php
/**
 * Event row used on the home page and events archive.
 *
 * @package The_Compound
 */

$date  = compound_event_date();
$time  = get_post_meta( get_the_ID(), 'compound_event_time', true );
$price = get_post_meta( get_the_ID(), 'compound_event_price', true );
$types = get_the_terms( get_the_ID(), 'compound_event_type' );
?>
<article <?php post_class( 'event-card reveal' ); ?>>
	<div class="event-card__date">
		<?php if ( $date ) : ?>
			<time datetime="<?php echo esc_attr( $date['iso'] ); ?>">
				<span class="event-card__day"><?php echo esc_html( $date['day'] ); ?></span>
				<span class="event-card__month"><?php echo esc_html( $date['month'] ); ?></span>
			</time>
		<?php else : ?>
			<span class="event-card__day">✱</span>
		<?php endif; ?>
	</div>
	<div class="event-card__body">
		<?php if ( $types && ! is_wp_error( $types ) ) : ?>
			<span class="tag"><?php echo esc_html( $types[0]->name ); ?></span>
		<?php endif; ?>
		<h3 class="event-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="event-card__meta">
			<?php echo esc_html( implode( '  ·  ', array_filter( array( $time, $price ) ) ) ); ?>
		</p>
	</div>
	<a class="event-card__go" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php echo compound_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</a>
</article>
