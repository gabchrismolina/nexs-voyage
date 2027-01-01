<?php
/**
 * A plugin landing page, built from voyage_content( $args['key'] ) (nexs_ai, ereseller_hub, login_authenticator,
 * donations, downloads, ga_dashboard). Loaded by the page templates in page-templates/ (nexs-ai.php, ereseller-hub.php,
 * login-authenticator.php, donations.php, downloads.php, ga-dashboard.php, ai-usage-tracker.php). hero.secondary_target: the section the
 * hero's second button scrolls to (default inside). Without screenshots yet, hero.placeholder and
 * inside.placeholder show a "screenshot goes here" box in the hero and in place of the screenshot tabs. inside.sticky keeps
 * the screenshot window in view on wide screens while a long tab list scrolls past it.
 *
 * A standalone document with its own styles (assets/css/nexs-ai.css) and no site header or footer, as in the design.
 * The hero network canvas and the nav highlight come from assets/js/voyage.js; the screenshot tabs from
 * assets/js/nexs-ai.js. Mail links go to the Voyage → General email, each with its own subject. The hero shows a chat
 * ('chat'), a channel card ('channels') or a screenshot (hero.image); sections without content are skipped. The main
 * button is "Request a demo" by email (hero.demo), or a download link (hero.download, hero.download_url) instead; with
 * hero.download_shortcode and the Nexs - Downloads plugin active, the contact section shows that download button instead.
 *
 * @package Voyage
 */

$voyage_lp      = (array) voyage_content( (string) ( $args['key'] ?? '' ) );
$voyage_email   = voyage_mod( 'email' );
$voyage_nav     = (array) ( $voyage_lp['nav'] ?? array() );
$voyage_hero    = (array) ( $voyage_lp['hero'] ?? array() );
$voyage_chat    = (array) ( $voyage_lp['chat'] ?? array() );
$voyage_chan    = (array) ( $voyage_lp['channels'] ?? array() );
$voyage_feat    = (array) ( $voyage_lp['features'] ?? array() );
$voyage_how     = (array) ( $voyage_lp['how'] ?? array() );
$voyage_inside  = (array) ( $voyage_lp['inside'] ?? array() );
$voyage_tabs    = array_values( (array) ( $voyage_inside['tabs'] ?? array() ) );
$voyage_stack   = (array) ( $voyage_lp['stack'] ?? array() );
$voyage_price   = (array) ( $voyage_lp['price'] ?? array() );
$voyage_contact = (array) ( $voyage_lp['contact'] ?? array() );

// mailto: link to the Voyage → General email with a subject, or '' when no email is set.
$voyage_mailto = static function ( $subject ) use ( $voyage_email ) {
	return $voyage_email ? 'mailto:' . $voyage_email . ( $subject ? '?subject=' . rawurlencode( $subject ) : '' ) : '';
};

// Section heading row: eyebrow and h2 on the left, the intro on the right.
$voyage_head = static function ( $section, $id ) {
	echo '<div class="lp-head"><div class="lp-head__title">';
	if ( ! empty( $section['eyebrow'] ) ) {
		echo '<div class="lp-eyebrow">' . esc_html( $section['eyebrow'] ) . '</div>';
	}
	echo '<h2 class="lp-h2" id="' . esc_attr( $id ) . '">' . voyage_accent( $section['title'] ?? '' ) . '</h2></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- voyage_accent() escapes.
	if ( ! empty( $section['intro'] ) ) {
		echo '<p class="lp-head__intro">' . esc_html( $section['intro'] ) . '</p>';
	}
	echo '</div>';
};

// Icon tile used on cards.
$voyage_tile = static function ( $icon, $solid = false ) {
	echo '<span class="lp-icon' . ( $solid ? ' lp-icon--solid' : '' ) . '" aria-hidden="true">';
	voyage_icon( $icon, 22 );
	echo '</span>';
};

