<?php
/**
 * Site header.
 *
 * @package The_Compound
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#151617">
	<script>document.documentElement.classList.add("js");</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'the-compound' ); ?></a>

<header class="site-header" id="top">
	<div class="site-header__inner wrap">
		<div class="site-branding">
			<?php compound_site_logo(); ?>
		</div>

		<button class="nav-toggle" aria-controls="site-nav" aria-expanded="false">
			<span class="nav-toggle__bars" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'the-compound' ); ?></span>
		</button>

		<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'the-compound' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 2,
					'fallback_cb'    => 'compound_menu_fallback',
				)
			);
			?>
			<?php if ( compound_account_url() ) : ?>
				<a class="site-nav__login" href="<?php echo esc_url( compound_account_url() ); ?>"><?php echo is_user_logged_in() ? esc_html__( 'My account', 'the-compound' ) : esc_html__( 'Log in', 'the-compound' ); ?></a>
			<?php endif; ?>
			<a class="btn btn--red btn--sm site-nav__cta" href="<?php echo esc_url( compound_book_page_url() ? compound_book_page_url() : compound_booking_url( 'gym' ) ); ?>">
				<?php echo esc_html( compound_mod( 'booking_label' ) ); ?>
			</a>
		</nav>
	</div>
</header>

<main id="main" class="site-main">
