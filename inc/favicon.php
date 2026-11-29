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
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( voyage_favicon_url( 'favicon.svg' ) ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="32x32">' . "\n", esc_url( voyage_favicon_url( 'favicon-32.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s" sizes="180x180">' . "\n", esc_url( voyage_favicon_url( 'apple-touch-icon.png' ) ) );
	printf( '<link rel="manifest" href="%s">' . "\n", esc_url( voyage_favicon_url( 'site.webmanifest' ) ) );
	echo '<meta name="theme-color" content="#0d1117">' . "\n";
}

/**
 * URL of a favicon file, versioned so browsers drop a cached icon when the theme updates.
 *
 * @param string $file File name inside assets/images/favicon/.
 * @return string
 */
function voyage_favicon_url( $file ) {
	return add_query_arg( 'ver', VOYAGE_VERSION, get_theme_file_uri( 'assets/images/favicon/' . $file ) );
}

/**
 * Answer /favicon.ico with the theme icon. Without this, WordPress redirects it to its
 * own grey "W" logo when no Site Icon is set, and browsers that ask for /favicon.ico
 * (or cached that answer) show the W instead. Only runs when the web root has no
 * real favicon.ico file.
 */
function voyage_favicon_ico() {
	if ( has_site_icon() ) {
		return;
	}
	wp_safe_redirect( voyage_favicon_url( 'favicon-32.png' ) );
	exit;
}
add_action( 'do_faviconico', 'voyage_favicon_ico' );
add_action( 'wp_head', 'voyage_favicon', 5 );
add_action( 'admin_head', 'voyage_favicon', 5 );
add_action( 'login_head', 'voyage_favicon', 5 );
