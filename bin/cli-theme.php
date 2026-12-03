<?php
/**
 * WP-CLI --require file for bin/build-cv-pdf.sh: loads this theme for the command even when another
 * theme is active, so the CV can be rendered on any local install. Not part of the packaged theme.
 *
 * @package Voyage
 */

if ( ! isset( $_SERVER['SERVER_NAME'] ) ) {
	$_SERVER['SERVER_NAME'] = 'localhost'; // Quiets a core notice when rendering templates from the CLI.
}
WP_CLI::add_wp_hook( 'pre_option_template', static fn() => 'nexs-voyage' );
WP_CLI::add_wp_hook( 'pre_option_stylesheet', static fn() => 'nexs-voyage' );
