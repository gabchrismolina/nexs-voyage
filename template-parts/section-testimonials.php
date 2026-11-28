<?php
/**
 * Testimonials: one large lead quote beside a stack of smaller ones.
 *
 * @package Voyage
 */

$voyage_head   = voyage_content( 'sections' )['testimonials'];
$voyage_quotes = voyage_content( 'testimonials' );
if ( ! $voyage_quotes ) {
	return;
}
$voyage_lead = array_shift( $voyage_quotes );

/**
 * Avatar image, or the person's initials when none is set.
 *
 * @param array $quote Testimonial.
 */
$voyage_person = static function ( $quote ) {
	echo '<span class="v-person">';
	if ( ! empty( $quote['avatar'] ) ) {
		voyage_image( $quote['avatar'], '', 'v-avatar', 'thumbnail' );
	} else {
		$initials = '';
		foreach ( array_slice( preg_split( '/\s+/', trim( $quote['name'] ) ), 0, 2 ) as $word ) {
			$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
		}
		echo '<span class="v-avatar" aria-hidden="true">' . esc_html( $initials ) . '</span>';
	}
	echo '<span><span class="v-person__name">' . esc_html( $quote['name'] ) . '</span>' . esc_html( $quote['title'] ) . '</span>';
	echo '</span>';
	if ( ! empty( $quote['source'] ) ) {
		echo '<span class="v-pill">' . esc_html( $quote['source'] ) . '</span>';
	}
};
?>
<section id="testimonials" class="v-section" data-screen-label="Testimonials">
	<div class="v-head">
		<div class="v-head__titles">
			<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
			<h2 class="v-h2"><?php echo esc_html( $voyage_head['title'] ); ?></h2>
		</div>
	</div>

	<div class="v-quotes">
		<figure class="v-quote v-quote--lead" data-reveal>
			<div class="v-quote__mark" aria-hidden="true">&ldquo;</div>
			<blockquote><?php echo esc_html( $voyage_lead['quote'] ); ?></blockquote>
			<figcaption><?php $voyage_person( $voyage_lead ); ?></figcaption>
		</figure>

		<?php if ( $voyage_quotes ) : ?>
			<div class="v-quotes__side">
				<?php foreach ( $voyage_quotes as $voyage_quote ) : ?>
					<figure class="v-quote v-quote--small" data-reveal>
						<blockquote>&ldquo;<?php echo esc_html( $voyage_quote['quote'] ); ?>&rdquo;</blockquote>
						<figcaption><?php $voyage_person( $voyage_quote ); ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
