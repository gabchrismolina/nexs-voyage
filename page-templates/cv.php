<?php
/**
 * Template Name: CV
 *
 * A printable, letter-size CV built from voyage_content( 'cv' ). It is a standalone
 * document (no site header or footer); "Save as PDF" opens the browser's print dialog.
 *
 * @package Voyage
 */

$voyage_cv       = (array) voyage_content( 'cv' );
$voyage_email    = voyage_mod( 'email' );
$voyage_location = voyage_mod( 'location' );
$voyage_photo    = voyage_image_url( $voyage_cv['photo'] ?? '' );
$voyage_name     = $voyage_cv['name'] ?? get_bloginfo( 'name' );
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
	<a class="v-cv-toolbar__back" href="<?php echo esc_url( home_url( '/#experience' ) ); ?>">← <?php esc_html_e( 'Back to site', 'nexs-voyage' ); ?></a>
	<button type="button" class="v-cv-toolbar__print" onclick="window.print()"><?php voyage_icon( 'download', 16 ); ?><?php esc_html_e( 'Save as PDF', 'nexs-voyage' ); ?></button>
</div>

<main class="v-cv">
	<?php
	// Print layout: the page prints with zero margins so the browser has no room for its own header/footer
	// (date, title, URL, page numbers). The repeating thead/tfoot spacers give every printed page its top
	// and bottom margin instead; on screen they are hidden and the table behaves like a plain block.
	?>
	<table class="v-cv__frame" role="presentation">
		<thead class="v-cv__space" aria-hidden="true"><tr><td></td></tr></thead>
		<tfoot class="v-cv__space" aria-hidden="true"><tr><td></td></tr></tfoot>
		<tbody><tr><td>
	<header class="v-cv__head">
		<div class="v-cv__id">
			<?php if ( $voyage_photo ) : ?>
				<img class="v-cv__photo" src="<?php echo esc_url( $voyage_photo ); ?>" alt="<?php echo esc_attr( $voyage_name ); ?>" width="84" height="84">
			<?php endif; ?>
			<div class="v-cv__titles">
				<h1><?php echo esc_html( $voyage_name ); ?></h1>
				<?php if ( ! empty( $voyage_cv['headline'] ) ) : ?>
					<div class="v-cv__headline"><?php echo esc_html( $voyage_cv['headline'] ); ?></div>
				<?php endif; ?>
			</div>
		</div>
		<address class="v-cv__contact">
			<?php if ( $voyage_email ) : ?>
				<a href="<?php echo esc_url( 'mailto:' . $voyage_email ); ?>"><?php echo esc_html( $voyage_email ); ?></a>
			<?php endif; ?>
			<?php if ( voyage_tel_url( voyage_mod( 'phone' ) ) ) : ?>
				<a href="<?php echo esc_url( voyage_tel_url( voyage_mod( 'phone' ) ), array( 'tel' ) ); ?>"><?php echo esc_html( voyage_mod( 'phone' ) ); ?></a>
			<?php endif; ?>
			<?php if ( voyage_mod( 'linkedin' ) ) : ?>
				<a href="<?php echo esc_url( voyage_mod( 'linkedin' ) ); ?>"><?php echo esc_html( untrailingslashit( preg_replace( '#^https?://(www\.)?#', '', voyage_mod( 'linkedin' ) ) ) ); ?></a>
			<?php endif; ?>
			<?php if ( $voyage_location ) : ?>
				<span><?php echo esc_html( $voyage_location ); ?></span>
			<?php endif; ?>
		</address>
	</header>

	<?php if ( ! empty( $voyage_cv['summary'] ) ) : ?>
		<section class="v-cv__section">
			<p class="v-cv__summary"><?php echo esc_html( $voyage_cv['summary'] ); ?></p>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_cv['skills'] ) ) : ?>
		<section class="v-cv__section">
			<h2><?php esc_html_e( 'Skills', 'nexs-voyage' ); ?></h2>
			<dl class="v-cv__skills">
				<?php foreach ( $voyage_cv['skills'] as $voyage_skill ) : ?>
					<dt><?php echo esc_html( $voyage_skill['label'] ); ?></dt>
					<dd><?php echo voyage_strong( $voyage_skill['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></dd>
				<?php endforeach; ?>
			</dl>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_cv['jobs'] ) ) : ?>
		<section class="v-cv__section">
			<h2><?php esc_html_e( 'Experiences', 'nexs-voyage' ); ?></h2>
			<?php foreach ( $voyage_cv['jobs'] as $voyage_job ) : ?>
				<article class="v-cv__job">
					<div class="v-cv__job-head">
						<h3><?php echo esc_html( $voyage_job['role'] ); ?><?php if ( ! empty( $voyage_job['org'] ) ) : ?> <span>· <?php echo esc_html( $voyage_job['org'] ); ?></span><?php endif; ?></h3>
						<?php if ( ! empty( $voyage_job['dates'] ) ) : ?>
							<span class="v-cv__dates"><?php echo esc_html( $voyage_job['dates'] ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $voyage_job['points'] ) ) : ?>
						<ul>
							<?php foreach ( $voyage_job['points'] as $voyage_point ) : ?>
								<li><?php echo esc_html( $voyage_point ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $voyage_cv['projects'] ) ) : ?>
		<section class="v-cv__section">
			<h2><?php esc_html_e( 'Selected projects', 'nexs-voyage' ); ?></h2>
			<div class="v-cv__projects">
				<?php foreach ( $voyage_cv['projects'] as $voyage_project ) : ?>
					<div><strong><?php echo esc_html( $voyage_project['title'] ); ?></strong> — <?php echo esc_html( $voyage_project['text'] ); ?></div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
		</td></tr></tbody>
	</table>
</main>

<?php wp_footer(); ?>
</body>
</html>