// The main button, in the hero and the contact section: a download link when the page has one, else the demo email.
if ( ! empty( $voyage_hero['download'] ) ) {
	$voyage_primary = array(
		'label' => $voyage_hero['download'],
		'href'  => ! empty( $voyage_hero['download_url'] ) ? $voyage_hero['download_url'] : '#',
	);
} else {
	$voyage_demo_href = $voyage_mailto( $voyage_hero['demo_subject'] ?? '' );
	$voyage_primary   = $voyage_demo_href && ! empty( $voyage_hero['demo'] ) ? array(
		'label' => $voyage_hero['demo'],
		'href'  => $voyage_demo_href,
	) : null;
}
// The hero's button: hero.get scrolls to the contact section (#get) instead, where the main button is.
$voyage_hero_btn = ( ! empty( $voyage_hero['get'] ) && ! empty( $voyage_contact['title'] ) ) ? array(
	'label' => $voyage_hero['get'],
	'href'  => '#get',
) : $voyage_primary;

// The download shortcode (hero.download_shortcode, e.g. nexs_download_1 from the Nexs - Downloads plugin): when the plugin is
// active the contact section shows its button (a tracked download) in place of the plain link; otherwise the link stays.
$voyage_dl_html = '';
$voyage_dl_tag  = isset( $voyage_hero['download_shortcode'] ) ? sanitize_key( (string) $voyage_hero['download_shortcode'] ) : '';
if ( '' !== $voyage_dl_tag && shortcode_exists( $voyage_dl_tag ) ) {
	$voyage_dl_html = (string) do_shortcode( '[' . $voyage_dl_tag . ']' );
	// A missing or deleted file renders a disabled button; the zip link is better, when the page has one.
	if ( false !== strpos( $voyage_dl_html, 'data-state="unavailable"' ) && ! empty( $voyage_hero['download_url'] ) ) {
		$voyage_dl_html = '';
	}
}

// Donate: the Nexs - Donations plugin's form in its Voyage look, which puts a dialog at the end of <body> and opens it from
// any link to #nexs-donate. Its own Donate button is hidden (.lp-dn-host in nexs-ai.css) for the theme's one beside the
// download button. The plugin returns no dialog while no payment method is set up (administrators get a notice), and
// then there is no Donate button.
$voyage_donate  = array();
$voyage_dn_html = '';
if ( ! empty( $voyage_lp['donate'] ) && ! empty( $voyage_contact['title'] ) && shortcode_exists( 'nexs_donations' ) ) {
	$voyage_donate  = (array) voyage_content( 'donate' );
	$voyage_dn_html = (string) call_user_func(
		$GLOBALS['shortcode_tags']['nexs_donations'],
		array_intersect_key( $voyage_donate, array_flip( array( 'title', 'text', 'thanks' ) ) )
	);
}
$voyage_dn_on = false !== strpos( $voyage_dn_html, 'data-nexs-don-modal' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'v-lp-body' ); ?>>
<?php wp_body_open(); ?>
<a class="lp-skip" href="#lp-main"><?php esc_html_e( 'Skip to content', 'nexs-voyage' ); ?></a>
<div class="lp-site" id="top">

