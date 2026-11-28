<?php
/**
 * Certifications: list of credential rows, linked when a verify URL is set.
 *
 * @package Voyage
 */

$voyage_head  = voyage_content( 'sections' )['certifications'];
$voyage_certs = voyage_content( 'certifications' );
?>
<section id="certifications" class="v-section" data-screen-label="Certifications">
	<div class="v-head">
		<div class="v-head__titles">
			<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
			<h2 class="v-h2"><?php echo esc_html( $voyage_head['title'] ); ?></h2>
		</div>
	</div>

	<div class="v-certs" data-reveal>
		<?php foreach ( $voyage_certs as $voyage_cert ) : ?>
			<?php
			$voyage_url = isset( $voyage_cert['url'] ) ? $voyage_cert['url'] : '';
			$voyage_tag = $voyage_url ? 'a' : 'div';
			?>
			<<?php echo $voyage_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 'a' or 'div'. ?> class="v-cert"<?php echo $voyage_url ? ' href="' . esc_url( $voyage_url ) . '" target="_blank" rel="noopener"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inline. ?>>
				<span class="v-cert__year"><?php echo esc_html( $voyage_cert['year'] ); ?></span>
				<span class="v-cert__name"><?php echo esc_html( $voyage_cert['name'] ); ?></span>
				<span class="v-cert__issuer"><?php echo esc_html( $voyage_cert['issuer'] ); ?></span>
				<?php if ( $voyage_url ) : ?>
					<span class="v-cert__verify"><?php esc_html_e( 'verify ↗', 'nexs-voyage' ); ?></span>
				<?php endif; ?>
			</<?php echo $voyage_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 'a' or 'div'. ?>>
		<?php endforeach; ?>
	</div>
</section>
