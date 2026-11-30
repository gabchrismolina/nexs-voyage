<?php
/**
 * Site header: opens .v-site and prints the floating pill nav.
 *
 * @package Voyage
 */

?>
<!doctype html>
<html <?php language_attributes(); ?> data-theme="<?php echo esc_attr( voyage_sanitize_theme( voyage_mod( 'default_theme' ) ) ); ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#top"><?php esc_html_e( 'Skip to content', 'nexs-voyage' ); ?></a>

<div class="v-site">

<header class="v-header">
	<nav class="v-nav" aria-label="<?php esc_attr_e( 'Primary', 'nexs-voyage' ); ?>">
		<a class="v-brand" href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>">
			<span class="v-brand__mark" aria-hidden="true"><?php voyage_icon( 'brand', 18, 2.4 ); ?></span>
			<span class="v-brand__name"><?php echo voyage_brand_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></span>
		</a>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'v-nav__links',
				'depth'          => 1,
				'fallback_cb'    => 'voyage_nav_fallback',
			)
		);
		?>
		<div class="v-nav__tools">
			<?php // Contact buttons sit before the theme toggle; hidden on small screens (they move into the menu). ?>
			<?php $voyage_contacts = voyage_contact_links( 'v-contact', 15 ); ?>
			<?php if ( $voyage_contacts ) : ?>
				<div class="v-nav__contact"><?php echo $voyage_contacts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?><span class="v-nav__sep" aria-hidden="true"></span></div>
			<?php endif; ?>
			<button type="button" class="v-icon-btn v-theme-toggle" data-theme-toggle aria-label="<?php esc_attr_e( 'Toggle light and dark theme', 'nexs-voyage' ); ?>" title="<?php esc_attr_e( 'Toggle theme', 'nexs-voyage' ); ?>">
				<?php voyage_icon( 'sun', 17, 1.75, 'v-sun' ); ?>
				<?php voyage_icon( 'moon', 17, 1.75, 'v-moon' ); ?>
			</button>
			<button type="button" class="v-icon-btn v-menu-toggle" data-menu-toggle aria-expanded="false" aria-controls="voyage-mobile-menu"
				aria-label="<?php esc_attr_e( 'Open menu', 'nexs-voyage' ); ?>"
				data-label-open="<?php esc_attr_e( 'Open menu', 'nexs-voyage' ); ?>"
				data-label-close="<?php esc_attr_e( 'Close menu', 'nexs-voyage' ); ?>">
				<?php voyage_icon( 'menu', 18, 1.75, 'v-menu-toggle__open' ); ?>
				<?php voyage_icon( 'close', 18, 1.75, 'v-menu-toggle__close' ); ?>
			</button>
		</div>
	</nav>

	<?php // Small screens: the links move into this panel, opened by the menu button. ?>
	<div id="voyage-mobile-menu" class="v-menu" hidden>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'v-menu__links',
				'depth'          => 1,
				'fallback_cb'    => 'voyage_nav_fallback',
			)
		);
		?>
		<div class="v-menu__contact"><?php echo voyage_contact_links( 'v-contact v-contact--menu', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
	</div>
</header>
