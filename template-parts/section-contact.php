<?php
/**
 * Contact: glowing CTA panel with mailto, copy-email and social links.
 *
 * @package Voyage
 */

$voyage_head  = voyage_content( 'sections' )['contact'];
$voyage_email = voyage_mod( 'email' );
$voyage_links = array_filter(
	array(
		__( 'linkedin', 'nexs-voyage' ) => voyage_mod( 'linkedin' ),
		__( 'github', 'nexs-voyage' )   => voyage_mod( 'github' ),
		__( 'cv.pdf', 'nexs-voyage' )   => voyage_mod( 'cv' ),
	)
);
?>
<section id="contact" class="v-section v-contact" data-screen-label="Contact">
	<div class="v-contact__panel" data-reveal>
		<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
		<h2 class="v-contact__title"><?php echo esc_html( $voyage_head['title'] ); ?></h2>
		<?php if ( ! empty( $voyage_head['intro'] ) ) : ?>
			<p class="v-contact__intro"><?php echo esc_html( $voyage_head['intro'] ); ?></p>
		<?php endif; ?>

		<?php if ( $voyage_email ) : ?>
			<div class="v-actions">
				<a href="<?php echo esc_url( 'mailto:' . $voyage_email ); ?>" class="v-btn v-btn--primary v-btn--email"><?php voyage_icon( 'mail', 20 ); ?><?php echo esc_html( $voyage_email ); ?></a>
				<button type="button" class="v-btn v-btn--ghost v-btn--copy"
					data-copy-email="<?php echo esc_attr( $voyage_email ); ?>"
					data-label="<?php esc_attr_e( 'Copy email', 'nexs-voyage' ); ?>"
					data-copied="<?php esc_attr_e( 'Copied ✓', 'nexs-voyage' ); ?>">
					<?php voyage_icon( 'copy', 16 ); ?><span class="v-copy__label" aria-live="polite"><?php esc_html_e( 'Copy email', 'nexs-voyage' ); ?></span>
				</button>
			</div>
		<?php endif; ?>

		<?php if ( $voyage_links ) : ?>
			<div class="v-social">
				<?php foreach ( $voyage_links as $voyage_label => $voyage_url ) : ?>
					<a href="<?php echo esc_url( $voyage_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $voyage_label ); ?> ↗</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
