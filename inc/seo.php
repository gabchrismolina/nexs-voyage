<?php
/**
 * SEO: meta description, canonical, Open Graph, Twitter cards, schema.org JSON-LD, robots and the page title.
 *
 * Everything here steps aside when a dedicated SEO plugin (Yoast, Rank Math, All in One SEO, SEOPress,
 * SiteSEO, The SEO Framework) is active, so tags are never printed twice. Edit the copy in Customize → Voyage SEO.
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Folder names of the active plugins (single site and network-activated).
 *
 * @return string[]
 */
function voyage_seo_active_plugin_dirs() {
	$plugins = (array) get_option( 'active_plugins', array() );
	if ( is_multisite() ) {
		$plugins = array_merge( $plugins, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
	}
	$dirs = array();
	foreach ( $plugins as $plugin ) {
		$dir    = strstr( (string) $plugin, '/', true );
		$dirs[] = false === $dir ? (string) $plugin : $dir;
	}
	return array_unique( $dirs );
}

/**
 * Whether SiteSEO (free or Pro) is active.
 *
 * @return bool
 */
function voyage_seo_siteseo_active() {
	return defined( 'SITESEO_VERSION' ) || defined( 'SITESEO_PRO_VERSION' )
		|| (bool) array_intersect( array( 'siteseo', 'siteseo-pro' ), voyage_seo_active_plugin_dirs() );
}

/**
 * Whether a dedicated SEO plugin is handling meta tags and structured data. While one is active the theme prints
 * nothing of its own, and takes over by itself as soon as the plugin is deactivated.
 *
 * @return bool
 */
function voyage_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) || voyage_seo_siteseo_active();
	/**
	 * Filters whether the theme should skip its own SEO output.
	 *
	 * @param bool $active True when an SEO plugin is active.
	 */
	return (bool) apply_filters( 'voyage_seo_plugin_active', $active );
}

/**
 * Whether the current request is a page that uses the printable CV template.
 *
 * @return bool
 */
function voyage_seo_is_cv() {
	return is_page_template( VOYAGE_CV_TEMPLATE );
}

/**
 * Plain-text excerpt trimmed for a meta description (about 155 characters, cut on a word boundary).
 *
 * @param string $text Any text; tags and shortcodes are removed.
 * @return string
 */
function voyage_seo_trim( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $text ) ) ) );
	if ( mb_strlen( $text ) <= 160 ) {
		return $text;
	}
	$cut = preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, 157 ) );
	return rtrim( $cut, ' ,;:-' ) . '…';
}

/**
 * The page's meta description.
 *
 * @return string
 */
function voyage_seo_description() {
	$description = '';
	if ( is_singular() && ! is_front_page() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : $post->post_content;
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$description = term_description();
	}
	$description = voyage_seo_trim( $description );
	if ( '' === $description ) {
		$description = voyage_seo_trim( voyage_mod( 'seo_description' ) );
	}
	/**
	 * Filters the meta description.
	 *
	 * @param string $description Description text.
	 */
	return (string) apply_filters( 'voyage_seo_description', $description );
}

/**
 * The URL of the current page, used for the canonical link, og:url and the schema graph.
 *
 * @return string
 */
function voyage_seo_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) get_permalink();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? home_url( '/' ) : $link;
	}
	return home_url( '/' );
}

/**
 * Share image (Open Graph / Twitter): the post's featured image, else the Customizer image, else the theme's default card.
 *
 * @return array{url: string, width: int, height: int, alt: string}
 */
function voyage_seo_image() {
	$id = 0;
	if ( is_singular() && ! is_front_page() && has_post_thumbnail() ) {
		$id = (int) get_post_thumbnail_id();
	}
	if ( ! $id ) {
		$id = (int) voyage_mod( 'seo_image' );
	}
	if ( $id ) {
		$src = wp_get_attachment_image_src( $id, 'full' );
		if ( $src ) {
			return array(
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
				'alt'    => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ?: voyage_seo_name() . ' — ' . voyage_seo_role(),
			);
		}
	}
	return array(
		'url'    => get_theme_file_uri( 'assets/images/og-default.png' ),
		'width'  => 1200,
		'height' => 630,
		'alt'    => voyage_seo_name() . ' — ' . voyage_seo_role(),
	);
}

