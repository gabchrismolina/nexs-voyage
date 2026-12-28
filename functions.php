<?php
/**
 * Voyage theme bootstrap.
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

define( 'VOYAGE_VERSION', '2.75.0' );
define( 'VOYAGE_CV_TEMPLATE', 'page-templates/cv.php' );
define( 'VOYAGE_NEXS_AI_TEMPLATE', 'page-templates/nexs-ai.php' );
define( 'VOYAGE_EHUB_TEMPLATE', 'page-templates/ereseller-hub.php' );
define( 'VOYAGE_AUTH_TEMPLATE', 'page-templates/login-authenticator.php' );
define( 'VOYAGE_DONATIONS_TEMPLATE', 'page-templates/donations.php' );
define( 'VOYAGE_DOWNLOADS_TEMPLATE', 'page-templates/downloads.php' );
define( 'VOYAGE_GA_DASHBOARD_TEMPLATE', 'page-templates/ga-dashboard.php' );
define( 'VOYAGE_AI_USAGE_TEMPLATE', 'page-templates/ai-usage-tracker.php' );

require get_template_directory() . '/inc/content.php';
require get_template_directory() . '/inc/settings.php';
require get_template_directory() . '/inc/admin.php';
require get_template_directory() . '/inc/favicon.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/agentic.php';

/**
 * Theme supports and menus.
 */
function voyage_setup() {
	load_theme_textdomain( 'nexs-voyage', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'nexs-voyage' ),
		)
	);
}
add_action( 'after_setup_theme', 'voyage_setup' );

/**
 * Styles and scripts.
 */
