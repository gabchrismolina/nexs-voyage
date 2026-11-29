<?php
/**
 * Theme favicon, from Claude Design. Printed only when no Site Icon is set
 * (Customize → Site Identity), so an uploaded Site Icon always wins.
 *
 * Icons live in assets/images/favicon/.
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the favicon, touch icon, manifest and theme colour links.
 */
function voyage_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$dir = get_theme_file_uri( 'assets/images/favicon/' );
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $dir . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="32x32">' . "\n", esc_url( $dir . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s" sizes="180x180">' . "\n", esc_url( $dir . 'apple-touch-icon.png' ) );
	printf( '<link rel="manifest" href="%s">' . "\n", esc_url( $dir . 'site.webmanifest' ) );
	echo '<meta name="theme-color" content="#0d1117">' . "\n";
}
add_action( 'wp_head', 'voyage_favicon', 5 );
add_action( 'admin_head', 'voyage_favicon', 5 );
add_action( 'login_head', 'voyage_favicon', 5 );