/**
 * The person's name for titles and structured data.
 *
 * @return string
 */
function voyage_seo_name() {
	return (string) ( voyage_content( 'hero' )['name'] ?? get_bloginfo( 'name' ) );
}

/**
 * The person's role for titles and structured data.
 *
 * @return string
 */
function voyage_seo_role() {
	return (string) ( voyage_content( 'hero' )['role'] ?? '' );
}

/**
 * Front-page title: "Gabriel Molina · AI Senior Software Engineer" instead of "Site name – tagline".
 *
 * @param array $parts Title parts.
 * @return array
 */
function voyage_seo_title_parts( $parts ) {
	if ( voyage_seo_plugin_active() || ! is_front_page() ) {
		return $parts;
	}
	$role = voyage_seo_role();
	return array(
		'title' => voyage_seo_name() . ( $role ? ' · ' . $role : '' ),
		'site'  => get_bloginfo( 'name' ),
	);
}
add_filter( 'document_title_parts', 'voyage_seo_title_parts' );

/**
 * Title separator.
 *
 * @return string
 */
function voyage_seo_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'voyage_seo_title_separator' );

/**
 * Robots directives: the CV page is a printable duplicate of the Experience section (and carries contact
 * details), so it is kept out of search results unless "Index the CV page" is ticked. Large image previews are on.
 *
 * @param array $robots Directives.
 * @return array
 */
function voyage_seo_robots( $robots ) {
	if ( voyage_seo_plugin_active() ) {
		return $robots;
	}
	if ( voyage_seo_is_cv() && ! voyage_mod( 'seo_index_cv' ) ) {
		$robots['noindex'] = true;
		unset( $robots['index'] );
		if ( empty( $robots['nofollow'] ) ) { // Don't contradict a site-wide nofollow ("Discourage search engines").
			$robots['follow'] = true;
		}
	}
	$robots['max-image-preview'] = 'large';
	$robots['max-snippet']       = '-1';
	$robots['max-video-preview'] = '-1';
	return $robots;
}
add_filter( 'wp_robots', 'voyage_seo_robots' );

/**
 * Print description, canonical, Open Graph and Twitter tags.
 */
