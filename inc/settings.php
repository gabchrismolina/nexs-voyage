<?php
/**
 * Theme settings: their defaults, voyage_mod() to read them, and shared sanitizers. They are theme mods (voyage_*),
 * edited in the Voyage admin menu (inc/admin.php: Voyage → General, Voyage → SEO & analytics).
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for theme mods.
 *
 * @return array
 */
function voyage_mod_defaults() {
	return array(
		'brand'         => 'nexs/origin',
		'email'         => 'gabchrismolina@gmail.com',
		'location'      => 'Davao, 8000, Philippines',
		'phone'         => '+63 975 790 4332',
		'linkedin'      => 'https://www.linkedin.com/in/nexs-gabriel-molina/',
		'default_theme' => 'flame',
		'motion'        => true,
		'show_portrait' => true,
		'show_agents'   => true,
		'cv'            => '',
		'seo_description' => 'AI Senior Software Engineer working as Nexs Origin in Davao, Philippines. 10+ years building WordPress, Laravel and e-commerce systems plus AI workflow automation.',
		'seo_image'     => 0,
		'seo_index_cv'  => false,
		'seo_same_as'   => '',
		'seo_google_verification' => '',
		'seo_bing_verification'   => '',
		'seo_ga_id'     => '',
		'seo_gtm_id'    => '',
	);
}

/**
 * Read a Voyage theme mod with its default.
 *
 * @param string $key Setting key without the voyage_ prefix.
 * @return mixed
 */
function voyage_mod( $key ) {
	$defaults = voyage_mod_defaults();
	return get_theme_mod( 'voyage_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : null );
}

/**
 * Sanitize the default colour scheme.
 *
 * @param string $value Submitted value.
 * @return string
 */
function voyage_sanitize_theme( $value ) {
	// Flame or Forge (both dark), or Mecha (light); the old 'light' / 'dark' values map to Mecha / Flame.
	if ( in_array( $value, array( 'mecha', 'light' ), true ) ) {
		return 'mecha';
	}
	return 'forge' === $value ? 'forge' : 'flame';
}
