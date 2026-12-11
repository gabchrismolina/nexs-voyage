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
	// Google Search shows the favicon from the home page: a square PNG/ICO/SVG of at least 48 x 48 px (a multiple of 48).
	printf( '<link rel="icon" href="%s" sizes="48x48">' . "\n", esc_url( voyage_favicon_url( 'favicon.ico' ) ) );
	printf( '<link rel="icon" href="%s" type="image/svg+xml" sizes="any">' . "\n", esc_url( voyage_favicon_url( 'favicon.svg' ) ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="48x48">' . "\n", esc_url( voyage_favicon_url( 'favicon-48.png' ) ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="96x96">' . "\n", esc_url( voyage_favicon_url( 'favicon-96.png' ) ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="192x192">' . "\n", esc_url( voyage_favicon_url( 'favicon-192.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s" sizes="180x180">' . "\n", esc_url( voyage_favicon_url( 'apple-touch-icon.png' ) ) );
	printf( '<link rel="manifest" href="%s">' . "\n", esc_url( voyage_favicon_url( 'site.webmanifest' ) ) );
	// The colour scheme's background (Flame and Forge #1B2632, Mecha #ECECEA).
	$voyage_scheme = function_exists( 'voyage_sanitize_theme' ) ? voyage_sanitize_theme( voyage_mod( 'default_theme' ) ) : 'flame';
	printf( '<meta name="theme-color" content="%s">' . "\n", 'mecha' === $voyage_scheme ? '#ECECEA' : '#1B2632' );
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
 * Answer /favicon.ico with the theme icon (served directly, not redirected). Without this, WordPress redirects it to its
 * own grey "W" logo when no Site Icon is set, and browsers that ask for /favicon.ico
 * (or cached that answer) show the W instead. Only runs when the web root has no
 * real favicon.ico file.
 */
function voyage_favicon_ico() {
	if ( has_site_icon() ) {
		return;
	}
	$file = get_theme_file_path( 'assets/images/favicon/favicon.ico' );
	if ( ! is_readable( $file ) ) {
		wp_safe_redirect( voyage_favicon_url( 'favicon-48.png' ) );
		exit;
	}
	// Serve the icon directly (no redirect), so crawlers and browsers asking for /favicon.ico get it in one request.
	status_header( 200 );
	header( 'Content-Type: image/x-icon' );
	header( 'Cache-Control: public, max-age=604800' );
	header( 'Content-Length: ' . filesize( $file ) );
	readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- streaming a theme asset.
	exit;
}
add_action( 'do_faviconico', 'voyage_favicon_ico' );
add_action( 'wp_head', 'voyage_favicon', 5 );
add_action( 'admin_head', 'voyage_favicon', 5 );
add_action( 'login_head', 'voyage_favicon', 5 );
