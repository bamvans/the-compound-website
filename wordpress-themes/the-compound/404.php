<?php
/**
 * Not found.
 *
 * @package The_Compound
 */

get_header();
?>
<section class="hero hero--short">
	<div class="hero__hex" aria-hidden="true"></div>
	<div class="wrap hero__inner">
		<?php compound_meta_row( '404' ); ?>
		<h1 class="hero__title"><span class="display"><?php esc_html_e( 'Lost', 'the-compound' ); ?></span> <span class="script"><?php esc_html_e( 'at sea', 'the-compound' ); ?></span></h1>
		<p class="hero__text"><?php esc_html_e( 'That page has drifted off. Head back to shore.', 'the-compound' ); ?></p>
		<div class="hero__actions">
			<a class="btn btn--red" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'the-compound' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