function voyage_seo_meta() {
	if ( voyage_seo_plugin_active() || is_404() || is_search() ) {
		return;
	}
	$title       = wp_get_document_title();
	$description = voyage_seo_description();
	$url         = voyage_seo_url();

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	// WordPress prints the canonical link for singular pages itself; cover the rest (e.g. a posts-page front).
	if ( ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
	if ( voyage_seo_is_cv() ) {
		return;
	}

	$image = voyage_seo_image();
	$type  = is_singular( 'post' ) ? 'article' : 'website';
	$tags  = array(
		'og:type'         => $type,
		'og:site_name'    => get_bloginfo( 'name' ),
		'og:locale'       => str_replace( '-', '_', get_locale() ),
		'og:title'        => $title,
		'og:description'  => $description,
		'og:url'          => $url,
		'og:image'        => $image['url'],
		'og:image:width'  => (string) $image['width'],
		'og:image:height' => (string) $image['height'],
		'og:image:alt'    => $image['alt'],
	);
	if ( 'article' === $type ) {
		$tags['article:published_time'] = get_post_time( 'c', true );
		$tags['article:modified_time']  = get_post_modified_time( 'c', true );
	}
	foreach ( $tags as $property => $content ) {
		if ( '' !== (string) $content ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
		}
	}

	$twitter = array(
		'twitter:card'        => 'summary_large_image',
		'twitter:title'       => $title,
		'twitter:description' => $description,
		'twitter:image'       => $image['url'],
		'twitter:image:alt'   => $image['alt'],
	);
	foreach ( $twitter as $name => $content ) {
		if ( '' !== (string) $content ) {
			printf( '<meta name="%s" content="%s">' . "\n", esc_attr( $name ), esc_attr( $content ) );
		}
	}
}
add_action( 'wp_head', 'voyage_seo_meta', 2 );

/**
 * Profile links for the Person's sameAs: LinkedIn plus any extra URLs added in Customize → Voyage SEO
 * (one per line). Only https:// addresses are kept.
 *
 * @return string[]
 */
function voyage_seo_same_as() {
	$urls = array( (string) voyage_mod( 'linkedin' ) );
	foreach ( preg_split( '/\R/', (string) voyage_mod( 'seo_same_as' ) ) as $line ) {
		$urls[] = $line;
	}
	$clean = array();
	foreach ( $urls as $url ) {
		$url = trim( (string) $url );
		if ( '' !== $url && 0 === strpos( $url, 'https://' ) ) {
			$clean[] = esc_url_raw( $url );
		}
	}
	return array_values( array_unique( array_filter( $clean ) ) );
}

/**
 * Sanitize a list of profile URLs (one per line): keeps https:// addresses only.
 *
 * @param string $value Submitted value.
 * @return string
 */
function voyage_seo_sanitize_urls( $value ) {
	$clean = array();
	foreach ( preg_split( '/\R/', (string) $value ) as $line ) {
		$line = trim( $line );
		if ( 0 === strpos( $line, 'https://' ) ) {
			$clean[] = esc_url_raw( $line );
		}
	}
	return implode( "\n", array_unique( array_filter( $clean ) ) );
}

/**
 * The content key of the plugin landing page being shown, or '' on any other page.
 *
 * @return string nexs_ai|ereseller_hub|login_authenticator|donations|downloads
 */
function voyage_seo_landing_key() {
	$map = array(
		VOYAGE_NEXS_AI_TEMPLATE  => 'nexs_ai',
		VOYAGE_EHUB_TEMPLATE     => 'ereseller_hub',
		VOYAGE_AUTH_TEMPLATE     => 'login_authenticator',
		VOYAGE_DONATIONS_TEMPLATE => 'donations',
		VOYAGE_DOWNLOADS_TEMPLATE => 'downloads',
	);
	foreach ( $map as $template => $key ) {
		if ( is_page_template( $template ) ) {
			return $key;
		}
	}
	return '';
}

/**
 * Structured data for a plugin landing page: WebPage, SoftwareApplication (name, summary, download link and
 * screenshot as the page itself states them), BreadcrumbList, WebSite and the author. No prices, ratings or
 * reviews are marked up.
 *
 * @return array|null schema.org @graph document, or null when the page is not a landing page.
 */
function voyage_seo_landing_graph() {
	$key = voyage_seo_landing_key();
	if ( '' === $key || ! is_singular() ) {
		return null;
	}
	$content = (array) voyage_content( $key );
	$hero    = (array) ( $content['hero'] ?? array() );
	$home    = home_url( '/' );
	$url     = voyage_seo_url();
	$name    = trim( (string) ( $content['title'] ?? '' ) );
	$name    = '' !== $name ? $name : get_the_title();
	$summary = trim( (string) ( $hero['lede'] ?? '' ) );
	$summary = '' !== $summary ? $summary : voyage_seo_description();

	$software = array(
		'@type'               => 'SoftwareApplication',
		'@id'                 => $url . '#software',
		'name'                => $name,
		'description'         => $summary,
		'url'                 => $url,
		'applicationCategory' => 'WordPress plugin',
		'operatingSystem'     => 'WordPress',
		'author'              => array( '@id' => $home . '#person' ),
	);
	$image = ! empty( $hero['image'] ) ? voyage_image_url( $hero['image'] ) : '';
	if ( $image ) {
		$software['screenshot'] = $image;
	}
	if ( ! empty( $hero['download_url'] ) && 0 === strpos( (string) $hero['download_url'], 'https://' ) ) {
		$software['downloadUrl'] = esc_url_raw( $hero['download_url'] );
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'      => 'WebSite',
				'@id'        => $home . '#website',
				'url'        => $home,
				'name'       => get_bloginfo( 'name' ),
				'inLanguage' => get_bloginfo( 'language' ),
			),
			array(
				'@type'      => 'WebPage',
				'@id'        => $url . '#webpage',
				'url'        => $url,
				'name'       => wp_get_document_title(),
				'isPartOf'   => array( '@id' => $home . '#website' ),
				'about'      => array( '@id' => $url . '#software' ),
				'mainEntity' => array( '@id' => $url . '#software' ),
				'breadcrumb' => array( '@id' => $url . '#breadcrumb' ),
				'inLanguage' => get_bloginfo( 'language' ),
			),
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => get_bloginfo( 'name' ),
						'item'     => $home,
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => $name,
						'item'     => $url,
					),
				),
			),
			$software,
			array(
				'@type' => 'Person',
				'@id'   => $home . '#person',
				'name'  => voyage_seo_name(),
				'url'   => $home,
			),
		),
	);
	/**
	 * Filters the landing-page schema.org graph.
	 *
	 * @param array  $graph JSON-LD document.
	 * @param string $key   Content key of the landing page.
	 */
	return apply_filters( 'voyage_seo_landing_graph', $graph, $key );
}

