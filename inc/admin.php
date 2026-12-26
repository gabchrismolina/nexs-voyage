<?php
/**
 * The Voyage admin menu: the theme's settings, in their own top-level menu (Voyage → General, Voyage → SEO & analytics)
 * instead of Appearance → Customize. Values are still theme mods (voyage_*), read with voyage_mod().
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/**
 * The settings pages, their sections and fields. Each field: type (text|email|tel|url|textarea|checkbox|radio|image),
 * label, optional desc, choices (radio) and sanitize (a callable; checkboxes are booleans).
 *
 * @return array
 */
function voyage_admin_pages() {
	return array(
		'voyage'     => array(
			'menu'     => __( 'General', 'nexs-voyage' ),
			'title'    => __( 'General', 'nexs-voyage' ),
			'intro'    => __( 'Your details and how the site looks. Section copy lives in inc/content.php.', 'nexs-voyage' ),
			'sections' => array(
				array(
					'title'  => __( 'Brand and contact', 'nexs-voyage' ),
					'fields' => array(
						'brand'    => array(
							'type'     => 'text',
							'label'    => __( 'Brand label', 'nexs-voyage' ),
							'desc'     => __( 'Shown in the header and footer. A "/" renders muted.', 'nexs-voyage' ),
							'sanitize' => 'sanitize_text_field',
						),
						'email'    => array(
							'type'     => 'email',
							'label'    => __( 'Contact email', 'nexs-voyage' ),
							'desc'     => __( 'Every email button and link on the site writes to this address.', 'nexs-voyage' ),
							'sanitize' => 'sanitize_email',
						),
						'phone'    => array(
							'type'     => 'tel',
							'label'    => __( 'Phone', 'nexs-voyage' ),
							'desc'     => __( 'Shown as a WhatsApp button in the header and menus, and on the CV. Leave empty to hide it.', 'nexs-voyage' ),
							'sanitize' => 'sanitize_text_field',
						),
						'linkedin' => array(
							'type'     => 'url',
							'label'    => __( 'LinkedIn URL', 'nexs-voyage' ),
							'desc'     => __( 'Shown as a LinkedIn button in the header and menus, and on the CV. Leave empty to hide it.', 'nexs-voyage' ),
							'sanitize' => 'esc_url_raw',
						),
						'location' => array(
							'type'     => 'text',
							'label'    => __( 'Location', 'nexs-voyage' ),
							'desc'     => __( 'Shown in the footer with a map pin. Leave empty to hide it.', 'nexs-voyage' ),
							'sanitize' => 'sanitize_text_field',
						),
					),
				),
				array(
					'title'  => __( 'Look and motion', 'nexs-voyage' ),
					'fields' => array(
						'default_theme' => array(
							'type'     => 'radio',
							'label'    => __( 'Colour scheme', 'nexs-voyage' ),
							'desc'     => __( 'The scheme every visitor sees.', 'nexs-voyage' ),
							'choices'  => array(
								'flame' => __( 'Flame (dark)', 'nexs-voyage' ),
								'forge' => __( 'Forge (dark)', 'nexs-voyage' ),
								'mecha' => __( 'Mecha (light)', 'nexs-voyage' ),
							),
							'sanitize' => 'voyage_sanitize_theme',
						),
						'motion'        => array(
							'type'  => 'checkbox',
							'label' => __( 'Motion', 'nexs-voyage' ),
							'desc'  => __( 'The animated AI visual, the ticker and the scroll reveals.', 'nexs-voyage' ),
						),
						'show_portrait' => array(
							'type'  => 'checkbox',
							'label' => __( 'AI network in the hero', 'nexs-voyage' ),
							'desc'  => __( 'Show the AI network behind the hero.', 'nexs-voyage' ),
						),
					),
				),
				array(
					'title'  => __( 'Sections', 'nexs-voyage' ),
					'fields' => array(
						'show_agents' => array(
							'type'  => 'checkbox',
							'label' => __( 'Agents section', 'nexs-voyage' ),
							'desc'  => __( 'Show the live agent graph from nexs-agentic. Needs NEXS_AGENTIC_SECRET in wp-config.php.', 'nexs-voyage' ),
						),
						'cv'          => array(
							'type'     => 'url',
							'label'    => __( 'CV URL', 'nexs-voyage' ),
							'desc'     => __( 'Where the "Download CV" button points. Leave empty to use the page with the "CV" template; with neither, the button is hidden.', 'nexs-voyage' ),
							'sanitize' => 'esc_url_raw',
						),
					),
				),
			),
		),
		'voyage-seo' => array(
			'menu'     => __( 'SEO & analytics', 'nexs-voyage' ),
			'title'    => __( 'SEO & analytics', 'nexs-voyage' ),
			'intro'    => __( 'Search, link previews, site verification and Google Analytics.', 'nexs-voyage' ),
			'sections' => array(
				array(
					'title'  => __( 'Search and sharing', 'nexs-voyage' ),
					'seo'    => true, // Ignored while an SEO plugin is active.
					'fields' => array(
						'seo_description' => array(
							'type'     => 'textarea',
							'label'    => __( 'Meta description', 'nexs-voyage' ),
							'desc'     => __( 'Shown under your title in search results and in link previews. Aim for 120–160 characters.', 'nexs-voyage' ),
							'sanitize' => 'sanitize_textarea_field',
							'counter'  => true,
						),
						'seo_image'       => array(
							'type'     => 'image',
							'label'    => __( 'Share image', 'nexs-voyage' ),
							'desc'     => __( 'Used for link previews (LinkedIn, Slack, X, Facebook). 1200 × 630 px works best. Leave empty for the theme\'s default card.', 'nexs-voyage' ),
							'sanitize' => 'voyage_admin_sanitize_image',
						),
						'seo_same_as'     => array(
							'type'        => 'textarea',
							'label'       => __( 'Other profile links', 'nexs-voyage' ),
							'desc'        => __( 'Your other public profiles (GitHub, WordPress.org author page and so on), one https:// address per line. Added to the structured data next to LinkedIn, so search engines and AI tools can tell it is the same person.', 'nexs-voyage' ),
							'sanitize'    => 'voyage_seo_sanitize_urls',
							'placeholder' => "https://github.com/…\nhttps://profiles.wordpress.org/…",
						),
						'seo_index_cv'    => array(
							'type'  => 'checkbox',
							'label' => __( 'CV page', 'nexs-voyage' ),
							'desc'  => __( 'Allow search engines to index the CV page. Off by default: the CV repeats the Experience section and includes contact details.', 'nexs-voyage' ),
						),
					),
				),
				array(
					'title'  => __( 'Site verification', 'nexs-voyage' ),
					'seo'    => true,
					'fields' => array(
						'seo_google_verification' => array(
							'type'     => 'text',
							'label'    => __( 'Google Search Console', 'nexs-voyage' ),
							'desc'     => __( 'The token from the HTML tag method (paste the whole <meta> tag or just the content value). Not needed if you verified with a DNS record.', 'nexs-voyage' ),
							'sanitize' => 'voyage_seo_sanitize_token',
						),
						'seo_bing_verification'   => array(
							'type'     => 'text',
							'label'    => __( 'Bing Webmaster Tools', 'nexs-voyage' ),
							'desc'     => __( 'The msvalidate.01 content value. Optional.', 'nexs-voyage' ),
							'sanitize' => 'voyage_seo_sanitize_token',
						),
					),
				),
				array(
					'title'  => __( 'Analytics', 'nexs-voyage' ),
					'intro'  => __( 'Set one of the two, not both. Not loaded for logged-in users or while SiteSEO runs its own tracking.', 'nexs-voyage' ),
					'fields' => array(
						'seo_ga_id'  => array(
							'type'        => 'text',
							'label'       => __( 'Google Analytics 4 measurement ID', 'nexs-voyage' ),
							'desc'        => __( 'Leave empty if you use Tag Manager.', 'nexs-voyage' ),
							'sanitize'    => 'voyage_seo_sanitize_ga',
							'placeholder' => 'G-ABC123XYZ',
						),
						'seo_gtm_id' => array(
							'type'        => 'text',
							'label'       => __( 'Google Tag Manager container ID', 'nexs-voyage' ),
							'desc'        => __( 'When set, it replaces the Analytics ID above, so add GA4 inside the container instead.', 'nexs-voyage' ),
							'sanitize'    => 'voyage_seo_sanitize_gtm',
							'placeholder' => 'GTM-ABC123',
						),
					),
				),
			),
		),
	);
}

