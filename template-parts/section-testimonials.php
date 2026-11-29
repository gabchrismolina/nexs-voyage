<?php
/**
 * Testimonials: quote cards in a responsive grid, styled like the expertise cards.
 *
 * @package Voyage
 */

$voyage_head   = voyage_content( 'sections' )['testimonials'];
$voyage_quotes = voyage_content( 'testimonials' );
if ( ! $voyage_quotes ) {
	return;
}
?>
<section id="testimonials" class="v-section" data-screen-label="Testimonials">
	<div class="v-head">
		<div class="v-head__titles">
			<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
			<h2 class="v-h2"><?php echo esc_html( $voyage_head['title'] ); ?></h2>
		</div>
	</div>

	<div class="v-quotes">
		<?php foreach ( $voyage_quotes as $voyage_quote ) : ?>
			<article class="v-card" data-reveal>
				<div class="v-card__top">
					<span class="v-card__icon"><?php voyage_icon( 'quote', 22 ); ?></span>
					<?php if ( ! empty( $voyage_quote['source'] ) ) : ?>
						<span class="v-pill"><?php echo esc_html( $voyage_quote['source'] ); ?></span>
					<?php endif; ?>
				</div>
				<blockquote>&ldquo;<?php echo esc_html( $voyage_quote['quote'] ); ?>&rdquo;</blockquote>
				<div class="v-card__by">
					<strong><?php echo esc_html( $voyage_quote['name'] ); ?></strong>
					<?php echo esc_html( $voyage_quote['title'] ); ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
