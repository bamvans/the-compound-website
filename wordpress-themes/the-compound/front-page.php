<?php
/**
 * Home page. Every section is edited under Appearance → Customize → The Compound.
 *
 * @package The_Compound
 */

get_header();

$hero_image = compound_mod( 'hero_image' );
$hero_url   = is_numeric( $hero_image ) ? wp_get_attachment_image_url( (int) $hero_image, 'full' ) : '';
?>

<section class="hero<?php echo $hero_url ? ' has-image' : ''; ?>" <?php echo $hero_url ? 'style="--hero-image:url(' . esc_url( $hero_url ) . ')"' : ''; ?>>
	<div class="hero__hex" aria-hidden="true"></div>
	<div class="wrap hero__inner">
		<?php compound_meta_row( compound_mod( 'hero_eyebrow' ) ); ?>
		<h1 class="hero__title">
			<span class="display"><?php echo esc_html( compound_mod( 'hero_title' ) ); ?></span>
			<?php if ( compound_mod( 'hero_script' ) ) : ?>
				<span class="script"><?php echo esc_html( compound_mod( 'hero_script' ) ); ?></span>
			<?php endif; ?>
		</h1>
		<?php if ( compound_mod( 'hero_text' ) ) : ?>
			<p class="hero__text"><?php echo esc_html( compound_mod( 'hero_text' ) ); ?></p>
		<?php endif; ?>
		<div class="hero__actions">
			<a class="btn btn--red" href="<?php echo esc_url( compound_booking_url() ); ?>"><?php echo esc_html( compound_mod( 'booking_label' ) ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore ?></a>
			<?php if ( compound_mod( 'hero_cta2_label' ) && compound_mod( 'hero_cta2_url' ) ) : ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( compound_mod( 'hero_cta2_url' ) ); ?>"><?php echo esc_html( compound_mod( 'hero_cta2_label' ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<div class="hero__badge"><?php compound_badge( array( 'size' => 170, 'spin' => true ) ); ?></div>
	<a class="hero__scroll" href="#offer" aria-label="<?php esc_attr_e( 'Scroll down', 'the-compound' ); ?>"><span></span></a>
</section>

<?php
$ticker = array_filter( array_map( 'trim', explode( ',', (string) compound_mod( 'ticker' ) ) ) );
if ( $ticker ) :
	?>
	<div class="ticker" aria-hidden="true">
		<div class="ticker__track">
			<?php for ( $n = 0; $n < 4; $n++ ) : ?>
				<?php foreach ( $ticker as $word ) : ?>
					<span><?php echo esc_html( $word ); ?></span><i>✱</i>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
<?php endif; ?>

<?php
// Optional intro: content of the page set as the static front page.
if ( is_page() ) :
	while ( have_posts() ) :
		the_post();
		if ( trim( get_the_content() ) ) :
			?>
			<section class="section section--light intro">
				<div class="wrap wrap--narrow entry-content">
					<?php the_content(); ?>
				</div>
			</section>
			<?php
		endif;
	endwhile;
endif;
?>

<section class="section offer" id="offer">
	<div class="wrap">
		<header class="section__head">
			<?php compound_heading( compound_mod( 'offer_title' ), compound_mod( 'offer_script' ) ); ?>
		</header>
		<div class="offer__grid">
			<?php
			$index = 0;
			foreach ( compound_offerings() as $key => $unused ) :
				$title = compound_mod( "offer_{$key}_title" );
				if ( ! $title ) {
					continue;
				}
				++$index;
				$url = compound_mod( "offer_{$key}_url" );
				$url = $url ? $url : compound_enquiry_url( $key );
				$tag = 'a';
				?>
				<<?php echo esc_html( $tag ); ?> class="offer-card reveal"<?php echo $url ? ' href="' . esc_url( $url ) . '"' : ''; ?>>
					<div class="offer-card__media">
						<?php compound_image( compound_mod( "offer_{$key}_image" ), 'compound-card', 'offer-card__img', '✱' ); ?>
					</div>
					<div class="offer-card__body">
						<span class="offer-card__num"><?php echo esc_html( sprintf( '%02d', $index ) ); ?></span>
						<h3 class="offer-card__title">
							<span class="display"><?php echo esc_html( $title ); ?></span>
							<span class="script"><?php echo esc_html( compound_mod( "offer_{$key}_script" ) ); ?></span>
						</h3>
						<p><?php echo esc_html( compound_mod( "offer_{$key}_text" ) ); ?></p>
						<span class="offer-card__more"><?php esc_html_e( 'Enquire', 'the-compound' ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore ?></span>
					</div>
				</<?php echo esc_html( $tag ); ?>>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--light stay" id="stay">
	<div class="wrap stay__grid">
		<div class="stay__media reveal">
			<?php compound_image( compound_mod( 'stay_image' ), 'compound-card', 'stay__img', compound_mod( 'stay_title' ) ); ?>
			<div class="stay__badge"><?php compound_badge( array( 'size' => 120 ) ); ?></div>
		</div>
		<div class="stay__body reveal">
			<?php compound_meta_row( __( 'Sea view stay', 'the-compound' ) ); ?>
			<?php compound_heading( compound_mod( 'stay_title' ), compound_mod( 'stay_script' ) ); ?>
			<p class="lead"><?php echo esc_html( compound_mod( 'stay_text' ) ); ?></p>
			<?php
			$features = array_filter( array_map( 'trim', explode( "\n", (string) compound_mod( 'stay_features' ) ) ) );
			if ( $features ) :
				?>
				<ul class="features">
					<?php foreach ( $features as $feature ) : ?>
						<li><?php echo esc_html( $feature ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<a class="btn btn--dark" href="<?php echo esc_url( compound_booking_url() ); ?>"><?php echo esc_html( compound_mod( 'booking_label' ) ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<?php
$posters = array();
foreach ( array_keys( compound_posters() ) as $i ) {
	if ( compound_mod( "poster_{$i}_big" ) ) {
		$posters[] = $i;
	}
}
if ( $posters ) :
	?>
	<section class="section posters" id="getaways">
		<div class="wrap">
			<header class="section__head">
				<?php compound_heading( compound_mod( 'posters_title' ), compound_mod( 'posters_script' ) ); ?>
			</header>
			<div class="posters__grid">
				<?php
				foreach ( $posters as $i ) :
					$img = compound_mod( "poster_{$i}_image" );
					$bg  = is_numeric( $img ) ? wp_get_attachment_image_url( (int) $img, 'compound-card' ) : '';
					$url = compound_mod( "poster_{$i}_url" );
					$tag = $url ? 'a' : 'article';
					?>
					<<?php echo esc_html( $tag ); ?> class="poster reveal<?php echo $bg ? ' has-image' : ''; ?>"<?php echo $bg ? ' style="--poster-image:url(' . esc_url( $bg ) . ')"' : ''; ?><?php echo $url ? ' href="' . esc_url( $url ) . '"' : ''; ?>>
						<?php compound_meta_row( compound_mod( "poster_{$i}_meta" ) ); ?>
						<div class="poster__center">
							<h3 class="poster__title">
								<span class="display"><?php echo esc_html( compound_mod( "poster_{$i}_big" ) ); ?></span>
								<span class="script"><?php echo esc_html( compound_mod( "poster_{$i}_script" ) ); ?></span>
							</h3>
							<p><?php echo esc_html( compound_mod( "poster_{$i}_text" ) ); ?></p>
						</div>
						<span class="poster__year"><?php echo esc_html( compound_mod( 'posters_year' ) ); ?></span>
					</<?php echo esc_html( $tag ); ?>>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section section--hex events" id="events">
	<div class="wrap">
		<header class="section__head section__head--split">
			<?php compound_heading( compound_mod( 'events_title' ), compound_mod( 'events_script' ) ); ?>
			<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'compound_event' ) ); ?>"><?php esc_html_e( 'All events & workshops', 'the-compound' ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore ?></a>
		</header>
		<?php
		$events = new WP_Query( compound_upcoming_events_args( 3 ) );
		if ( $events->have_posts() ) :
			?>
			<div class="events__list">
				<?php
				while ( $events->have_posts() ) :
					$events->the_post();
					get_template_part( 'template-parts/event-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="events__empty">
				<p><?php esc_html_e( 'New fight nights, rooftop sessions and workshops drop on Instagram first.', 'the-compound' ); ?></p>
				<?php if ( compound_instagram_url() ) : ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( compound_instagram_url() ); ?>" target="_blank" rel="noopener"><?php echo compound_icon( 'instagram' ); // phpcs:ignore ?> @<?php echo esc_html( ltrim( compound_mod( 'instagram' ), '@' ) ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section section--light gallery" id="gallery">
	<div class="wrap">
		<header class="section__head section__head--split">
			<?php compound_heading( compound_mod( 'gallery_title' ), compound_mod( 'gallery_script' ) ); ?>
			<?php if ( compound_instagram_url() ) : ?>
				<a class="link-arrow" href="<?php echo esc_url( compound_instagram_url() ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( ltrim( compound_mod( 'instagram' ), '@' ) ); ?> <?php echo compound_icon( 'arrow' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</header>
		<?php if ( compound_mod( 'gallery_shortcode' ) ) : ?>
			<div class="gallery__feed"><?php echo do_shortcode( compound_mod( 'gallery_shortcode' ) ); ?></div>
		<?php else : ?>
			<div class="gallery__grid">
				<?php
				for ( $i = 1; $i <= 6; $i++ ) :
					?>
					<a class="gallery__item reveal" href="<?php echo esc_url( compound_instagram_url() ? compound_instagram_url() : '#' ); ?>" target="_blank" rel="noopener">
						<?php compound_image( compound_mod( "gallery_{$i}" ), 'compound-square', 'gallery__img', '✱' ); ?>
					</a>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section contact" id="contact">
	<div class="wrap contact__grid">
		<div class="contact__body">
			<?php compound_heading( compound_mod( 'contact_title' ), compound_mod( 'contact_script' ) ); ?>
			<p class="lead"><?php echo esc_html( compound_mod( 'contact_text' ) ); ?></p>
			<ul class="contact__list">
				<?php if ( compound_mod( 'address' ) ) : ?>
					<li><?php echo compound_icon( 'pin' ); // phpcs:ignore ?><span><?php echo esc_html( compound_mod( 'address' ) ); ?></span></li>
				<?php endif; ?>
				<?php if ( compound_whatsapp_url() ) : ?>
					<li><?php echo compound_icon( 'whatsapp' ); // phpcs:ignore ?><a href="<?php echo esc_url( compound_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp us', 'the-compound' ); ?></a></li>
				<?php endif; ?>
				<?php if ( compound_mod( 'phone' ) ) : ?>
					<li><?php echo compound_icon( 'phone' ); // phpcs:ignore ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', compound_mod( 'phone' ) ) ); ?>"><?php echo esc_html( compound_mod( 'phone' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( compound_mod( 'email' ) ) : ?>
					<li><?php echo compound_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( compound_mod( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( compound_mod( 'email' ) ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( compound_instagram_url() ) : ?>
					<li><?php echo compound_icon( 'instagram' ); // phpcs:ignore ?><a href="<?php echo esc_url( compound_instagram_url() ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( ltrim( compound_mod( 'instagram' ), '@' ) ); ?></a></li>
				<?php endif; ?>
			</ul>
			<?php if ( compound_mod( 'show_map' ) && compound_mod( 'address' ) ) : ?>
				<div class="contact__map">
					<iframe title="<?php esc_attr_e( 'Map', 'the-compound' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
						src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( compound_mod( 'address' ) ) . '&z=13&output=embed' ); ?>"></iframe>
				</div>
			<?php endif; ?>
		</div>
		<div class="contact__form">
			<?php compound_enquiry_form(); ?>
		</div>
	</div>
</section>

<?php
get_footer();
