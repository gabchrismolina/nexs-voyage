<?php
/**
 * Project details dialog, opened from its card in the projects grid: intro, highlights, and a screenshot
 * slider with thumbnails and a full-screen view. Driven by assets/js/voyage.js.
 *
 * Images inside a closed dialog are not rendered, so their lazy loading waits until the dialog opens.
 *
 * @package Voyage
 */

$voyage_project = $args['project'] ?? array();
$voyage_shots   = $args['shots'] ?? array();
$voyage_id      = $args['dialog'] ?? '';
if ( empty( $voyage_project['title'] ) || '' === $voyage_id ) {
	return;
}
$voyage_total = sprintf( '%02d', count( $voyage_shots ) );
$voyage_multi = count( $voyage_shots ) > 1;
?>
<div class="v-pm-wrap" data-gallery>
	<dialog class="v-pm" id="<?php echo esc_attr( $voyage_id ); ?>" aria-labelledby="<?php echo esc_attr( $voyage_id . '-title' ); ?>" data-project-dialog>
		<article class="v-pm__card">
			<div class="v-pm__top">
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
				<button type="button" class="v-rv__close" data-project-close aria-label="<?php esc_attr_e( 'Close project details', 'nexs-voyage' ); ?>"><?php voyage_icon( 'close', 18 ); ?></button>
			</div>

			<div class="v-pm__head">
				<h3 class="v-pm__title" id="<?php echo esc_attr( $voyage_id . '-title' ); ?>"><?php echo esc_html( $voyage_project['title'] ); ?></h3>
				<?php if ( ! empty( $voyage_project['summary'] ) ) : ?>
					<?php // The landing page on this site, else 'site'. ?>
					<?php $voyage_site = ( empty( $voyage_project['landing'] ) ? '' : voyage_landing_url( $voyage_project['landing'], $voyage_project['landing_slug'] ?? '' ) ) ?: ( $voyage_project['site'] ?? '' ); ?>
					<p class="v-pm__summary"><?php echo esc_html( $voyage_project['summary'] ); ?><?php if ( ! empty( $voyage_project['video'] ) ) : ?> <a class="v-project__video" href="<?php echo esc_url( $voyage_project['video'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Watch the walkthrough on YouTube', 'nexs-voyage' ); ?><span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'nexs-voyage' ); ?></span></a><?php endif; ?><?php if ( $voyage_site ) : ?><?php echo empty( $voyage_project['site_break'] ) ? ' ' : '<br>'; ?><a class="v-project__site" href="<?php echo esc_url( $voyage_site ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $voyage_project['site_label'] ?? __( 'Visit the site', 'nexs-voyage' ) ); ?><span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'nexs-voyage' ); ?></span></a><?php endif; ?><?php if ( ! empty( $voyage_project['note'] ) ) : ?><br><span class="v-project__note"><?php echo esc_html( $voyage_project['note'] ); ?></span><?php endif; ?></p>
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

			<?php if ( $voyage_shots ) : ?>
				<div class="v-pm__gallery">
					<div class="v-pm__media">
						<div class="v-pm__stage">
							<div class="v-pm__track" role="region" aria-roledescription="<?php esc_attr_e( 'carousel', 'nexs-voyage' ); ?>" tabindex="0" data-gallery-track
								aria-label="<?php echo esc_attr( sprintf( /* translators: %s: project name. */ __( '%s screenshots', 'nexs-voyage' ), $voyage_project['title'] ) ); ?>">
								<?php foreach ( $voyage_shots as $voyage_i => $voyage_shot ) : ?>
									<button type="button" class="v-pm__slide" data-gallery-open
										aria-label="<?php echo esc_attr( sprintf( /* translators: 1: screenshot number, 2: screen name. */ __( 'Expand screenshot %1$s: %2$s', 'nexs-voyage' ), $voyage_shot['num'], $voyage_shot['title'] ) ); ?>">
										<span class="v-ld" aria-hidden="true"></span>
										<img src="<?php echo esc_url( $voyage_shot['full'] ); ?>" alt="<?php echo esc_attr( $voyage_shot['alt'] ); ?>" loading="lazy" decoding="async">
									</button>
								<?php endforeach; ?>
							</div>
							<span class="v-pm__expand" aria-hidden="true"><?php voyage_icon( 'expand', 14, 2 ); ?></span>
							<?php if ( $voyage_multi ) : ?>
								<button type="button" class="v-pm__arrow v-pm__arrow--prev" data-gallery-step="-1" aria-label="<?php esc_attr_e( 'Previous screenshot', 'nexs-voyage' ); ?>"><?php voyage_icon( 'prev', 18 ); ?></button>
								<button type="button" class="v-pm__arrow v-pm__arrow--next" data-gallery-step="1" aria-label="<?php esc_attr_e( 'Next screenshot', 'nexs-voyage' ); ?>"><?php voyage_icon( 'next', 18 ); ?></button>
								<?php // Mouse shortcut only: the thumbnails below do the same job for keyboards and screen readers. ?>
								<div class="v-pm__dots" aria-hidden="true">
									<?php foreach ( $voyage_shots as $voyage_i => $voyage_shot ) : ?>
										<button type="button" class="v-pm__dot" tabindex="-1" data-gallery-go="<?php echo (int) $voyage_i; ?>"<?php echo $voyage_i ? '' : ' aria-current="true"'; ?>></button>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
						<?php if ( $voyage_multi ) : ?>
							<div class="v-pm__strip" role="group" aria-label="<?php esc_attr_e( 'Screenshots', 'nexs-voyage' ); ?>" data-gallery-strip>
								<?php foreach ( $voyage_shots as $voyage_i => $voyage_shot ) : ?>
									<button type="button" class="v-pm__thumb" data-gallery-go="<?php echo (int) $voyage_i; ?>"<?php echo $voyage_i ? '' : ' aria-current="true"'; ?>
										aria-label="<?php echo esc_attr( sprintf( /* translators: 1: screenshot number, 2: screen name. */ __( 'Show screenshot %1$s: %2$s', 'nexs-voyage' ), $voyage_shot['num'], $voyage_shot['title'] ) ); ?>">
										<span class="v-ld v-ld--sm" aria-hidden="true"></span>
										<img src="<?php echo esc_url( $voyage_shot['full'] ); ?>" alt="" loading="lazy" decoding="async">
									</button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="v-pm__info" aria-live="polite">
						<?php foreach ( $voyage_shots as $voyage_i => $voyage_shot ) : ?>
							<div class="v-gallery__panel" data-gallery-shot
								data-full="<?php echo esc_url( $voyage_shot['full'] ); ?>" data-alt="<?php echo esc_attr( $voyage_shot['alt'] ); ?>" data-title="<?php echo esc_attr( $voyage_shot['title'] ); ?>"<?php echo $voyage_i ? ' hidden' : ''; ?>>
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
					</div>
				</div>
			<?php endif; ?>
		</article>
	</dialog>

	<?php if ( $voyage_shots ) : ?>
		<dialog class="v-lightbox" data-gallery-lightbox aria-label="<?php echo esc_attr( $voyage_shots[0]['title'] ); ?>">
			<div class="v-lightbox__bar">
				<span class="v-lightbox__count" data-gallery-count><?php echo esc_html( $voyage_shots[0]['num'] . ' / ' . $voyage_total ); ?></span>
				<span class="v-lightbox__title" data-gallery-title><?php echo esc_html( $voyage_shots[0]['title'] ); ?></span>
				<?php if ( $voyage_multi ) : ?>
					<button type="button" data-gallery-step="-1" aria-label="<?php esc_attr_e( 'Previous', 'nexs-voyage' ); ?>"><?php voyage_icon( 'prev', 18 ); ?></button>
					<button type="button" data-gallery-step="1" aria-label="<?php esc_attr_e( 'Next', 'nexs-voyage' ); ?>"><?php voyage_icon( 'next', 18 ); ?></button>
				<?php endif; ?>
				<button type="button" data-gallery-close autofocus aria-label="<?php esc_attr_e( 'Close', 'nexs-voyage' ); ?>"><?php voyage_icon( 'close', 18 ); ?></button>
			</div>
			<div class="v-lightbox__frame" data-gallery-frame>
				<img class="v-lightbox__img" src="" alt="" decoding="async" data-gallery-full>
			</div>
		</dialog>
	<?php endif; ?>
</div>