/**
 * Structured data for the front page: WebSite, Person (with the organisation they founded) and ProfilePage.
 *
 * @return array|null schema.org @graph document, or null when not on the front page.
 */
function voyage_seo_graph() {
	if ( ! is_front_page() ) {
		return voyage_seo_landing_graph();
	}
	$home   = home_url( '/' );
	$name   = voyage_seo_name();
	$image  = voyage_seo_image();
	$same   = voyage_seo_same_as();
	$brand  = trim( str_replace( '/', ' ', (string) voyage_mod( 'brand' ) ) );
	$brand  = $brand ? ucwords( $brand ) : get_bloginfo( 'name' );
	$stack  = array_map( 'strval', (array) voyage_content( 'stack' ) );
	$place  = array_map( 'trim', explode( ',', (string) voyage_mod( 'location' ) ) );
	$person = array(
		'@type'       => 'Person',
		'@id'         => $home . '#person',
		'name'        => $name,
		'url'         => $home,
		'jobTitle'    => voyage_seo_role(),
		'description' => voyage_seo_description(),
		'image'       => array(
			'@type' => 'ImageObject',
			'url'   => $image['url'],
		),
		'worksFor'    => array(
			'@type' => 'Organization',
			'@id'   => $home . '#organization',
			'name'  => $brand,
			'url'   => $home,
			'founder' => array( '@id' => $home . '#person' ),
		),
		'knowsAbout'  => $stack,
	);
	if ( $same ) {
		$person['sameAs'] = $same;
	}
	// "City, 8000, Country": a part that is only digits is the postcode, not part of the place name.
	$postcode = '';
	$place    = array_values(
		array_filter(
			$place,
			static function ( $part ) use ( &$postcode ) {
				if ( preg_match( '/^\d{3,10}$/', $part ) ) {
					$postcode = $part;
					return false;
				}
				return '' !== $part;
			}
		)
	);
	if ( $place ) {
		$address = array(
			'@type'           => 'PostalAddress',
			'addressLocality' => $place[0],
			'addressCountry'  => end( $place ),
		);
		if ( $postcode ) {
			$address['postalCode'] = $postcode;
		}
		$person['homeLocation'] = array(
			'@type'   => 'Place',
			'name'    => implode( ', ', $place ),
			'address' => $address,
		);
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'     => 'WebSite',
				'@id'       => $home . '#website',
				'url'       => $home,
				'name'      => get_bloginfo( 'name' ),
				'inLanguage' => get_bloginfo( 'language' ),
				'publisher' => array( '@id' => $home . '#person' ),
			),
			array(
				'@type'      => 'ProfilePage',
				'@id'        => $home . '#profile',
				'url'        => $home,
				'name'       => wp_get_document_title(),
				'isPartOf'   => array( '@id' => $home . '#website' ),
				'mainEntity' => array( '@id' => $home . '#person' ),
				'inLanguage' => get_bloginfo( 'language' ),
			),
			$person,
		),
	);
	/**
	 * Filters the front-page schema.org graph.
	 *
	 * @param array $graph JSON-LD document.
	 */
	return apply_filters( 'voyage_seo_graph', $graph );
}

