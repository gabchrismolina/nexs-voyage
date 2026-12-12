<?php
/**
 * Project card in the projects grid: preview, title, short summary and the first few tags.
 * The card is a button that opens the project's details dialog (template-parts/project-dialog.php) via assets/js/voyage.js.
 *
 * @package Voyage
 */

$voyage_project = $args['project'] ?? array();
$voyage_shots   = $args['shots'] ?? array();
if ( empty( $voyage_project['title'] ) ) {
	return;
}
$voyage_tags = array_values( (array) ( $voyage_project['tags'] ?? array() ) );
$voyage_more = count( $voyage_tags ) - 5;
?>
<div class="v-pcard" data-reveal<?php echo empty( $args['filters'] ) ? '' : ' data-filters="' . esc_attr( implode( ' ', (array) $args['filters'] ) ) . '"'; ?>>
	<button type="button" class="v-pcard__btn" data-project-open="<?php echo esc_attr( $args['dialog'] ?? '' ); ?>" aria-haspopup="dialog"
		aria-label="<?php echo esc_attr( sprintf( /* translators: %s: project name. */ __( 'View project details: %s', 'nexs-voyage' ), $voyage_project['title'] ) ); ?>">
		<span class="v-pcard__thumb">
			<?php if ( $voyage_shots ) : ?>
				<span class="v-ld" aria-hidden="true"></span>
				<img src="<?php echo esc_url( $voyage_shots[0]['full'] ); ?>" alt="<?php echo esc_attr( $voyage_shots[0]['alt'] ); ?>" loading="lazy" decoding="async">
				<span class="v-pcard__screens"><span class="v-pill__dot" aria-hidden="true"></span><?php echo esc_html( sprintf( /* translators: %d: number of screenshots. */ _n( '%d screen', '%d screens', count( $voyage_shots ), 'nexs-voyage' ), count( $voyage_shots ) ) ); ?></span>
			<?php endif; ?>
		</span>
		<span class="v-pcard__body">
			<span class="v-pcard__badges">
				<?php if ( ! empty( $voyage_project['kind'] ) ) : ?>
					<span class="v-pill v-pill--solid"><?php echo esc_html( $voyage_project['kind'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $voyage_project['meta'] ) ) : ?>
					<span class="v-pcard__meta"><?php echo esc_html( $voyage_project['meta'] ); ?></span>
				<?php endif; ?>
			</span>
			<span class="v-pcard__title"><?php echo esc_html( $voyage_project['title'] ); ?></span>
			<?php if ( ! empty( $voyage_project['summary'] ) ) : ?>
				<span class="v-pcard__summary"><?php echo esc_html( $voyage_project['summary'] ); ?></span>
			<?php endif; ?>
			<?php if ( $voyage_tags ) : ?>
				<span class="v-chips v-chips--sm">
					<?php foreach ( array_slice( $voyage_tags, 0, 5 ) as $voyage_tag ) : ?>
						<span><?php echo esc_html( $voyage_tag ); ?></span>
					<?php endforeach; ?>
					<?php if ( $voyage_more > 0 ) : ?>
						<span class="v-chips__more"><?php echo esc_html( '+' . $voyage_more ); ?></span>
					<?php endif; ?>
				</span>
			<?php endif; ?>
			<span class="v-pcard__cta" aria-hidden="true"><?php esc_html_e( 'View details', 'nexs-voyage' ); ?> →</span>
		</span>
	</button>
</div>
