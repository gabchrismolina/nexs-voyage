<?php
/**
 * The Voyage admin menu: the theme's mark as its icon, opening Voyage → Settings.
 *
 * @package Voyage
 */

defined( 'ABSPATH' ) || exit;

/**
 * The Voyage mark (a V with a dotted trail) as a menu icon. Filled shapes, so WordPress can recolor it.
 *
 * @return string A data URI.
 */
function voyage_menu_icon() {
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="20" height="20" fill="black"><path d="M2.03 3.76L8.93 17.33A1.2 1.2 0 0 0 11.07 16.24L4.17 2.67A1.2 1.2 0 0 0 2.03 3.76Z"/><circle cx="11.73" cy="13.39" r="1"/><circle cx="13.45" cy="10.00" r="1"/><circle cx="15.18" cy="6.61" r="1"/><path fill-rule="evenodd" d="M14.80 3.21a2.1 2.1 0 1 0 4.2 0a2.1 2.1 0 1 0 -4.2 0zM16.05 3.21a0.85 0.85 0 1 1 1.7 0a0.85 0.85 0 1 1 -1.7 0z"/></svg>';
	return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- a menu icon.
}

add_action(
	'admin_menu',
	function () {
		add_menu_page(
			__( 'Voyage settings', 'nexs-voyage' ),
			__( 'Voyage', 'nexs-voyage' ),
			'manage_options',
			'voyage-settings',
			'voyage_settings_page',
			voyage_menu_icon(),
			61
		);
		// The same page again, so the submenu reads "Settings" rather than repeating "Voyage".
		add_submenu_page(
			'voyage-settings',
			__( 'Voyage settings', 'nexs-voyage' ),
			__( 'Settings', 'nexs-voyage' ),
			'manage_options',
			'voyage-settings',
			'voyage_settings_page'
		);
	}
);

/**
 * Voyage → Settings. The theme's options live in the Customizer, so this page points there.
 */
function voyage_settings_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Voyage settings', 'nexs-voyage' ); ?></h1>
		<p><?php esc_html_e( 'Contact details, the default theme, motion, the portrait and the Agents section are set in the Customizer.', 'nexs-voyage' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Open the Customizer', 'nexs-voyage' ); ?></a></p>
	</div>
	<?php
}