function voyage_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'voyage-fonts',
		'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL is versioned by its query.
	);
	// The printable CV page is a standalone document with its own styles and no site chrome.
	if ( is_page_template( VOYAGE_CV_TEMPLATE ) ) {
		wp_enqueue_style( 'voyage-cv', $uri . '/assets/css/cv.css', array( 'voyage-fonts' ), VOYAGE_VERSION );
		return;
	}
	// The plugin landing pages (template-parts/landing.php) are standalone too, sharing one stylesheet. They reuse
	// voyage.js for the hero network canvas and the nav highlight, plus their own script for the screenshot tabs.
	if ( is_page_template( array( VOYAGE_NEXS_AI_TEMPLATE, VOYAGE_EHUB_TEMPLATE, VOYAGE_AUTH_TEMPLATE, VOYAGE_DONATIONS_TEMPLATE, VOYAGE_DOWNLOADS_TEMPLATE, VOYAGE_GA_DASHBOARD_TEMPLATE, VOYAGE_AI_USAGE_TEMPLATE ) ) ) {
		wp_enqueue_style( 'voyage-nexs-ai', $uri . '/assets/css/nexs-ai.css', array( 'voyage-fonts' ), VOYAGE_VERSION );
		foreach ( array( 'voyage' => 'voyage.js', 'voyage-nexs-ai' => 'nexs-ai.js' ) as $handle => $file ) {
			wp_enqueue_script(
				$handle,
				$uri . '/assets/js/' . $file,
				array(),
				VOYAGE_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
		return;
	}

	wp_enqueue_style( 'voyage', $uri . '/assets/css/voyage.css', array( 'voyage-fonts' ), VOYAGE_VERSION );

	// Theme toggle and mobile menu live on every page; the canvas/reveal code no-ops without its markup.
	wp_enqueue_script(
		'voyage',
		$uri . '/assets/js/voyage.js',
		array(),
		VOYAGE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'voyage_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function voyage_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'voyage_resource_hints', 10, 2 );

/**
 * Body class that switches on animations (CSS also respects prefers-reduced-motion).
 *
 * @param array $classes Body classes.
 * @return array
 */
function voyage_body_class( $classes ) {
	if ( voyage_mod( 'motion' ) ) {
		$classes[] = 'voyage-motion';
	}
	return $classes;
}
add_filter( 'body_class', 'voyage_body_class' );

/**
 * Link to a front-page section: a bare #hash on the front page, home URL + hash elsewhere.
 *
 * @param string $id Section id.
 * @return string
 */
function voyage_anchor( $id ) {
	return is_front_page() ? '#' . $id : home_url( '/#' . $id );
}

/**
 * The ready-made CV PDF shipped with the theme (built by bin/build-cv-pdf.sh), if it exists.
 *
 * @return array{url: string, name: string}|null URL (versioned, so a new build isn't served from cache) and file name.
 */
function voyage_cv_pdf() {
	$path = voyage_content( 'cv' )['pdf'] ?? '';
	if ( ! is_string( $path ) || '' === $path || ! file_exists( get_theme_file_path( $path ) ) ) {
		return null;
	}
	return array(
		'url'  => add_query_arg( 'ver', VOYAGE_VERSION, get_theme_file_uri( $path ) ),
		'name' => wp_basename( $path ),
	);
}

/**
 * The URL of the first published page using a page template.
 *
 * @param string $template Template file, e.g. 'page-templates/cv.php'.
 * @return string URL, or '' when no published page uses it.
 */
function voyage_template_page_url( $template ) {
	$pages = get_pages(
		array(
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- small, cached lookup.
			'meta_value'  => $template, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'number'      => 1,
			'post_status' => 'publish',
		)
	);
	return $pages ? (string) get_permalink( $pages[0] ) : '';
}

/**
 * A project's landing page URL: the published page using its template, else the published page with its slug.
 *
 * @param string $template Template file, e.g. 'page-templates/nexs-ai.php'.
 * @param string $slug     Fallback page slug.
 * @return string URL, or '' when neither page exists.
 */
function voyage_landing_url( $template, $slug = '' ) {
	$url = voyage_template_page_url( $template );
	if ( ! $url && $slug ) {
		$page = get_page_by_path( $slug );
		$url  = ( $page && 'publish' === $page->post_status ) ? (string) get_permalink( $page ) : '';
	}
	return $url;
}

/**
 * Where "Download CV" points: the Voyage → General CV URL if set, else the CV preview page (the first published page
 * using the CV template, whose "Save as PDF" downloads the theme's PDF), else that PDF itself.
 *
 * @return string URL, or '' when there is no CV.
 */
function voyage_cv_url() {
	$url = voyage_mod( 'cv' );
	if ( $url ) {
		return $url;
	}
	$page = voyage_template_page_url( VOYAGE_CV_TEMPLATE );
	if ( $page ) {
		return $page;
	}
	$pdf = voyage_cv_pdf();
	return $pdf ? $pdf['url'] : '';
}

/**
 * Extra attributes and screen-reader note for a "Download CV" link to voyage_cv_url(): the CV page (or a
 * Voyage → General URL) opens in a new tab; the theme's PDF, used only when there is no CV page, downloads directly.
 *
 * @return array{attrs: string, note: string} Escaped attributes (with a leading space) and the note text.
 */
function voyage_cv_link() {
	$pdf = voyage_cv_pdf();
	if ( $pdf && voyage_cv_url() === $pdf['url'] ) {
		return array(
			'attrs' => ' download="' . esc_attr( $pdf['name'] ) . '" type="application/pdf"',
			'note'  => __( '(PDF)', 'nexs-voyage' ),
		);
	}
	return array(
		'attrs' => ' target="_blank" rel="noopener"',
		'note'  => __( '(opens in a new tab)', 'nexs-voyage' ),
	);
}

/**
 * tel: URL for a phone number as typed (keeps digits and a leading +).
 *
 * @param string $phone Phone number.
 * @return string
 */
function voyage_tel_url( $phone ) {
	$digits = preg_replace( '/[^\d+]/', '', (string) $phone );
	return $digits ? 'tel:' . $digits : '';
}

/**
 * WhatsApp chat link (wa.me) for a phone number as typed, in international format.
 *
 * @param string $phone Phone number.
 * @return string
 */
function voyage_whatsapp_url( $phone ) {
	$digits = preg_replace( '/\D/', '', (string) $phone );
	return $digits ? 'https://wa.me/' . $digits : '';
}

/**
 * LinkedIn / call (or WhatsApp) / email icon buttons (each only when set in Voyage → General).
 *
 * @param string $class        Class for each link (size variant).
 * @param int    $icon_size    Icon size in px.
 * @param string $mail_subject Optional subject for the email link.
 * @param bool   $whatsapp     Link the phone number to a WhatsApp chat (new tab) instead of a call.
 * @return string Safe HTML, or '' when none are set.
 */
function voyage_contact_links( $class = 'v-contact', $icon_size = 15, $mail_subject = '', $whatsapp = false ) {
	$links = array();
	if ( voyage_mod( 'linkedin' ) ) {
		$links[] = array( voyage_mod( 'linkedin' ), 'linkedin', __( 'LinkedIn', 'nexs-voyage' ), true );
	}
	$tel = $whatsapp ? voyage_whatsapp_url( voyage_mod( 'phone' ) ) : voyage_tel_url( voyage_mod( 'phone' ) );
	if ( $tel && $whatsapp ) {
		/* translators: %s: phone number. */
		$links[] = array( $tel, 'whatsapp', sprintf( __( 'WhatsApp %s', 'nexs-voyage' ), voyage_mod( 'phone' ) ), true );
	} elseif ( $tel ) {
		/* translators: %s: phone number. */
		$links[] = array( $tel, 'phone', sprintf( __( 'Call %s', 'nexs-voyage' ), voyage_mod( 'phone' ) ), false );
	}
	if ( voyage_mod( 'email' ) ) {
		/* translators: %s: email address. */
		$links[] = array( 'mailto:' . voyage_mod( 'email' ) . ( $mail_subject ? '?subject=' . rawurlencode( $mail_subject ) : '' ), 'mail', sprintf( __( 'Email %s', 'nexs-voyage' ), voyage_mod( 'email' ) ), false );
	}
	$solid = array(
		'linkedin' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452z',
		'phone'    => 'M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z',
		'whatsapp' => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z',
		'mail'     => 'M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z',
	);
	ob_start();
	foreach ( $links as $link ) {
		list( $href, $icon, $label, $external ) = $link;
		printf(
			'<a class="%1$s" href="%2$s" aria-label="%3$s" title="%3$s"%4$s>',
			esc_attr( $class ),
			esc_url( $href, array( 'http', 'https', 'mailto', 'tel' ) ),
			esc_attr( $external ? $label . ' ' . __( '(opens in a new tab)', 'nexs-voyage' ) : $label ),
			$external ? ' target="_blank" rel="noopener"' : ''
		);
		if ( isset( $solid[ $icon ] ) ) {
			echo '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . esc_attr( $solid[ $icon ] ) . '"></path></svg>'; // Filled glyphs, sized in CSS.
		} else {
			voyage_icon( $icon, $icon_size );
		}
		echo '</a>';
	}
	return (string) ob_get_clean();
}

/**
 * Escape text and turn **starred** parts into <strong>.
 *
 * @param string $text Plain text.
 * @return string Safe HTML.
 */
function voyage_strong( $text ) {
	return preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', esc_html( $text ) );
}

/**
 * Escape text and turn {braced} parts into accent-coloured spans.
 *
 * @param string $text Plain text.
 * @return string Safe HTML.
 */
function voyage_accent( $text ) {
	return preg_replace( '/\{(.+?)\}/', '<span class="v-accent">$1</span>', esc_html( $text ) );
}

/**
 * Brand label with the "/" muted, e.g. nexs<span>/</span>origin.
 *
 * @return string Safe HTML.
 */
function voyage_brand_html() {
	$parts = explode( '/', (string) voyage_mod( 'brand' ), 2 );
	$html  = esc_html( $parts[0] );
	if ( isset( $parts[1] ) ) {
		$html .= '<span class="v-slash">/</span>' . esc_html( $parts[1] );
	}
	return $html;
}

/**
 * Print an image from an attachment ID or URL.
 *
 * @param int|string $image Attachment ID or URL.
 * @param string     $alt   Alt text (URLs only; attachments use their own).
 * @param string     $class CSS class.
 * @param string     $size  Image size for attachments.
 */
function voyage_image( $image, $alt = '', $class = '', $size = 'large' ) {
	if ( is_numeric( $image ) && (int) $image > 0 ) {
		echo wp_get_attachment_image( (int) $image, $size, false, array( 'class' => $class, 'loading' => 'lazy' ) );
	} elseif ( is_string( $image ) && '' !== $image ) {
		printf( '<img src="%s" alt="%s" class="%s" loading="lazy" decoding="async">', esc_url( $image ), esc_attr( $alt ), esc_attr( $class ) );
	}
}

/**
 * URL for an image given as a theme-relative path, an attachment ID or a full URL.
 *
 * @param int|string $image Theme path (e.g. assets/images/x.jpg), attachment ID or URL.
 * @param string     $size  Image size for attachments.
 * @return string URL, or '' when there is none.
 */
function voyage_image_url( $image, $size = 'full' ) {
	if ( is_numeric( $image ) && (int) $image > 0 ) {
		return (string) wp_get_attachment_image_url( (int) $image, $size );
	}
	if ( ! is_string( $image ) || '' === $image ) {
		return '';
	}
	return preg_match( '#^(https?:)?//#', $image ) ? $image : get_theme_file_uri( $image );
}

/**
 * A project's screenshots with their image URL, alt text and number resolved; shots without an image are skipped.
 *
 * @param array $project One entry of voyage_content( 'projects' ).
 * @return array[] Each shot plus 'full', 'alt' and 'num' (01, 02, …).
 */
function voyage_project_shots( $project ) {
	$shots = array();
	foreach ( (array) ( $project['shots'] ?? array() ) as $shot ) {
		$full = voyage_image_url( $shot['image'] ?? '' );
		if ( ! $full ) {
			continue;
		}
		$shot['title'] = $shot['title'] ?? '';
		$shots[]       = array_merge(
			$shot,
			array(
				'full' => $full,
				/* translators: 1: project name, 2: screen name. */
				'alt'  => sprintf( __( '%1$s — %2$s screen', 'nexs-voyage' ), $project['title'] ?? '', $shot['title'] ),
				'num'  => sprintf( '%02d', count( $shots ) + 1 ),
			)
		);
	}
	return $shots;
}

/**
 * Inline SVG icons (Lucide-style, matching the design).
 *
 * @param string $name   Icon name.
 * @param int    $size   Pixel size.
 * @param float  $stroke Stroke width.
 * @param string $class  Extra class.
 */
function voyage_icon( $name, $size = 18, $stroke = 1.75, $class = '' ) {
	$paths = array(
		'brand'    => '<path d="m6 17 5-5-5-5"></path><path d="m13 17 5-5-5-5"></path>',
		'arrow'    => '<path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>',
		'pin'      => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle>',
		'linkedin' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect width="4" height="12" x="2" y="9"></rect><circle cx="4" cy="4" r="2"></circle>',
		'phone'    => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>',
		// Filled brand glyph (the CV's phone row links to WhatsApp).
		'whatsapp' => '<path fill="currentColor" stroke="none" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"></path>',
		'mail'     => '<rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>',
		'globe'    => '<circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path>',
		'link'     => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>',
		'copy'     => '<rect width="14" height="14" x="8" y="8" rx="2"></rect><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path>',
		'download' => '<path d="M12 15V3"></path><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="m7 10 5 5 5-5"></path>',
		'upload'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" x2="12" y1="3" y2="15"></line>',
		'code'     => '<path d="m16 18 6-6-6-6"></path><path d="m8 6-6 6 6 6"></path>',
		'chart'    => '<path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path>',
		'sliders'  => '<line x1="21" x2="14" y1="4" y2="4"></line><line x1="10" x2="3" y1="4" y2="4"></line><line x1="21" x2="12" y1="12" y2="12"></line><line x1="8" x2="3" y1="12" y2="12"></line><line x1="21" x2="16" y1="20" y2="20"></line><line x1="12" x2="3" y1="20" y2="20"></line><line x1="14" x2="14" y1="2" y2="6"></line><line x1="8" x2="8" y1="10" y2="14"></line><line x1="16" x2="16" y1="18" y2="22"></line>',
		'sun'      => '<circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path><path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path><path d="M2 12h2"></path><path d="M20 12h2"></path><path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path>',
		'moon'     => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>',
		'plug'     => '<path d="M12 22v-5"></path><path d="M9 8V2"></path><path d="M15 8V2"></path><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"></path>',
		'cart'     => '<circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>',
		'store'    => '<path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"></path><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"></path><path d="M2 7h20"></path><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"></path>',
		'terminal' => '<polyline points="4 17 10 11 4 5"></polyline><line x1="12" x2="20" y1="19" y2="19"></line>',
		'server'   => '<rect width="20" height="8" x="2" y="2" rx="2"></rect><rect width="20" height="8" x="2" y="14" rx="2"></rect><path d="M6 6h.01"></path><path d="M6 18h.01"></path>',
		'workflow' => '<rect width="8" height="8" x="3" y="3" rx="2"></rect><path d="M7 11v4a2 2 0 0 0 2 2h4"></path><rect width="8" height="8" x="13" y="13" rx="2"></rect>',
		'sparkles' => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"></path>',
		'menu'     => '<path d="M4 7h16"></path><path d="M4 12h16"></path><path d="M4 17h16"></path>',
		'coffee'   => '<path d="M10 2v2"></path><path d="M14 2v2"></path><path d="M6 2v2"></path><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"></path>',
		'panel-left' => '<rect width="18" height="18" x="3" y="3" rx="2"></rect><path d="M9 3v18"></path>',
		'heart'    => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>',
		'close'    => '<path d="M18 6 6 18"></path><path d="m6 6 12 12"></path>',
		'quote'    => '<path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>',
		'prev'     => '<path d="m15 18-6-6 6-6"></path>',
		'next'     => '<path d="m9 18 6-6-6-6"></path>',
		'expand'   => '<path d="M15 3h6v6"></path><path d="M9 21H3v-6"></path><path d="M21 3l-7 7"></path><path d="M3 21l7-7"></path>',
		'shield'   => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path>',
		'calendar-check' => '<path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path><path d="m9 16 2 2 4-4"></path>',
		'book'     => '<path d="M12 7v14"></path><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"></path>',
		'user'     => '<circle cx="12" cy="8" r="5"></circle><path d="M20 21a8 8 0 0 0-16 0"></path>',
		'activity' => '<path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path>',
		'message'  => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>',
		'wrench'   => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94z"></path>',
		'check'    => '<circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path>',
		'layout'   => '<rect width="18" height="18" x="3" y="3" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path>',
		'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M3 5v14a9 3 0 0 0 18 0V5"></path><path d="M3 12a9 3 0 0 0 18 0"></path>',
		'lock'     => '<rect width="18" height="11" x="3" y="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>',
		'clock'    => '<circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path>',
		'bag'      => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><path d="M3 6h18"></path><path d="M16 10a4 4 0 0 1-8 0"></path>',
		'refresh'  => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path><path d="M21 3v5h-5"></path><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path><path d="M8 16H3v5"></path>',
		'send'     => '<path d="m22 2-7 20-4-9-9-4Z"></path><path d="M22 2 11 13"></path>',
		'card'     => '<rect width="20" height="14" x="2" y="5" rx="2"></rect><line x1="2" x2="22" y1="10" y2="10"></line>',
		'dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect>',
		'layers'   => '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"></path><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"></path><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"></path>',
		'users'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
		'package'  => '<path d="m7.5 4.27 9 5.15"></path><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path>',
		'arrows'   => '<path d="M8 3 4 7l4 4"></path><path d="M4 7h16"></path><path d="m16 21 4-4-4-4"></path><path d="M20 17H4"></path>',
		'pulse'    => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>',
		'percent'  => '<line x1="19" x2="5" y1="5" y2="19"></line><circle cx="6.5" cy="6.5" r="2.5"></circle><circle cx="17.5" cy="17.5" r="2.5"></circle>',
		'palette'  => '<circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"></path>',
		'smartphone'  => '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"></rect><path d="M12 18h.01"></path>',
		'toggle'      => '<rect width="20" height="12" x="2" y="6" rx="6" ry="6"></rect><circle cx="16" cy="12" r="2"></circle>',
		'list-checks' => '<path d="m3 17 2 2 4-4"></path><path d="m3 7 2 2 4-4"></path><path d="M13 6h8"></path><path d="M13 12h8"></path><path d="M13 18h8"></path>',
		'rotate-ccw'  => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path>',
		'log-in'      => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><path d="m10 17 5-5-5-5"></path><path d="M15 12H3"></path>',
		'qr-code'     => '<rect width="5" height="5" x="3" y="3" rx="1"></rect><rect width="5" height="5" x="16" y="3" rx="1"></rect><rect width="5" height="5" x="3" y="16" rx="1"></rect><path d="M21 16h-3a2 2 0 0 0-2 2v3"></path><path d="M21 21v.01"></path><path d="M12 7v3a2 2 0 0 1-2 2H7"></path><path d="M3 12h.01"></path><path d="M12 3h.01"></path><path d="M12 16v.01"></path><path d="M16 12h1"></path><path d="M21 12v.01"></path><path d="M12 21v-1"></path>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return;
	}
	printf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="%3$s" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $class ),
		(int) $size,
		esc_attr( (string) $stroke ),
		$paths[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup above.
	);
}

/**
 * Fallback for the primary menu: the design's in-page section links.
 *
 * @param array $args wp_nav_menu() arguments (only menu_class is used).
 */
function voyage_nav_fallback( $args = array() ) {
	$class = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'v-nav__links';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( voyage_content( 'nav' ) as $id => $label ) {
		if ( 'agents' === $id && ! voyage_agents_enabled() ) {
			continue;
		}
		printf( '<li><a href="%s">%s</a></li>', esc_url( voyage_anchor( $id ) ), esc_html( $label ) );
	}
	echo '</ul>';
}
