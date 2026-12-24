<?php
/**
 * Template Name: CV
 *
 * A printable CV built from voyage_content( 'cv' ): fixed 8.5 × 13 in pages, each with a blue sidebar
 * and a main column, laid out page by page as in the design. It is a standalone document (no site
 * header or footer). "Save as PDF" downloads the ready-made PDF built from this page by
 * bin/build-cv-pdf.sh; without one, it opens the browser's print dialog instead.
 * Printing gives one sheet per page either way.
 *
 * @package Voyage
 */

$voyage_cv       = (array) voyage_content( 'cv' );
$voyage_pages    = array_values( (array) ( $voyage_cv['pages'] ?? array() ) );
$voyage_name     = $voyage_cv['name'] ?? get_bloginfo( 'name' );
$voyage_photo    = voyage_image_url( $voyage_cv['photo'] ?? '' );
$voyage_email    = voyage_mod( 'email' );
$voyage_phone    = voyage_mod( 'phone' );
$voyage_linkedin = voyage_mod( 'linkedin' );
$voyage_website  = $voyage_cv['website'] ?? '';
$voyage_location = voyage_mod( 'location' );

// Text with line breaks ("\n") as in the design, escaped.
$voyage_lines = static function ( $text ) {
	return nl2br( esc_html( (string) $text ), false );
};

// Contact rows for the first page's sidebar: [ icon, size modifier, link, HTML label ].
$voyage_contacts = array();
// The phone number opens a WhatsApp chat, as in the site header.
if ( $voyage_phone && voyage_whatsapp_url( $voyage_phone ) ) {
	$voyage_contacts[] = array( 'whatsapp', 'lg', voyage_whatsapp_url( $voyage_phone ), esc_html( $voyage_phone ) );
}
if ( $voyage_email ) {
	$voyage_at         = strpos( $voyage_email, '@' );
	$voyage_label      = false === $voyage_at ? esc_html( $voyage_email ) : esc_html( substr( $voyage_email, 0, $voyage_at ) ) . '<br>' . esc_html( substr( $voyage_email, $voyage_at ) );
	$voyage_contacts[] = array( 'mail', 'lg', 'mailto:' . $voyage_email, $voyage_label );
}
if ( $voyage_website ) {
	$voyage_contacts[] = array( 'globe', '', $voyage_website, esc_html( untrailingslashit( preg_replace( '#^https?://(www\.)?#', '', $voyage_website ) ) ) );
}
if ( $voyage_linkedin ) {
	// linkedin.com/in/<br>handle
	$voyage_label      = esc_html( untrailingslashit( preg_replace( '#^https?://(www\.)?#', '', $voyage_linkedin ) ) );
	$voyage_contacts[] = array( 'link', '', $voyage_linkedin, preg_replace( '#/in/#', '/in/<br>', $voyage_label, 1 ) );
}
if ( $voyage_location ) {
	$voyage_contacts[] = array( 'pin', '', '', '<span class="v-cvx__nowrap">' . esc_html( $voyage_location ) . '</span>' );
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'v-cv-body' ); ?>>
<?php wp_body_open(); ?>

<div class="v-cv-toolbar">
	<a class="v-cv-toolbar__back" href="<?php echo esc_url( home_url( '/' ) ); ?>">← <?php esc_html_e( 'Back to site', 'nexs-voyage' ); ?></a>
	<?php $voyage_pdf = voyage_cv_pdf(); ?>
	<?php if ( $voyage_pdf ) : ?>
		<a class="v-cv-toolbar__print" href="<?php echo esc_url( $voyage_pdf['url'] ); ?>" download="<?php echo esc_attr( $voyage_pdf['name'] ); ?>" type="application/pdf"><?php voyage_icon( 'download', 16 ); ?><?php esc_html_e( 'Save as PDF', 'nexs-voyage' ); ?></a>
	<?php else : ?>
		<button type="button" class="v-cv-toolbar__print" onclick="window.print()"><?php voyage_icon( 'download', 16 ); ?><?php esc_html_e( 'Save as PDF', 'nexs-voyage' ); ?></button>
	<?php endif; ?>
</div>