/**
 * Keep the share image only when it is an image in the media library.
 *
 * @param mixed $value Submitted attachment ID.
 * @return int
 */
function voyage_admin_sanitize_image( $value ) {
	$id = absint( $value );
	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/**
 * The menu icon: the theme's » mark (as in the favicon and the header) pointing down, as filled shapes so WordPress can colour it.
 *
 * @return string A data URI.
 */
function voyage_admin_icon() {
	$rects = '';
	// Each chevron is two round-ended bars meeting at the tip; the second chevron sits 7 units to the right.
	foreach ( array( 0, 7 ) as $dx ) {
		foreach ( array( array( 9.5, 45 ), array( 14.5, -45 ) ) as $bar ) {
			$cx     = 8.5 + $dx;
			$rects .= sprintf( '<rect x="%1$s" y="%2$s" width="9.87" height="2.8" rx="1.4" transform="rotate(%3$d %4$s %5$s)"/>', $cx - 4.935, $bar[0] - 1.4, $bar[1], $cx, $bar[0] );
		}
	}
	// Turned to point down.
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="black"><g transform="rotate(90 12 12)">' . $rects . '</g></svg>';
	return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- a menu icon.
}

/**
 * Register Voyage → General and Voyage → SEO & analytics, right below Appearance.
 */
function voyage_admin_menu() {
	$pages = voyage_admin_pages();
	add_menu_page(
		__( 'Voyage', 'nexs-voyage' ),
		__( 'Voyage', 'nexs-voyage' ),
		'edit_theme_options',
		'voyage',
		'voyage_admin_render',
		voyage_admin_icon(),
		61
	);
	foreach ( $pages as $slug => $page ) {
		$hook = add_submenu_page(
			'voyage',
			/* translators: %s: settings page title. */
			sprintf( __( 'Voyage: %s', 'nexs-voyage' ), $page['title'] ),
			$page['menu'],
			'edit_theme_options',
			$slug,
			'voyage_admin_render'
		);
		add_action( 'load-' . $hook, 'voyage_admin_save' );
	}
}
add_action( 'admin_menu', 'voyage_admin_menu' );

/**
 * The settings page being shown.
 *
 * @return string Page slug, or '' when not on a Voyage page.
 */
function voyage_admin_current() {
	$slug = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks the page.
	return array_key_exists( $slug, voyage_admin_pages() ) ? $slug : '';
}

/**
 * Save a settings page (on its load- hook), then redirect back with a notice.
 */
function voyage_admin_save() {
	$slug = voyage_admin_current();
	if ( '' === $slug || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change these settings.', 'nexs-voyage' ), 403 );
	}
	check_admin_referer( 'voyage_save_' . $slug );

	$input = isset( $_POST['voyage'] ) && is_array( $_POST['voyage'] ) ? wp_unslash( $_POST['voyage'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is sanitized below.
	$pages = voyage_admin_pages();
	foreach ( $pages[ $slug ]['sections'] as $section ) {
		foreach ( $section['fields'] as $key => $field ) {
			if ( 'checkbox' === $field['type'] ) {
				$value = ! empty( $input[ $key ] );
			} else {
				$raw   = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? (string) $input[ $key ] : '';
				$value = call_user_func( $field['sanitize'], $raw );
			}
			// Like the Customizer, store only what changed, so untouched settings keep following the theme's defaults.
			if ( voyage_mod( $key ) !== $value ) {
				set_theme_mod( 'voyage_' . $key, $value );
			}
		}
	}
	wp_safe_redirect( add_query_arg( 'updated', '1', menu_page_url( $slug, false ) ) );
	exit;
}

/**
 * Styles and scripts for the Voyage pages: the layout, the share-image picker and the description counter.
 *
 * @param string $hook_suffix The current admin page.
 */
function voyage_admin_assets( $hook_suffix ) {
	unset( $hook_suffix );
	if ( '' === voyage_admin_current() ) {
		return;
	}
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'voyage-admin', $uri . '/assets/css/admin.css', array(), VOYAGE_VERSION );
	wp_enqueue_media();
	wp_enqueue_script( 'voyage-admin', $uri . '/assets/js/admin.js', array( 'jquery' ), VOYAGE_VERSION, true );
	wp_localize_script(
		'voyage-admin',
		'voyageAdmin',
		array(
			'pick'   => __( 'Choose a share image', 'nexs-voyage' ),
			'use'    => __( 'Use this image', 'nexs-voyage' ),
			/* translators: %d: number of characters. */
			'chars'  => __( '%d characters', 'nexs-voyage' ),
			'oneChar' => __( '1 character', 'nexs-voyage' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'voyage_admin_assets' );

/**
 * Print one field's control.
 *
 * @param string $key   Setting key without the voyage_ prefix.
 * @param array  $field Field definition.
 */
function voyage_admin_field( $key, $field ) {
	$id    = 'voyage-' . str_replace( '_', '-', $key );
	$name  = 'voyage[' . $key . ']';
	$value = voyage_mod( $key );
	$desc  = empty( $field['desc'] ) ? '' : '<p class="description" id="' . esc_attr( $id . '-desc' ) . '">' . esc_html( $field['desc'] ) . '</p>';
	$aria  = $desc ? ' aria-describedby="' . esc_attr( $id . '-desc' ) . '"' : '';
	$ph    = empty( $field['placeholder'] ) ? '' : ' placeholder="' . esc_attr( $field['placeholder'] ) . '"';

	switch ( $field['type'] ) {
		case 'checkbox':
			printf(
				'<label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> %4$s</label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( (bool) $value, true, false ),
				esc_html( $field['desc'] ?? '' )
			);
			return;
		case 'radio':
			echo '<fieldset><legend class="screen-reader-text">' . esc_html( $field['label'] ) . '</legend>';
			foreach ( $field['choices'] as $choice => $label ) {
				printf(
					'<label><input type="radio" name="%1$s" value="%2$s"%3$s> %4$s</label><br>',
					esc_attr( $name ),
					esc_attr( $choice ),
					checked( call_user_func( $field['sanitize'], (string) $value ), $choice, false ),
					esc_html( $label )
				);
			}
			echo '</fieldset>' . $desc; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_*() above.
			return;
		case 'textarea':
			printf(
				'<textarea id="%1$s" name="%2$s" class="large-text" rows="%3$d"%4$s%5$s%6$s>%7$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				empty( $field['counter'] ) ? 4 : 3,
				$aria, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_attr() above.
				$ph, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_attr() above.
				empty( $field['counter'] ) ? '' : ' data-voyage-counter',
				esc_textarea( (string) $value )
			);
			if ( ! empty( $field['counter'] ) ) {
				echo '<p class="voyage-admin__count" aria-live="polite"></p>';
			}
			echo $desc; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_*() above.
			return;
		case 'image':
			$image_id = absint( $value );
			$src      = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
			?>
			<div class="voyage-admin__image" data-voyage-image>
				<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $src ? $image_id : '' ); ?>">
				<div class="voyage-admin__preview"<?php echo $src ? '' : ' hidden'; ?>><img src="<?php echo esc_url( (string) $src ); ?>" alt=""></div>
				<p>
					<button type="button" class="button" data-voyage-image-pick><?php echo $src ? esc_html__( 'Change image', 'nexs-voyage' ) : esc_html__( 'Choose image', 'nexs-voyage' ); ?></button>
					<button type="button" class="button-link button-link-delete" data-voyage-image-clear<?php echo $src ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove', 'nexs-voyage' ); ?></button>
				</p>
			</div>
			<?php
			echo $desc; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_*() above.
			return;
		default:
			printf(
				'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="%5$s"%6$s%7$s>',
				esc_attr( $field['type'] ),
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value ),
				in_array( $field['type'], array( 'url', 'email' ), true ) ? 'large-text' : 'regular-text',
				$aria, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_attr() above.
				$ph // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_attr() above.
			);
			echo $desc; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_*() above.
	}
}

/**
 * Print a settings page.
 */
function voyage_admin_render() {
	$slug = voyage_admin_current();
	if ( '' === $slug ) {
		$slug = 'voyage';
	}
	$pages = voyage_admin_pages();
	$page  = $pages[ $slug ];
	$seo   = function_exists( 'voyage_seo_plugin_active' ) && voyage_seo_plugin_active();
	?>
	<div class="wrap voyage-admin">
		<h1 class="voyage-admin__title">
			<span class="voyage-admin__mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><g transform="rotate(90 12 12)"><path d="m6 17 5-5-5-5"></path><path d="m13 17 5-5-5-5"></path></g></svg></span>
			<?php echo esc_html( $page['title'] ); ?>
		</h1>
		<p class="voyage-admin__intro"><?php echo esc_html( $page['intro'] ); ?></p>

		<nav class="nav-tab-wrapper voyage-admin__tabs" aria-label="<?php esc_attr_e( 'Voyage settings', 'nexs-voyage' ); ?>">
			<?php foreach ( $pages as $tab_slug => $tab ) : ?>
				<a href="<?php echo esc_url( menu_page_url( $tab_slug, false ) ); ?>" class="nav-tab<?php echo $tab_slug === $slug ? ' nav-tab-active' : ''; ?>"<?php echo $tab_slug === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $tab['menu'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only shows a notice. ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'nexs-voyage' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( menu_page_url( $slug, false ) ); ?>" class="voyage-admin__form">
			<?php wp_nonce_field( 'voyage_save_' . $slug ); ?>
			<?php foreach ( $page['sections'] as $section ) : ?>
				<div class="voyage-admin__card">
					<h2><?php echo esc_html( $section['title'] ); ?></h2>
					<?php if ( ! empty( $section['seo'] ) && $seo ) : ?>
						<div class="notice notice-info inline"><p><?php esc_html_e( 'An SEO plugin is active, so these are not used. The theme takes over again once the plugin is deactivated.', 'nexs-voyage' ); ?></p></div>
					<?php endif; ?>
					<?php if ( ! empty( $section['intro'] ) ) : ?>
						<p class="voyage-admin__section-intro"><?php echo esc_html( $section['intro'] ); ?></p>
					<?php endif; ?>
					<table class="form-table" role="presentation">
						<?php foreach ( $section['fields'] as $key => $field ) : ?>
							<tr>
								<th scope="row">
									<?php if ( in_array( $field['type'], array( 'checkbox', 'radio', 'image' ), true ) ) : ?>
										<?php echo esc_html( $field['label'] ); ?>
									<?php else : ?>
										<label for="<?php echo esc_attr( 'voyage-' . str_replace( '_', '-', $key ) ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
									<?php endif; ?>
								</th>
								<td><?php voyage_admin_field( $key, $field ); ?></td>
							</tr>
						<?php endforeach; ?>
					</table>
				</div>
			<?php endforeach; ?>
			<?php submit_button( __( 'Save changes', 'nexs-voyage' ) ); ?>
		</form>
	</div>
	<?php
}
