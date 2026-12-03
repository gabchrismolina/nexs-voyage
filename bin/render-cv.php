<?php
/**
 * Renders the CV page (page-templates/cv.php) to a standalone HTML file for bin/build-cv-pdf.sh, with the
 * theme's asset URLs pointed at the files on disk. Prints the theme-relative path the PDF should be saved to.
 *
 * Usage: wp --require=bin/cli-theme.php eval-file bin/render-cv.php <out.html>
 *
 * @package Voyage
 */

$voyage_out = $args[0] ?? '';
$voyage_pdf = voyage_content( 'cv' )['pdf'] ?? '';
if ( '' === $voyage_out || '' === $voyage_pdf ) {
	WP_CLI::error( 'Usage: wp eval-file bin/render-cv.php <out.html> (and set the "pdf" path in the cv content).' );
}

$voyage_pages = get_pages(
	array(
		'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'meta_value'  => VOYAGE_CV_TEMPLATE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		'number'      => 1,
		'post_status' => 'publish',
	)
);
if ( ! $voyage_pages ) {
	WP_CLI::error( 'No published page uses the "CV" template on this install; create one first.' );
}

// Render as that page, so the CV stylesheet loads, with a proper title for the PDF's metadata.
$GLOBALS['wp_query']     = new WP_Query( array( 'page_id' => $voyage_pages[0]->ID ) );
$GLOBALS['wp_the_query'] = $GLOBALS['wp_query'];
the_post();
add_filter( 'pre_get_document_title', static fn() => ( voyage_content( 'cv' )['name'] ?? get_bloginfo( 'name' ) ) . ' — CV' );

// In its own scope, so the template's variables can't overwrite this script's.
ob_start();
( static function () {
	require get_template_directory() . '/' . VOYAGE_CV_TEMPLATE;
} )();
$voyage_html = (string) ob_get_clean();

// Theme assets from disk (Chrome is started with --allow-file-access-from-files).
$voyage_uri  = preg_replace( '#^https?://#', '', get_template_directory_uri() );
$voyage_html = preg_replace( '#https?://' . preg_quote( $voyage_uri, '#' ) . '#', 'file://' . get_template_directory(), $voyage_html );

if ( false === file_put_contents( $voyage_out, $voyage_html ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	WP_CLI::error( "Could not write $voyage_out" );
}
// Straight to stdout: a plugin may leave an output buffer open after rendering the page.
fwrite( STDOUT, $voyage_pdf . "\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
