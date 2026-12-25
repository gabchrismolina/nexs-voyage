<?php
/**
 * Customizer settings (Appearance → Customize → Voyage). These mirror the
 * Claude Design component props — defaultTheme, motion, showPortrait, email —
 * plus the brand label and the CV download link.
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

/**
 * Register settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function voyage_customize_register( $wp_customize ) {
	$defaults = voyage_mod_defaults();

	$wp_customize->add_section(
		'voyage',
		array(
			'title'       => __( 'Voyage', 'nexs-voyage' ),
			'description' => __( 'Front-page settings. Section copy lives in inc/content.php.', 'nexs-voyage' ),
			'priority'    => 30,
		)
	);

	$wp_customize->add_setting(
		'voyage_brand',
		array(
			'default'           => $defaults['brand'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'voyage_brand',
		array(
			'label'       => __( 'Brand label', 'nexs-voyage' ),
			'description' => __( 'Shown in the header and footer. A "/" renders muted.', 'nexs-voyage' ),
			'section'     => 'voyage',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'voyage_email',
		array(
			'default'           => $defaults['email'],
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'voyage_email',
		array(
			'label'   => __( 'Contact email', 'nexs-voyage' ),
			'section' => 'voyage',
			'type'    => 'email',
		)
	);

	$wp_customize->add_setting(
		'voyage_location',
		array(
			'default'           => $defaults['location'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'voyage_location',
		array(
			'label'       => __( 'Location', 'nexs-voyage' ),
			'description' => __( 'Shown in the footer with a map pin. Leave empty to hide it.', 'nexs-voyage' ),
			'section'     => 'voyage',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'voyage_default_theme',
		array(
			'default'           => $defaults['default_theme'],
			'sanitize_callback' => 'voyage_sanitize_theme',
		)
	);
	$wp_customize->add_control(
		'voyage_default_theme',
		array(
			'label'       => __( 'Colour scheme', 'nexs-voyage' ),
			'description' => __( 'The scheme every visitor sees.', 'nexs-voyage' ),
			'section'     => 'voyage',
			'type'        => 'radio',
			'choices'     => array(
				'flame' => __( 'Flame (dark)', 'nexs-voyage' ),
				'forge' => __( 'Forge (dark)', 'nexs-voyage' ),
				'mecha' => __( 'Mecha (light)', 'nexs-voyage' ),
			),
		)
	);

	$wp_customize->add_setting(
		'voyage_phone',
		array(
			'default'           => $defaults['phone'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'voyage_phone',
		array(
			'label'       => __( 'Phone', 'nexs-voyage' ),
			'description' => __( 'Shown as a call button in the header and menu, and on the CV. Leave empty to hide it.', 'nexs-voyage' ),
			'section'     => 'voyage',
			'type'        => 'tel',
		)
	);

	$wp_customize->add_setting(
		'voyage_linkedin',
		array(
			'default'           => $defaults['linkedin'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'voyage_linkedin',
		array(
			'label'       => __( 'LinkedIn URL', 'nexs-voyage' ),
			'description' => __( 'Shown as a LinkedIn button in the header and menu, and on the CV. Leave empty to hide it.', 'nexs-voyage' ),
			'section'     => 'voyage',
			'type'        => 'url',
		)
	);

	foreach ( array(
		'motion'        => __( 'Motion (animated AI visual, ticker, scroll reveals)', 'nexs-voyage' ),
		'show_portrait' => __( 'Show AI network behind the hero', 'nexs-voyage' ),
		'show_agents'   => __( 'Show the Agents section, the live agent graph (nexs-agentic; needs NEXS_AGENTIC_SECRET in wp-config.php)', 'nexs-voyage' ),
	) as $key => $label ) {
		$wp_customize->add_setting(
			'voyage_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'wp_validate_boolean',
			)
		);
		$wp_customize->add_control(
			'voyage_' . $key,
			array(
				'label'   => $label,
				'section' => 'voyage',
				'type'    => 'checkbox',
			)
		);
	}

	$wp_customize->add_setting(
		'voyage_cv',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'voyage_cv',
		array(
			'label'       => __( 'CV URL', 'nexs-voyage' ),
			'description' => __( 'Where the "Download CV" button in the Experience section points. Leave empty to use the page that has the "CV" template; with neither, the button is hidden.', 'nexs-voyage' ),
			'section'     => 'voyage',
			'type'        => 'url',
		)
	);
}
add_action( 'customize_register', 'voyage_customize_register' );
