<?php
/**
 * Template Name: Nexs AI landing
 *
 * Landing page for the Nexs AI – Appointment Booking Chatbot plugin, built from voyage_content( 'nexs_ai' ).
 * A standalone page with its own styles (assets/css/nexs-ai.css) and no site header or footer, as in the
 * design. The "Request a demo" buttons email the Customizer address.
 *
 * @package Voyage
 */

$voyage_lp    = (array) voyage_content( 'nexs_ai' );
$voyage_email = voyage_mod( 'email' );
$voyage_demo  = $voyage_email ? 'mailto:' . $voyage_email . '?subject=' . rawurlencode( (string) ( $voyage_lp['demo_subject'] ?? '' ) ) : '';
$voyage_home  = home_url( '/' );
$voyage_nav   = (array) ( $voyage_lp['nav'] ?? array() );

// Section heading: eyebrow above an h2.
$voyage_head = static function ( $section, $id ) {
	if ( ! empty( $section['eyebrow'] ) ) {
		echo '<div class="lp-eyebrow">' . esc_html( $section['eyebrow'] ) . '</div>';
	}
	echo '<h2 class="lp-h2" id="' . esc_attr( $id ) . '">' . esc_html( $section['title'] ?? '' ) . '</h2>';
};

// "Request a demo" link, or nothing when no email is set.
$voyage_demo_link = static function ( $extra_class = '' ) use ( $voyage_demo, $voyage_lp ) {
	if ( ! $voyage_demo ) {
		return;
	}
	printf(
		'<a href="%1$s" class="lp-btn lp-btn-primary%2$s">%3$s</a>',
		esc_url( $voyage_demo, array( 'mailto' ) ),
		$extra_class ? ' ' . esc_attr( $extra_class ) : '',
		esc_html( $voyage_lp['demo'] ?? __( 'Request a demo', 'nexs-voyage' ) )
	);
};

// Screenshot with lazy loading; skipped when the image is missing.
$voyage_shot = static function ( $item ) {
	$url = voyage_image_url( $item['image'] ?? '' );
	if ( $url ) {
		echo '<img class="lp-shot" src="' . esc_url( $url ) . '" alt="' . esc_attr( $item['alt'] ?? '' ) . '" loading="lazy" decoding="async">';
	}
};

$voyage_hero     = (array) ( $voyage_lp['hero'] ?? array() );
$voyage_chat     = (array) ( $voyage_lp['chat'] ?? array() );
$voyage_features = (array) ( $voyage_lp['features'] ?? array() );
$voyage_how      = (array) ( $voyage_lp['how'] ?? array() );
$voyage_inside   = (array) ( $voyage_lp['inside'] ?? array() );
$voyage_stack    = (array) ( $voyage_lp['stack'] ?? array() );
$voyage_cta      = (array) ( $voyage_lp['cta'] ?? array() );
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