<main class="v-cv">
	<div class="v-cvx" data-cv-pages>
		<?php foreach ( $voyage_pages as $voyage_n => $voyage_page ) : ?>
			<?php
			$voyage_first = 0 === $voyage_n;
			$voyage_last  = count( $voyage_pages ) - 1 === $voyage_n;
			?>
			<section class="v-cvx__page<?php echo $voyage_first ? ' v-cvx__page--first' : ''; ?>">
				<aside class="v-cvx__side">
					<?php if ( $voyage_first ) : ?>
						<?php if ( $voyage_photo ) : ?>
							<img class="v-cvx__photo" src="<?php echo esc_url( $voyage_photo ); ?>" alt="<?php echo esc_attr( $voyage_name ); ?>" width="192" height="196">
						<?php endif; ?>
						<?php if ( $voyage_contacts ) : ?>
							<address class="v-cvx__contacts">
								<?php foreach ( $voyage_contacts as $voyage_contact ) : ?>
									<div class="v-cvx__contact">
										<div class="v-cvx__contact-text<?php echo $voyage_contact[1] ? ' v-cvx__contact-text--' . esc_attr( $voyage_contact[1] ) : ''; ?>">
											<?php if ( $voyage_contact[2] ) : ?>
												<a href="<?php echo esc_url( $voyage_contact[2], array( 'http', 'https', 'mailto', 'tel' ) ); ?>"><?php echo $voyage_contact[3]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above. ?></a>
											<?php else : ?>
												<?php echo $voyage_contact[3]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above. ?>
											<?php endif; ?>
										</div>
										<span class="v-cvx__contact-icon" aria-hidden="true"><?php voyage_icon( $voyage_contact[0], 17, 2 ); ?></span>
									</div>
								<?php endforeach; ?>
							</address>
						<?php endif; ?>
						<div class="v-cvx__rule" aria-hidden="true"></div>
					<?php endif; ?>

					<?php if ( ! empty( $voyage_page['side'] ) ) : ?>
						<div class="v-cvx__side-body">
							<?php foreach ( $voyage_page['side'] as $voyage_block ) : ?>
								<?php $voyage_type = $voyage_block['type'] ?? 'list'; ?>
								<div class="v-cvx__block v-cvx__block--<?php echo esc_attr( $voyage_type ); ?><?php echo empty( $voyage_block['class'] ) ? '' : ' v-cvx__block--' . esc_attr( $voyage_block['class'] ); ?>">
									<h2 class="v-cvx__side-title"><?php echo $voyage_lines( $voyage_block['title'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $voyage_lines. ?></h2>
									<div class="v-cvx__side-items">
										<?php foreach ( (array) ( $voyage_block['items'] ?? array() ) as $voyage_item ) : ?>
											<?php if ( 'list' === $voyage_type ) : ?>
												<div class="v-cvx__skill"><?php echo esc_html( $voyage_item ); ?></div>
											<?php elseif ( 'tools' === $voyage_type ) : ?>
												<div class="v-cvx__tool">
													<div class="v-cvx__tool-label"><?php echo esc_html( $voyage_item['label'] ?? '' ); ?></div>
													<div class="v-cvx__tool-value"><?php echo $voyage_lines( $voyage_item['value'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $voyage_lines. ?></div>
												</div>
											<?php else : ?>
												<div class="v-cvx__entry<?php echo empty( $voyage_item['italic'] ) ? '' : ' v-cvx__entry--italic'; ?>"><?php echo $voyage_lines( $voyage_item['text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $voyage_lines. ?></div>
												<?php if ( ! empty( $voyage_item['note'] ) ) : ?>
													<div class="v-cvx__note"><?php echo esc_html( $voyage_item['note'] ); ?></div>
												<?php endif; ?>
											<?php endif; ?>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</aside>

				<?php if ( $voyage_first ) : ?>
					<svg class="v-cvx__banner v-cvx__banner--top" aria-hidden="true" width="553" height="204" viewBox="0 0 553 204">
						<polygon points="0,0 76,144 0,204" class="v-cvx__light"></polygon>
						<polygon points="553,0 480,144 553,204" class="v-cvx__light"></polygon>
						<polygon points="0,0 553,0 480,144 76,144" class="v-cvx__dark"></polygon>
					</svg>
					<header class="v-cvx__header">
						<h1><?php echo esc_html( $voyage_name ); ?></h1>
						<?php if ( ! empty( $voyage_cv['headline'] ) ) : ?>
							<div class="v-cvx__headline"><?php echo esc_html( $voyage_cv['headline'] ); ?></div>
						<?php endif; ?>
					</header>
				<?php endif; ?>

				<div class="v-cvx__main">
					<?php foreach ( (array) ( $voyage_page['main'] ?? array() ) as $voyage_chunk ) : ?>
						<?php
						switch ( $voyage_chunk['type'] ?? '' ) :
							case 'title':
								?>
								<h2 class="v-cvx__title"><?php echo esc_html( $voyage_chunk['text'] ); ?></h2>
								<?php
								break;
							case 'text':
								?>
								<p class="v-cvx__text"><?php echo esc_html( $voyage_chunk['text'] ); ?></p>
								<?php
								break;
							case 'company':
								?>
								<div class="v-cvx__company">
									<h3><?php echo esc_html( $voyage_chunk['name'] ); ?></h3>
									<?php if ( ! empty( $voyage_chunk['dates'] ) ) : ?>
										<span class="v-cvx__dates"><?php echo esc_html( $voyage_chunk['dates'] ); ?></span>
									<?php endif; ?>
								</div>
								<?php
								break;
							case 'role':
								?>
								<div class="v-cvx__role">
									<h4><?php echo esc_html( $voyage_chunk['title'] ); ?></h4>
									<?php if ( ! empty( $voyage_chunk['dates'] ) ) : ?>
										<span class="v-cvx__dates"><?php echo esc_html( $voyage_chunk['dates'] ); ?></span>
									<?php endif; ?>
								</div>
								<?php if ( ! empty( $voyage_chunk['points'] ) ) : ?>
									<ul class="v-cvx__points">
										<?php foreach ( $voyage_chunk['points'] as $voyage_point ) : ?>
											<li><?php echo esc_html( $voyage_point ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<?php
								break;
							case 'points':
								// Bullets carried over from a role on the previous page (no heading).
								?>
								<ul class="v-cvx__points">
									<?php foreach ( (array) $voyage_chunk['points'] as $voyage_point ) : ?>
										<li><?php echo esc_html( $voyage_point ); ?></li>
									<?php endforeach; ?>
								</ul>
								<?php
								break;
							case 'skills':
								?>
								<p class="v-cvx__skills"><b><?php esc_html_e( 'Skills:', 'nexs-voyage' ); ?></b> <?php echo esc_html( $voyage_chunk['text'] ); ?></p>
								<?php
								break;
							case 'heading':
								?>
								<h2 class="v-cvx__heading"><?php echo esc_html( $voyage_chunk['text'] ); ?></h2>
								<?php
								break;
							case 'projects':
								// Two columns, filled top to bottom.
								$voyage_items = array_values( (array) $voyage_chunk['items'] );
								$voyage_cols  = array_chunk( $voyage_items, max( 1, (int) ceil( count( $voyage_items ) / 2 ) ) );
								?>
								<div class="v-cvx__projects">
									<?php foreach ( $voyage_cols as $voyage_col ) : ?>
										<div>
											<?php foreach ( $voyage_col as $voyage_item ) : ?>
												<div class="v-cvx__project"><b><?php echo esc_html( $voyage_item['title'] ); ?></b> — <?php echo esc_html( $voyage_item['text'] ); ?></div>
											<?php endforeach; ?>
										</div>
									<?php endforeach; ?>
								</div>
								<?php
								break;
						endswitch;
						?>
					<?php endforeach; ?>
				</div>

				<?php if ( $voyage_last ) : ?>
					<svg class="v-cvx__banner v-cvx__banner--bottom" aria-hidden="true" width="553" height="179" viewBox="0 0 553 179">
						<polygon points="0,0 75,58.5 4,179 0,179" class="v-cvx__light"></polygon>
						<polygon points="553,0 479,58.5 548,179 553,179" class="v-cvx__light"></polygon>
						<polygon points="75,58.5 479,58.5 548,179 4,179" class="v-cvx__dark"></polygon>
					</svg>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>
</main>

<script>
	// Pages are a fixed 816 px wide (8.5 in); shrink them to fit narrow screens. Print always uses full size.
	( function () {
		var pages = document.querySelector( '[data-cv-pages]' );
		if ( ! pages ) { return; }
		function fit() {
			var s = Math.min( 1, ( document.documentElement.clientWidth - 32 ) / 816 );
			pages.style.zoom = s < 1 ? String( Math.max( s, 0.3 ) ) : '';
		}
		fit();
		window.addEventListener( 'resize', fit );
	}() );
</script>
<?php wp_footer(); ?>
</body>
</html>
