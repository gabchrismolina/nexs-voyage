<?php
/**
 * Featured project: intro, highlights, and a screenshot gallery with thumbnails and a full-screen view.
 * Rendered once per entry in voyage_content( 'projects' ); the gallery is driven by assets/js/voyage.js.
 *
 * @package Voyage
 */

$voyage_project = $args['project'] ?? array();
if ( empty( $voyage_project['title'] ) ) {
	return;
}
// Prefix for element IDs, so several galleries can share a page.
$voyage_id = 'voyage-' . sanitize_title( $voyage_project['key'] ?? ( 'project-' . (int) ( $args['index'] ?? 0 ) ) );

// Resolve the screenshots once; skip any without an image.
$voyage_shots = array();
foreach ( (array) ( $voyage_project['shots'] ?? array() ) as $voyage_shot ) {
	$voyage_full = voyage_image_url( $voyage_shot['image'] ?? '' );
	if ( ! $voyage_full ) {
		continue;
	}
	$voyage_thumb   = voyage_image_url( $voyage_shot['thumb'] ?? '', 'medium' );
	$voyage_shots[] = array_merge(
		$voyage_shot,
		array(
			'full'  => $voyage_full,
			'small' => $voyage_thumb ? $voyage_thumb : $voyage_full,
			/* translators: 1: project name, 2: screen name. */
			'alt'   => sprintf( __( '%1$s — %2$s screen', 'nexs-voyage' ), $voyage_project['title'], $voyage_shot['title'] ),
			'num'   => sprintf( '%02d', count( $voyage_shots ) + 1 ),
		)
	);
}
$voyage_total = sprintf( '%02d', count( $voyage_shots ) );
$voyage_first = $voyage_shots ? $voyage_shots[0] : null;
?>
<article class="v-project" data-reveal>
	<div class="v-project__intro">
		<div class="v-project__main">
			<div class="v-project__badges">
				<?php if ( ! empty( $voyage_project['kind'] ) ) : ?>
					<span class="v-pill v-pill--solid"><?php echo esc_html( $voyage_project['kind'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $voyage_project['meta'] ) ) : ?>
					<span class="v-pill"><?php echo esc_html( $voyage_project['meta'] ); ?></span>
				<?php endif; ?>
				<?php if ( $voyage_shots ) : ?>
					<span class="v-pill v-pill--live"><span class="v-pill__dot" aria-hidden="true"></span><?php echo esc_html( sprintf( /* translators: %d: number of screenshots. */ _n( '%d screen', '%d screens', count( $voyage_shots ), 'nexs-voyage' ), count( $voyage_shots ) ) ); ?></span>
				<?php endif; ?>
			</div>
			<h3 class="v-project__title"><?php echo esc_html( $voyage_project['title'] ); ?></h3>
			<?php if ( ! empty( $voyage_project['summary'] ) ) : ?>
				<p class="v-project__summary"><?php echo esc_html( $voyage_project['summary'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $voyage_project['tags'] ) ) : ?>
				<div class="v-chips">
					<?php foreach ( $voyage_project['tags'] as $voyage_tag ) : ?>
						<span><?php echo esc_html( $voyage_tag ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $voyage_project['highlights'] ) ) : ?>
			<ul class="v-project__highlights">
				<?php foreach ( $voyage_project['highlights'] as $voyage_point ) : ?>
					<li><span><strong><?php echo esc_html( $voyage_point['title'] ); ?></strong><span class="v-muted"> — <?php echo esc_html( $voyage_point['text'] ); ?></span></span></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<?php if ( $voyage_first ) : ?>
		<div class="v-gallery" data-gallery>
			<div class="v-gallery__main">
				<div class="v-gallery__stage">
					<a class="v-gallery__view" href="<?php echo esc_url( $voyage_first['full'] ); ?>" data-gallery-open aria-label="<?php esc_attr_e( 'Expand screenshot', 'nexs-voyage' ); ?>">
						<img src="<?php echo esc_url( $voyage_first['full'] ); ?>" alt="<?php echo esc_attr( $voyage_first['alt'] ); ?>" loading="lazy" decoding="async" data-gallery-image>
						<span class="v-gallery__hint"><?php voyage_icon( 'expand', 14, 2 ); ?><?php esc_html_e( 'view full screen', 'nexs-voyage' ); ?></span>
					</a>
				</div>

				<div class="v-gallery__info">
					<?php foreach ( $voyage_shots as $voyage_i => $voyage_shot ) : ?>
						<div class="v-gallery__panel" id="<?php echo esc_attr( $voyage_id . '-shot-' . $voyage_i ); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr( $voyage_id . '-tab-' . $voyage_i ); ?>"<?php echo $voyage_i ? ' hidden' : ''; ?>>
							<div class="v-gallery__meta"><span><?php echo esc_html( $voyage_shot['group'] ?? '' ); ?></span><span><?php echo esc_html( $voyage_shot['num'] . ' / ' . $voyage_total ); ?></span></div>
							<h4><?php echo esc_html( $voyage_shot['title'] ); ?></h4>
							<?php if ( ! empty( $voyage_shot['desc'] ) ) : ?>
								<p><?php echo esc_html( $voyage_shot['desc'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $voyage_shot['points'] ) ) : ?>
								<ul class="v-gallery__points">
									<?php foreach ( $voyage_shot['points'] as $voyage_point ) : ?>
										<li><?php echo esc_html( $voyage_point ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>

					<?php if ( count( $voyage_shots ) > 1 ) : ?>
						<div class="v-gallery__nav">
							<button type="button" class="v-gallery__prev" data-gallery-step="-1" aria-label="<?php esc_attr_e( 'Previous screenshot', 'nexs-voyage' ); ?>"><?php voyage_icon( 'prev', 18 ); ?></button>
							<button type="button" class="v-gallery__next" data-gallery-step="1" aria-label="<?php esc_attr_e( 'Next screenshot', 'nexs-voyage' ); ?>">
								<span class="v-muted"><?php esc_html_e( 'Next:', 'nexs-voyage' ); ?> <span class="v-gallery__next-title" data-gallery-next-title><?php echo esc_html( $voyage_shots[1]['title'] ); ?></span></span>
								<?php voyage_icon( 'next', 18 ); ?>
							</button>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( count( $voyage_shots ) > 1 ) : ?>
				<div class="v-gallery__thumbs" role="tablist" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: project name. */ __( '%s screens', 'nexs-voyage' ), $voyage_project['title'] ) ); ?>">
					<?php foreach ( $voyage_shots as $voyage_i => $voyage_shot ) : ?>
						<button type="button" class="v-thumb" role="tab" id="<?php echo esc_attr( $voyage_id . '-tab-' . $voyage_i ); ?>" aria-controls="<?php echo esc_attr( $voyage_id . '-shot-' . $voyage_i ); ?>"
							aria-selected="<?php echo $voyage_i ? 'false' : 'true'; ?>" tabindex="<?php echo $voyage_i ? '-1' : '0'; ?>"
							data-full="<?php echo esc_url( $voyage_shot['full'] ); ?>" data-alt="<?php echo esc_attr( $voyage_shot['alt'] ); ?>" data-title="<?php echo esc_attr( $voyage_shot['title'] ); ?>">
							<span class="v-thumb__img"><img src="<?php echo esc_url( $voyage_shot['small'] ); ?>" alt="" loading="lazy" decoding="async"></span>
							<span class="v-thumb__label">
								<span class="v-thumb__meta"><?php echo esc_html( $voyage_shot['num'] . ' · ' . ( $voyage_shot['group'] ?? '' ) ); ?></span>
								<span class="v-thumb__title"><?php echo esc_html( $voyage_shot['title'] ); ?></span>
							</span>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<dialog class="v-lightbox" data-gallery-lightbox aria-label="<?php echo esc_attr( $voyage_first['title'] ); ?>">
				<div class="v-lightbox__bar">
					<span class="v-lightbox__count" data-gallery-count><?php echo esc_html( $voyage_first['num'] . ' / ' . $voyage_total ); ?></span>
					<span class="v-lightbox__title" data-gallery-title><?php echo esc_html( $voyage_first['title'] ); ?></span>
					<?php if ( count( $voyage_shots ) > 1 ) : ?>
						<button type="button" data-gallery-step="-1" aria-label="<?php esc_attr_e( 'Previous', 'nexs-voyage' ); ?>"><?php voyage_icon( 'prev', 18 ); ?></button>
						<button type="button" data-gallery-step="1" aria-label="<?php esc_attr_e( 'Next', 'nexs-voyage' ); ?>"><?php voyage_icon( 'next', 18 ); ?></button>
					<?php endif; ?>
					<button type="button" data-gallery-close autofocus aria-label="<?php esc_attr_e( 'Close', 'nexs-voyage' ); ?>"><?php voyage_icon( 'close', 18 ); ?></button>
				</div>
				<img class="v-lightbox__img" src="" alt="" decoding="async" data-gallery-full>
			</dialog>
		</div>
	<?php endif; ?>
</article>