/**
 * Print the JSON-LD block.
 */
function voyage_seo_jsonld() {
	if ( voyage_seo_plugin_active() ) {
		return;
	}
	$graph = voyage_seo_graph();
	if ( ! $graph ) {
		return;
	}
	wp_print_inline_script_tag(
		wp_json_encode( $graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ),
		array( 'type' => 'application/ld+json' )
	);
}
add_action( 'wp_head', 'voyage_seo_jsonld', 3 );

/**
 * Clean a site-verification value: accepts the bare token or a pasted <meta ... content="..."> tag.
 *
 * @param string $value Submitted value.
 * @return string
 */
function voyage_seo_sanitize_token( $value ) {
	$value = (string) $value;
	if ( preg_match( '/content\s*=\s*["\']([^"\']+)["\']/i', $value, $m ) ) {
		$value = $m[1];
	}
	return preg_replace( '/[^A-Za-z0-9_\-]/', '', $value );
}

/**
 * Clean a Google Analytics 4 measurement ID (G-XXXXXXX).
 *
 * @param string $value Submitted value.
 * @return string
 */
function voyage_seo_sanitize_ga( $value ) {
	$value = strtoupper( trim( (string) $value ) );
	return preg_match( '/^G-[A-Z0-9]{4,}$/', $value ) ? $value : '';
}

/**
 * Clean a Google Tag Manager container ID (GTM-XXXXXXX).
 *
 * @param string $value Submitted value.
 * @return string
 */
function voyage_seo_sanitize_gtm( $value ) {
	$value = strtoupper( trim( (string) $value ) );
	return preg_match( '/^GTM-[A-Z0-9]{4,}$/', $value ) ? $value : '';
}

/**
 * Search Console / Bing Webmaster verification tags.
 */
function voyage_seo_verification() {
	if ( ! is_front_page() ) {
		return;
	}
	$tags = array(
		'google-site-verification' => voyage_seo_sanitize_token( voyage_mod( 'seo_google_verification' ) ),
		'msvalidate.01'            => voyage_seo_sanitize_token( voyage_mod( 'seo_bing_verification' ) ),
	);
	foreach ( $tags as $name => $content ) {
		if ( $content ) {
			printf( '<meta name="%s" content="%s">' . "\n", esc_attr( $name ), esc_attr( $content ) );
		}
	}
}
add_action( 'wp_head', 'voyage_seo_verification', 2 );

/**
 * Whether to load analytics: not for logged-in editors, in the Customizer preview, or while SiteSEO runs its own tracking.
 *
 * @return bool
 */
function voyage_seo_track() {
	return ! is_user_logged_in() && ! is_customize_preview() && ! voyage_seo_siteseo_active();
}

/**
 * Google Tag Manager (when set) or Google Analytics 4 in the head. Set one, not both: a GA4 tag inside the
 * Tag Manager container would otherwise be counted twice.
 */