<header class="lp-header">
	<div class="lp-wrap lp-header__inner">
		<a class="lp-back" href="<?php echo esc_url( $voyage_home ); ?>"><?php echo esc_html( $voyage_lp['back'] ?? '' ); ?></a>
		<?php if ( $voyage_nav ) : ?>
			<nav class="lp-nav" aria-label="<?php esc_attr_e( 'Page sections', 'nexs-voyage' ); ?>">
				<?php foreach ( $voyage_nav as $voyage_id => $voyage_label ) : ?>
					<a href="#<?php echo esc_attr( $voyage_id ); ?>"><?php echo esc_html( $voyage_label ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<?php $voyage_demo_link(); ?>
	</div>
</header>

<main id="lp-main">
	<section class="lp-wrap lp-hero" aria-labelledby="lp-hero-title">
		<div class="lp-hero__grid">
			<div class="lp-hero__copy">
				<?php if ( ! empty( $voyage_hero['eyebrow'] ) ) : ?>
					<div class="lp-eyebrow"><?php echo esc_html( $voyage_hero['eyebrow'] ); ?></div>
				<?php endif; ?>
				<h1 class="lp-hero__title" id="lp-hero-title"><?php echo esc_html( $voyage_hero['title'] ?? get_the_title() ); ?></h1>
				<?php if ( ! empty( $voyage_hero['lede'] ) ) : ?>
					<p class="lp-hero__lede"><?php echo esc_html( $voyage_hero['lede'] ); ?></p>
				<?php endif; ?>
				<div class="lp-actions">
					<?php $voyage_demo_link(); ?>
					<?php if ( ! empty( $voyage_hero['secondary'] ) ) : ?>
						<a href="#inside" class="lp-btn lp-btn-ghost"><?php echo esc_html( $voyage_hero['secondary'] ); ?></a>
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
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! empty( $voyage_features['items'] ) ) : ?>
		<section id="features" class="lp-wrap lp-section" aria-labelledby="lp-features-title">
			<div class="lp-head"><?php $voyage_head( $voyage_features, 'lp-features-title' ); ?></div>
			<div class="lp-features">
				<?php foreach ( (array) $voyage_features['items'] as $voyage_item ) : ?>
					<div class="lp-card lp-feature">
						<h3><?php echo esc_html( $voyage_item['title'] ?? '' ); ?></h3>
						<p class="lp-text"><?php echo esc_html( $voyage_item['text'] ?? '' ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_how['steps'] ) ) : ?>
		<section id="how" class="lp-wrap lp-section" aria-labelledby="lp-how-title">
			<div class="lp-head"><?php $voyage_head( $voyage_how, 'lp-how-title' ); ?></div>
			<ol class="lp-steps">
				<?php foreach ( array_values( (array) $voyage_how['steps'] ) as $voyage_i => $voyage_item ) : ?>
					<li class="lp-card lp-step">
						<span class="lp-step__num" aria-hidden="true"><?php echo esc_html( (string) ( $voyage_i + 1 ) ); ?></span>
						<h3><?php echo esc_html( $voyage_item['title'] ?? '' ); ?></h3>
						<p class="lp-text"><?php echo esc_html( $voyage_item['text'] ?? '' ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_inside['rows'] ) || ! empty( $voyage_inside['tiles'] ) ) : ?>
		<section id="inside" class="lp-wrap lp-section" aria-labelledby="lp-inside-title">
			<div class="lp-head"><?php $voyage_head( $voyage_inside, 'lp-inside-title' ); ?></div>
			<div class="lp-inside">
				<?php foreach ( array_values( (array) ( $voyage_inside['rows'] ?? array() ) ) as $voyage_i => $voyage_item ) : ?>
					<div class="lp-row<?php echo 1 === $voyage_i % 2 ? ' lp-row--flip' : ''; ?>">
						<div class="lp-row__copy">
							<h3><?php echo esc_html( $voyage_item['title'] ?? '' ); ?></h3>
							<p class="lp-text"><?php echo esc_html( $voyage_item['text'] ?? '' ); ?></p>
						</div>
						<figure class="lp-row__shot"><?php $voyage_shot( $voyage_item ); ?></figure>
					</div>
				<?php endforeach; ?>
				<?php if ( ! empty( $voyage_inside['tiles'] ) ) : ?>
					<div class="lp-tiles">
						<?php foreach ( (array) $voyage_inside['tiles'] as $voyage_item ) : ?>
							<figure class="lp-tile">
								<?php $voyage_shot( $voyage_item ); ?>
								<figcaption>
									<h3><?php echo esc_html( $voyage_item['title'] ?? '' ); ?></h3>
									<p class="lp-text"><?php echo esc_html( $voyage_item['text'] ?? '' ); ?></p>
								</figcaption>
							</figure>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_stack['items'] ) ) : ?>
		<section id="stack" class="lp-wrap lp-section" aria-labelledby="lp-stack-title">
			<div class="lp-card lp-stack">
				<?php $voyage_head( $voyage_stack, 'lp-stack-title' ); ?>
				<ul class="lp-chips">
					<?php foreach ( (array) $voyage_stack['items'] as $voyage_chip ) : ?>
						<li class="lp-chip"><?php echo esc_html( $voyage_chip ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_cta['title'] ) ) : ?>
		<section class="lp-wrap lp-cta-wrap" aria-labelledby="lp-cta-title">
			<div class="lp-cta">
				<h2 class="lp-h2" id="lp-cta-title"><?php echo esc_html( $voyage_cta['title'] ); ?></h2>
				<?php if ( ! empty( $voyage_cta['text'] ) ) : ?>
					<p><?php echo esc_html( $voyage_cta['text'] ); ?></p>
				<?php endif; ?>
				<?php $voyage_demo_link(); ?>
			</div>
		</section>
	<?php endif; ?>
</main>

<footer class="lp-footer">
	<div class="lp-wrap lp-footer__inner">
		<span><?php echo esc_html( $voyage_lp['footer'] ?? '' ); ?></span>
		<a href="<?php echo esc_url( $voyage_home ); ?>"><?php echo esc_html( $voyage_lp['back'] ?? '' ); ?></a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