<header class="lp-header">
	<nav class="lp-bar" aria-label="<?php esc_attr_e( 'Page', 'nexs-voyage' ); ?>">
		<a class="lp-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $voyage_lp['back_label'] ?? '' ); ?>">
			<span class="lp-brand__mark" aria-hidden="true"><?php voyage_icon( 'brand', 18, 2.4 ); ?></span>
			<span class="lp-brand__name"><?php echo voyage_accent( str_replace( '–', '{–}', (string) ( $voyage_lp['title'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- voyage_accent() escapes. ?></span>
		</a>
		<?php if ( $voyage_nav ) : ?>
			<div class="lp-bar__links v-nav__links">
				<?php foreach ( $voyage_nav as $voyage_id => $voyage_label ) : ?>
					<a href="#<?php echo esc_attr( $voyage_id ); ?>"><?php echo esc_html( $voyage_label ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php $voyage_contacts = voyage_contact_links( 'lp-soc', 13, (string) ( $voyage_lp['mail_subject'] ?? '' ), true ); ?>
		<div class="lp-bar__end">
			<?php if ( $voyage_contacts ) : ?>
				<div class="lp-bar__contact"><?php echo $voyage_contacts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
			<?php endif; ?>
			<?php if ( $voyage_nav || $voyage_contacts ) : ?>
				<?php // Small screens: links and contact buttons move into the panel below; voyage.js opens it. ?>
				<button type="button" class="lp-menu-btn" data-menu-toggle aria-expanded="false" aria-controls="lp-menu"
					aria-label="<?php esc_attr_e( 'Open menu', 'nexs-voyage' ); ?>"
					data-label-open="<?php esc_attr_e( 'Open menu', 'nexs-voyage' ); ?>"
					data-label-close="<?php esc_attr_e( 'Close menu', 'nexs-voyage' ); ?>">
					<?php voyage_icon( 'menu', 18, 1.75, 'lp-menu-btn__open' ); ?>
					<?php voyage_icon( 'close', 18, 1.75, 'lp-menu-btn__close' ); ?>
				</button>
			<?php endif; ?>
		</div>
	</nav>
	<?php if ( $voyage_nav || $voyage_contacts ) : ?>
		<div id="lp-menu" class="lp-menu" hidden>
			<?php if ( $voyage_nav ) : ?>
				<div class="lp-menu__links v-menu__links">
					<?php foreach ( $voyage_nav as $voyage_id => $voyage_label ) : ?>
						<a href="#<?php echo esc_attr( $voyage_id ); ?>"><?php echo esc_html( $voyage_label ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( $voyage_contacts ) : ?>
				<div class="lp-menu__contact"><?php echo $voyage_contacts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</header>

<main id="lp-main">
	<section class="lp-wrap lp-hero" aria-labelledby="lp-hero-title">
		<div class="lp-hero__card">
			<canvas class="lp-hero__canvas" data-ai-canvas aria-hidden="true"></canvas>
			<div class="lp-hero__grid">
				<div class="lp-hero__copy">
					<?php if ( ! empty( $voyage_hero['eyebrow'] ) ) : ?>
						<div class="lp-eyebrow"><?php echo esc_html( $voyage_hero['eyebrow'] ); ?></div>
					<?php endif; ?>
					<h1 class="lp-hero__title" id="lp-hero-title"><?php echo voyage_accent( $voyage_hero['title'] ?? get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- voyage_accent() escapes. ?></h1>
					<?php if ( ! empty( $voyage_hero['lede'] ) ) : ?>
						<p class="lp-hero__lede"><?php echo esc_html( $voyage_hero['lede'] ); ?></p>
					<?php endif; ?>
					<div class="lp-actions">
						<?php if ( $voyage_hero_btn ) : ?>
							<a href="<?php echo esc_url( $voyage_hero_btn['href'], array( 'http', 'https', 'mailto' ) ); ?>" class="lp-btn lp-btn-primary"><?php echo esc_html( $voyage_hero_btn['label'] ); ?></a>
						<?php endif; ?>
						<?php if ( ! empty( $voyage_hero['secondary'] ) ) : ?>
							<a href="<?php echo esc_attr( '#' . sanitize_key( $voyage_hero['secondary_target'] ?? 'inside' ) ); ?>" class="lp-btn lp-btn-ghost"><?php echo esc_html( $voyage_hero['secondary'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
				<?php if ( ! empty( $voyage_chat['messages'] ) ) : ?>
					<div class="lp-hero__demo">
						<div class="lp-card lp-chat" role="img" aria-label="<?php esc_attr_e( 'Example booking conversation', 'nexs-voyage' ); ?>">
							<div class="lp-chat__bar">
								<span class="lp-chat__dot" aria-hidden="true"></span>
								<span class="lp-chat__name"><?php echo esc_html( $voyage_chat['name'] ?? '' ); ?></span>
								<span class="lp-chat__status"><?php echo esc_html( $voyage_chat['status'] ?? '' ); ?></span>
							</div>
							<div class="lp-chat__log">
								<?php foreach ( (array) $voyage_chat['messages'] as $voyage_msg ) : ?>
									<?php $voyage_type = in_array( $voyage_msg['type'] ?? '', array( 'me', 'tool' ), true ) ? $voyage_msg['type'] : 'bot'; ?>
									<div class="<?php echo esc_attr( 'tool' === $voyage_type ? 'lp-tool' : 'lp-msg lp-' . $voyage_type ); ?>"><?php echo esc_html( $voyage_msg['text'] ?? '' ); ?></div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				<?php elseif ( ! empty( $voyage_chan['targets'] ) ) : ?>
					<?php $voyage_src = (array) ( $voyage_chan['source'] ?? array() ); ?>
					<div class="lp-hero__demo">
						<div class="lp-card lp-chat lp-chan">
							<div class="lp-chat__bar">
								<span class="lp-chat__dot" aria-hidden="true"></span>
								<span class="lp-chat__name"><?php echo esc_html( $voyage_chan['name'] ?? '' ); ?></span>
								<span class="lp-chat__status"><?php echo esc_html( $voyage_chan['status'] ?? '' ); ?></span>
							</div>
							<div class="lp-chan__body">
								<div class="lp-chan__row lp-chan__row--source">
									<span class="lp-chan__icon" aria-hidden="true"><?php voyage_icon( $voyage_src['icon'] ?? 'store', 20 ); ?></span>
									<div><div class="lp-chan__title"><?php echo esc_html( $voyage_src['title'] ?? '' ); ?></div><div class="lp-chan__text"><?php echo esc_html( $voyage_src['text'] ?? '' ); ?></div></div>
								</div>
								<span class="lp-chan__line" aria-hidden="true"></span>
								<ul class="lp-chan__list">
									<?php foreach ( (array) $voyage_chan['targets'] as $voyage_target ) : ?>
										<li class="lp-chan__row">
											<span class="lp-chan__icon" aria-hidden="true"><?php voyage_icon( $voyage_target['icon'] ?? 'link', 18 ); ?></span>
											<div class="lp-chan__copy"><div class="lp-chan__title"><?php echo esc_html( $voyage_target['title'] ?? '' ); ?></div><div class="lp-chan__text"><?php echo esc_html( $voyage_target['text'] ?? '' ); ?></div></div>
											<?php if ( ! empty( $voyage_target['tag'] ) ) : ?>
												<span class="lp-chan__tag"><?php echo esc_html( $voyage_target['tag'] ); ?></span>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					</div>
				<?php elseif ( ! empty( $voyage_hero['image'] ) ) : ?>
					<div class="lp-hero__demo">
						<div class="lp-card lp-hero__shot<?php echo empty( $voyage_hero['image_wide'] ) ? '' : ' lp-hero__shot--wide'; ?>">
							<img class="lp-shot" src="<?php echo esc_url( voyage_image_url( $voyage_hero['image'] ) ); ?>" alt="<?php echo esc_attr( $voyage_hero['image_alt'] ?? '' ); ?>" decoding="async"<?php echo empty( $voyage_hero['image_bg'] ) ? '' : ' style="' . esc_attr( 'background:' . sanitize_hex_color( $voyage_hero['image_bg'] ) ) . '"'; ?>>
						</div>
					</div>
				<?php elseif ( ! empty( $voyage_hero['meters']['rows'] ) ) : ?>
					<?php $voyage_meters = (array) $voyage_hero['meters']; ?>
					<div class="lp-hero__demo">
						<div class="lp-card lp-hero__shot lp-hero__shot--app">
							<div class="lp-shot lp-meters" role="img" aria-label="<?php echo esc_attr( $voyage_meters['label'] ?? '' ); ?>">
								<div class="lp-meters__bar"><i></i><i></i><i></i><span><?php echo esc_html( $voyage_meters['title'] ?? '' ); ?></span></div>
								<div class="lp-meters__body">
									<div class="lp-meters__head"><span><?php echo esc_html( $voyage_meters['left'] ?? '' ); ?></span><span><?php echo esc_html( $voyage_meters['right'] ?? '' ); ?></span></div>
									<?php foreach ( (array) $voyage_meters['rows'] as $voyage_row ) : ?>
										<div class="lp-meter">
											<div class="lp-meter__top"><span><?php echo esc_html( $voyage_row['name'] ?? '' ); ?></span><span class="lp-meter__unit"><?php echo esc_html( $voyage_meters['unit'] ?? '' ); ?></span></div>
											<div class="lp-meter__track"><i style="<?php echo esc_attr( 'width:' . min( 100, absint( $voyage_row['pct'] ?? 0 ) ) . '%' ); ?>"></i></div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
				<?php elseif ( ! empty( $voyage_hero['placeholder'] ) ) : ?>
					<div class="lp-hero__demo">
						<div class="lp-card lp-hero__shot lp-hero__shot--wide">
							<div class="lp-ph" role="img" aria-label="<?php echo esc_attr( $voyage_hero['placeholder'] ); ?>"><?php echo esc_html( $voyage_hero['placeholder'] ); ?></div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( ! empty( $voyage_feat['items'] ) ) : ?>
		<section id="features" class="lp-wrap lp-section" aria-labelledby="lp-features-title">
			<?php $voyage_head( $voyage_feat, 'lp-features-title' ); ?>
			<div class="lp-grid">
				<?php foreach ( (array) $voyage_feat['items'] as $voyage_item ) : ?>
					<?php $voyage_featured = ! empty( $voyage_item['featured'] ); ?>
					<article class="lp-tilecard<?php echo $voyage_featured ? ' lp-tilecard--featured' : ''; ?>">
						<?php $voyage_tile( $voyage_item['icon'] ?? 'sparkles', $voyage_featured ); ?>
						<h3><?php echo esc_html( $voyage_item['title'] ?? '' ); ?></h3>
						<p><?php echo esc_html( $voyage_item['text'] ?? '' ); ?></p>
						<?php if ( ! empty( $voyage_item['meta'] ) ) : ?>
							<div class="lp-meta"><?php echo esc_html( $voyage_item['meta'] ); ?></div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_how['steps'] ) ) : ?>
		<?php $voyage_steps = array_values( (array) $voyage_how['steps'] ); ?>
		<section id="how" class="lp-wrap lp-section" aria-labelledby="lp-how-title">
			<?php $voyage_head( $voyage_how, 'lp-how-title' ); ?>
			<ol class="lp-flow" style="<?php echo esc_attr( '--lp-steps:' . count( $voyage_steps ) ); ?>">
				<?php foreach ( $voyage_steps as $voyage_i => $voyage_item ) : ?>
					<li class="lp-step">
						<div class="lp-step__top">
							<span class="lp-node<?php echo empty( $voyage_item['gate'] ) ? '' : ' is-gate'; ?>" aria-hidden="true"><?php voyage_icon( $voyage_item['icon'] ?? 'check', 24 ); ?></span>
							<?php if ( $voyage_i < count( $voyage_steps ) - 1 ) : ?>
								<span class="lp-link" aria-hidden="true"></span>
							<?php endif; ?>
						</div>
						<div class="lp-step__body">
							<h3><?php echo esc_html( $voyage_item['title'] ?? '' ); ?></h3>
							<p><?php echo esc_html( $voyage_item['text'] ?? '' ); ?></p>
							<?php if ( ! empty( $voyage_item['meta'] ) ) : ?>
								<div class="lp-meta"><?php echo esc_html( $voyage_item['meta'] ); ?></div>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>

	<?php if ( $voyage_tabs ) : ?>
		<?php
		$voyage_prefix = (string) ( $voyage_inside['url_prefix'] ?? '' );
		$voyage_first  = $voyage_tabs[0];
		?>
		<section id="inside" class="lp-wrap lp-section" aria-labelledby="lp-inside-title">
			<?php $voyage_head( $voyage_inside, 'lp-inside-title' ); ?>
			<div class="lp-tabs<?php echo empty( $voyage_inside['compact'] ) ? '' : ' lp-tabs--compact'; ?><?php echo empty( $voyage_inside['sticky'] ) ? '' : ' lp-tabs--sticky'; ?>" data-lp-tabs data-url-prefix="<?php echo esc_attr( $voyage_prefix ); ?>"<?php echo empty( $voyage_inside['narrow_width'] ) ? '' : ' style="' . esc_attr( '--lp-narrow:' . absint( $voyage_inside['narrow_width'] ) . 'px' ) . '"'; ?>>
				<div class="lp-tablist" role="tablist" aria-label="<?php echo esc_attr( $voyage_inside['tabs_label'] ?? __( 'Dashboard screens', 'nexs-voyage' ) ); ?>">
					<?php foreach ( $voyage_tabs as $voyage_i => $voyage_tab ) : ?>
						<button type="button" class="lp-tab" role="tab" id="<?php echo esc_attr( 'lp-tab-' . $voyage_i ); ?>" aria-controls="lp-win"
							aria-selected="<?php echo 0 === $voyage_i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $voyage_i ? '0' : '-1'; ?>"
							data-src="<?php echo esc_url( voyage_image_url( $voyage_tab['image'] ?? '' ) ); ?>"
							data-alt="<?php echo esc_attr( $voyage_tab['title'] ?? '' ); ?>"
							data-page="<?php echo esc_attr( $voyage_tab['page'] ?? '' ); ?>"
							<?php if ( ! empty( $voyage_tab['url'] ) ) : ?>
								data-url="<?php echo esc_attr( $voyage_tab['url'] ); ?>"
							<?php endif; ?>
							<?php if ( ! empty( $voyage_tab['narrow'] ) ) : ?>
								data-narrow="1"
							<?php endif; ?>
							<?php if ( ! empty( $voyage_tab['bg'] ) ) : ?>
								data-bg="<?php echo esc_attr( sanitize_hex_color( $voyage_tab['bg'] ) ); ?>"
							<?php endif; ?>>
							<b><?php echo esc_html( $voyage_tab['title'] ?? '' ); ?></b>
							<span><?php echo esc_html( $voyage_tab['text'] ?? '' ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
				<div class="lp-win" id="lp-win" role="tabpanel" aria-labelledby="lp-tab-0">
					<div class="lp-win__bar" aria-hidden="true"><i></i><i></i><i></i><span data-lp-url><?php echo esc_html( ! empty( $voyage_first['url'] ) ? $voyage_first['url'] : $voyage_prefix . ( $voyage_first['page'] ?? '' ) ); ?></span></div>
					<div class="lp-win__stage" data-lp-stage>
						<div class="lp-win__body<?php echo empty( $voyage_first['narrow'] ) ? '' : ' is-narrow'; ?>" data-lp-body<?php echo empty( $voyage_first['bg'] ) ? '' : ' style="' . esc_attr( 'background:' . sanitize_hex_color( $voyage_first['bg'] ) ) . '"'; ?>>
							<img src="<?php echo esc_url( voyage_image_url( $voyage_first['image'] ?? '' ) ); ?>" alt="<?php echo esc_attr( $voyage_first['title'] ?? '' ); ?>" decoding="async" data-lp-img>
						</div>
						<div class="lp-win__load" aria-hidden="true"><span></span></div>
					</div>
				</div>
			</div>
		</section>
	<?php elseif ( ! empty( $voyage_inside['placeholder'] ) ) : ?>
		<section id="inside" class="lp-wrap lp-section" aria-labelledby="lp-inside-title">
			<?php $voyage_head( $voyage_inside, 'lp-inside-title' ); ?>
			<div class="lp-win">
				<div class="lp-win__bar" aria-hidden="true"><i></i><i></i><i></i><span><?php echo esc_html( $voyage_inside['url'] ?? '' ); ?></span></div>
				<div class="lp-ph lp-ph--win" role="img" aria-label="<?php echo esc_attr( $voyage_inside['placeholder'] ); ?>"><?php echo esc_html( $voyage_inside['placeholder'] ); ?></div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_stack['items'] ) ) : ?>
		<section id="stack" class="lp-wrap lp-section" aria-labelledby="lp-stack-title">
			<?php $voyage_head( $voyage_stack, 'lp-stack-title' ); ?>
			<div class="lp-grid">
				<?php foreach ( (array) $voyage_stack['items'] as $voyage_item ) : ?>
					<article class="lp-tilecard">
						<?php $voyage_tile( $voyage_item['icon'] ?? 'server' ); ?>
						<h3><?php echo esc_html( $voyage_item['title'] ?? '' ); ?></h3>
						<p><?php echo esc_html( $voyage_item['text'] ?? '' ); ?></p>
						<?php if ( ! empty( $voyage_item['chips'] ) ) : ?>
							<ul class="lp-chips">
								<?php foreach ( (array) $voyage_item['chips'] as $voyage_chip ) : ?>
									<li class="lp-chip"><?php echo esc_html( $voyage_chip ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_price['plans'] ) ) : ?>
		<section id="price" class="lp-wrap lp-section" aria-labelledby="lp-price-title">
			<?php $voyage_head( $voyage_price, 'lp-price-title' ); ?>
			<div class="lp-plans">
				<?php foreach ( (array) $voyage_price['plans'] as $voyage_plan ) : ?>
					<?php
					$voyage_featured = ! empty( $voyage_plan['featured'] );
					$voyage_href     = $voyage_mailto( $voyage_plan['subject'] ?? '' );
					?>
					<article class="lp-tilecard lp-plan<?php echo $voyage_featured ? ' lp-tilecard--featured' : ''; ?>">
						<?php if ( ! empty( $voyage_plan['badge'] ) ) : ?>
							<span class="lp-badge<?php echo 'outline' === ( $voyage_plan['badge_style'] ?? '' ) ? ' lp-badge--outline' : ''; ?>"><?php echo esc_html( $voyage_plan['badge'] ); ?></span>
						<?php endif; ?>
						<div class="lp-plan__head">
							<h3><?php echo esc_html( $voyage_plan['name'] ?? '' ); ?></h3>
							<div class="lp-plan__price">
								<span class="lp-plan__amount"><?php echo esc_html( $voyage_plan['price'] ?? '' ); ?></span>
								<?php if ( ! empty( $voyage_plan['note'] ) ) : ?>
									<span class="lp-meta"><?php echo esc_html( $voyage_plan['note'] ); ?></span>
								<?php endif; ?>
							</div>
						</div>
						<ul class="lp-list">
							<?php if ( ! empty( $voyage_plan['lead'] ) ) : ?>
								<li class="lp-list__lead"><?php echo esc_html( $voyage_plan['lead'] ); ?></li>
							<?php endif; ?>
							<?php foreach ( (array) ( $voyage_plan['items'] ?? array() ) as $voyage_line ) : ?>
								<li><?php echo esc_html( $voyage_line ); ?></li>
							<?php endforeach; ?>
						</ul>
						<?php if ( $voyage_href && ! empty( $voyage_plan['cta'] ) ) : ?>
							<a href="<?php echo esc_url( $voyage_href, array( 'mailto' ) ); ?>" class="lp-btn <?php echo $voyage_featured ? 'lp-btn-primary' : 'lp-btn-ghost'; ?> lp-plan__cta"><?php echo esc_html( $voyage_plan['cta'] ); ?></a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_contact['title'] ) ) : ?>
		<section id="get" class="lp-wrap lp-cta-wrap" aria-labelledby="lp-contact-title">
			<div class="lp-cta">
				<span class="lp-cta__glow" aria-hidden="true"></span>
				<div class="lp-cta__grid">
					<div class="lp-cta__copy">
						<?php if ( ! empty( $voyage_contact['eyebrow'] ) ) : ?>
							<div class="lp-eyebrow"><?php echo esc_html( $voyage_contact['eyebrow'] ); ?></div>
						<?php endif; ?>
						<h2 class="lp-h2" id="lp-contact-title"><?php echo voyage_accent( $voyage_contact['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- voyage_accent() escapes. ?></h2>
						<?php if ( ! empty( $voyage_contact['text'] ) ) : ?>
							<p class="lp-cta__text"><?php echo esc_html( $voyage_contact['text'] ); ?></p>
						<?php endif; ?>
						<div class="lp-actions">
							<?php if ( '' !== trim( $voyage_dl_html ) ) : ?>
								<div class="lp-dl-host"><?php echo $voyage_dl_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the plugin's shortcode output, escaped there. ?></div>
							<?php elseif ( $voyage_primary ) : ?>
								<a href="<?php echo esc_url( $voyage_primary['href'], array( 'http', 'https', 'mailto' ) ); ?>" class="lp-btn lp-btn-primary"><?php if ( ! empty( $voyage_hero['download'] ) ) { voyage_icon( 'download', 16 ); } ?><?php echo esc_html( $voyage_primary['label'] ); ?></a>
							<?php endif; ?>
							<?php if ( $voyage_dn_on ) : ?>
								<a href="#nexs-donate" class="lp-btn lp-btn-ghost" role="button" aria-haspopup="dialog"><?php voyage_icon( 'coffee', 16 ); ?><?php echo esc_html( $voyage_donate['button'] ?? __( 'Donate', 'nexs-voyage' ) ); ?></a>
							<?php endif; ?>
						</div>
						<?php if ( '' !== trim( $voyage_dn_html ) ) : ?>
							<div class="lp-dn-host"><?php echo $voyage_dn_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the plugin's shortcode output, escaped there. ?></div>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $voyage_contact['points'] ) ) : ?>
						<div class="lp-cta__side">
							<div class="lp-card lp-points">
								<?php if ( ! empty( $voyage_contact['card_label'] ) ) : ?>
									<div class="lp-eyebrow lp-eyebrow--sm"><?php echo esc_html( $voyage_contact['card_label'] ); ?></div>
								<?php endif; ?>
								<?php foreach ( (array) $voyage_contact['points'] as $voyage_point ) : ?>
									<div class="lp-point">
										<span class="lp-point__icon" aria-hidden="true"><?php voyage_icon( $voyage_point['icon'] ?? 'check', 18 ); ?></span>
										<div>
											<div class="lp-point__title"><?php echo esc_html( $voyage_point['title'] ?? '' ); ?></div>
											<div class="lp-point__text"><?php echo esc_html( $voyage_point['text'] ?? '' ); ?></div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<footer class="lp-footer">
	<div class="lp-footer__inner">
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . voyage_mod( 'brand' ) ); ?></span>
		<?php if ( voyage_mod( 'location' ) ) : ?>
			<address class="lp-footer__location"><?php voyage_icon( 'pin', 13 ); ?><?php echo esc_html( voyage_mod( 'location' ) ); ?></address>
		<?php endif; ?>
		<a href="#top"><?php esc_html_e( 'back to top ↑', 'nexs-voyage' ); ?></a>
	</div>
</footer>

</div>
<?php wp_footer(); ?>
</body>
</html>