function voyage_seo_analytics() {
	if ( ! voyage_seo_track() ) {
		return;
	}
	$gtm = voyage_seo_sanitize_gtm( voyage_mod( 'seo_gtm_id' ) );
	$ga  = voyage_seo_sanitize_ga( voyage_mod( 'seo_ga_id' ) );
	if ( $gtm ) {
		wp_print_inline_script_tag(
			"(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','" . esc_js( $gtm ) . "');"
		);
	} elseif ( $ga ) {
		wp_print_script_tag(
			array(
				'async' => true,
				'src'   => 'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $ga ),
			)
		);
		wp_print_inline_script_tag( "window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . esc_js( $ga ) . "');" );
	}
}
add_action( 'wp_head', 'voyage_seo_analytics', 4 );

/**
 * Tag Manager's no-JavaScript fallback, right after <body> opens.
 */
function voyage_seo_analytics_noscript() {
	$gtm = voyage_seo_sanitize_gtm( voyage_mod( 'seo_gtm_id' ) );
	if ( $gtm && voyage_seo_track() ) {
		printf(
			'<noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n",
			esc_url( 'https://www.googletagmanager.com/ns.html?id=' . rawurlencode( $gtm ) )
		);
	}
}
add_action( 'wp_body_open', 'voyage_seo_analytics_noscript' );

/**
 * Customizer: SEO settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function voyage_seo_customize_register( $wp_customize ) {
	$defaults = voyage_mod_defaults();

	$wp_customize->add_section(
		'voyage_seo',
		array(
			'title'       => __( 'Voyage SEO', 'nexs-voyage' ),
			'description' => __( 'Search and social-sharing details. Ignored while an SEO plugin (SiteSEO, Yoast, Rank Math, All in One SEO, SEOPress) is active; the theme takes over once it is deactivated.', 'nexs-voyage' ),
			'priority'    => 31,
		)
	);

	$wp_customize->add_setting(
		'voyage_seo_description',
		array(
			'default'           => $defaults['seo_description'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'voyage_seo_description',
		array(
			'label'       => __( 'Meta description', 'nexs-voyage' ),
			'description' => __( 'Shown under your title in search results and in link previews. Aim for 120–160 characters.', 'nexs-voyage' ),
			'section'     => 'voyage_seo',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'voyage_seo_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'voyage_seo_image',
			array(
				'label'       => __( 'Share image', 'nexs-voyage' ),
				'description' => __( 'Used for link previews (LinkedIn, Slack, X, Facebook). 1200 × 630 px works best. Leave empty for the theme\'s default card.', 'nexs-voyage' ),
				'section'     => 'voyage_seo',
				'mime_type'   => 'image',
			)
		)
	);

	$wp_customize->add_setting(
		'voyage_seo_same_as',
		array(
			'default'           => '',
			'sanitize_callback' => 'voyage_seo_sanitize_urls',
		)
	);
	$wp_customize->add_control(
		'voyage_seo_same_as',
		array(
			'label'       => __( 'Other profile links', 'nexs-voyage' ),
			'description' => __( 'Your other public profiles (GitHub, WordPress.org author page and so on), one https:// address per line. Added to the structured data next to LinkedIn so search engines and AI tools can tell it is the same person.', 'nexs-voyage' ),
			'section'     => 'voyage_seo',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'voyage_seo_index_cv',
		array(
			'default'           => $defaults['seo_index_cv'],
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'voyage_seo_index_cv',
		array(
			'label'       => __( 'Allow search engines to index the CV page', 'nexs-voyage' ),
			'description' => __( 'Off by default: the CV repeats the Experience section and includes contact details.', 'nexs-voyage' ),
			'section'     => 'voyage_seo',
			'type'        => 'checkbox',
		)
	);

	$fields = array(
		'seo_google_verification' => array(
			__( 'Google Search Console verification', 'nexs-voyage' ),
			__( 'The token from the HTML tag method (paste the whole <meta> tag or just the content value). Not needed if you verified with a DNS record.', 'nexs-voyage' ),
			'voyage_seo_sanitize_token',
		),
		'seo_bing_verification'   => array(
			__( 'Bing Webmaster verification', 'nexs-voyage' ),
			__( 'The msvalidate.01 content value. Optional.', 'nexs-voyage' ),
			'voyage_seo_sanitize_token',
		),
		'seo_ga_id'               => array(
			__( 'Google Analytics 4 measurement ID', 'nexs-voyage' ),
			__( 'For example G-ABC123XYZ. Not loaded for logged-in users. Leave empty if you use Tag Manager.', 'nexs-voyage' ),
			'voyage_seo_sanitize_ga',
		),
		'seo_gtm_id'              => array(
			__( 'Google Tag Manager container ID', 'nexs-voyage' ),
			__( 'For example GTM-ABC123. When set, it replaces the Analytics ID above, so add GA4 inside the container instead.', 'nexs-voyage' ),
			'voyage_seo_sanitize_gtm',
		),
	);
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'voyage_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			'voyage_' . $key,
			array(
				'label'       => $field[0],
				'description' => $field[1],
				'section'     => 'voyage_seo',
				'type'        => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'voyage_seo_customize_register' );
