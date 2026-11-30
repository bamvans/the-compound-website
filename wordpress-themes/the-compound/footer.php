<?php
/**
 * Site footer.
 *
 * @package The_Compound
 */

?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__top">
		<div class="site-footer__brand">
			<?php compound_badge( array( 'size' => 120, 'spin' => true ) ); ?>
			<div>
				<p class="site-footer__name"><?php bloginfo( 'name' ); ?></p>
				<p class="site-footer__tag"><?php echo esc_html( compound_mod( 'footer_text' ) ); ?></p>
			</div>
		</div>

		<div class="site-footer__cols">
			<div>
				<h2 class="site-footer__heading"><?php esc_html_e( 'Visit', 'the-compound' ); ?></h2>
				<p><?php echo nl2br( esc_html( compound_mod( 'address' ) ) ); ?></p>
			</div>
			<div>
				<h2 class="site-footer__heading"><?php esc_html_e( 'Say hi', 'the-compound' ); ?></h2>
				<ul class="plain">
					<?php if ( compound_mod( 'email' ) ) : ?>
						<li><a href="mailto:<?php echo esc_attr( antispambot( compound_mod( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( compound_mod( 'email' ) ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( compound_mod( 'phone' ) ) : ?>
						<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', compound_mod( 'phone' ) ) ); ?>"><?php echo esc_html( compound_mod( 'phone' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( compound_instagram_url() ) : ?>
						<li><a href="<?php echo esc_url( compound_instagram_url() ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( ltrim( compound_mod( 'instagram' ), '@' ) ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<div>
					<h2 class="site-footer__heading"><?php esc_html_e( 'Explore', 'the-compound' ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'plain',
							'depth'          => 1,
						)
					);
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
		<div class="wrap site-footer__widgets"><?php dynamic_sidebar( 'footer-1' ); ?></div>
	<?php endif; ?>

	<div class="wrap site-footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		<?php compound_social_links(); ?>
		<a class="to-top" href="#top"><?php esc_html_e( 'Back to top', 'the-compound' ); ?> ↑</a>
	</div>
</footer>

<?php if ( compound_whatsapp_url() ) : ?>
	<a class="wa-float" href="<?php echo esc_url( compound_whatsapp_url() ); ?>" target="_blank" rel="noopener">
		<?php echo compound_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Chat on WhatsApp', 'the-compound' ); ?></span>
	</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
