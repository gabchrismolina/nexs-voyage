<?php
/**
 * Reviews: a horizontally scrolling row of client review cards, with dots and prev/next
 * (driven by assets/js/voyage.js; the row stays scrollable without JS).
 *
 * @package Voyage
 */

$voyage_reviews = array_values( array_filter( (array) voyage_content( 'reviews' ), static fn( $r ) => ! empty( $r['quote'] ) && ! empty( $r['name'] ) ) );
if ( ! $voyage_reviews ) {
	return;
}
$voyage_head = voyage_content( 'sections' )['reviews'] ?? array();
?>
<section id="reviews" class="v-section" data-screen-label="Reviews">
	<div class="v-head">
		<div class="v-head__titles">
			<?php if ( ! empty( $voyage_head['eyebrow'] ) ) : ?>
				<div class="v-eyebrow"><?php echo esc_html( $voyage_head['eyebrow'] ); ?></div>
			<?php endif; ?>
			<h2 class="v-h2"><?php echo esc_html( $voyage_head['title'] ?? __( 'What clients say', 'nexs-voyage' ) ); ?></h2>
		</div>
		<?php if ( ! empty( $voyage_head['intro'] ) ) : ?>
			<p class="v-head__intro"><?php echo esc_html( $voyage_head['intro'] ); ?></p>
		<?php endif; ?>
	</div>

	<div class="v-reviews" data-reviews>
		<div class="v-reviews__track" role="region" aria-label="<?php esc_attr_e( 'Reviews carousel', 'nexs-voyage' ); ?>" tabindex="0" data-reviews-track>
			<?php foreach ( $voyage_reviews as $voyage_review ) : ?>
				<?php
				// Show the avatar only when the image exists; otherwise fall back to initials.
				$voyage_avatar = $voyage_review['avatar'] ?? '';
				if ( is_string( $voyage_avatar ) && '' !== $voyage_avatar && ! preg_match( '#^(https?:)?//#', $voyage_avatar ) && ! file_exists( get_theme_file_path( $voyage_avatar ) ) ) {
					$voyage_avatar = '';
				}
				$voyage_avatar_url = $voyage_avatar ? voyage_image_url( $voyage_avatar, 'thumbnail' ) : '';
				$voyage_initials   = '';
				foreach ( array_slice( preg_split( '/\s+/', trim( $voyage_review['name'] ) ), 0, 2 ) as $voyage_word ) {
					$voyage_initials .= mb_strtoupper( mb_substr( $voyage_word, 0, 1 ) );
				}
				if ( 1 === mb_strlen( $voyage_initials ) ) {
					$voyage_initials = mb_strtoupper( mb_substr( $voyage_review['name'], 0, 2 ) );
				}
				?>
				<article class="v-review">
					<div class="v-review__top">
						<span class="v-review__icon" aria-hidden="true"><?php voyage_icon( 'quote', 22 ); ?></span>
						<?php if ( ! empty( $voyage_review['source'] ) ) : ?>
							<span class="v-review__source"><?php echo esc_html( $voyage_review['source'] ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $voyage_review['title'] ) ) : ?>
						<h3 class="v-review__title"><?php echo esc_html( $voyage_review['title'] ); ?></h3>
					<?php endif; ?>
					<div class="v-review__body">
						<p class="v-review__quote">“<?php echo esc_html( $voyage_review['quote'] ); ?>”</p>
						<?php // Shown by voyage.js, which also clamps the quote to four lines; without JS the full quote shows. ?>
						<button type="button" class="v-review__more" data-review-open hidden aria-haspopup="dialog"
							aria-label="<?php echo esc_attr( sprintf( /* translators: %s: reviewer name. */ __( 'Read the full review from %s', 'nexs-voyage' ), $voyage_review['name'] ) ); ?>"
							title="<?php esc_attr_e( 'Read the full review', 'nexs-voyage' ); ?>">…</button>
					</div>
					<div class="v-review__foot">
						<?php if ( $voyage_avatar_url ) : ?>
							<img class="v-review__avatar" src="<?php echo esc_url( $voyage_avatar_url ); ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
						<?php else : ?>
							<span class="v-review__avatar v-review__avatar--initials" aria-hidden="true"><?php echo esc_html( $voyage_initials ); ?></span>
						<?php endif; ?>
						<div class="v-review__who">
							<span class="v-review__name"><?php echo esc_html( $voyage_review['name'] ); ?></span>
							<?php if ( ! empty( $voyage_review['role'] ) ) : ?>
								<span class="v-review__role"><?php echo esc_html( $voyage_review['role'] ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $voyage_review['url'] ) ) : ?>
							<a class="v-review__link" href="<?php echo esc_url( $voyage_review['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View source', 'nexs-voyage' ); ?> ↗<span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s: reviewer name. */ __( '— review by %s (opens in a new tab)', 'nexs-voyage' ), $voyage_review['name'] ) ); ?></span></a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="v-reviews__controls" data-reviews-controls hidden>
			<div class="v-reviews__dots">
				<?php foreach ( $voyage_reviews as $voyage_i => $voyage_review ) : ?>
					<button type="button" class="v-reviews__dot" data-reviews-dot="<?php echo (int) $voyage_i; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: review number. */ __( 'Go to review %d', 'nexs-voyage' ), $voyage_i + 1 ) ); ?>"<?php echo $voyage_i ? '' : ' aria-current="true"'; ?>></button>
				<?php endforeach; ?>
			</div>
			<div class="v-reviews__nav">
				<button type="button" data-reviews-step="-1" aria-label="<?php esc_attr_e( 'Previous review', 'nexs-voyage' ); ?>"><?php voyage_icon( 'prev', 18 ); ?></button>
				<button type="button" data-reviews-step="1" aria-label="<?php esc_attr_e( 'Next review', 'nexs-voyage' ); ?>"><?php voyage_icon( 'next', 18 ); ?></button>
			</div>
		</div>

		<?php // Full review, filled from the clicked card by voyage.js. Click outside the card or press Escape to close. ?>
		<dialog class="v-rv" data-review-dialog aria-labelledby="voyage-rv-title">
			<article class="v-rv__card">
				<div class="v-rv__top">
					<span class="v-review__source" data-rv="source"></span>
					<button type="button" class="v-rv__close" data-review-close aria-label="<?php esc_attr_e( 'Close review', 'nexs-voyage' ); ?>"><?php voyage_icon( 'close', 18 ); ?></button>
				</div>
				<h3 class="v-rv__title" id="voyage-rv-title" data-rv="title"></h3>
				<p class="v-rv__quote" data-rv="quote"></p>
				<div data-rv="foot"></div>
			</article>
		</dialog>
	</div>
</section>
